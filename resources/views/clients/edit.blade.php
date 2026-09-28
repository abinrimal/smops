@extends('layouts.app')

@section('content')
<div class="customer-page container-fluid py-3 py-md-4">
    <div class="page-header">
            <div class="text-muted small mb-1">Customers</div>
            <h1 class="h3 mb-1">Edit customer</h1>
            <p class="text-muted mb-0">Update the details used to contact and invoice this customer.</p>
    </div>
    <div class="customer-form-surface">
        <div class="card-body p-0">
            <form action="{{ route('clients.update', $client) }}" method="POST" enctype="multipart/form-data" novalidate>
                @csrf
                @method('PUT')
                @include('clients.partials.form', ['client' => $client])
                <div class="customer-form-actions">
                    <button type="submit" class="btn btn-primary">Save changes</button>
                    <a href="{{ route('clients.index') }}" class="btn btn-outline-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
