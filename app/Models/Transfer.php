<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Transfer extends Model
{
    //
    use HasFactory;
    protected $fillable = [
        'uuid',
        'source_wallet_id',
        'destination_wallet_id',
        'amount',
        'currency',
        'status',
    ];
    protected $casts = [
        'amount' => 'decimal:2',
    ];
    public function sourceWallet()
    {
        return $this->belongsTo(
            Wallet::class,
            'source_wallet_id'
        );
    }
    public function destinationWallet()
    {
        return $this->belongsTo(
            Wallet::class,
            'destination_wallet_id'
        );
    }

}
