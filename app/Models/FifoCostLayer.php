<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FifoCostLayer extends Model
{
    protected $fillable = [
        'warehouse_id',
        'product_id',
        'inward_date',
        'initial_qty',
        'remaining_qty',
        'unit_cost',
        'reference_type',
        'reference_id',
    ];

    protected $casts = [
        'inward_date' => 'date',
        'initial_qty' => 'decimal:4',
        'remaining_qty' => 'decimal:4',
        'unit_cost' => 'decimal:4',
    ];

    public function warehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
