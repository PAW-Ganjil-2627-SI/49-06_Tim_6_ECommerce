<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Voucher extends Model
{
    protected $fillable = [
        'brand_id',
        'user_id',
        'name',
        'code',
        'description',
        'discount_type',
        'discount_value',
        'min_purchase',
        'max_discount',
        'starts_at',
        'ends_at',
        'usage_limit',
        'usage_count',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'discount_value' => 'decimal:2',
            'min_purchase' => 'decimal:2',
            'max_discount' => 'decimal:2',
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'usage_limit' => 'integer',
            'usage_count' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function isAvailable(): bool
    {
        $now = now();

        $withinStart = $this->starts_at === null || $now->greaterThanOrEqualTo($this->starts_at);
        $withinEnd = $this->ends_at === null || $now->lessThanOrEqualTo($this->ends_at);

        $limit = $this->getAttribute('usage_limit');
        $used = (int) $this->getAttribute('usage_count');
        $withinQuota = $limit === null || $used < (int) $limit;

        return (bool) $this->is_active && $withinStart && $withinEnd && $withinQuota;
    }

    public function calculateDiscount(float $purchaseAmount): float
    {
        if (! $this->isAvailable() || $purchaseAmount < (float) $this->min_purchase) {
            return 0;
        }

        if ($this->discount_type === 'percentage') {
            $discount = $purchaseAmount * ((float) $this->discount_value / 100);

            if ($this->max_discount !== null) {
                $discount = min($discount, (float) $this->max_discount);
            }
        } else {
            $discount = (float) $this->discount_value;
        }

        return min($discount, $purchaseAmount);
    }
}