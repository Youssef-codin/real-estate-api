<?php

namespace App\Http\Requests\Property;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdatePropertyRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return[
            'title' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'price' => 'sometimes|numeric',

            'type' => 'sometimes|in:rent,sale',
            'property_type' => 'sometimes|in:apartment,villa,office,shop,land',

            'bedrooms_count' => 'nullable|integer',
            'bathrooms_count' => 'nullable|integer',
            'area_size' => 'nullable|numeric',
            'floor_number' => 'nullable|integer',

            'payment_type' => 'nullable|in:cash,installments',
            'installment_years' => 'nullable|integer',
            'down_payment' => 'nullable|numeric',

            'owner_type' => 'nullable|in:owner,agent,developer',
            'furnishing_status' => 'nullable|in:furnished,semi_furnished,unfurnished',

            'address' => 'nullable|string',
            'city' => 'nullable|string',
            'country' => 'nullable|string',

            'features' => 'nullable|array',

            'status' => 'sometimes|in:available,sold,rented',
        ];

    }
}
