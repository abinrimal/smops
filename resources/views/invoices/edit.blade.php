@extends('layouts.app')
@section('content')
    <div class="hourly-invoice-page container-fluid py-3 py-md-4">
    <div class="page-header d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
        <div>
            <div class="text-muted small mb-1">Invoices / Hourly</div>
            <h1 class="h3 mb-1">Edit Hourly Invoice</h1>
            <p class="text-muted mb-0">Update the customer, work details, or invoice total.</p>
        </div>
        <a href="{{ route('invoices.index') }}" class="btn btn-outline-secondary">Cancel</a>
    </div>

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

        <section class="invoice-section mb-4" aria-labelledby="hourly-customer-heading">
            <h2 id="hourly-customer-heading" class="section-heading">1. Customer and invoice details</h2>
        <div class="row g-4">
            <div class="col-md-4">
                <p><strong>From:</strong> {{ Auth::user()->profile->company_name ?? 'N/A' }}</p>
                <p><strong>ABN:</strong> {{ Auth::user()->profile->abn ?? 'N/A' }}</p>
                <p><strong>Phone:</strong> {{ Auth::user()->profile->phone ?? 'N/A' }}</p>
                <p><strong>Email:</strong> {{ Auth::user()->profile->email ?? 'N/A' }}</p>
                <p><strong>Address:</strong> {{ Auth::user()->profile->address ?? 'N/A' }}</p>
            </div>

           {{-- Client Input & Details --}}
            <div class="col-md-4">
                <label for="client_name" class="form-label">Customer</label>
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
        </section>

        {{-- Invoice Info --}}
        <div class="invoice-section mb-4">
            <h2 class="section-heading">Invoice number</h2>
            <input type="text" id="invoice_no" value="{{ $invoice->invoice_no }}" readonly class="form-control bottom-boder">
        </div>

        <section class="invoice-section mb-4" aria-labelledby="hourly-dates-heading">
            <h2 id="hourly-dates-heading" class="section-heading">2. Invoice dates</h2>
        <div class="row g-3">
            <div class="col-md-4">
                <label for="invoice_date" class="form-label">Invoice date</label>
                <input type="date" name="invoice_date" id="invoice_date"
                    value="{{ old('invoice_date', $invoice->invoice_date ? \Carbon\Carbon::parse($invoice->invoice_date)->format('Y-m-d') : '') }}"
                    class="form-control bottom-boder">
            </div>
            <div class="col-md-4">
                <label for="due_date" class="form-label">Due date</label>
                <input type="date" name="due_date" id="due_date"
                    value="{{ old('due_date', $invoice->due_date ? \Carbon\Carbon::parse($invoice->due_date)->format('Y-m-d') : '') }}"
                    class="form-control bottom-boder">
            </div>
            <div class="col-md-4">
                <label class="form-label">Work period</label>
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
        </section>

        <section class="invoice-section hourly-invoice-items mb-4" aria-labelledby="hourly-items-heading">
        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-3">
            <div>
                <h2 id="hourly-items-heading" class="section-heading mb-1">3. What work was performed?</h2>
                <p class="text-muted mb-0">Add one line for each job, visit, or service.</p>
            </div>
            <button type="button" id="add-item" class="btn btn-outline-primary">+ Add work item</button>
        </div>
        <div class="table-responsive">
        <table class="table mb-0 align-middle">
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
                    <td data-label="Description" class="item-description"><input type="text" name="items[{{ $index }}][description]" value="{{ $item->description }}" class="form-control" aria-label="Description"></td>
                    <td data-label="Name" class="item-name"><input type="text" name="items[{{ $index }}][name]" value="{{ $item->name }}" class="form-control" aria-label="Name"></td>
                    <td data-label="Date"><input type="date" name="items[{{ $index }}][date]" value="{{ $item->date }}" class="form-control" aria-label="Work date"></td>
                  <td>
                        <input type="time" name="items[{{ $index }}][start_time]" 
                            value="{{ $item->start_time ? \Carbon\Carbon::parse($item->start_time)->format('H:i') : '' }}" 
                            class="form-control" aria-label="Start time" onchange="updateItemDetails({{ $index }})">
                    </td>
                    <td>
                        <input type="time" name="items[{{ $index }}][end_time]" 
                            value="{{ $item->end_time ? \Carbon\Carbon::parse($item->end_time)->format('H:i') : '' }}" 
                            class="form-control" aria-label="End time" onchange="updateItemDetails({{ $index }})">
                    </td>

                    <td data-label="Hours"><input type="number" name="items[{{ $index }}][total_hours]" value="{{ $item->total_hours }}" step="0.01" class="form-control" aria-label="Total hours" oninput="updateItemDetails({{ $index }})"></td>
                    <td data-label="Rate"><input type="number" name="items[{{ $index }}][rate]" value="{{ $item->rate }}" step="0.01" class="form-control" aria-label="Rate" onchange="updateItemDetails({{ $index }})"></td>
                    <td data-label="Amount" class="item-amount"><input type="number" name="items[{{ $index }}][amount]" value="{{ $item->amount }}" step="0.01" class="form-control" aria-label="Amount" onchange="updateInvoiceTotals()"></td>
                    <td data-label="" class="item-action"><button type="button" class="remove-item btn btn-sm btn-outline-danger" data-index="{{ $index }}">Remove item</button></td>
                </tr>
                @endforeach
            </tbody>
        </table>
        </div>
        </section>

        <section class="row justify-content-end mb-4" aria-labelledby="hourly-total-heading">
            <div class="col-md-5 col-lg-4">
                <div class="invoice-total-summary">
                    <h2 id="hourly-total-heading" class="section-heading">4. Total</h2>
                    <label for="sub-total" class="form-label">Subtotal</label>
                    <input type="text" id="sub-total" name="sub_total" value="{{ old('sub_total', $invoice->sub_total) }}" class="form-control mb-3" readonly>
                    <label for="tax_rate" class="form-label">GST (%)</label>
                    <input type="number" name="tax_rate" id="tax_rate" value="{{ old('tax_rate', $invoice->tax_rate ?? 10) }}" class="form-control mb-3" step="0.01">
                    <label for="tax-amount" class="form-label">GST amount</label>
                    <input type="text" id="tax-amount" name="tax_amount" value="{{ old('tax_amount', $invoice->tax_amount) }}" class="form-control mb-3" readonly>
                    <label for="total" class="form-label">Total</label>
                    <input type="text" id="total" name="total" value="{{ old('total', $invoice->total) }}" class="form-control grand-total" readonly>
                </div>
            </div>
        </section>

        <div class="mb-4">
            <label for="note">Invoice Note</label>
            <textarea name="note" id="note" class="form-control" rows="4">{{ old('note', $invoice->note) }}</textarea>
        </div>


        <div class="page-actions">
            <button type="submit" class="btn btn-primary">Save Hourly Invoice</button>
            <a href="{{ route('invoices.index') }}" class="btn btn-outline-secondary">Cancel</a>
        </div>
    </form>
</div>

@include('invoices.partials.scripts')
@endsection
