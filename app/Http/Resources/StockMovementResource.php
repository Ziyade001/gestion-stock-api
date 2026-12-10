<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StockMovementResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'operation_id' => $this->operation_id,

            'store' => [
                'id' => $this->store_id,
                'name' => $this->store?->name,
                'code' => $this->store?->code,
            ],

            'article' => [
                'id' => $this->article_id,
                'sku' => $this->article?->sku,
                'name' => $this->article?->name,
            ],

            'type' => $this->type?->value ?? $this->type,
            'quantity' => $this->quantity,
            'stock_after' => $this->stock_after,

            'created_at' => $this->created_at?->toISOString(),
        ];
    }
}