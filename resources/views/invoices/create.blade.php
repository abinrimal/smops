@extends('layouts.app')
@section('style')
.bottom-boder{
    border-bottom: solid 1px #000;
}
@endsection

@section('content')
    <div class="max-w-4xl mx-auto">        
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('invoices.store') }}" method="POST">
            @csrf

            <div class="d-flex justify-between mb-4">
                <!-- From section -->
                <div class="col-md-4">
                    <p><strong>From:</strong> {{ Auth::user()->profile->company_name ?? 'N/A' }}</p>
                    <p><strong>ABN:</strong> {{ Auth::user()->profile->abn ?? 'N/A' }}</p>
                    <p><strong>Mobile:</strong> {{ Auth::user()->profile->phone ?? 'N/A' }}</p>
                    <p><strong>Email:</strong> {{ Auth::user()->profile->email ?? 'N/A' }}</p>
                    <p><strong>Address:</strong> {{ Auth::user()->profile->address ?? 'N/A' }}</p>
                </div>

                <!-- To section -->
                <div class="col-md-4">
                    <p class="fw-bold mb-2">To:</p>
                    <select name="client_id" id="client_id" required class="form-control">
                        <option value="">Select Client</option>
                        @foreach ($clients as $client)
                            <option value="{{ $client->id }}" {{ old('client_id') == $client->id ? 'selected' : '' }}>
                                {{ $client->company }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Logo section aligned right -->
                <div class="col-md-4 d-flex justify-content-end align-items-start ms-auto">
                    @if(Auth::user()->profile->logo)
                        <img src="{{ asset('storage/' . Auth::user()->profile->logo) }}" 
                            alt="User Logo" 
                            class="img-thumbnail" 
                            style="width: 100px; height: 100px;">
                    @else
                        <span>No Logo</span>
                    @endif
                </div>
            </div>



            <div class="mb-4">
                <label>Invoice No. :</label>
                <input type="text" name="invoice_no" value="{{ old('invoice_no') }}" required class="form-input w-full bottom-boder">
            </div>

            <div class="mb-4">
                <label>Invoice Date :</label>
               <input type="date" name="invoice_date"
       value="{{ old('invoice_date', \Carbon\Carbon::today()->toDateString()) }}"
       class="form-input w-full bottom-boder">
            </div>

            <div class="mb-4">
                <label>Due Date :</label>
                <input type="date" name="due_date" value="{{ old('invoice_date', \Carbon\Carbon::today()->toDateString()) }}"  class="form-input w-full bottom-boder">
            </div>
            <div class="mb-4">
                <label>Time Period :</label>
                <input type="date" name="period_from" value="{{ old('period_from') }}" class="form-input w-full bottom-boder"> to 
                <input type="date" name="period_to" value="{{ old('period_to') }}" class="form-input w-full bottom-boder">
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
                    <tr class="item-row mb-10" id="item-0">
                        <td><input type="text" name="items[0][description]"  class="form-input w-full bottom-boder" placeholder="Description"></td>
                        <td><input type="text" name="items[0][name]" class="form-input w-48 bottom-boder" placeholder="Name"></td>
                        <td><input type="date" name="items[0][date]" class="form-input w-48 bottom-boder"></td>
                        <td><input type="time" name="items[0][start_time]" class="form-input w-32" onchange="updateItemDetails(0)"></td>
                        <td><input type="time" name="items[0][end_time]" class="form-input w-32" onchange="updateItemDetails(0)"></td>
                        <td><input type="number" name="items[0][total_hours]" step="0.01" class="form-input w-32 bottom-boder" placeholder="Total Hours"></td>
                        <td><input type="number" name="items[0][rate]" step="0.01" class="form-input w-32" placeholder="Rate" onchange="updateItemDetails(0)"></td>
                        <td><input type="number" name="items[0][amount]" step="0.01" class="form-input w-32" placeholder="Amount" onchange="updateInvoiceTotals()" ></td>
                        <td><button type="button" class="remove-item btn btn-sm btn-danger" data-index="0">Remove</button></td>
                    </tr>
                </tbody>
            </table>

            <button type="button" id="add-item" class="btn btn-secondary mb-4">Add Item</button>

            <hr class="my-6">

            <div class="mb-7 ">
                <label>Subtotal</label>
                <input type="text" id="sub-total" value="{{ old('sub_total') }}" class="form-input w-full" readonly>
            </div>

            <div class="mb-4">
                <label>GST(%)</label>
                <input type="number" name="tax_rate" value="{{ old('tax_rate', 10) }}" class="form-input w-full" step="0.01">
            </div>

            <div class="mb-4">
                <label>GST Amount</label>
                <input type="text" id="tax-amount" value="{{ old('tax_amount') }}" class="form-input w-full" readonly>
            </div>

            <div class="mb-4">
                <label>Total</label>
                <input type="text" id="total" value="{{ old('total') }}" class="form-input w-full" readonly>
            </div>

            <div class="mb-4">
                <label>Invoice Note</label>
                <textarea name="note" class="form-input w-full" rows="4">{{ old('note') }}</textarea>
            </div>

            <button type="submit" class="btn btn-primary">Create Invoice</button>
        </form>
    </div>
@include('invoices.partials.scripts')
@endsection
