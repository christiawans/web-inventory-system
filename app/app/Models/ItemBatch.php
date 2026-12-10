<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ItemBatch extends Model
{
    use HasFactory;

    protected $fillable = [
        'item_id',
        'location_id',
        'stock_in_id',
        'batch_code',
        'expired_date',
        'received_qty',
        'remaining_qty',
        'unit_price',
    ];

    protected function casts(): array
    {
        return [
            'expired_date' => 'date',
            'received_qty' => 'decimal:2',
            'remaining_qty' => 'decimal:2',
            'unit_price' => 'decimal:2',
        ];
    }

    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class);
    }

    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class);
    }

    public function stockIn(): BelongsTo
    {
        return $this->belongsTo(StockIn::class);
    }
}
