<?php

namespace App\Services;

use App\Models\Item;
use App\Models\ItemBatch;
use App\Models\Location;
use App\Models\StockMovement;
use App\Models\StockOpname;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class StockOpnameService
{
    public function __construct(
        private readonly AuditLogService $auditLog,
        private readonly NotificationService $notifications
    ) {
    }

    /**
     * @param  array{location_id:int, opname_date:string, notes?:string|null}  $data
     */
    public function createSession(array $data, int $userId): StockOpname
    {
        return DB::transaction(function () use ($data, $userId) {
            $location = Location::findOrFail($data['location_id']);

            // Ambil semua item yang punya batch aktif di lokasi ini ATAU default_location_id = lokasi ini
            $batchStocks = ItemBatch::query()
                ->where('location_id', $location->id)
                ->where('remaining_qty', '>', 0)
                ->selectRaw('item_id, SUM(remaining_qty) as total_qty')
                ->groupBy('item_id')
                ->pluck('total_qty', 'item_id');

            $itemIds = Item::query()
                ->where('is_active', true)
                ->where(function ($q) use ($location, $batchStocks) {
                    $q->where('default_location_id', $location->id);
                    if ($batchStocks->isNotEmpty()) {
                        $q->orWhereIn('id', $batchStocks->keys());
                    }
                })
                ->orderBy('name')
                ->pluck('id');

            if ($itemIds->isEmpty()) {
                throw ValidationException::withMessages([
                    'location_id' => "Belum ada bahan baku atau stok terdaftar pada lokasi {$location->code}.",
                ]);
            }

            $opnameNumber = $this->generateOpnameNumber();

            $opname = StockOpname::create([
                'opname_number' => $opnameNumber,
                'location_id' => $location->id,
                'opname_date' => $data['opname_date'],
                'status' => 'draft',
                'notes' => $data['notes'] ?? null,
                'created_by' => $userId,
            ]);

            foreach ($itemIds as $itemId) {
                $sysStock = (float) ($batchStocks[$itemId] ?? 0);
                $opname->items()->create([
                    'item_id' => $itemId,
                    'system_stock' => $sysStock,
                    'physical_stock' => $sysStock,
                    'difference' => 0,
                ]);
            }

            $this->auditLog->record('create', 'stock_opnames', $opname->id, null, [
                'opname_number' => $opnameNumber,
                'location_id' => $location->id,
                'items_count' => $itemIds->count(),
            ], $userId);

            return $opname->load(['location', 'creator', 'items.item.unit']);
        });
    }

    /**
     * @param  array<int, array{physical_stock:numeric, reason?:string|null}>  $counts
     */
    public function submitCounts(StockOpname $opname, array $counts, int $userId): StockOpname
    {
        return DB::transaction(function () use ($opname, $counts, $userId) {
            $locked = StockOpname::lockForUpdate()->with('items')->findOrFail($opname->id);
            if ($locked->status !== 'draft') {
                throw ValidationException::withMessages([
                    'status' => 'Hanya sesi opname berstatus draft yang dapat dihitung ulang.',
                ]);
            }

            foreach ($locked->items as $line) {
                if (isset($counts[$line->id])) {
                    $physical = (float) $counts[$line->id]['physical_stock'];
                    $diff = $physical - (float) $line->system_stock;
                    $line->update([
                        'physical_stock' => $physical,
                        'difference' => $diff,
                        'reason' => $counts[$line->id]['reason'] ?? null,
                    ]);
                }
            }

            $locked->update(['status' => 'submitted']);

            $this->auditLog->record('submit', 'stock_opnames', $locked->id, ['status' => 'draft'], [
                'status' => 'submitted',
            ], $userId);

            $this->notifications->notify(
                'opname',
                "Opname Menunggu Review: {$locked->opname_number}",
                "Hasil perhitungan fisik stock opname {$locked->opname_number} siap ditinjau.",
                'admin',
                null,
                route('stock-opnames.show', $locked)
            );

            return $locked->fresh(['location', 'creator', 'items.item.unit']);
        });
    }

    public function approve(StockOpname $opname, int $approverId): StockOpname
    {
        return DB::transaction(function () use ($opname, $approverId) {
            $locked = StockOpname::lockForUpdate()->with('items')->findOrFail($opname->id);
            if ($locked->status !== 'submitted') {
                throw ValidationException::withMessages([
                    'status' => 'Hanya sesi opname berstatus submitted yang dapat disetujui.',
                ]);
            }

            $location = Location::lockForUpdate()->findOrFail($locked->location_id);

            foreach ($locked->items as $line) {
                $diff = (float) $line->difference;
                if (abs($diff) < 0.0001) {
                    continue;
                }

                $item = Item::lockForUpdate()->findOrFail($line->item_id);
                $qtyBefore = (float) $item->current_stock;

                if ($diff > 0) {
                    // Penambahan stok dari opname
                    $latestBatch = ItemBatch::query()
                        ->where('item_id', $item->id)
                        ->where('location_id', $location->id)
                        ->orderByDesc('id')
                        ->lockForUpdate()
                        ->first();

                    if ($latestBatch) {
                        $latestBatch->received_qty = (float) $latestBatch->received_qty + $diff;
                        $latestBatch->remaining_qty = (float) $latestBatch->remaining_qty + $diff;
                        $latestBatch->save();
                    } else {
                        ItemBatch::create([
                            'item_id' => $item->id,
                            'location_id' => $location->id,
                            'batch_code' => 'OPN-' . now()->format('Ymd') . '-' . $item->id,
                            'received_qty' => $diff,
                            'remaining_qty' => $diff,
                            'unit_price' => 0,
                        ]);
                    }

                    $item->current_stock = $qtyBefore + $diff;
                    $location->current_usage = (float) $location->current_usage + $diff;
                } else {
                    // Pengurangan stok dari opname (FEFO pada lokasi terkait)
                    $toDeduct = abs($diff);
                    $batches = ItemBatch::query()
                        ->where('item_id', $item->id)
                        ->where('location_id', $location->id)
                        ->where('remaining_qty', '>', 0)
                        ->orderByRaw('expired_date IS NULL ASC, expired_date ASC, id ASC')
                        ->lockForUpdate()
                        ->get();

                    $rem = $toDeduct;
                    foreach ($batches as $batch) {
                        if ($rem <= 0) {
                            break;
                        }
                        $take = min((float) $batch->remaining_qty, $rem);
                        $batch->remaining_qty = (float) $batch->remaining_qty - $take;
                        $batch->save();
                        $rem -= $take;
                    }

                    $item->current_stock = max(0, $qtyBefore - $toDeduct);
                    $location->current_usage = max(0, (float) $location->current_usage - $toDeduct);
                }

                $item->save();
                $location->save();

                StockMovement::create([
                    'item_id' => $item->id,
                    'location_id' => $location->id,
                    'reference_code' => $locked->opname_number,
                    'movement_type' => 'opname_adjustment',
                    'qty_before' => $qtyBefore,
                    'qty_change' => $diff,
                    'qty_after' => (float) $item->current_stock,
                    'notes' => 'Penyesuaian Stock Opname' . ($line->reason ? ": {$line->reason}" : ''),
                    'created_by' => $approverId,
                ]);

                $this->notifications->checkItemStockAndExpiry($item);
            }

            $locked->update([
                'status' => 'approved',
                'approved_by' => $approverId,
            ]);

            $this->auditLog->record('approve', 'stock_opnames', $locked->id, ['status' => 'submitted'], [
                'status' => 'approved',
                'approved_by' => $approverId,
            ], $approverId);

            return $locked->fresh(['location', 'creator', 'approver', 'items.item.unit']);
        });
    }

    public function reject(StockOpname $opname, int $approverId, ?string $notes = null): StockOpname
    {
        return DB::transaction(function () use ($opname, $approverId, $notes) {
            $locked = StockOpname::lockForUpdate()->findOrFail($opname->id);
            if (! in_array($locked->status, ['draft', 'submitted'], true)) {
                throw ValidationException::withMessages([
                    'status' => 'Sesi opname ini sudah ditutup sebelumnya.',
                ]);
            }

            $oldStatus = $locked->status;
            $locked->update([
                'status' => 'rejected',
                'approved_by' => $approverId,
                'notes' => $notes ? trim(($locked->notes ? $locked->notes . ' | ' : '') . "Ditolak/Ditutup: {$notes}") : $locked->notes,
            ]);

            $this->auditLog->record('reject', 'stock_opnames', $locked->id, ['status' => $oldStatus], [
                'status' => 'rejected',
            ], $approverId);

            return $locked->fresh(['location', 'creator', 'approver', 'items.item.unit']);
        });
    }

    private function generateOpnameNumber(): string
    {
        $prefix = 'OPN-' . now()->format('Ymd') . '-';
        $last = StockOpname::where('opname_number', 'like', $prefix . '%')
            ->orderByDesc('id')
            ->value('opname_number');

        $next = $last ? ((int) substr($last, -4)) + 1 : 1;

        return $prefix . str_pad((string) $next, 4, '0', STR_PAD_LEFT);
    }
}
