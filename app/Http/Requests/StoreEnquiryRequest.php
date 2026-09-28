<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreEnquiryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:1000'],
            'industry' => ['required', Rule::in([
                'Electrical',
                'Plumbing',
                'Construction',
                'Carpentry',
                'Landscaping',
                'Cleaning',
                'Maintenance',
                'Logistics',
                'Handyman',
                'Other',
            ])],
            'requirements' => ['required', 'string', 'max:10000'],
            'telephone' => ['required', 'string', 'regex:/^\+?[0-9 ()-]{8,20}$/'],
            'email' => ['required', 'email', 'max:255'],
            'documents' => ['nullable', 'array', 'max:5'],
            'documents.*' => ['file', 'max:10240', 'mimes:pdf,doc,docx,xls,xlsx,jpg,jpeg,png'],
        ];
    }
}
