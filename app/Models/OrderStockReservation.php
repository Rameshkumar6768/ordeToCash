<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderStockReservation extends Model
{
    protected $fillable = [
        'sales_order_id',
        'sales_order_item_id',
        'warehouse_id',
        'reserved_qty',
        'shipped_qty',
        'status',
    ];

    protected $casts = [
        'reserved_qty' => 'decimal:4',
        'shipped_qty' => 'decimal:4',
    ];

    public function salesOrder(): BelongsTo
    {
        return $this->belongsTo(SalesOrder::class);
    }

    public function salesOrderItem(): BelongsTo
    {
        return $this->belongsTo(SalesOrderItem::class);
    }

    public function warehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class);
    }
}
