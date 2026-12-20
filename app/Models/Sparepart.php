<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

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

    public function getIsCriticalStockAttribute(): bool
    {
        return $this->stock <= $this->min_stock;
    }

    public function scopeCriticalStock($query)
    {
        return $query->whereColumn('stock', '<=', 'min_stock');
    }
}
