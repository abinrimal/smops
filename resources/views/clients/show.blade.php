@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-primary">Client Profile</h2>
        <div>
            <a href="{{ route('clients.edit', $client) }}" class="btn btn-outline-warning me-2">
                <i class="bi bi-pencil-fill"></i> Edit
            </a>
            <a href="{{ route('clients.index') }}" class="btn btn-secondary">Back</a>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="row g-4 align-items-start">
                <div class="col-md-3 text-center">
                    @if($client->logo)
                        <img src="{{ asset('storage/' . $client->logo) }}" alt="{{ $client->company }} logo" class="img-fluid img-thumbnail" style="max-height: 180px; object-fit: contain;">
                    @else
                        <div class="border rounded p-5 text-muted">No logo uploaded</div>
                    @endif
                </div>
                <div class="col-md-9">
                    <h3 class="mb-3">{{ $client->company }}</h3>
                    <dl class="row mb-0">
                        <dt class="col-sm-4">Contact Person</dt>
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
</div>
@endsection
