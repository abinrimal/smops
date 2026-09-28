@extends('layouts.app')

@section('content')
<div class="customer-page container-fluid py-3 py-md-4">
    <div class="page-header d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
        <div>
            <div class="text-muted small mb-1">Customers</div>
            <h1 class="h3 mb-1">{{ $client->company }}</h1>
            <p class="text-muted mb-0">Customer details</p>
        </div>
        <div class="customer-actions">
            <a href="{{ route('clients.edit', $client) }}" class="btn btn-primary">Edit customer</a>
            <a href="{{ route('clients.index') }}" class="btn btn-outline-secondary">Back to customers</a>
        </div>
    </div>

    <div class="customer-details-surface">
        <div class="row g-4 align-items-start">
            <div class="col-md-3 text-center">
                @if($client->logo)
                    <img src="{{ asset('storage/' . $client->logo) }}" alt="{{ $client->company }} logo" class="img-fluid img-thumbnail" style="max-height: 180px; object-fit: contain;">
                @else
                    <div class="border rounded p-5 text-muted">No logo uploaded</div>
                @endif
            </div>
            <div class="col-md-9">
                <h2 class="h4 mb-3">{{ $client->company }}</h2>
                <dl class="row mb-0">
                    <dt class="col-sm-4">Contact person</dt>
                    <dd class="col-sm-8">{{ $client->contact_person }}</dd>
                    <dt class="col-sm-4">ABN</dt>
                    <dd class="col-sm-8">{{ $client->abn }}</dd>
                    <dt class="col-sm-4">Address</dt>
                    <dd class="col-sm-8">{{ $client->address ?? 'N/A' }}</dd>
                    <dt class="col-sm-4">Phone</dt>
                    <dd class="col-sm-8">{{ $client->phone ?? 'N/A' }}</dd>
                    <dt class="col-sm-4">Email</dt>
                    <dd class="col-sm-8">{{ $client->email ?? 'N/A' }}</dd>
                    <dt class="col-sm-4">Website</dt>
                    <dd class="col-sm-8">
                        @if($client->website)
                            <a href="{{ $client->website }}" target="_blank" rel="noopener">{{ $client->website }}</a>
                        @else
                            N/A
                        @endif
                    </dd>
                </dl>
            </div>
        </div>
    </div>
</div>
@endsection
