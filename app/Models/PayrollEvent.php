<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PayrollEvent extends Model
{
    //
    use HasFactory;

    protected $fillable = [

        'external_event_id',

        'type',

        'payload',

        'status',

        'processed_at',
    ];

    protected $casts = [

        'payload' => 'array',

        'processed_at' => 'datetime',
    ];
}
