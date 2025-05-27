@extends('layouts.app')

@section('style')
<style>
    .bottom-boder {
        border-bottom: solid 1px #000;
    }
</style>
@endsection

@section('content')
<div class="max-w-4xl mx-auto px-3 py-4">
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="list-disc pl-5 mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('invoices.store') }}" method="POST">
        @csrf

        <div class="row mb-4">
            {{-- From Section --}}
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
                {{-- Add Client Button --}}
                <button type="button" class="btn btn-sm btn-secondary mb-4" data-bs-toggle="modal" data-bs-target="#addClientModal">
                    + Add New Client
                </button>
                <input type="text" id="client_name" class="form-control mb-2" placeholder="Type client name" autocomplete="off">
                <input type="hidden" name="client_id" id="client_id">
                
                <div id="client-details" class="mt-3" style="display:none;">
                    <p><strong>ABN:</strong> <span id="client-abn"></span></p>
                    <p><strong>Address:</strong> <span id="client-address"></span></p>
                    <p><strong>Phone:</strong> <span id="client-phone"></span></p>
                    <p><strong>Email:</strong> <span id="client-email"></span></p>
                </div>
            </div>

            {{-- Logo --}}
            <div class="col-md-4 d-flex justify-content-end align-items-start">
                @if(Auth::user()->profile && Auth::user()->profile->logo)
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
            <input type="text" name="invoice_no" id="invoice_no" value="{{ old('invoice_no') }}" required class="form-control bottom-boder">
        </div>

        <div class="row mb-4">
            <div class="col-md-4">
                <label for="invoice_date">Invoice Date :</label>
                <input type="date" name="invoice_date" id="invoice_date"
                    value="{{ old('invoice_date', \Carbon\Carbon::today()->toDateString()) }}"
                    class="form-control bottom-boder">
            </div>
            <div class="col-md-4">
                <label for="due_date">Due Date :</label>
                <input type="date" name="due_date" id="due_date" value="{{ old('due_date', \Carbon\Carbon::today()->toDateString()) }}"  class="form-control bottom-boder">
            </div>
            <div class="col-md-4">
                <label>Time Period :</label>
                <div class="d-flex gap-2">
                    <input type="date" name="period_from" value="{{ old('period_from') }}" class="form-control bottom-boder">
                    <span class="align-self-center">to</span>
                    <input type="date" name="period_to" value="{{ old('period_to') }}" class="form-control bottom-boder">
                </div>
            </div>
        </div>

        <hr class="my-5">

        {{-- Invoice Items --}}
        <h3 class="fw-bold mb-3">Invoice Items</h3>

        <table class="table table-bordered mb-4">
            <thead class="table-light">
                <tr>
                    <th>Description</th>
                    <th>Name</th>
                    <th>Date</th>
                    <th>Start Time</th>
                    <th>End Time</th>
                    <th>Total Hours</th>
                    <th>Rate</th>
                    <th>Amount</th>
                    <th style="width: 100px;">Actions</th>
                </tr>
            </thead>
            <tbody id="items-wrapper">
                @for ($i = 0; $i < 2; $i++)
                <tr class="item-row" id="item-{{ $i }}">
                    <td><input type="text" name="items[{{ $i }}][description]"  class="form-control bottom-boder" placeholder="Description"></td>
                    <td><input type="text" name="items[{{ $i }}][name]" class="form-control bottom-boder" placeholder="Name"></td>
                    <td><input type="date" name="items[{{ $i }}][date]" class="form-control bottom-boder"></td>
                    <td><input type="time" name="items[{{ $i }}][start_time]" class="form-control" onchange="updateItemDetails({{ $i }})"></td>
                    <td><input type="time" name="items[{{ $i }}][end_time]" class="form-control" onchange="updateItemDetails({{ $i }})"></td>
                    <td><input type="number" name="items[{{ $i }}][total_hours]" step="0.01" class="form-control bottom-boder" placeholder="Total Hours"></td>
                    <td><input type="number" name="items[{{ $i }}][rate]" step="0.01" class="form-control" placeholder="Rate" onchange="updateItemDetails({{ $i }})"></td>
                    <td><input type="number" name="items[{{ $i }}][amount]" step="0.01" class="form-control" placeholder="Amount" onchange="updateInvoiceTotals()" ></td>
                    <td>
                        <button type="button" class="btn btn-sm btn-danger remove-item" data-index="{{ $i }}">Remove</button>
                    </td>
                </tr>
                @endfor
            </tbody>
        </table>

        <button type="button" id="add-item" class="btn btn-secondary mb-4">Add Item</button>

        <hr class="my-5">

        {{-- Totals --}}
        <div class="mb-3">
            <label for="sub-total">Subtotal</label>
            <input type="text" id="sub-total" name="sub_total" value="{{ old('sub_total') }}" class="form-control" readonly>
        </div>

        <div class="mb-3">
            <label for="tax_rate">GST (%)</label>
            <input type="number" name="tax_rate" id="tax_rate" value="{{ old('tax_rate', 10) }}" class="form-control" step="0.01">
        </div>

        <div class="mb-3">
            <label for="tax-amount">GST Amount</label>
            <input type="text" id="tax-amount" name="tax_amount" value="{{ old('tax_amount') }}" class="form-control" readonly>
        </div>

        <div class="mb-4">
            <label for="total">Total</label>
            <input type="text" id="total" name="total" value="{{ old('total') }}" class="form-control" readonly>
        </div>

        <div class="mb-4">
            <label for="note">Invoice Note</label>
            <textarea name="note" id="note" class="form-control" rows="4">{{ old('note') }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary">Create Invoice</button>
    </form>
</div>
{{-- Add New Client Modal --}}
<div class="modal fade" id="addClientModal" tabindex="-1" aria-labelledby="addClientModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form id="new-client-form">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add New Client</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="text" name="name" placeholder="Client Name" required class="form-control mb-2">
                    <input type="text" name="abn" placeholder="ABN" class="form-control mb-2">
                    <input type="text" name="address" placeholder="Address" class="form-control mb-2">
                    <input type="text" name="phone" placeholder="Phone" class="form-control mb-2">
                    <input type="email" name="email" placeholder="Email" class="form-control mb-2">
                    <input type="text" name="contact_person" placeholder="Contact Person" required class="form-control mb-2">
                    <input type="text" name="company" placeholder="company" required class="form-control mb-2">
                    <input type="text" name="abn" placeholder="ABN" required class="form-control mb-2">
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Add Client</button>
                </div>
            </div>
        </form>
    </div>
</div>
@include('invoices.partials.scripts')
@endsection
