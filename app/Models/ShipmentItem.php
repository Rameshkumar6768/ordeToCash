<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ShipmentItem extends Model
{
    protected $fillable = [
        'shipment_id',
        'sales_order_item_id',
        'product_id',
        'shipped_qty',
        'total_cogs',
        'returned_qty',
    ];

    protected $casts = [
        'shipped_qty' => 'decimal:4',
        'total_cogs' => 'decimal:2',
        'returned_qty' => 'decimal:4',
    ];

    public function shipment(): BelongsTo
    {
        return $this->belongsTo(Shipment::class);
    }

    public function salesOrderItem(): BelongsTo
    {
        return $this->belongsTo(SalesOrderItem::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function fifoConsumptions(): HasMany
    {
        return $this->hasMany(FifoLayerConsumption::class);
    }
}
