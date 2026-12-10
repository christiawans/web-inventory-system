<?php

namespace App\Services;

use App\Models\Item;
use App\Models\ItemBatch;
use App\Models\Location;
use App\Models\StockMovement;
use App\Models\StockOut;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class StockOutService
{
    public function __construct(
        private readonly AuditLogService $auditLog,
        private readonly NotificationService $notifications
    ) {
    }

    /**
     * @param  array{request_date:string, destination:string, items:array<int, array{item_id:int, qty:numeric}>}  $data
     */
    public function createRequest(array $data, int $userId): StockOut
    {
        return DB::transaction(function () use ($data, $userId) {
            $requestedTotals = [];
            foreach ($data['items'] as $index => $line) {
                $qty = (float) $line['qty'];
                if ($qty <= 0) {
                    throw ValidationException::withMessages([
                        "items.{$index}.qty" => 'Jumlah permintaan harus lebih besar dari 0.',
                    ]);
                }
                $itemId = (int) $line['item_id'];
                $requestedTotals[$itemId] = ($requestedTotals[$itemId] ?? 0) + $qty;
            }

            foreach ($requestedTotals as $itemId => $totalQty) {
                $item = Item::findOrFail($itemId);
                if ((float) $item->current_stock < $totalQty) {
                    throw ValidationException::withMessages([
                        'items' => "Stok {$item->name} tidak mencukupi (tersedia: {$item->current_stock}, diminta: {$totalQty}).",
                    ]);
                }
            }

            $referenceNumber = $this->generateReferenceNumber();

            $stockOut = StockOut::create([
                'reference_number' => $referenceNumber,
                'request_date' => $data['request_date'],
                'destination' => $data['destination'],
                'status' => 'pending',
                'requested_by' => $userId,
            ]);

            foreach ($data['items'] as $line) {
                $stockOut->items()->create([
                    'item_id' => $line['item_id'],
                    'qty' => (float) $line['qty'],
                ]);
            }

            $this->auditLog->record('create', 'stock_outs', $stockOut->id, null, [
                'reference_number' => $referenceNumber,
                'destination' => $data['destination'],
                'status' => 'pending',
            ], $userId);

            $this->notifications->notify(
                'transaction',
                "Pengajuan Barang Keluar: {$referenceNumber}",
                "Permintaan barang keluar ke {$data['destination']} menunggu persetujuan.",
                'petugas_gudang',
                null,
                route('stock-outs.show', $stockOut)
            );

            return $stockOut->load(['requester', 'items.item.unit']);
        });
    }

    public function approve(StockOut $stockOut, int $approverId): StockOut
    {
        return DB::transaction(function () use ($stockOut, $approverId) {
            $lockedStockOut = StockOut::lockForUpdate()->with('items')->findOrFail($stockOut->id);

            if ($lockedStockOut->status !== 'pending') {
                throw ValidationException::withMessages([
                    'status' => 'Transaksi barang keluar ini sudah diproses sebelumnya.',
                ]);
            }

            foreach ($lockedStockOut->items as $line) {
                $qtyToDeduct = (float) $line->qty;
                $item = Item::lockForUpdate()->findOrFail($line->item_id);

                if ((float) $item->current_stock < $qtyToDeduct) {
                    throw ValidationException::withMessages([
                        'stock' => "Stok {$item->name} tidak mencukupi saat persetujuan (tersedia: {$item->current_stock}, dibutuhkan: {$qtyToDeduct}).",
                    ]);
                }

                // FEFO: batch dengan expired_date paling dekat lebih dulu (null di akhir), lalu id paling awal
                $batches = ItemBatch::query()
                    ->where('item_id', $item->id)
                    ->where('remaining_qty', '>', 0)
                    ->orderByRaw('expired_date IS NULL ASC, expired_date ASC, id ASC')
                    ->lockForUpdate()
                    ->get();

                $runningStock = (float) $item->current_stock;
                $remaining = $qtyToDeduct;

                foreach ($batches as $batch) {
                    if ($remaining <= 0) {
                        break;
                    }

                    $deduct = min((float) $batch->remaining_qty, $remaining);
                    $batch->remaining_qty = (float) $batch->remaining_qty - $deduct;
                    $batch->save();

                    $location = Location::lockForUpdate()->find($batch->location_id);
                    if ($location) {
                        $location->current_usage = max(0, (float) $location->current_usage - $deduct);
                        $location->save();
                    }

                    $qtyBefore = $runningStock;
                    $qtyAfter = max(0, $qtyBefore - $deduct);
                    $runningStock = $qtyAfter;

                    StockMovement::create([
                        'item_id' => $item->id,
                        'location_id' => $batch->location_id,
                        'reference_code' => $lockedStockOut->reference_number,
                        'movement_type' => 'out',
                        'qty_before' => $qtyBefore,
                        'qty_change' => -$deduct,
                        'qty_after' => $qtyAfter,
                        'notes' => "Barang keluar FEFO ke {$lockedStockOut->destination} (Batch: {$batch->batch_code})",
                        'created_by' => $approverId,
                    ]);

                    $remaining -= $deduct;
                }

                if ($remaining > 0.0001) {
                    throw ValidationException::withMessages([
                        'stock' => "Stok batch aktif untuk {$item->name} tidak mencukupi untuk pemotongan FEFO.",
                    ]);
                }

                $item->current_stock = max(0, (float) $item->current_stock - $qtyToDeduct);
                $item->save();

                $this->notifications->checkItemStockAndExpiry($item);
            }

            $lockedStockOut->update([
                'status' => 'approved',
                'approved_by' => $approverId,
                'approved_at' => now(),
            ]);

            $this->auditLog->record('approve', 'stock_outs', $lockedStockOut->id, ['status' => 'pending'], [
                'status' => 'approved',
                'approved_by' => $approverId,
            ], $approverId);

            $this->notifications->notify(
                'transaction',
                "Barang Keluar Disetujui: {$lockedStockOut->reference_number}",
                "Permintaan barang keluar ke {$lockedStockOut->destination} telah disetujui dan stok telah dikurangi (FEFO).",
                null,
                $lockedStockOut->requested_by,
                route('stock-outs.show', $lockedStockOut)
            );

            return $lockedStockOut->fresh(['requester', 'approver', 'items.item.unit']);
        });
    }

    public function reject(StockOut $stockOut, int $approverId, string $reason): StockOut
    {
        return DB::transaction(function () use ($stockOut, $approverId, $reason) {
            $lockedStockOut = StockOut::lockForUpdate()->findOrFail($stockOut->id);

            if ($lockedStockOut->status !== 'pending') {
                throw ValidationException::withMessages([
                    'status' => 'Transaksi barang keluar ini sudah diproses sebelumnya.',
                ]);
            }

            $lockedStockOut->update([
                'status' => 'rejected',
                'rejection_reason' => $reason,
                'approved_by' => $approverId,
                'approved_at' => now(),
            ]);

            $this->auditLog->record('reject', 'stock_outs', $lockedStockOut->id, ['status' => 'pending'], [
                'status' => 'rejected',
                'rejection_reason' => $reason,
            ], $approverId);

            $this->notifications->notify(
                'transaction',
                "Barang Keluar Ditolak: {$lockedStockOut->reference_number}",
                "Permintaan ke {$lockedStockOut->destination} ditolak. Alasan: {$reason}",
                null,
                $lockedStockOut->requested_by,
                route('stock-outs.show', $lockedStockOut)
            );

            return $lockedStockOut->fresh(['requester', 'approver', 'items.item.unit']);
        });
    }

    private function generateReferenceNumber(): string
    {
        $prefix = 'OUT-' . now()->format('Ymd') . '-';
        $last = StockOut::where('reference_number', 'like', $prefix . '%')
            ->orderByDesc('id')
            ->value('reference_number');

        $next = $last ? ((int) substr($last, -4)) + 1 : 1;

        return $prefix . str_pad((string) $next, 4, '0', STR_PAD_LEFT);
    }
}
