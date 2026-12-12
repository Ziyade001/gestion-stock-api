<?php

namespace App\Http\Requests;

use App\Models\Store;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreSaleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $store = $this->route('store');

        $storeId = $store instanceof Store
            ? $store->id
            : $store;

        return [
            'article_id' => [
                'required',
                'integer',
                'exists:articles,id',
            ],

            'seller_id' => $this->user()->isSeller()
                ? ['prohibited']
                : [
                    'required',
                    'integer',
                    Rule::exists('sellers', 'id')
                        ->where('store_id', $storeId)
                        ->where('is_active', true),
                ],

            'quantity' => [
                'required',
                'integer',
                'min:1',
            ],

            'reason' => [
                'nullable',
                'string',
            ],
        ];
    }
}
