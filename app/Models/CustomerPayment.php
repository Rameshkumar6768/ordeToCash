<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CustomerPayment extends Model
{
    protected $fillable = [
        'company_id',
        'customer_id',
        'payment_number',
        'payment_date',
        'payment_mode',
        'reference_number',
        'total_amount',
        'allocated_amount',
        'unallocated_amount',
        'notes',
        'created_by',
    ];

    protected $casts = [
        'payment_date'       => 'date',
        'total_amount'       => 'decimal:2',
        'allocated_amount'   => 'decimal:2',
        'unallocated_amount' => 'decimal:2',
    ];

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function allocations(): HasMany
    {
        return $this->hasMany(PaymentAllocation::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
