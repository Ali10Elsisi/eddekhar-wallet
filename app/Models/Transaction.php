<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Transaction extends Model
{
    //

    use HasFactory;

    protected $fillable = [

        'uuid',

        'wallet_id',

        'type',

        'direction',

        'amount',

        'currency',

        'balance_before',

        'balance_after',

        'reference_type',

        'reference_id',

        'idempotency_key',

        'status',

        'description',
    ];

    protected $casts = [

        'amount' => 'decimal:2',

        'balance_before' => 'decimal:2',

        'balance_after' => 'decimal:2',
    ];

    public function wallet()
    {
        return $this->belongsTo(
            Wallet::class
        );
    }
}
