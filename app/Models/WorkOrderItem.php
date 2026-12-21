<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WorkOrderItem extends Model
{
    protected $fillable = [
        'work_order_id',
        'sparepart_id',
        'qty',
        'unit_price',
        'subtotal',
    ];

    public function workOrder(): BelongsTo
    {
        return $this->belongsTo(WorkOrder::class);
    }

    public function sparepart(): BelongsTo
    {
        return $this->belongsTo(Sparepart::class);
    }
    
    public function items(): \Illuminate\Database\Eloquent\Relations\HasMany
{
    return $this->hasMany(WorkOrderItem::class);
}
}