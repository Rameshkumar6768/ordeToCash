<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SalesOrderItem extends Model
{
    protected $fillable = [
        'sales_order_id',
        'product_id',
        'ordered_qty',
        'reserved_qty',
        'shipped_qty',
        'backordered_qty',
        'is_free_item',
        'promo_code',
        'base_price',
        'slab_discount_percent',
        'promo_discount_percent',
        'unit_price',
        'taxable_amount',
        'gst_rate',
        'cgst_amount',
        'sgst_amount',
        'igst_amount',
        'total_amount',
    ];

    protected $casts = [
        'ordered_qty' => 'decimal:4',
        'reserved_qty' => 'decimal:4',
        'shipped_qty' => 'decimal:4',
        'backordered_qty' => 'decimal:4',
        'is_free_item' => 'boolean',
        'base_price' => 'decimal:4',
        'slab_discount_percent' => 'decimal:2',
        'promo_discount_percent' => 'decimal:2',
        'unit_price' => 'decimal:4',
        'taxable_amount' => 'decimal:2',
        'gst_rate' => 'decimal:2',
        'cgst_amount' => 'decimal:2',
        'sgst_amount' => 'decimal:2',
        'igst_amount' => 'decimal:2',
        'total_amount' => 'decimal:2',
    ];

    public function salesOrder(): BelongsTo
    {
        return $this->belongsTo(SalesOrder::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function reservations(): HasMany
    {
        return $this->hasMany(OrderStockReservation::class);
    }
}
