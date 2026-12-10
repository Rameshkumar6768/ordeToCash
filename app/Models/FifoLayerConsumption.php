<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FifoLayerConsumption extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'shipment_item_id',
        'fifo_cost_layer_id',
        'qty',
        'unit_cost',
        'total_cost',
        'created_at',
    ];

    protected $casts = [
        'qty' => 'decimal:4',
        'unit_cost' => 'decimal:4',
        'total_cost' => 'decimal:2',
        'created_at' => 'datetime',
    ];

    public function shipmentItem(): BelongsTo
    {
        return $this->belongsTo(ShipmentItem::class);
    }

    public function fifoCostLayer(): BelongsTo
    {
        return $this->belongsTo(FifoCostLayer::class);
    }
}
