<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Promotion extends Model
{
    protected $fillable = [
        'code',
        'type',
        'product_id',
        'discount_percentage',
        'buy_qty',
        'get_free_qty',
        'valid_from',
        'valid_to',
        'is_active',
    ];

    protected $casts = [
        'discount_percentage' => 'decimal:2',
        'buy_qty' => 'integer',
        'get_free_qty' => 'integer',
        'valid_from' => 'date',
        'valid_to' => 'date',
        'is_active' => 'boolean',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function isValidOn(string|\DateTimeInterface $date): bool
    {
        $d = is_string($date) ? $date : $date->format('Y-m-d');
        $from = $this->valid_from->format('Y-m-d');
        $to = $this->valid_to->format('Y-m-d');

        return $this->is_active && $d >= $from && $d <= $to;
    }
}
