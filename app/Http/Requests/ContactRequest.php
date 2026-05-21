<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * ContactRequest — Unit V Form Validation
 */
class ContactRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'name'       => 'required|string|min:2|max:100',
            'email'      => 'required|email|max:255',
            'subject'    => 'required|string',
            'message'    => 'required|string|min:10|max:2000',
            'attachment' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120', // 5MB max
        ];
    }

    public function messages(): array
    {
        return [
            'message.min'        => 'Please write a more detailed message (at least 10 characters).',
            'attachment.mimes'   => 'Only JPG, PNG and PDF files are accepted.',
            'attachment.max'     => 'Attachment must be smaller than 5MB.',
        ];
    }
}
