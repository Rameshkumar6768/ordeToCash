<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $fillable = [
        'sku',
        'name',
        'hsn_code',
        'gst_rate',
        'base_price',
        'has_gold_price',
        'gold_price',
        'unit',
        'is_active',
    ];

    protected $casts = [
        'gst_rate'       => 'decimal:2',
        'base_price'     => 'decimal:2',
        'has_gold_price' => 'boolean',
        'gold_price'     => 'decimal:2',
        'is_active'      => 'boolean',
    ];

    public function priceListItems(): HasMany
    {
        return $this->hasMany(PriceListItem::class);
    }

    public function quantitySlabs(): HasMany
    {
        return $this->hasMany(QuantitySlab::class);
    }

    public function promotions(): HasMany
    {
        return $this->hasMany(Promotion::class);
    }

    public function stockSummaries(): HasMany
    {
        return $this->hasMany(StockSummary::class);
    }

    public function fifoCostLayers(): HasMany
    {
        return $this->hasMany(FifoCostLayer::class);
    }
}
