<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class QuantitySlab extends Model
{
    protected $fillable = [
        'product_id',
        'min_qty',
        'discount_percentage',
        'is_active',
    ];

    protected $casts = [
        'min_qty' => 'integer',
        'discount_percentage' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
