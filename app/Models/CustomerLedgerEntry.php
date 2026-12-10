<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CustomerLedgerEntry extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'company_id',
        'customer_id',
        'entry_date',
        'transaction_type',
        'reference_id',
        'reference_number',
        'debit_amount',
        'credit_amount',
        'running_balance',
        'notes',
        'created_at',
    ];

    protected $casts = [
        'entry_date'      => 'date',
        'debit_amount'    => 'decimal:2',
        'credit_amount'   => 'decimal:2',
        'running_balance' => 'decimal:2',
        'created_at'      => 'datetime',
    ];

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }
}
