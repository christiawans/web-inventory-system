<?php

namespace App\Services;

use App\Models\Item;
use App\Models\ItemBatch;
use App\Models\Location;
use App\Models\StockMovement;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class StockService
{
    public function __construct(
        private readonly AuditLogService $auditLog,
        private readonly NotificationService $notifications
    ) {
    }

    /**
     * @param  array{batch_id:int, to_location_id:int, qty:numeric, notes?:string|null}  $data
     */
    public function transfer(array $data, int $userId): StockMovement
    {
        return DB::transaction(function () use ($data, $userId) {
            $qty = (float) $data['qty'];
            if ($qty <= 0) {
                throw ValidationException::withMessages([
                    'qty' => 'Jumlah mutasi harus lebih besar dari 0.',
                ]);
            }

            $sourceBatch = ItemBatch::lockForUpdate()->findOrFail($data['batch_id']);
            $item = Item::lockForUpdate()->findOrFail($sourceBatch->item_id);
            $fromLocation = Location::lockForUpdate()->findOrFail($sourceBatch->location_id);
            $toLocation = Location::lockForUpdate()->findOrFail($data['to_location_id']);

            if ($fromLocation->id === $toLocation->id) {
                throw ValidationException::withMessages([
                    'to_location_id' => 'Lokasi tujuan harus berbeda dengan lokasi asal.',
                ]);
            }

            if ((float) $sourceBatch->remaining_qty < $qty) {
                throw ValidationException::withMessages([
                    'qty' => "Stok batch {$sourceBatch->batch_code} di {$fromLocation->code} tidak mencukupi (tersedia: {$sourceBatch->remaining_qty}).",
                ]);
            }

            if ($toLocation->capacity > 0 && ($toLocation->current_usage + $qty) > $toLocation->capacity) {
                $available = max(0, (float) $toLocation->capacity - (float) $toLocation->current_usage);
                throw ValidationException::withMessages([
                    'to_location_id' => "Kapasitas rak tujuan {$toLocation->code} tidak mencukupi (sisa: {$available}).",
                ]);
            }

            // Kurangi batch asal & kapasitas asal
            $sourceBatch->remaining_qty = (float) $sourceBatch->remaining_qty - $qty;
            $sourceBatch->save();

            $fromLocation->current_usage = max(0, (float) $fromLocation->current_usage - $qty);
            $fromLocation->save();

            // Tambah atau buat batch di lokasi tujuan
            $destBatch = ItemBatch::query()
                ->where('item_id', $item->id)
                ->where('location_id', $toLocation->id)
                ->where('batch_code', $sourceBatch->batch_code)
                ->lockForUpdate()
                ->first();

            if ($destBatch) {
                $destBatch->received_qty = (float) $destBatch->received_qty + $qty;
                $destBatch->remaining_qty = (float) $destBatch->remaining_qty + $qty;
                $destBatch->save();
            } else {
                ItemBatch::create([
                    'item_id' => $item->id,
                    'location_id' => $toLocation->id,
                    'stock_in_id' => $sourceBatch->stock_in_id,
                    'batch_code' => $sourceBatch->batch_code,
                    'expired_date' => $sourceBatch->expired_date,
                    'received_qty' => $qty,
                    'remaining_qty' => $qty,
                    'unit_price' => $sourceBatch->unit_price,
                ]);
            }

            $toLocation->current_usage = (float) $toLocation->current_usage + $qty;
            $toLocation->save();

            $refCode = 'TRF-' . now()->format('YmdHis');
            $totalStock = (float) $item->current_stock;

            $movement = StockMovement::create([
                'item_id' => $item->id,
                'location_id' => $toLocation->id,
                'from_location_id' => $fromLocation->id,
                'to_location_id' => $toLocation->id,
                'reference_code' => $refCode,
                'movement_type' => 'transfer',
                'qty_before' => $totalStock,
                'qty_change' => $qty,
                'qty_after' => $totalStock,
                'notes' => trim(($data['notes'] ?? '') . " [Batch {$sourceBatch->batch_code}: {$fromLocation->code} → {$toLocation->code}]"),
                'created_by' => $userId,
            ]);

            $this->auditLog->record('transfer', 'stock_movements', $movement->id, [
                'from_location' => $fromLocation->code,
            ], [
                'to_location' => $toLocation->code,
                'batch_code' => $sourceBatch->batch_code,
                'qty' => $qty,
            ], $userId);

            $this->notifications->checkItemStockAndExpiry($item);

            return $movement;
        });
    }
}
