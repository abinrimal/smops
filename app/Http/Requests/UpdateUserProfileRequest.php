<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateUserProfileRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'company_name' => 'nullable|string|max:255',
            'abn' => 'nullable|string|max:15',
            'phone' => ['nullable','string','regex:/^(0[23478])[\s-]?\d{4}[\s-]?\d{4}$/'],
            'email' => 'nullable|email|max:255',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'website' => 'nullable|url|max:255',
            'account_name' => 'nullable|string|max:255',
            'bsb' => 'nullable|regex:/^\d{6}$/',
            'account_number' => 'nullable|string|max:20',
            'pay_id' => 'nullable|string|max:50',
            'address' => 'nullable|string|max:50',
        ];
    }

    public function messages()
{
    return [
        'company_name.max' => 'Company name cannot be longer than 255 characters.',
    ];
}
}
