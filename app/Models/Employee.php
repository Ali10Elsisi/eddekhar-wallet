<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Enums\EmployeeStatusEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;



class Employee extends Model
{
    //
        use HasFactory;

    protected $fillable = [
        'uuid',
        'name',
        'email',
        'status',
    ];

    protected $casts = [
        'status' => EmployeeStatusEnum::class,
    ];

    public function wallets()
    {
        return $this->hasMany(Wallet::class);
    }
    
}
