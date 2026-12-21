<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Sparepart extends Model
{
    use HasFactory;

    protected $fillable = [
        'supplier_id',
        'code',
        'name',
        'stock',
        'min_stock',
        'price',
    ];

    protected $casts = [
        'stock' => 'integer',
        'min_stock' => 'integer',
        'price' => 'decimal:2',
    ];

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    public function purchaseDetails(): HasMany
    {
        return $this->hasMany(PartPurchaseDetail::class);
    }

    public function getIsCriticalStockAttribute(): bool
    {
        return $this->stock <= $this->min_stock;
    }

    public function getPartCodeAttribute(): ?string
    {
        return $this->attributes['code'] ?? null;
    }

    public function getPurchasePriceAttribute(): float
    {
        return (float) ($this->attributes['price'] ?? 0);
    }

    public function getSellingPriceAttribute(): float
    {
        return (float) ($this->attributes['price'] ?? 0);
    }

    public function getBuyPriceAttribute(): float
    {
        return (float) ($this->attributes['price'] ?? 0);
    }

    public function getSellPriceAttribute(): float
    {
        return (float) ($this->attributes['price'] ?? 0);
    }

    public function scopeCriticalStock($query)
    {
        return $query->whereColumn('stock', '<=', 'min_stock');
    }
}