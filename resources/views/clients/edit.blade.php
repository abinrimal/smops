@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h2>Edit Client</h2>

    <form action="{{ route('clients.update', $client) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        @include('clients.partials.form', ['client' => $client])

        <button type="submit" class="btn btn-success mt-3">Update Client</button>
    </form>
</div>
@endsection
