<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreInvoiceRequest extends FormRequest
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
        $invoiceId = $this->route('invoice');
        
        return [
            'invoice_no'    => 'unique:invoices,invoice_no,' . $invoiceId,
            'invoice_date'  => 'nullable|date',
            'due_date'      => 'nullable|date|after_or_equal:invoice_date',
            'client_id'     => 'required|exists:clients,id',
            'tax_rate'      => 'nullable|numeric|min:0',
            'note'          => 'nullable|string',

            'items'              => 'required|array|min:1',
            'items.*.description'=> 'nullable|string|max:255',
            'items.*.total_hours'   => 'nullable|numeric|min:0.01',
            'items.*.rate'       => 'nullable|numeric|min:0',
        ];
    }
}
