@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h2>Add New Client</h2>

    <form action="{{ route('clients.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        @include('clients.partials.form')

        <button type="submit" class="btn btn-primary mt-3">Save Client</button>
    </form>
</div>
@endsection
