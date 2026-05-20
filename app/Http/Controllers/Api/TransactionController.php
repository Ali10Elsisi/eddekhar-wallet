<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Wallet;
use App\Services\TransferService;
use App\Services\TransactionService;
use App\Http\Resources\TransactionResource;
use App\Http\Requests\TransferRequest;
use App\Http\Requests\CreditWalletRequest;
use App\Http\Requests\DebitWalletRequest;

class TransactionController extends Controller
{
    //
    public function __construct(
    protected TransactionService $transactionService,
    protected TransferService $transferService
    ) {}

    public function credit(
        CreditWalletRequest $request,
        Wallet $wallet
    ) {

        $transaction =
            $this->transactionService->credit(
                $wallet,
                $request->amount,
                $request->description
            );

        return new TransactionResource(
            $transaction
        );
    }

    public function debit(
        DebitWalletRequest $request,
        Wallet $wallet
    ) {

        $transaction =
            $this->transactionService->debit(
                $wallet,
                $request->amount,
                $request->description
            );

        return new TransactionResource(
            $transaction
        );
    }

    public function transfer(
        TransferRequest $request
    ) {

        $source = Wallet::findOrFail(
            $request->source_wallet_id
        );
        // return $source;

        $destination = Wallet::findOrFail(
            $request->destination_wallet_id
        );

        // return $destination;

        $this->transferService->transfer(
            $source,
            $destination,
            $request->amount
        );

        return response()->json([

            'message' =>
                'Transfer completed successfully'
        ]);
    }

    public function history(
        Request $request,
        Wallet $wallet
    ) {

        $transactions =
            $wallet->transactions()

            ->when(
                $request->type,
                fn ($query) =>
                    $query->where(
                        'type',
                        $request->type
                    )
            )

            ->latest()

            ->paginate(
                $request->per_page ?? 10
            );

        return TransactionResource::collection(
            $transactions
        );
    }

}
