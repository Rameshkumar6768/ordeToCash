<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockSummary extends Model
{
    protected $fillable = [
        'warehouse_id',
        'product_id',
        'on_hand_qty',
        'reserved_qty',
    ];

    protected $casts = [
        'on_hand_qty' => 'decimal:4',
        'reserved_qty' => 'decimal:4',
    ];

    public function warehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function getAvailableQtyAttribute(): float
    {
        return max(0.0, (float)$this->on_hand_qty - (float)$this->reserved_qty);
    }
}
