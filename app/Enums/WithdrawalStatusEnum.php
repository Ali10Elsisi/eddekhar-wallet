<?php

namespace App\Enums;

enum WithdrawalStatusEnum: string
{
    case PENDING = 'pending';

    case SUCCESS = 'success';

    case FAILED = 'failed';
}