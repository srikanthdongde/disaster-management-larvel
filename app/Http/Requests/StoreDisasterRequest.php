<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * StoreDisasterRequest — Form Validation (Unit V)
 *
 * Demonstrates:
 * - Validation Rules
 * - Error Messages
 * - Custom Validation Rules
 */
class StoreDisasterRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     * Unit III — Controller Middleware / Authorization
     */
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->is_admin;
    }

    /**
     * Unit V — Validation Rules
     */
    public function rules(): array
    {
        return [
            'name'          => 'required|string|min:3|max:100|unique:disasters,name,' . ($this->disaster?->id ?? 'NULL'),
            'icon'          => 'required|string|max:10',
            'category'      => 'required|in:Natural,Man-Made,Biological,Technological',
            'severity'      => 'required|in:Low,Medium,High,Extreme',
            'description'   => 'required|string|min:50|max:2000',
            'regions'       => 'nullable|string|max:255',
            'season'        => 'nullable|string|max:100',
            'warning_signs' => 'nullable|string',
            'before_tips'   => 'nullable|string',
            'during_tips'   => 'nullable|string',
            'after_tips'    => 'nullable|string',
        ];
    }

    /**
     * Unit V — Custom Error Messages
     */
    public function messages(): array
    {
        return [
            'name.required'       => 'The disaster name is required.',
            'name.min'            => 'Disaster name must be at least 3 characters.',
            'name.unique'         => 'This disaster type already exists.',
            'category.in'         => 'Category must be one of: Natural, Man-Made, Biological, Technological.',
            'severity.in'         => 'Severity must be Low, Medium, High, or Extreme.',
            'description.min'     => 'Please provide a detailed description (at least 50 characters).',
            'icon.required'       => 'Please add an emoji icon for this disaster type.',
        ];
    }

    /**
     * Unit V — Custom Attribute Names (used in default error messages)
     */
    public function attributes(): array
    {
        return [
            'name'        => 'Disaster Name',
            'icon'        => 'Emoji Icon',
            'category'    => 'Category',
            'severity'    => 'Severity Level',
            'description' => 'Description',
        ];
    }
}
