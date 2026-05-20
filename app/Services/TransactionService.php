<?php

namespace App\Services;

use Exception;
use App\Models\Wallet;
use App\Models\Transaction;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use App\Enums\TransactionTypeEnum;
use App\Exceptions\InsufficientBalanceException;

class TransactionService
{
    public function credit(
        Wallet $wallet,
        float $amount,
        ?string $description = null
    ): Transaction {

        return DB::transaction(function () use (
            $wallet,
            $amount,
            $description
        ) {

            $wallet = Wallet::query()

                ->lockForUpdate()

                ->find($wallet->id);

            $before = $wallet->balance;

            $wallet->increment(
                'balance',
                $amount
            );

            return Transaction::create([

                'uuid' => Str::uuid(),

                'wallet_id' =>
                    $wallet->id,

                'type' =>
                    TransactionTypeEnum::CREDIT,

                'direction' => 'in',

                'amount' => $amount,

                'currency' =>
                    $wallet->currency,

                'balance_before' =>
                    $before,

                'balance_after' =>
                    $before + $amount,

                'status' =>
                    'completed',

                'description' =>
                    $description,
            ]);
        });
    }

    public function debit(
        Wallet $wallet,
        float $amount,
        ?string $description = null
    ): Transaction {

        return DB::transaction(function () use (
            $wallet,
            $amount,
            $description
        ) {

            $wallet = Wallet::query()

                ->lockForUpdate()

                ->find($wallet->id);

            $availableBalance =

                $wallet->balance -
                $wallet->held_balance;

            if (
                $availableBalance < $amount
            ) {

                throw new InsufficientBalanceException();
            }

            $before = $wallet->balance;

            $wallet->decrement(
                'balance',
                $amount
            );

            return Transaction::create([

                'uuid' => Str::uuid(),

                'wallet_id' =>
                    $wallet->id,

                'type' =>
                    TransactionTypeEnum::DEBIT,

                'direction' => 'out',

                'amount' => $amount,

                'currency' =>
                    $wallet->currency,

                'balance_before' =>
                    $before,

                'balance_after' =>
                    $before - $amount,

                'status' =>
                    'completed',

                'description' =>
                    $description,
            ]);
        });
    }
}