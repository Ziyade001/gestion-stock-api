<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTransferRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'source_store_id' => [
                'required',
                'integer',
                'exists:stores,id',
                'different:destination_store_id',
            ],

            'destination_store_id' => [
                'required',
                'integer',
                'exists:stores,id',
                'different:source_store_id',
            ],

            'article_id' => [
                'required',
                'integer',
                'exists:articles,id',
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
