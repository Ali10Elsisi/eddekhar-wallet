<?php

namespace App\Services;

use Exception;
use App\Models\Wallet;
use App\Models\Transfer;
use App\Models\Transaction;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use App\Enums\TransactionTypeEnum;
use App\Exceptions\CurrencyMismatchException;
use App\Exceptions\InsufficientBalanceException;

class TransferService
{
    public function transfer(
        Wallet $source,
        Wallet $destination,
        float $amount
    ): void {

        DB::transaction(function () use (
            $source,
            $destination,
            $amount
        ) {

            $source = Wallet::query()

                ->lockForUpdate()

                ->find($source->id);

            $destination = Wallet::query()

                ->lockForUpdate()

                ->find($destination->id);

            if (
                $source->currency !==
                $destination->currency
            ) {

                throw new CurrencyMismatchException();
            }

            $availableBalance =

                $source->balance -
                $source->held_balance;

            if (
                $availableBalance < $amount
            ) {

                throw new InsufficientBalanceException();
            }

            $transfer = Transfer::create([

                'uuid' => Str::uuid(),

                'source_wallet_id' =>
                    $source->id,

                'destination_wallet_id' =>
                    $destination->id,

                'amount' => $amount,

                'currency' =>
                    $source->currency,

                'status' =>
                    'completed',
            ]);

            $sourceBefore =
                $source->balance;

            $source->decrement(
                'balance',
                $amount
            );

            Transaction::create([

                'uuid' => Str::uuid(),

                'wallet_id' =>
                    $source->id,

                'type' =>
                    TransactionTypeEnum::TRANSFER,

                'direction' => 'out',

                'amount' => $amount,

                'currency' =>
                    $source->currency,

                'balance_before' =>
                    $sourceBefore,

                'balance_after' =>
                    $sourceBefore - $amount,

                'reference_type' =>
                    Transfer::class,

                'reference_id' =>
                    $transfer->id,

                'status' =>
                    'completed',

                'description' =>
                    'Transfer debit',
            ]);

            $destinationBefore =
                $destination->balance;

            $destination->increment(
                'balance',
                $amount
            );

            Transaction::create([

                'uuid' => Str::uuid(),

                'wallet_id' =>
                    $destination->id,

                'type' =>
                    TransactionTypeEnum::TRANSFER,

                'direction' => 'in',

                'amount' => $amount,

                'currency' =>
                    $destination->currency,

                'balance_before' =>
                    $destinationBefore,

                'balance_after' =>
                    $destinationBefore + $amount,

                'reference_type' =>
                    Transfer::class,

                'reference_id' =>
                    $transfer->id,

                'status' =>
                    'completed',

                'description' =>
                    'Transfer credit',
            ]);
        });
    }
}