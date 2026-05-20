<?php

namespace App\Exceptions;

use Exception;

class CurrencyMismatchException extends Exception
{
    protected $message =
        'Wallet currencies do not match.';
}