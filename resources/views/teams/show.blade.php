@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h1 class="mb-4">Team: {{ $team->name }}</h1>

    <h3>Members <small class="text-muted">({{ $users->count() }})</small></h3>
    <ul class="list-group mb-4">
        @foreach ($users as $user)
            <li class="list-group-item d-flex align-items-center">
                <i class="bi bi-person-circle me-2 fs-5 text-secondary"></i>
                <div>
                    <div>{{ $user->name }} <small class="text-muted">({{ $user->email }})</small></div>
                    <span class="badge bg-info text-dark">{{ ucfirst($user->role) }}</span>
                </div>
            </li>
        @endforeach
    </ul>

    @if(Auth::user()->role === 'admin')
        <hr>
        <h4>Add Member</h4>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                       <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('teams.add-member', $team) }}" method="POST" class="row g-3">
            @csrf
            <div class="col-md-6">
                <input type="text" name="name" class="form-control" placeholder="Full Name" required>
            </div>
            <div class="col-md-6">
                <input type="email" name="email" class="form-control" placeholder="Email Address" required>
            </div>
            <div class="col-md-6">
                <input type="password" name="password" class="form-control" placeholder="Temporary Password" required>
            </div>
            <div class="col-md-6">
                <select name="role" class="form-select" required>
                    <option value="" disabled selected>Select Role</option>
                    <option value="staff">Staff</option>
                    <option value="account">Account</option>
                    <option value="admin">Admin</option>
                </select>
            </div>
            <div class="col-12">
                <button type="submit" class="btn btn-primary">Add Member</button>
            </div>
        </form>
    @endif

    <a href="{{ route('teams.index') }}" class="btn btn-secondary mt-4">Back to Teams</a>
</div>
@endsection
