<?php

namespace App\Livewire\StandardInvoices;

use App\Models\StandardInvoice;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Livewire\Component;

class Create extends Component
{
    public $invoice_date;
    public $due_date;
    public $client_id;
    public $tax_rate = 0;
    public $note;
    public $items = [];

    public function mount(): void
    {
        $this->invoice_date = now()->toDateString();
        $this->addItem();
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
        $validated = $this->validate($this->rules());
        $calculated = $this->calculateTotals($validated['items'], $validated['tax_rate'] ?? 0);

        $invoice = DB::transaction(function () use ($validated, $calculated) {
            $sequenceRow = DB::table('standard_invoice_sequences')
                ->where('id', 1)
                ->lockForUpdate()
                ->first();

            $sequence = $sequenceRow->next_sequence;
            DB::table('standard_invoice_sequences')
                ->where('id', 1)
                ->update([
                    'next_sequence' => $sequence + 1,
                    'updated_at' => now(),
                ]);

            $invoice = StandardInvoice::create([
                'invoice_sequence' => $sequence,
                'invoice_no' => 'INV-' . $sequence,
                'invoice_date' => $validated['invoice_date'],
                'due_date' => $validated['due_date'] ?? null,
                'client_id' => $validated['client_id'],
                'user_id' => Auth::id(),
                'sub_total' => $calculated['sub_total'],
                'tax_rate' => $calculated['tax_rate'],
                'tax_amount' => $calculated['tax_amount'],
                'total' => $calculated['total'],
                'status' => 'due',
                'note' => $validated['note'] ?? null,
            ]);

            foreach ($calculated['items'] as $item) {
                $invoice->items()->create($item);
            }

            return $invoice;
        });

        session()->flash('success', 'Standard invoice created successfully.');

        return $this->redirectRoute('standard-invoices.show', $invoice);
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
            $amount = round($quantity * $rate, 2);

            return [
                'description' => $item['description'],
                'quantity' => $quantity,
                'rate' => $rate,
                'amount' => $amount,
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
        return view('livewire.standard-invoices.create', [
            'clients' => Auth::user()->clients()->orderBy('company')->get(),
        ])->layout('layouts.app');
    }
}
