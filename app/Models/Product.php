<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    // ======================================================
    // MASS ASSIGNMENT
    // ======================================================

    protected $fillable = [
        'brand_id',
        'voucher_id',
        'name',
        'category',
        'description',
        'weight_gram',
        'length_cm',
        'width_cm',
        'height_cm',
        'image',
        'is_active',
    ];

    // ======================================================
    // CASTING DATA
    // ======================================================

    protected function casts(): array
    {
        return [
            'weight_gram' => 'integer',
            'length_cm' => 'decimal:2',
            'width_cm' => 'decimal:2',
            'height_cm' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    // ======================================================
    // RELASI BRAND
    // ======================================================

    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    // ======================================================
    // RELASI VOUCHER
    // ======================================================

    public function voucher(): BelongsTo
    {
        return $this->belongsTo(Voucher::class);
    }

    // ======================================================
    // RELASI VARIAN PRODUK
    // ======================================================

    public function variants(): HasMany
    {
        return $this->hasMany(ProductVariant::class);
    }
}