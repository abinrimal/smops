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

        <div class="d-flex justify-between mb-4">
            <div class="col-md-4">
                <p><strong>From:</strong> {{ Auth::user()->profile->company_name ?? 'N/A' }}</p>
                <p><strong>ABN:</strong> {{ Auth::user()->profile->abn ?? 'N/A' }}</p>
                <p><strong>Mobile:</strong> {{ Auth::user()->profile->phone ?? 'N/A' }}</p>
                <p><strong>Email:</strong> {{ Auth::user()->profile->email ?? 'N/A' }}</p>
                <p><strong>Address:</strong> {{ Auth::user()->profile->address ?? 'N/A' }}</p>
            </div>

           {{-- Client Input & Details --}}
            <div class="col-md-4">
                <label for="client_name" class="fw-bold mb-2">Client</label>
                <input type="text" id="client_name" class="form-control mb-2" placeholder="Type client name"
                    value="{{ $invoice->client->company ?? '' }}" autocomplete="off">
                <input type="hidden" name="client_id" id="client_id" value="{{ $invoice->client_id }}">

                <div id="client-details" class="mt-3" @if(!$invoice->client) style="display:none;" @endif>
                    <p><strong>ABN:</strong> <span id="client-abn">{{ $invoice->client->abn ?? '' }}</span></p>
                    <p><strong>Address:</strong> <span id="client-address">{{ $invoice->client->address ?? '' }}</span></p>
                    <p><strong>Phone:</strong> <span id="client-phone">{{ $invoice->client->phone ?? '' }}</span></p>
                    <p><strong>Email:</strong> <span id="client-email">{{ $invoice->client->email ?? '' }}</span></p>
                </div>
            </div>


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

        {{-- Invoice Info --}}
        <div class="mb-4">
            <label for="invoice_no">Invoice No. :</label>
            <input type="text" name="invoice_no" id="invoice_no" value="{{ old('invoice_no', $invoice->invoice_no) }}" required class="form-control bottom-boder">
        </div>

        <div class="row mb-4">
            <div class="col-md-4">
                <label for="invoice_date">Invoice Date :</label>
                <input type="date" name="invoice_date" id="invoice_date"
                    value="{{ old('invoice_date', $invoice->invoice_date ? \Carbon\Carbon::parse($invoice->invoice_date)->format('Y-m-d') : '') }}"
                    class="form-control bottom-boder">
            </div>
            <div class="col-md-4">
                <label for="due_date">Due Date :</label>
                <input type="date" name="due_date" id="due_date"
                    value="{{ old('due_date', $invoice->due_date ? \Carbon\Carbon::parse($invoice->due_date)->format('Y-m-d') : '') }}"
                    class="form-control bottom-boder">
            </div>
            <div class="col-md-4">
                <label>Time Period :</label>
                <div class="d-flex gap-2">
                    <input type="date" name="period_from"
                        value="{{ old('period_from', $invoice->period_from) }}"
                        class="form-control bottom-boder">
                    <span class="align-self-center">to</span>
                    <input type="date" name="period_to"
                        value="{{ old('period_to', $invoice->period_to) }}"
                        class="form-control bottom-boder">
                </div>
            </div>
        </div>

        <hr class="my-5">


        <h3 class="font-bold mb-2">Invoice Items</h3>

        <table class="table table-bordered mb-4">
            <thead class="table-light">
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
                <tr class="item-row mb-10" id="item-{{ $index }}">
                    <td><input type="text" name="items[{{ $index }}][description]" value="{{ $item->description }}" class="form-control bottom-boder"></td>
                    <td><input type="text" name="items[{{ $index }}][name]" value="{{ $item->name }}" class="form-control bottom-boder"></td>
                    <td><input type="date" name="items[{{ $index }}][date]" value="{{ $item->date }}" class="form-control bottom-boder"></td>
                  <td>
                        <input type="time" name="items[{{ $index }}][start_time]" 
                            value="{{ $item->start_time ? \Carbon\Carbon::parse($item->start_time)->format('H:i') : '' }}" 
                            class="form-control" onchange="updateItemDetails({{ $index }})">
                    </td>
                    <td>
                        <input type="time" name="items[{{ $index }}][end_time]" 
                            value="{{ $item->end_time ? \Carbon\Carbon::parse($item->end_time)->format('H:i') : '' }}" 
                            class="form-control" onchange="updateItemDetails({{ $index }})">
                    </td>

                    <td><input type="number" name="items[{{ $index }}][total_hours]" value="{{ $item->total_hours }}" step="0.01" class="form-control bottom-boder" oninput="updateItemDetails({{ $index }})"></td>
                    <td><input type="number" name="items[{{ $index }}][rate]" value="{{ $item->rate }}" step="0.01" class="form-control" onchange="updateItemDetails({{ $index }})"></td>
                    <td><input type="number" name="items[{{ $index }}][amount]" value="{{ $item->amount }}" step="0.01" class="form-control" onchange="updateInvoiceTotals()"></td>
                    <td><button type="button" class="remove-item btn btn-sm btn-danger" data-index="{{ $index }}">Remove</button></td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <button type="button" id="add-item" class="btn btn-secondary mb-4">Add Item</button>

        <hr class="my-6">

        {{-- Totals --}}
        <div class="mb-3">
            <label for="sub-total">Subtotal</label>
            <input type="text" id="sub-total" name="sub_total" value="{{ old('sub_total', $invoice->sub_total) }}" class="form-control" readonly>
        </div>

        <div class="mb-3">
            <label for="tax_rate">GST (%)</label>
            <input type="number" name="tax_rate" id="tax_rate" value="{{ old('tax_rate', $invoice->tax_rate ?? 10) }}" class="form-control" step="0.01">
        </div>

        <div class="mb-3">
            <label for="tax-amount">GST Amount</label>
            <input type="text" id="tax-amount" name="tax_amount" value="{{ old('tax_amount', $invoice->tax_amount) }}" class="form-control" readonly>
        </div>

        <div class="mb-4">
            <label for="total">Total</label>
            <input type="text" id="total" name="total" value="{{ old('total', $invoice->total) }}" class="form-control" readonly>
        </div>

        <div class="mb-4">
            <label for="note">Invoice Note</label>
            <textarea name="note" id="note" class="form-control" rows="4">{{ old('note', $invoice->note) }}</textarea>
        </div>


        <button type="submit" class="btn btn-primary">Update Invoice</button>
    </form>
</div>

@include('invoices.partials.scripts')
@endsection
