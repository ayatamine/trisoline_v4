<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ComplaintRequest extends FormRequest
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
            'order_id' => 'sometimes|required|exists:orders,id',
            'payment_id' => 'sometimes|required|exists:payments,id',
            'reason' => 'required|string|max:255',
            'content' => 'required|string',
            'documents' => 'nullable|array',
            'documents.*' => 'file|mimes:pdf,doc,docx,jpg,jpeg,png|max:10240', // 10MB max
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
            'reason.required' => 'Reason is required',
            'content.required' => 'Content is required',
            'documents.*.mimes' => 'Documents must be a file of type: pdf, doc, docx, jpg, jpeg, png',
            'documents.*.max' => 'Documents may not be greater than 10MB',
        ];
    }
}
