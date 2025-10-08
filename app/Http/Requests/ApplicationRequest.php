<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ApplicationRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
  public function rules(): array
    {
        return [
            'contact_email' => 'required|email',
            'contact_phone' => 'required|string|max:20|regex:/^\+\d{7,15}$/',
            'date_of_birth' => 'required|date',
            'gender' => 'required|in:male,female',
            'country' => 'required|string',
            'comments' => 'nullable|string',
            'files' => 'required|array',
            'files.*' => 'mimes:jpg,jpeg,png,pdf|max:2048',
        ];
    }

    public function messages(): array
    {
        return [
            'contact_email.required' => 'Email is required.',
            'contact_email.email' => 'Please enter a valid email address.',
            'contact_phone.required' => 'Phone number is required.',
            'date_of_birth.required' => 'Date of birth is required.',
            'gender.in' => 'Gender must be either male or female.',
            'files.required' => 'At least one file must be uploaded.',
            'files.*.mimes' => 'Files must be JPG, PNG, or PDF only.',
            'files.*.max' => 'Each file must not exceed 2MB.',
        ];
    }
}
