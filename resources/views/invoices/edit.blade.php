@extends('layouts.app')

@section('content')
    <div class="max-w-4xl mx-auto">
        <h2 class="text-xl font-bold mb-4">Update Invoice</h2>
        
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('invoices.update', $invoice->id) }}" method="POST">
            @csrf
            @method('PUT')

                <div class="flex">
                    <!-- Left side: From section (User Profile) -->
                    <div class="w-1/3">
                    <p><strong class="block mb-2">From: </strong>{{ Auth::user()->profile->company_name ?? 'N/A' }}</p>
                    <p><strong>ABN:</strong> {{ Auth::user()->profile->abn ?? 'N/A' }}</p>
                    <p><strong>Mobile:</strong> {{ Auth::user()->profile->phone ?? 'N/A' }}</p>
                    <p><strong>Email:</strong> {{ Auth::user()->profile->email ?? 'N/A' }}</p>
                    <p><strong>Address:</strong> {{ Auth::user()->profile->address ?? 'N/A' }}</p>
                </div>

                <!-- Logo in the middle -->
                    <div class="w-1/3 flex justify-end items-start">
                        @if(Auth::user()->profile->logo)
                            <img src="{{ asset('storage/' . Auth::user()->profile->logo) }}" 
                                alt="User Logo" 
                                class="border rounded object-cover" 
                                style="width: 100px; height: 100px;">
                        @else
                            <span>No Logo</span>
                        @endif
                    </div>

                <!-- Right side: To section (Client Info) -->
                <div class="w-1/2">
                    <h3 class="font-bold text-lg mb-4">To</h3>
                    @php
                        $client = $invoice->client; // Get the selected client
                    @endphp
                    <p><strong>{{ $client->company }}</strong></p>
                    <p>{{ $client->email }}</p>
                    <p>{{ $client->address }}</p>
                    <p>{{ $client->phone }}</p>
                </div>
           
          

            <div class="mb-4">
                <label>Invoice No.</label>
                <input type="text" name="invoice_no" value="{{ old('invoice_no', $invoice->invoice_no) }}" required class="form-input w-full">
            </div>

            <div class="mb-4">
                <label>Invoice Date</label>
                <input type="date" name="invoice_date" value="{{ old('invoice_date', \Carbon\Carbon::parse($invoice->invoice_date)->toDateString()) }}" required class="form-input w-full">
            </div>

            <div class="mb-4">
                <label>Due Date</label>
                <input type="date" name="due_date" value="{{ old('due_date', \Carbon\Carbon::parse($invoice->due_date)->toDateString()) }}" required class="form-input w-full">
            </div>
            <div class="mb-4">
                <label>Period: </label>
                <input type="date" name="period_from" value="{{ old('period_from', \Carbon\Carbon::parse($invoice->period_from)->toDateString()) }}" class="form-input w-full"> to 
                <input type="date" name="period_to" value="{{ old('period_to', \Carbon\Carbon::parse($invoice->period_to)->toDateString()) }}" class="form-input w-full">
            </div>

            <div class="mb-4">
                <label>Client</label>
                <select name="client_id" id="client_id" required class="form-input w-full" onchange="updateClientDetails()">
                    @foreach ($clients as $client)
                        <option value="{{ $client->id }}" {{ $client->id == old('client_id', $invoice->client_id) ? 'selected' : '' }}>
                            {{ $client->company }}
                        </option>
                    @endforeach
                </select>
            </div>

            <hr class="my-6">

            <h3 class="font-bold mb-2">Invoice Items</h3>

            <table class="w-full table-auto border-collapse mb-6">
                <thead>
                    <tr>
                        <th class="px-4 py-2">Description</th>
                        <th class="px-4 py-2">Name</th>
                        <th class="px-4 py-2">Date</th>
                        <th class="px-4 py-2">Start Time</th>
                        <th class="px-4 py-2">End Time</th>
                        <th class="px-4 py-2">Total Hours</th>
                        <th class="px-4 py-2">Rate</th>
                        <th class="px-4 py-2">Amount</th>
                        <th class="px-4 py-2">Actions</th>
                    </tr>
                </thead>
                <tbody id="items-wrapper">
                    @foreach ($invoice->items as $index => $item)
                        <tr class="item-row mb-4" id="item-{{ $index }}">
                            <td><input type="text" name="items[{{ $index }}][description]" value="{{ old('items.' . $index . '.description', $item->description) }}" required class="form-input w-full" placeholder="Description"></td>
                            <td><input type="text" name="items[{{ $index }}][name]" value="{{ old('items.' . $index . '.name', $item->name) }}" class="form-input w-48" placeholder="Name"></td>
                            <td><input type="date" name="items[{{ $index }}][date]" value="{{ old('items.' . $index . '.date', $item->date instanceof \Carbon\Carbon ? $item->date->format('Y-m-d') : $item->date) }}" class="form-input w-48"></td>
                            <td><input type="time" name="items[{{ $index }}][start_time]" value="{{ old('items.' . $index . '.start_time', \Carbon\Carbon::parse($item->start_time)->format('H:i')) }}" class="form-input w-32"></td>
                            <td><input type="time" name="items[{{ $index }}][end_time]" value="{{ old('items.' . $index . '.end_time', \Carbon\Carbon::parse($item->end_time)->format('H:i')) }}" class="form-input w-32"></td>
                            <td><input type="number" name="items[{{ $index }}][total_hours]" step="0.01" value="{{ old('items.' . $index . '.total_hours', $item->total_hours) }}" required class="form-input w-32" placeholder="Total Hours"></td>
                            <td><input type="number" name="items[{{ $index }}][rate]" step="0.01" value="{{ old('items.' . $index . '.rate', $item->rate) }}" class="form-input w-32" placeholder="Rate"></td>
                            <td><input type="number" name="items[{{ $index }}][amount]" step="0.01" value="{{ old('items.' . $index . '.amount', $item->amount) }}" class="form-input w-32" placeholder="Amount"></td>
                            <td><button type="button" class="remove-item btn btn-danger" data-index="{{ $index }}">Remove</button></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <button type="button" id="add-item" class="btn btn-secondary mb-4">Add Item</button>

            <hr class="my-6">

            <div class="mb-4">
                <label>Subtotal</label>
                <input type="text" id="sub-total" value="{{ old('sub_total', $invoice->sub_total) }}" class="form-input w-full" readonly>
            </div>

            <div class="mb-4">
                <label>GST(%)</label>
                <input type="number" name="tax_rate" value="{{ old('tax_rate', $invoice->tax_rate) }}" class="form-input w-full" step="0.01">
            </div>

            <div class="mb-4">
                <label>GST Amount</label>
                <input type="text" id="tax-amount" value="{{ old('tax_amount', $invoice->tax_amount) }}" class="form-input w-full" readonly>
            </div>

            <div class="mb-4">
                <label>Total</label>
                <input type="text" id="total" value="{{ old('total', $invoice->total) }}" class="form-input w-full" readonly>
            </div>

            <div class="mb-4">
                <label>Invoice Note</label>
                <textarea name="note" class="form-input w-full" rows="4">{{ old('note', $invoice->note) }}</textarea>
            </div>

            <button type="submit" class="btn btn-primary">Update Invoice</button>
        </form>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Function to update total hours and amount for each item
        function updateItemDetails(index) {
            const startTime = document.querySelector(`input[name="items[${index}][start_time]"]`).value;
            const endTime = document.querySelector(`input[name="items[${index}][end_time]"]`).value;
            const rate = parseFloat(document.querySelector(`input[name="items[${index}][rate]"]`).value) || 0;
            const totalHoursInput = document.querySelector(`input[name="items[${index}][total_hours]"]`);
            const amountInput = document.querySelector(`input[name="items[${index}][amount]"]`);

            if (startTime && endTime) {
                const start = new Date(`1970-01-01T${startTime}Z`);
                const end = new Date(`1970-01-01T${endTime}Z`);

                let totalHours = (end - start) / (1000 * 60 * 60); // Time difference in hours
                if (totalHours < 0) totalHours += 24; // Adjust if end time is earlier than start time (overnight scenario)

                totalHoursInput.value = totalHours.toFixed(2); // Update total hours
                amountInput.value = (totalHours * rate).toFixed(2); // Update amount
            }
        }

        // Function to update subtotal, tax amount, and total
        function updateInvoiceTotals() {
            let subtotal = 0;
            const itemRows = document.querySelectorAll('.item-row');

            itemRows.forEach((row, index) => {
                const amount = parseFloat(row.querySelector(`input[name="items[${index}][amount]"]`).value) || 0;
                subtotal += amount;
            });

            const taxRate = parseFloat(document.querySelector('input[name="tax_rate"]').value) || 0;
            const taxAmount = (subtotal * (taxRate / 100)).toFixed(2);
            const total = (subtotal + parseFloat(taxAmount)).toFixed(2);

            // Update the values in the form
            document.getElementById('sub-total').value = subtotal.toFixed(2);
            document.getElementById('tax-amount').value = taxAmount;
            document.getElementById('total').value = total;
        }

        // Event listener for adding new items
        document.getElementById('add-item').addEventListener('click', function() {
            const index = document.querySelectorAll('.item-row').length;

            const newItemRow = `
                <tr class="item-row mb-4" id="item-${index}">
                    <td><input type="text" name="items[${index}][description]" required class="form-input w-full" placeholder="Description"></td>
                    <td><input type="text" name="items[${index}][name]" class="form-input w-48" placeholder="Name"></td>
                    <td><input type="date" name="items[${index}][date]" class="form-input w-48"></td>
                    <td><input type="time" name="items[${index}][start_time]" class="form-input w-32" onchange="updateItemDetails(${index})"></td>
                    <td><input type="time" name="items[${index}][end_time]" class="form-input w-32" onchange="updateItemDetails(${index})"></td>
                    <td><input type="number" name="items[${index}][total_hours]" step="0.01" class="form-input w-32" placeholder="Total Hours" readonly></td>
                    <td><input type="number" name="items[${index}][rate]" step="0.01" class="form-input w-32" placeholder="Rate" onchange="updateItemDetails(${index})"></td>
                    <td><input type="number" name="items[${index}][amount]" step="0.01" class="form-input w-32" placeholder="Amount" readonly></td>
                    <td><button type="button" class="remove-item btn btn-danger" data-index="${index}">Remove</button></td>
                </tr>
            `;

            document.getElementById('items-wrapper').insertAdjacentHTML('beforeend', newItemRow);
        });

        // Event delegation for removing item rows
        document.getElementById('items-wrapper').addEventListener('click', function(event) {
            if (event.target.classList.contains('remove-item')) {
                const index = event.target.getAttribute('data-index');
                const row = document.getElementById(`item-${index}`);
                row.remove();
                updateInvoiceTotals(); // Recalculate totals after removal
            }
        });

        // Listen to input changes to update totals when needed
        document.getElementById('items-wrapper').addEventListener('input', function(event) {
            if (event.target.matches('input[name*="[start_time]"], input[name*="[end_time]"], input[name*="[rate]"]')) {
                const index = event.target.closest('tr').id.replace('item-', '');
                updateItemDetails(index); // Update item details (hours and amount)
                updateInvoiceTotals(); // Recalculate totals
            }
        });

        // Initialize the form with existing data (if any)
        document.querySelectorAll('.item-row').forEach((row, index) => {
            updateItemDetails(index); // Initialize each item row's details
        });
        updateInvoiceTotals(); // Initialize invoice totals
    });
</script>

@endsection
