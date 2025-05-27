@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3">Your Teams</h1>
        @if(Auth::user()->role === 'admin')
            <a href="{{ route('teams.create') }}" class="btn btn-success">+ Create New Team</a>
        @endif
    </div>

    <div class="row">
        @forelse($teams as $team)
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="card shadow-sm h-100">
                    <div class="card-body">
                        <h5 class="card-title">{{ $team->name }}</h5>
                        <p class="text-muted">Members ({{ $team->users->count() }})</p>
                        <ul class="list-group list-group-flush">
                            @foreach($team->users as $user)
                                <li class="list-group-item d-flex align-items-center">
                                    <i class="bi bi-person-circle me-2 fs-5 text-secondary"></i>
                                    <div>
                                        <div>{{ $user->name }} <small class="text-muted">({{ $user->email }})</small></div>
                                        <span class="badge bg-secondary">{{ ucfirst($user->role) }}</span>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                        @if(Auth::user()->role === 'admin')
                            <a href="{{ route('teams.show', $team) }}" class="btn btn-sm btn-primary mt-3">Manage Team</a>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <p class="text-muted">No teams found.</p>
        @endforelse
    </div>
</div>
@endsection
