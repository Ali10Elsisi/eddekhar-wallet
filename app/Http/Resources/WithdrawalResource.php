<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class WithdrawalResource extends JsonResource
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

            'wallet_id' => $this->wallet_id,

            'amount' => $this->amount,

            'currency' => $this->currency,

            'status' => $this->status,

            'bank_reference' =>
                $this->bank_reference,

            'processed_at' =>
                $this->processed_at,

            'created_at' =>
                $this->created_at,
        ];

    }
}
