<?php

namespace App\Jobs;

use Throwable;
use App\Models\Wallet;
use App\Models\Withdrawal;
use Illuminate\Bus\Queueable;
use Illuminate\Support\Facades\DB;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use App\Enums\WithdrawalStatusEnum;



class ProcessWithdrawalJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    /**
     * Create a new job instance.
     */
    public function __construct(protected Withdrawal $withdrawal)
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        //
        sleep(5);

        DB::transaction(function () {

            $withdrawal =
                Withdrawal::query()
                ->lockForUpdate()
                ->find($this->withdrawal->id);

            if (
                $withdrawal->status !==
                WithdrawalStatusEnum::PENDING
            ) {
                return;
            }

            $wallet = Wallet::query()
                ->lockForUpdate()
                ->find($withdrawal->wallet_id);

            $success = rand(0, 1);

            if ($success) {

                $wallet->decrement(
                    'balance',
                    $withdrawal->amount
                );

                $wallet->decrement(
                    'held_balance',
                    $withdrawal->amount
                );

                $withdrawal->update([

                    'status' =>
                        WithdrawalStatusEnum::SUCCESS,

                    'bank_reference' =>
                        'BANK-' . rand(1000, 9999),

                    'processed_at' => now(),
                ]);

            } else {

                $wallet->decrement(
                    'held_balance',
                    $withdrawal->amount
                );

                $withdrawal->update([

                    'status' =>
                        WithdrawalStatusEnum::FAILED,

                    'processed_at' => now(),
                ]);
            }
        });
    }

    public function failed(
    Throwable $exception
    ): void {

        //
    }
}
