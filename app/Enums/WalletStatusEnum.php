<?php

namespace App\Enums;

enum WalletStatusEnum: string
{
    case ACTIVE = 'active';

    case FROZEN = 'frozen';
}