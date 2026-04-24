<?php

namespace App\Http\Requests\PropertyImage;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StorePropertyImageRequest extends FormRequest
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
            'property_id' => 'required|exists:properties,id',
            'images' => 'required|array',
            'images.*' => 'image|mimes:jpg,jpeg,png',
        ];

    }
}
