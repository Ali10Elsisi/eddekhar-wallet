<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EmployeeResource extends JsonResource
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

            'name' => $this->name,

            'email' => $this->email,

            'status' => $this->status->value,

            'wallets_count' => $this->wallets_count,

            'created_at' => $this->created_at,
        ];

    }
}
