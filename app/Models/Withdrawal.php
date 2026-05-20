<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Withdrawal extends Model
{
    //
    use HasFactory;

    protected $fillable = [

        'uuid',

        'wallet_id',

        'amount',

        'currency',

        'bank_reference',

        'status',

        'idempotency_key',

        'processed_at',
    ];

    protected $casts = [

        'amount' => 'decimal:2',

        'processed_at' => 'datetime',
    ];

    public function wallet()
    {
        return $this->belongsTo(Wallet::class);
    }
}
