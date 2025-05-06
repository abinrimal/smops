@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto">
    <h2 class="text-xl font-bold mb-4">Create Invoice</h2>

    <form action="{{ route('invoices.store') }}" method="POST">
        @csrf

        <div class="mb-4">
            <label>Invoice No.</label>
            <input type="text" name="invoice_no" required class="form-input w-full">
        </div>

        <div class="mb-4">
            <label>Client</label>
            <select name="client_id" required class="form-select w-full">
                @foreach ($clients as $client)
                    <option value="{{ $client->id }}">{{ $client->company }}</option>
                @endforeach
            </select>
        </div>

        <div class="flex gap-4 mb-4">
            <div class="w-1/2">
                <label>Invoice Date</label>
                <input type="date" name="invoice_date" required class="form-input w-full">
            </div>
            <div class="w-1/2">
                <label>Due Date</label>
                <input type="date" name="due_date" required class="form-input w-full">
            </div>
            <div class="w-1/2">
                <label>Period: </label>
                <input type="date" name="period_from" required class="form-input w-full"> to 
                <input type="date" name="period_to" required class="form-input w-full">
            </div>
        </div>

        <hr class="my-6">

        <h3 class="font-bold mb-2">Invoice Items</h3>

        <div id="items-wrapper">
            <div class="flex gap-4 item-row mb-2">
                <input type="text" name="items[0][description]" placeholder="Description" required class="form-input w-full">
                <input type="number" name="items[0][quantity]" step="0.01" placeholder="Qty" required class="form-input w-32">
                <input type="number" name="items[0][rate]" step="0.01" placeholder="Rate" class="form-input w-32">
            </div>
        </div>

        <button type="button" id="add-item" class="btn btn-sm btn-outline">+ Add Item</button>

        <div class="mb-4">
            <label>Tax Rate (%)</label>
            <input type="number" name="tax_rate" step="0.01" class="form-input w-full">
        </div>

        <div class="mb-4">
            <label>Invoice Note</label>
            <textarea name="note" class="form-textarea w-full"></textarea>
        </div>

        <div class="mt-6">
            <button type="submit" class="btn btn-primary">Save Invoice</button>
        </div>
    </form>
</div>

<script>
    let itemIndex = 1;

    document.getElementById('add-item').addEventListener('click', () => {
        const wrapper = document.getElementById('items-wrapper');
        const div = document.createElement('div');
        div.classList = 'flex gap-4 item-row mb-2';
        div.innerHTML = `
            <input type="text" name="items[${itemIndex}][description]" placeholder="Description" required class="form-input w-full">
            <input type="number" name="items[${itemIndex}][quantity]" step="0.01" placeholder="Qty" required class="form-input w-32">
            <input type="number" name="items[${itemIndex}][rate]" step="0.01" placeholder="Rate" class="form-input w-32">
        `;
        wrapper.appendChild(div);
        itemIndex++;
    });
</script>
@endsection
