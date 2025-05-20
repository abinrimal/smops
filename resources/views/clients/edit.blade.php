@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="card shadow-sm">
        <div class="card-header bg-success text-white">
            <h3 class="mb-0">Edit Client</h3>
        </div>
        <div class="card-body">
            <form action="{{ route('clients.update', $client) }}" method="POST" enctype="multipart/form-data" novalidate>
                @csrf
                @method('PUT')

                @include('clients.partials.form', ['client' => $client])

                <button type="submit" class="btn btn-success mt-3">
                    <i class="bi bi-pencil-square"></i> Update Client
                </button>
                <a href="{{ route('clients.index') }}" class="btn btn-secondary mt-3 ms-2">Cancel</a>
            </form>
        </div>
    </div>
</div>
@endsection
