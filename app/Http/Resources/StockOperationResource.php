<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StockOperationResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'type' => $this->type?->value ?? $this->type,

            'seller' => $this->whenLoaded('seller', function () {
                return $this->seller ? [
                    'id' => $this->seller->id,
                    'first_name' => $this->seller->first_name,
                    'last_name' => $this->seller->last_name,
                    'email' => $this->seller->email,
                ] : null;
            }),

            'reason' => $this->reason,

            'movements' => StockMovementResource::collection(
                $this->whenLoaded('movements')
            ),

            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}