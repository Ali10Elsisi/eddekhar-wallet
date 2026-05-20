<?php

namespace App\Services;

use Exception;
use App\Models\Wallet;
use App\Models\Withdrawal;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use App\Jobs\ProcessWithdrawalJob;
use App\Exceptions\InsufficientBalanceException;
use App\Enums\WithdrawalStatusEnum;

class WithdrawalService
{
    public function create(array $data): Withdrawal
    {
        return DB::transaction(function () use ($data) {

            $wallet = Wallet::query()
                ->lockForUpdate()
                ->find($data['wallet_id']);

            $availableBalance =
                $wallet->balance -
                $wallet->held_balance;

            if (
                $availableBalance <
                $data['amount']
            ) {
                throw new InsufficientBalanceException();
            }

            if (
                !empty($data['idempotency_key'])
            ) {

                $existing =
                    Withdrawal::query()
                    ->where(
                        'idempotency_key',
                        $data['idempotency_key']
                    )
                    ->first();

                if ($existing) {
                    return $existing;
                }
            }

            $wallet->increment(
                'held_balance',
                $data['amount']
            );

            $withdrawal = Withdrawal::create([

                'uuid' => Str::uuid(),

                'wallet_id' => $wallet->id,

                'amount' => $data['amount'],

                'currency' => $wallet->currency,

                'status' =>
                    WithdrawalStatusEnum::PENDING,

                'idempotency_key' =>
                    $data['idempotency_key']
                    ?? null,
            ]);

            ProcessWithdrawalJob::dispatch(
                $withdrawal
            );

            return $withdrawal;
        });
    }
}