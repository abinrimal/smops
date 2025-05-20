@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h3 class="mb-0">Add New Client</h3>
        </div>
        <div class="card-body">
            <form action="{{ route('clients.store') }}" method="POST" enctype="multipart/form-data" novalidate>
                @csrf

                @include('clients.partials.form')

                <button type="submit" class="btn btn-primary mt-3">
                    <i class="bi bi-save"></i> Save Client
                </button>
                <a href="{{ route('clients.index') }}" class="btn btn-secondary mt-3 ms-2">Cancel</a>
            </form>
        </div>
    </div>
</div>
@endsection
