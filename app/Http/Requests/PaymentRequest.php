<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class PaymentRequest extends FormRequest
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
            'type' => 'required|string|in:services,order',
            'order_id' => 'sometimes|required|exists:orders,id',
            'amount' => 'required|numeric|min:0',
            'payment_reason' => 'sometimes|required|string|max:500',
            'transfered_at' => 'nullable|date',
            'documents' => 'nullable|array',
            'documents.*' => 'file|mimes:pdf,doc,docx,jpg,jpeg,png|max:10240', 

            'bank_name' => 'sometimes|required|string|max:255',
            'account_number' => 'sometimes|required|string|max:50',
            'swift_code' => 'sometimes|required|string|max:50',
            'beneficiary_name' => 'sometimes|required|string|max:255',
            'beneficiary_address' => 'sometimes|required|string|max:500',
            'note' => 'nullable|string|max:1000',
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            
            'order_id.required' => 'Order is required',
            'order_id.exists' => 'Selected order is invalid',
            'amount.required' => 'Amount is required',
            'amount.numeric' => 'Amount must be a number',
            'amount.min' => 'Amount must be greater than 0',
            'bank_name.required' => 'Bank name is required',
            'account_number.required' => 'Account number is required',
            'swift_code.required' => 'SWIFT code is required',
            'beneficiary_name.required' => 'Beneficiary name is required',
            'beneficiary_address.required' => 'Beneficiary address is required',
            'type.required' => 'Payment type is required',
            'payment_reason.required' => 'Payment reason is required',
            'documents.*.mimes' => 'Documents must be a file of type: pdf, doc, docx, jpg, jpeg, png',
            'documents.*.max' => 'Documents may not be greater than 10MB',
        ];
    }
}
