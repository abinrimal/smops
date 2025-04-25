@extends('layouts.app')

@section('content')

<div class="container mt-8">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Your Clients</h2>
        <a href="{{ route('clients.create') }}" class="btn btn-primary">+ Add Client</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    
    @if($clients->count())
    <form method="GET" action="{{ route('clients.index') }}" class="mb-3">
        <div class="input-group">
            <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Search clients...">
            <button class="btn btn-outline-secondary" type="submit">Search</button>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-striped align-middle">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Contact Person</th>
                    <th>Company</th>
                    <th>ABN</th>
                    <th>Phone</th>
                    <th>Address</th>
                    <th>Website</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($clients as $index => $client)
                    <tr>
                        <td>{{ $clients->firstItem() + $index }}</td>
                        <td>{{ $client->contact_person}}</td>
                        <td>{{ $client->company}}</td>
                        <td>{{ $client->abn }}</td>
                        <td>{{ $client->phone }}</td>
                        <td>{{ $client->address }}</td>
                        <td><a href="{{ $client->website }}" target="_blank">{{ $client->website }}</a></td>
                        <td>
                            <a href="{{ route('clients.edit', $client) }}" class="btn btn-sm btn-warning">Edit</a>
                            <form action="{{ route('clients.destroy', $client) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Are you sure you want to delete this client?');">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- Pagination links --}}
    <div class="d-flex justify-content-center mt-4">
        {{ $clients->appends(['search' => request('search')])->links() }}
    </div>

    @else
        <p class="text-muted">No clients found. <a href="{{ route('clients.create') }}">Create one now.</a></p>
    @endif
</div>
@endsection
