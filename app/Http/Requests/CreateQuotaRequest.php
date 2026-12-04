<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use App\Models\Currency;
use Illuminate\Foundation\Http\FormRequest;

class CreateQuotaRequest extends FormRequest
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
            'business_name' => 'required|string|max:255',
            'country' => 'required|string|max:255',
            'full_address' => 'required|string|max:255',
            'phone_number' => 'required|string|regex:/^\+\d{1,3}\d{9}$/|max:15',
            'commercial_register_number' => 'required|string|max:255',
            'tax_number' => 'required|string|max:255',
            'available_budget' => 'required|numeric',
            'currency' => 'required|string|max:255',
            'service_type' => 'required|string|max:255|in:trade,real_estate',
            'type' => 'required|in:client_products,new',
            'products' => 'required|array',
            'products.*.id' => 'required_if:type,client_products|exists:products,id',
            'products.*.name' => 'required_if:type,new|string|max:255',
            'products.*.quantity' => 'required_if:type,client_products|integer|min:1',
            'products.*.expected_price' => 'required_if:type,client_products|numeric|min:0',
            // Additional fields for new products
            'products.*.description' => 'nullable|string',  
            'products.*.images' => 'nullable|array',
            'products.*.images.*' => 'nullable|file|mimes:jpeg,png,jpg|max:2048',
            'containers' => 'nullable|array',
            'containers.*.type' => 'nullable|in:small_container,big_container,medium_container',
            'containers.*.count' => 'nullable|integer|min:1',
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array
     */
    public function messages(): array
    {
        return [
            'products.*.required_if' => trans('validation.required_if', ['attribute' => trans_choice('dash.product',2), 'other' => trans('dash.currency'), 'value' => 'USD']),
            'products.*.id.exists' => trans('validation.exists', ['attribute' => trans('dash.product')]),
            'products.*.expected_price.min' => trans('validation.min.numeric', ['attribute' => trans('dash.price'), 'min' => 0]),
            'products.*.quantity.min' => trans('validation.min.numeric', ['attribute' => trans('dash.quantity'), 'min' => 1]),
        ];
    
    }
}
