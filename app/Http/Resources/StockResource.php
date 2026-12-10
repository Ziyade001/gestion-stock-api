<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StockResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,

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

            'quantity' => $this->quantity,

            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}