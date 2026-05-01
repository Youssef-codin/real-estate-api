<?php
namespace App\Http\Requests\Property;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StorePropertyWithImagesRequest extends FormRequest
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
        return [

            'title'             => 'required|string|max:255',
            'description'       => 'required|string',
            'price'             => 'required|numeric|min:0',
            'type'              => 'required|in:rent,sale',
            'property_type'     => 'required|in:apartment,villa,office,shop,land',
            'bedrooms_count'    => 'nullable|integer|min:0',
            'bathrooms_count'   => 'nullable|integer|min:0',
            'area_size'         => 'nullable|numeric|min:0',
            'floor_number'      => 'nullable|integer',
            'payment_type'      => 'required|in:cash,installments',
            'installment_years' => 'nullable|integer|min:0',
            'down_payment'      => 'nullable|numeric|min:0',
            'owner_type'        => 'required|in:owner,agent,developer',
            'furnishing_status' => 'nullable|in:furnished,semi_furnished,unfurnished',
            'address'           => 'required|string|max:255',
            'city'              => 'required|string|max:100',
            'country'           => 'required|string|max:100',
            'features'          => 'nullable|array',
            'status'            => 'required|in:available,sold,rented',
            'agent_id'          => 'required|exists:users,id',
            'images'            => 'required|array|min:1',
            'images.*'          => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ];
    }
}
