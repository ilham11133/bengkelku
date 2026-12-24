<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class WorkOrder extends Model
{
    protected $fillable = [
        'code',
        'customer_id',
        'vehicle_id',
        'service_type_id',
        'status',
        'complaint',
        'service_fee',
        'parts_total',
        'grand_total',
        'started_at',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'service_fee' => 'integer',
            'parts_total' => 'integer',
            'grand_total' => 'integer',
            'started_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function serviceType(): BelongsTo
    {
        return $this->belongsTo(ServiceType::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(WorkOrderItem::class);
    }
}