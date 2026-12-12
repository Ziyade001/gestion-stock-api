<?php

namespace App\Http\Requests;

use App\Models\Seller;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateSellerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $seller = $this->route('seller');

        if (!$seller instanceof Seller) {
            $seller = Seller::find($seller);
        }

        $rules = [
            'store_id' => [
                'sometimes',
                'required',
                'integer',
                'exists:stores,id',
            ],

            'first_name' => [
                'sometimes',
                'required',
                'string',
                'max:255',
            ],

            'last_name' => [
                'sometimes',
                'required',
                'string',
                'max:255',
            ],

            'email' => [
                'sometimes',
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('sellers', 'email')->ignore($seller?->id),
                Rule::unique('users', 'email')->ignore($seller?->user_id),
            ],

            'is_active' => [
                'sometimes',
                'boolean',
            ],
        ];

        return $rules;
    }
}
