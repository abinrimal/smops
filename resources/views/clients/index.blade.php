@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-primary">Your Clients</h2>
        <a href="{{ route('clients.create') }}" class="btn btn-success">
            <i class="bi bi-plus-lg"></i> Add Client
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
            <input
                type="search"
                name="search"
                value="{{ request('search') }}"
                class="form-control"
                placeholder="Search clients by name, company, or phone..."
                aria-label="Search clients"
                autocomplete="off"
            />
            <button class="btn btn-outline-primary" type="submit">
                <i class="bi bi-search"></i> Search
            </button>
        </div>
    </form>

    <div class="table-responsive shadow-sm rounded">
        <table class="table table-hover align-middle mb-0 bg-white">
            <thead class="table-primary">
                <tr>
                    <th scope="col">#</th>
                    <th scope="col">Contact Person</th>
                    <th scope="col">Company</th>
                    <th scope="col">Logo</th>
                    <th scope="col">ABN</th>
                    <th scope="col">Phone</th>
                    <th scope="col">Address</th>
                    <th scope="col">Website</th>
                    <th scope="col" class="text-center" style="width: 140px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($clients as $index => $client)
                <tr>
                    <th scope="row">{{ $clients->firstItem() + $index }}</th>
                    <td>{{ $client->contact_person }}</td>
                    <td><a href="{{ route('clients.show', $client) }}">{{ $client->company }}</a></td>
                    <td>
                        @if($client->logo)
                            <img src="{{ asset('storage/' . $client->logo) }}" alt="{{ $client->company }} logo" class="img-thumbnail" style="width: 56px; height: 56px; object-fit: contain;">
                        @else
                            <span class="text-muted">N/A</span>
                        @endif
                    </td>
                    <td>{{ $client->abn }}</td>
                    <td>{{ $client->phone }}</td>
                    <td>{{ $client->address }}</td>
                    <td>
                        @if($client->website)
                        <a href="{{ $client->website }}" target="_blank" class="text-decoration-none">
                            <i class="bi bi-box-arrow-up-right"></i> Visit
                        </a>
                        @else
                        <span class="text-muted">N/A</span>
                        @endif
                    </td>
                    <td class="text-center">
                        <a href="{{ route('clients.edit', $client) }}" class="btn btn-sm btn-outline-warning me-2" title="Edit">
                            <i class="bi bi-pencil-fill"></i>
                        </a>
                        <form
                            action="{{ route('clients.destroy', $client) }}"
                            method="POST"
                            class="d-inline"
                            onsubmit="return confirm('Are you sure you want to delete this client?');"
                        >
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger" title="Delete">
                                <i class="bi bi-trash-fill"></i>
                            </button>
                        </form>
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
            <i class="bi bi-people-fill fs-1 mb-3"></i>
            <p class="fs-5">No clients found.</p>
            <a href="{{ route('clients.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Create one now
            </a>
        </div>
    @endif
</div>
@endsection
