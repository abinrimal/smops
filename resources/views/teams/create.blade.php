@extends('layouts.app')

@section('content')
    <h1>Create New Team</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('teams.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="name" class="form-label">Team Name</label>
            <input type="text" name="name" id="name" class="form-control" value="{{ old('name') }}" required maxlength="255">
        </div>

        <button type="submit" class="btn btn-primary">Create Team</button>
        <a href="{{ route('teams.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
@endsection
