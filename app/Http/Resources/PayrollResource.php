<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PayrollResource extends JsonResource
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

            'external_event_id' =>
                $this->external_event_id,

            'type' => $this->type,

            'status' => $this->status,

            'payload' => $this->payload,

            'processed_at' =>
                $this->processed_at,

            'created_at' =>
                $this->created_at,
        ];

    }
}
