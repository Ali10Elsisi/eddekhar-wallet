<?php

namespace App\Enums;

enum TransactionTypeEnum: string
{
    case CREDIT = 'credit';

    case DEBIT = 'debit';

    case TRANSFER = 'transfer';

    case WITHDRAWAL = 'withdrawal';

    case BONUS = 'bonus';

    case REFUND = 'refund';
}