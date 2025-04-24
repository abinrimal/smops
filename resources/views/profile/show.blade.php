@extends('layouts.app')

@section('content')
<div class="container">
    <h1>User Profile</h1>

    <div class="row">
        <!-- Profile Details -->
        <div class="col-md-8">
            <div class="card mb-3">
                <div class="card-header">
                    <h4>Company Information</h4>
                </div>
                <div class="card-body">
                    <p><strong>Company Name:</strong> {{ $userProfile->company_name ?? 'N/A' }}</p>
                    <p><strong>ABN:</strong> {{ $userProfile->abn ?? 'N/A' }}</p>
                    <p><strong>Phone:</strong> {{ $userProfile->phone ?? 'N/A' }}</p>
                    <p><strong>Email:</strong> {{ $userProfile->email ?? 'N/A' }}</p>
                    <p><strong>Website:</strong> {{ $userProfile->website ?? 'N/A' }}</p>
                </div>
            </div>
        </div>

        <!-- Profile Logo -->
        <div class="col-md-4 text-center">
            <div class="card">
                <div class="card-body">
                    @if ($userProfile->logo)
                        <img src="{{ Storage::url($userProfile->logo) }}" alt="Logo" class="img-fluid" style="max-height: 200px;">
                    @else
                        <img src="{{ asset('default-logo.png') }}" alt="Default Logo" class="img-fluid" style="max-height: 200px;">
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <!-- Account Information -->
        <div class="col-md-6">
            <div class="card mb-3">
                <div class="card-header">
                    <h4>Account Information</h4>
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

    <a href="{{ route('profile.edit') }}" class="btn btn-primary">Edit Profile</a>
</div>
@endsection
