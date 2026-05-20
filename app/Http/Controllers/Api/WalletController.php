<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Wallet;
use App\Services\WalletService;
use App\Http\Resources\WalletResource;
use App\Http\Requests\StoreWalletRequest;


class WalletController extends Controller
{
    public function __construct(
        protected WalletService $walletService
    ) {}

    public function index(Request $request)
    {
        $wallets = $this->walletService->getAll(
            $request->all()
        );

        return WalletResource::collection(
            $wallets
        );
    }

    public function store(
        StoreWalletRequest $request
    ) {

        $wallet = $this->walletService->store(
            $request->validated()
        );

        return new WalletResource(
            $wallet
        );
    }

    public function show(Wallet $wallet)
    {
        return new WalletResource(
            $wallet
        );
    }
}
