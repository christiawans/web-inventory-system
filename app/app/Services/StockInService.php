<?php

namespace App\Services;

use App\Models\Item;
use App\Models\ItemBatch;
use App\Models\Location;
use App\Models\StockIn;
use App\Models\StockMovement;
use App\Models\Supplier;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class StockInService
{
    public function __construct(
        private readonly AuditLogService $auditLog,
        private readonly NotificationService $notifications
    ) {
    }

    /**
     * @param  array{transaction_date:string, supplier_id:int, notes?:string|null, items:array<int, array{item_id:int, location_id:int, batch_code:string, expired_date?:string|null, qty:numeric, unit_price?:numeric|null}>}  $data
     */
    public function create(array $data, int $userId): StockIn
    {
        return DB::transaction(function () use ($data, $userId) {
            $supplier = Supplier::lockForUpdate()->findOrFail($data['supplier_id']);
            if (! $supplier->is_active) {
                throw ValidationException::withMessages([
                    'supplier_id' => "Supplier {$supplier->name} berstatus nonaktif dan tidak dapat digunakan.",
                ]);
            }

            $referenceNumber = $this->generateReferenceNumber();

            $stockIn = StockIn::create([
                'reference_number' => $referenceNumber,
                'transaction_date' => $data['transaction_date'],
                'supplier_id' => $supplier->id,
                'user_id' => $userId,
                'notes' => $data['notes'] ?? null,
            ]);

            foreach ($data['items'] as $index => $line) {
                $qty = (float) $line['qty'];
                if ($qty <= 0) {
                    throw ValidationException::withMessages([
                        "items.{$index}.qty" => 'Jumlah barang masuk harus lebih besar dari 0.',
                    ]);
                }

                $item = Item::lockForUpdate()->findOrFail($line['item_id']);
                $location = Location::lockForUpdate()->findOrFail($line['location_id']);

                if ($location->capacity > 0 && ($location->current_usage + $qty) > $location->capacity) {
                    $available = max(0, (float) $location->capacity - (float) $location->current_usage);
                    throw ValidationException::withMessages([
                        "items.{$index}.location_id" => "Kapasitas rak {$location->code} tidak mencukupi (sisa kapasitas: {$available}).",
                    ]);
                }

                $unitPrice = (float) ($line['unit_price'] ?? 0);
                $expiredDate = ! empty($line['expired_date']) ? $line['expired_date'] : null;

                $stockIn->items()->create([
                    'item_id' => $item->id,
                    'location_id' => $location->id,
                    'batch_code' => strtoupper(trim($line['batch_code'])),
                    'expired_date' => $expiredDate,
                    'qty' => $qty,
                    'unit_price' => $unitPrice,
                ]);

                ItemBatch::create([
                    'item_id' => $item->id,
                    'location_id' => $location->id,
                    'stock_in_id' => $stockIn->id,
                    'batch_code' => strtoupper(trim($line['batch_code'])),
                    'expired_date' => $expiredDate,
                    'received_qty' => $qty,
                    'remaining_qty' => $qty,
                    'unit_price' => $unitPrice,
                ]);

                $qtyBefore = (float) $item->current_stock;
                $qtyAfter = $qtyBefore + $qty;

                $item->current_stock = $qtyAfter;
                $item->save();

                $location->current_usage = (float) $location->current_usage + $qty;
                $location->save();

                StockMovement::create([
                    'item_id' => $item->id,
                    'location_id' => $location->id,
                    'reference_code' => $referenceNumber,
                    'movement_type' => 'in',
                    'qty_before' => $qtyBefore,
                    'qty_change' => $qty,
                    'qty_after' => $qtyAfter,
                    'notes' => "Barang masuk dari {$supplier->name} (Batch: " . strtoupper(trim($line['batch_code'])) . ')',
                    'created_by' => $userId,
                ]);

                $this->notifications->checkItemStockAndExpiry($item);
            }

            $this->auditLog->record('create', 'stock_ins', $stockIn->id, null, [
                'reference_number' => $stockIn->reference_number,
                'supplier_id' => $supplier->id,
                'items_count' => count($data['items']),
            ], $userId);

            $this->notifications->notify(
                'transaction',
                "Barang Masuk: {$referenceNumber}",
                "Penerimaan barang dari {$supplier->name} sebanyak " . count($data['items']) . " item telah dicatat.",
                'admin',
                null,
                route('stock-ins.show', $stockIn)
            );

            return $stockIn->load(['supplier', 'user', 'items.item.unit', 'items.location']);
        });
    }

    private function generateReferenceNumber(): string
    {
        $prefix = 'IN-' . now()->format('Ymd') . '-';
        $last = StockIn::where('reference_number', 'like', $prefix . '%')
            ->orderByDesc('id')
            ->value('reference_number');

        $next = $last ? ((int) substr($last, -4)) + 1 : 1;

        return $prefix . str_pad((string) $next, 4, '0', STR_PAD_LEFT);
    }
}
