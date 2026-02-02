<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FuelSale extends Model
{
    use HasFactory;

    protected $fillable = [
        'tank_id',
        'quantity',
        'unit_price',
        'total_amount',
        'is_credit',
        'customer_name',
        'customer_phone',
        'sale_date',
        'notes',
        'user_id',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'decimal:2',
            'unit_price' => 'decimal:2',
            'total_amount' => 'decimal:2',
            'is_credit' => 'boolean',
            'sale_date' => 'date',
        ];
    }

    public function tank(): BelongsTo
    {
        return $this->belongsTo(Tank::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function creditPayments(): HasMany
    {
        return $this->hasMany(CreditPayment::class, 'fuel_sale_id');
    }

    public function getPaidAmountAttribute(): float
    {
        return (float) $this->creditPayments()->sum('amount');
    }

    public function getRemainingAmountAttribute(): float
    {
        if (! $this->is_credit) {
            return 0;
        }
        return max(0, (float) $this->total_amount - $this->paid_amount);
    }
}
