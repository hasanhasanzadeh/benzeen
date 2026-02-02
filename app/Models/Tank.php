<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tank extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'fuel_type',
        'capacity',
        'current_quantity',
        'min_threshold',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'capacity' => 'decimal:2',
            'current_quantity' => 'decimal:2',
            'min_threshold' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    public function fuelPurchases(): HasMany
    {
        return $this->hasMany(FuelPurchase::class);
    }

    public function fuelSales(): HasMany
    {
        return $this->hasMany(FuelSale::class);
    }

    public function getFillPercentageAttribute(): float
    {
        if ($this->capacity <= 0) {
            return 0;
        }
        return min(100, round((float) $this->current_quantity / (float) $this->capacity * 100, 1));
    }

    public function getIsLowAttribute(): bool
    {
        return $this->min_threshold && (float) $this->current_quantity <= (float) $this->min_threshold;
    }
}
