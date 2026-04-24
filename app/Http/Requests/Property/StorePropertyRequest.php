<?php
namespace App\Http\Requests\Property;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StorePropertyRequest extends FormRequest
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
            // Basic info
            'title'             => 'required|string|max:255',
            'description'       => 'nullable|string',
            'price'             => 'required|numeric|min:0',

            // classification
            'type'              => 'required|in:rent,sale',
            'property_type'     => 'required|in:apartment,villa,office,shop,land',

            // details
            'bedrooms_count'    => 'nullable|integer|min:0',
            'bathrooms_count'   => 'nullable|integer|min:0',
            'area_size'         => 'nullable|numeric|min:0',
            'floor_number'      => 'nullable|integer',

            // payment
            'payment_type'      => 'nullable|in:cash,installments',
            'installment_years' => 'nullable|integer|min:0',
            'down_payment'      => 'nullable|numeric|min:0',

            // ownership
            'owner_type'        => 'nullable|in:owner,agent,developer',

            // condition
            'furnishing_status' => 'nullable|in:furnished,semi_furnished,unfurnished',

            // location
            'address'           => 'nullable|string|max:255',
            'city'              => 'nullable|string|max:100',
            'country'           => 'nullable|string|max:100',

            // extras
            'features'          => 'nullable|array',

            // status
            'status'            => 'nullable|in:available,sold,rented',

            // relation
            'agent_id'          => 'nullable|exists:users,id',
        ];
    }
}
