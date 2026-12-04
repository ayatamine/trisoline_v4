<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use App\Models\Currency;
use Illuminate\Foundation\Http\FormRequest;

class CreateOrderRequest extends FormRequest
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
            'name' => 'required|string|max:255',
            'shipping_address_id' => 'required|exists:shipping_addresses,id',
            'currency_id' => 'required|exists:currencies,id',
            'exchange_rate' => 'required_if:currency_id,!='.Currency::whereSymbol('USD')->first()->id.'|numeric|min:0',
            'type' => 'required|in:client_products,new',
            'containers' => 'required|array',
            'containers.*.type' => 'required|in:big_container,medium_container,small_container',
            'containers.*.count' => 'required|integer|min:1',
            'products' => 'required|array',
            'products.*.id' => 'required_if:type,client_products|exists:products,id',
            'products.*.quantity' => 'required|integer|min:1',
            'products.*.price' => 'required|numeric|min:0',
            // Additional fields for new products
            'products.*.name' => 'required_if:type,new_products|string|max:255',
            'products.*.description' => 'nullable|string',
            'products.*.images' => 'nullable|array',
            'products.*.images.*' => 'nullable|file|mimes:jpeg,png,jpg|max:2048'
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
            'shipping_address_id.exists' => trans('validation.exists', ['attribute' => trans('dash.shipping_address')]),
            'currency_id.exists' => trans('validation.exists', ['attribute' => trans('dash.currency')]),
            'exchange_rate.required_if' => trans('validation.required_if', ['attribute' => trans('dash.exchange_rate'), 'other' => trans('dash.currency'), 'value' => 'USD']),
            'products.*.id.exists' => trans('validation.exists', ['attribute' => trans('dash.product')]),
            'products.*.price.min' => trans('validation.min.numeric', ['attribute' => trans('dash.price'), 'min' => 0]),
            'products.*.quantity.min' => trans('validation.min.numeric', ['attribute' => trans('dash.quantity'), 'min' => 1]),
        ];
    
    }
}
