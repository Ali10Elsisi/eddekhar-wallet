<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class WalletResource extends JsonResource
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

            'employee_id' => $this->employee_id,

            'type' => $this->type,

            'currency' => $this->currency,

            'balance' => $this->balance,

            'held_balance' => $this->held_balance,

            'available_balance' =>
                $this->available_balance,

            'status' => $this->status,

            'created_at' => $this->created_at,
        ];

    }
}
