<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Location extends Model
{
    use HasFactory;

    public const ZONES = [
        'dry' => 'Dry / Kering',
        'chiller' => 'Chiller (0°C - 4°C)',
        'freezer' => 'Freezer (< -18°C)',
    ];

    protected $fillable = [
        'code',
        'warehouse_name',
        'rack_code',
        'zone_type',
        'capacity',
        'current_usage',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'capacity' => 'decimal:2',
            'current_usage' => 'decimal:2',
        ];
    }

    public function items(): HasMany
    {
        return $this->hasMany(Item::class, 'default_location_id');
    }

    public function batches(): HasMany
    {
        return $this->hasMany(ItemBatch::class);
    }

    public function stockInItems(): HasMany
    {
        return $this->hasMany(StockInItem::class);
    }

    public function stockOpnames(): HasMany
    {
        return $this->hasMany(StockOpname::class);
    }

    public function zoneLabel(): string
    {
        return self::ZONES[$this->zone_type] ?? ucfirst($this->zone_type);
    }

    public function isInUse(): bool
    {
        return $this->current_usage > 0
            || $this->items()->exists()
            || $this->batches()->where('remaining_qty', '>', 0)->exists()
            || $this->stockInItems()->exists()
            || $this->stockOpnames()->exists();
    }
}
