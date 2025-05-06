@extends('layouts.app')

@section('content')
    <div class="max-w-4xl mx-auto">
        <h2 class="text-xl font-bold mb-4">Edit Invoice</h2>
        
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        <form action="{{ route('invoices.update', $invoice->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="flex gap-12">
                <!-- Left side: From section (User Profile) -->
                <div class="w-1/2">
                    <h3 class="font-bold text-lg mb-4">From</h3>
                    <p>Prabidhi Labs Pvt. Ltd.</p>
                    <p>Maharajgunj - 03, Kathmandu, Bagmati 44600, Nepal</p>
                    <p>ABN: 606838704</p>
                    <p><strong>{{ Auth::user()->name }}</strong></p> <!-- User Name -->
                    <p>{{ Auth::user()->email }}</p> <!-- User Email -->
                    <p>{{ Auth::user()->address }}</p> <!-- User Address (assuming this exists in the user model) -->
                    <p>{{ Auth::user()->phone }}</p> <!-- User Phone (assuming this exists in the user model) -->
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

            <div id="items-wrapper">
                @foreach ($invoice->items as $index => $item)
                    <div class="flex gap-4 item-row mb-2" id="item-{{ $index }}">
                        <input type="text" name="items[{{ $index }}][description]" value="{{ old('items.' . $index . '.description', $item->description) }}" required class="form-input w-full" placeholder="Description">
                        <input type="number" name="items[{{ $index }}][quantity]" step="0.01" value="{{ old('items.' . $index . '.quantity', $item->quantity) }}" required class="form-input w-32" placeholder="Quantity">
                        <input type="number" name="items[{{ $index }}][rate]" step="0.01" value="{{ old('items.' . $index . '.rate', $item->rate) }}" class="form-input w-32" placeholder="Rate">
                        <button type="button" class="remove-item btn btn-danger" data-index="{{ $index }}">Remove</button>
                    </div>
                @endforeach
            </div>

            <button type="button" id="add-item" class="btn btn-secondary mb-4">Add Item</button>

            <hr class="my-6">

            <div class="mb-4">
                <label>Subtotal</label>
                <input type="text" id="sub-total" value="{{ old('sub_total', $invoice->sub_total) }}" class="form-input w-full" readonly>
            </div>

            <div class="mb-4">
                <label>Tax Rate (%)</label>
                <input type="number" name="tax_rate" value="{{ old('tax_rate', $invoice->tax_rate) }}" class="form-input w-full" step="0.01">
            </div>

            <div class="mb-4">
                <label>Tax Amount</label>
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
        function updateClientDetails() {
            const clientId = document.getElementById('client_id').value;
            
            fetch(`/clients/${clientId}`)
                .then(response => {
                    // Log response status and headers
                    console.log(response.status);
                    console.log(response.headers);

                    if (!response.ok) {
                        // Handle server errors, if any
                        return response.text().then(text => { 
                            console.error(text);
                            throw new Error('Failed to fetch client details');
                        });
                    }

                    // Parse the response as JSON
                    return response.json();
                })
                .then(data => {
                    // Check if the response contains an error
                    if (data.error) {
                        alert(data.error);
                    } else {
                        // Update the client details on the form
                        document.getElementById('client-company').textContent = data.company;
                        document.getElementById('client-email').textContent = data.email;
                        document.getElementById('client-address').textContent = data.address;
                        document.getElementById('client-phone').textContent = data.phone;
                    }
                })
                .catch(error => {
                    console.error('Error fetching client details:', error);
                    alert('There was an error fetching the client details.');
                });
        }



        document.addEventListener('DOMContentLoaded', function() {
            let itemIndex = {{ count($invoice->items) }}; // Starting index for new items

            // Function to calculate subtotal, tax, and total
            function calculateTotals() {
                let subtotal = 0;
                let taxRate = parseFloat(document.querySelector('input[name="tax_rate"]').value) || 0;
                let taxAmount = 0;
                let total = 0;

                // Loop through all item rows and calculate subtotal
                document.querySelectorAll('.item-row').forEach(function(row) {
                    let quantity = parseFloat(row.querySelector('input[name^="items"][name$="[quantity]"]').value) || 0;
                    let rate = parseFloat(row.querySelector('input[name^="items"][name$="[rate]"]').value) || 0;
                    let amount = quantity * rate;
                    subtotal += amount;
                });

                // Calculate tax amount
                taxAmount = (taxRate / 100) * subtotal;

                // Calculate total
                total = subtotal + taxAmount;

                // Update the displayed values
                document.getElementById('sub-total').value = subtotal.toFixed(2);
                document.getElementById('tax-amount').value = taxAmount.toFixed(2);
                document.getElementById('total').value = total.toFixed(2);
            }

            // Add new item row
            document.getElementById('add-item').addEventListener('click', function() {
                const itemRow = document.createElement('div');
                itemRow.classList.add('flex', 'gap-4', 'item-row', 'mb-2');
                itemRow.setAttribute('id', `item-${itemIndex}`);

                itemRow.innerHTML = `
                    <input type="text" name="items[${itemIndex}][description]" required class="form-input w-full" placeholder="Description">
                    <input type="number" name="items[${itemIndex}][quantity]" step="0.01" required class="form-input w-32" placeholder="Quantity">
                    <input type="number" name="items[${itemIndex}][rate]" step="0.01" class="form-input w-32" placeholder="Rate">
                    <button type="button" class="remove-item btn btn-danger" data-index="${itemIndex}">Remove</button>
                `;
                document.getElementById('items-wrapper').appendChild(itemRow);

                itemIndex++;
                calculateTotals(); // Recalculate totals after adding a new item
            });

            // Remove item row
            document.getElementById('items-wrapper').addEventListener('click', function(event) {
                if (event.target && event.target.classList.contains('remove-item')) {
                    const index = event.target.getAttribute('data-index');
                    const itemRow = document.getElementById(`item-${index}`);
                    itemRow.remove();
                    calculateTotals(); // Recalculate totals after removing an item
                }
            });

            // Recalculate totals when quantity or rate is changed
            document.getElementById('items-wrapper').addEventListener('input', function(event) {
                if (event.target && (event.target.name.includes('[quantity]') || event.target.name.includes('[rate]'))) {
                    calculateTotals();
                }
            });

            // Initial calculation of totals when the page loads
            calculateTotals();

           
            
        });
    </script>
@endsection
