<?php

namespace App\Livewire\StandardInvoices;

use App\Models\StandardInvoice;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Livewire\Component;

class Edit extends Component
{
    public StandardInvoice $standardInvoice;
    public $invoice_date;
    public $due_date;
    public $client_id;
    public $tax_rate;
    public $status;
    public $note;
    public $items = [];

    public function mount(StandardInvoice $standardInvoice): void
    {
        abort_unless($standardInvoice->user_id === Auth::id(), 404);

        $this->standardInvoice = $standardInvoice->load('items');
        $this->invoice_date = $standardInvoice->invoice_date?->format('Y-m-d');
        $this->due_date = $standardInvoice->due_date?->format('Y-m-d');
        $this->client_id = $standardInvoice->client_id;
        $this->tax_rate = (float) $standardInvoice->tax_rate;
        $this->status = $standardInvoice->status;
        $this->note = $standardInvoice->note;
        $this->items = $standardInvoice->items->map(fn ($item) => [
            'description' => $item->description,
            'quantity' => (float) $item->quantity,
            'rate' => (float) $item->rate,
            'amount' => (float) $item->amount,
        ])->all();
    }

    public function addItem(): void
    {
        $this->items[] = [
            'description' => '',
            'quantity' => 1,
            'rate' => 0,
            'amount' => 0,
        ];
    }

    public function removeItem(int $index): void
    {
        if (count($this->items) > 1) {
            unset($this->items[$index]);
            $this->items = array_values($this->items);
        }
    }

    public function updated($property): void
    {
        if (str_starts_with($property, 'items.') || $property === 'tax_rate') {
            $this->recalculateItems();
        }
    }

    public function save()
    {
        $this->ensureOwnership();
        $validated = $this->validate($this->rules());
        $calculated = $this->calculateTotals($validated['items'], $validated['tax_rate'] ?? 0);

        DB::transaction(function () use ($validated, $calculated) {
            $this->standardInvoice->update([
                'invoice_date' => $validated['invoice_date'],
                'due_date' => $validated['due_date'] ?? null,
                'client_id' => $validated['client_id'],
                'sub_total' => $calculated['sub_total'],
                'tax_rate' => $calculated['tax_rate'],
                'tax_amount' => $calculated['tax_amount'],
                'total' => $calculated['total'],
                'status' => $validated['status'],
                'note' => $validated['note'] ?? null,
            ]);

            $this->standardInvoice->items()->delete();
            foreach ($calculated['items'] as $item) {
                $this->standardInvoice->items()->create($item);
            }
        });

        session()->flash('success', 'Standard invoice updated successfully.');

        return $this->redirectRoute('standard-invoices.show', $this->standardInvoice);
    }

    protected function ensureOwnership(): void
    {
        abort_unless($this->standardInvoice->user_id === Auth::id(), 404);
    }

    protected function rules(): array
    {
        return [
            'invoice_date' => ['required', 'date'],
            'due_date' => ['nullable', 'date'],
            'client_id' => [
                'required',
                Rule::exists('clients', 'id')->where(fn ($query) => $query->where('user_id', Auth::id())),
            ],
            'tax_rate' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'status' => ['required', Rule::in(['due', 'paid', 'partial'])],
            'note' => ['nullable', 'string'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.description' => ['required', 'string', 'max:1000'],
            'items.*.quantity' => ['required', 'numeric', 'gt:0'],
            'items.*.rate' => ['required', 'numeric', 'min:0'],
        ];
    }

    protected function calculateTotals(array $items, $taxRate): array
    {
        $normalizedItems = collect($items)->map(function ($item) {
            $quantity = round((float) $item['quantity'], 2);
            $rate = round((float) $item['rate'], 2);

            return [
                'description' => $item['description'],
                'quantity' => $quantity,
                'rate' => $rate,
                'amount' => round($quantity * $rate, 2),
            ];
        })->values();

        $subTotal = round($normalizedItems->sum('amount'), 2);
        $taxRate = round((float) ($taxRate ?: 0), 2);
        $taxAmount = round($subTotal * $taxRate / 100, 2);

        return [
            'items' => $normalizedItems->all(),
            'sub_total' => $subTotal,
            'tax_rate' => $taxRate,
            'tax_amount' => $taxAmount,
            'total' => round($subTotal + $taxAmount, 2),
        ];
    }

    protected function recalculateItems(): void
    {
        foreach ($this->items as $index => $item) {
            $quantity = is_numeric($item['quantity'] ?? null) ? (float) $item['quantity'] : 0;
            $rate = is_numeric($item['rate'] ?? null) ? (float) $item['rate'] : 0;
            $this->items[$index]['amount'] = round($quantity * $rate, 2);
        }
    }

    public function getSubtotalProperty(): float
    {
        return round(collect($this->items)->sum('amount'), 2);
    }

    public function getTaxAmountProperty(): float
    {
        return round($this->subtotal * ((float) ($this->tax_rate ?: 0)) / 100, 2);
    }

    public function getTotalProperty(): float
    {
        return round($this->subtotal + $this->taxAmount, 2);
    }

    public function render()
    {
        return view('livewire.standard-invoices.edit', [
            'clients' => Auth::user()->clients()->orderBy('company')->get(),
        ])->layout('layouts.app');
    }
}
