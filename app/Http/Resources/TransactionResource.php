<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TransactionResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        // return parent::toArray($request);
                return [

            'id' => $this->id,

            'uuid' => $this->uuid,

            'wallet_id' =>
                $this->wallet_id,

            'type' => $this->type,

            'direction' =>
                $this->direction,

            'amount' =>
                $this->amount,

            'currency' =>
                $this->currency,

            'balance_before' =>
                $this->balance_before,

            'balance_after' =>
                $this->balance_after,

            'status' =>
                $this->status,

            'description' =>
                $this->description,

            'created_at' =>
                $this->created_at,
        ];

    }
}
