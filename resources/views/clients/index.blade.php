@extends('layouts.app')

@section('content')
<div class="customer-page container-fluid py-3 py-md-4">
    <div class="page-header d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
        <div>
            <div class="text-muted small mb-1">Customers</div>
            <h1 class="h3 mb-1">Your customers</h1>
            <p class="text-muted mb-0">Find a customer or add someone new.</p>
        </div>
        <a href="{{ route('clients.create') }}" class="btn btn-primary">
            + Add customer
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if($clients->count())
    <form method="GET" action="{{ route('clients.index') }}" class="mb-4">
        <div class="input-group">
            <label for="customer-search" class="form-label">Find a customer</label>
            <input
                id="customer-search"
                type="search"
                name="search"
                value="{{ request('search') }}"
                class="form-control"
                placeholder="Search by company, ABN, phone, or email"
                aria-label="Search customers"
                autocomplete="off"
            />
            <button class="btn btn-outline-primary" type="submit">
                Search
            </button>
        </div>
    </form>

    <div class="customer-list table-responsive">
        <table class="table table-hover align-middle mb-0 bg-white">
            <thead class="table-light">
                <tr>
                    <th scope="col">#</th>
                    <th scope="col">Contact</th>
                    <th scope="col">Customer / business</th>
                    <th scope="col">Logo</th>
                    <th scope="col">ABN</th>
                    <th scope="col">Phone</th>
                    <th scope="col">Address</th>
                    <th scope="col">Website</th>
                    <th scope="col" class="text-end" style="width: 170px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($clients as $index => $client)
                <tr>
                    <th scope="row">{{ $clients->firstItem() + $index }}</th>
                    <td data-label="Contact">{{ $client->contact_person }}</td>
                    <td data-label="Customer / business"><a class="fw-semibold" href="{{ route('clients.show', $client) }}">{{ $client->company }}</a></td>
                    <td data-label="Logo">
                        @if($client->logo)
                            <img src="{{ asset('storage/' . $client->logo) }}" alt="{{ $client->company }} logo" class="img-thumbnail" style="width: 56px; height: 56px; object-fit: contain;">
                        @else
                            <span class="text-muted">N/A</span>
                        @endif
                    </td>
                    <td data-label="ABN">{{ $client->abn }}</td>
                    <td data-label="Phone">{{ $client->phone }}</td>
                    <td data-label="Address">{{ $client->address }}</td>
                    <td data-label="Website">
                        @if($client->website)
                        <a href="{{ $client->website }}" target="_blank" class="text-decoration-none">
                            <i class="bi bi-box-arrow-up-right"></i> Visit
                        </a>
                        @else
                        <span class="text-muted">N/A</span>
                        @endif
                    </td>
                    <td data-label="Actions" class="text-end">
                        <div class="d-flex flex-wrap justify-content-end gap-2">
                        <a href="{{ route('clients.edit', $client) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                        <form
                            action="{{ route('clients.destroy', $client) }}"
                            method="POST"
                            class="d-inline"
                            onsubmit="return confirm('Are you sure you want to delete this client?');"
                        >
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">Delete</button>
                        </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="d-flex justify-content-center mt-4">
        {{ $clients->appends(['search' => request('search')])->links() }}
    </div>

    @else
        <div class="text-center text-muted mt-5">
            <p class="fs-5 mb-2">You don't have any customers yet.</p>
            <p class="text-muted mb-3">Add your first customer to start creating invoices.</p>
            <a href="{{ route('clients.create') }}" class="btn btn-primary">
                + Add customer
            </a>
        </div>
    @endif
</div>
@endsection
