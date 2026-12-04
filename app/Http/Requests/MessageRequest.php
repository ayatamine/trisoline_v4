<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class MessageRequest extends FormRequest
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
            'content' => 'sometimes|nullable|min:1|string',
            'attachments' => 'sometimes|nullable|array',
            'attachments.*' => 'file|mimes:pdf,doc,docx,jpg,jpeg,png|max:4096',
        ];
    }
    public function messages(): array
    {
        return [
            
            'content.required' => 'The content is required',
            'content.min' => 'The content must be at least 3 characters',
            'attachments.*.mimes' => 'attachments must be a file of type: pdf, doc, docx, jpg, jpeg, png',
            'attachments.*.max' => 'attachments may not be greater than 4MB',
        ];
    }
}
