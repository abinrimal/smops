@extends('layouts.app')

@section('title')My profile | @include('partials.brand-name')@endsection

@section('content')
<div class="profile-page container-fluid py-3 py-md-4">
    <div class="profile-page__header d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
        <div>
            <p class="profile-eyebrow">Account</p>
            <h1>My profile</h1>
            <p>Manage your personal and business details.</p>
        </div>
        <a href="{{ route('profile.edit') }}" class="btn btn-primary">Edit profile</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success" role="status">{{ session('success') }}</div>
    @endif

    <div class="profile-summary-surface">
        <section class="profile-view-section" aria-labelledby="profile-personal-heading">
            <h2 id="profile-personal-heading">Personal details</h2>
            <dl class="profile-details-list">
                <dt>Full name</dt><dd>{{ Auth::user()->name }}</dd>
                <dt>Account email</dt><dd>{{ Auth::user()->email }}</dd>
            </dl>
        </section>
        <section class="profile-view-section" aria-labelledby="profile-business-heading">
            <h2 id="profile-business-heading">Business details</h2>
            <dl class="profile-details-list">
                <dt>Business name</dt><dd>{{ $userProfile->company_name ?? 'Not added yet' }}</dd>
                <dt>ABN</dt><dd>{{ $userProfile->abn ?? 'Not added yet' }}</dd>
                <dt>Phone</dt><dd>{{ $userProfile->phone ?? 'Not added yet' }}</dd>
                <dt>Business email</dt><dd>{{ $userProfile->email ?? 'Not added yet' }}</dd>
                <dt>Website</dt><dd>{{ $userProfile->website ?? 'Not added yet' }}</dd>
            </dl>
        </section>
        <section class="profile-view-section" aria-labelledby="profile-invoice-heading">
            <h2 id="profile-invoice-heading">Invoice and banking details</h2>
            <dl class="profile-details-list">
                <dt>Account name</dt><dd>{{ $userProfile->account_name ?? 'Not added yet' }}</dd>
                <dt>BSB</dt><dd>{{ $userProfile->bsb ?? 'Not added yet' }}</dd>
                <dt>Account number</dt><dd>{{ $userProfile->account_number ?? 'Not added yet' }}</dd>
                <dt>Pay ID</dt><dd>{{ $userProfile->pay_id ?? 'Not added yet' }}</dd>
            </dl>
        </section>
        @if ($userProfile->logo)
            <section class="profile-view-section" aria-labelledby="profile-logo-heading">
                <h2 id="profile-logo-heading">Business logo</h2>
                <img src="{{ asset('storage/' . preg_replace('#^public/#', '', $userProfile->logo)) }}" alt="Business logo" class="profile-logo-preview">
            </section>
        @endif
    </div>
</div>
@endsection
