<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Unit extends Model
{
    use HasFactory;

    public const TYPES = [
        'weight' => 'Berat',
        'volume' => 'Volume',
        'count' => 'Jumlah / Satuan',
        'packaging' => 'Kemasan',
    ];

    protected $fillable = [
        'code',
        'symbol',
        'name',
        'unit_type',
    ];

    public function items(): HasMany
    {
        return $this->hasMany(Item::class);
    }

    public function typeLabel(): string
    {
        return self::TYPES[$this->unit_type] ?? ucfirst($this->unit_type);
    }

    public function isInUse(): bool
    {
        return $this->items()->exists();
    }
}
