@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h1 class="mb-4">User Profile</h1>

    <div class="row g-4">
        <!-- Company Information -->
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h4><i class="bi bi-building"></i> Company Information</h4>
                </div>
                <div class="card-body">
                    <p><strong>Company Name:</strong> {{ $userProfile->company_name ?? 'N/A' }}</p>
                    <p><strong>ABN:</strong> {{ $userProfile->abn ?? 'N/A' }}</p>
                    <p><strong>Phone:</strong> {{ $userProfile->phone ?? 'N/A' }}</p>
                    <p><strong>Email:</strong> {{ $userProfile->email ?? 'N/A' }}</p>
                    <p><strong>Website:</strong> 
                        @if($userProfile->website)
                            <a href="{{ $userProfile->website }}" target="_blank" class="text-decoration-none">
                                {{ $userProfile->website }}
                            </a>
                        @else
                            N/A
                        @endif
                    </p>
                </div>
            </div>
        </div>

        <!-- Profile Logo -->
        <div class="col-md-4 text-center">
            <div class="card shadow-sm">
                <div class="card-body d-flex flex-column align-items-center justify-content-center">
                    @if ($userProfile->logo)
                        <img src="{{ Storage::url($userProfile->logo) }}" alt="Logo" class="img-fluid rounded mb-3" style="max-height: 200px;">
                    @else
                        <img src="{{ asset('default-logo.png') }}" alt="Default Logo" class="img-fluid rounded mb-3" style="max-height: 200px;">
                    @endif
                    <small class="text-muted">Company Logo</small>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mt-1">
        <!-- Account Information -->
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-header bg-secondary text-white">
                    <h4><i class="bi bi-wallet2"></i> Account Information</h4>
                </div>
                <div class="card-body">
                    <p><strong>Account Name:</strong> {{ $userProfile->account_name ?? 'N/A' }}</p>
                    <p><strong>BSB:</strong> {{ $userProfile->bsb ?? 'N/A' }}</p>
                    <p><strong>Account Number:</strong> {{ $userProfile->account_number ?? 'N/A' }}</p>
                    <p><strong>Pay ID:</strong> {{ $userProfile->pay_id ?? 'N/A' }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-4">
        <a href="{{ route('profile.edit') }}" class="btn btn-primary btn-lg">
            <i class="bi bi-pencil-square"></i> Edit Profile
        </a>
    </div>
</div>
@endsection
