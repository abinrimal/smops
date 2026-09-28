@extends('layouts.app')

@section('title')My profile | @include('partials.brand-name')@endsection

@section('content')
<div class="profile-page container-fluid py-3 py-md-4">
    <div class="profile-page__header">
        <p class="profile-eyebrow">Account</p>
        <h1>My profile</h1>
        <p>Manage your personal and business details.</p>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger profile-form-surface" role="alert">
            <strong>Please check the highlighted details.</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" id="profileForm" class="profile-form-surface">
        @csrf
        @method('PUT')

        <section class="profile-form-section" aria-labelledby="personal-details-heading">
            <h2 id="personal-details-heading">Personal details</h2>
            <div class="row g-3">
                <div class="col-md-6">
                    <label for="profile_name" class="form-label">Full name</label>
                    <input id="profile_name" type="text" class="form-control" value="{{ Auth::user()->name }}" readonly aria-describedby="profile-name-help">
                    <div id="profile-name-help" class="form-text">Your name is managed from your account.</div>
                </div>
                <div class="col-md-6">
                    <label for="profile_email" class="form-label">Account email</label>
                    <input id="profile_email" type="email" class="form-control" value="{{ Auth::user()->email }}" readonly aria-describedby="profile-email-help">
                    <div id="profile-email-help" class="form-text">Your sign-in email is managed from your account.</div>
                </div>
            </div>
        </section>

        <section class="profile-form-section" aria-labelledby="business-details-heading">
            <h2 id="business-details-heading">Business details</h2>
            <div class="row g-3">
                <div class="col-md-6">
                    <label for="company_name" class="form-label">Business name <span class="text-muted">(optional)</span></label>
                    <input type="text" name="company_name" class="form-control @error('company_name') is-invalid @enderror" id="company_name" value="{{ old('company_name', $profile->company_name) }}">
                    @error('company_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label for="abn" class="form-label">ABN <span class="text-muted">(optional)</span></label>
                    <input type="text" name="abn" class="form-control @error('abn') is-invalid @enderror" id="abn" value="{{ old('abn', $profile->abn) }}" aria-describedby="profile-abn-help">
                    <div id="profile-abn-help" class="form-text">Your Australian Business Number.</div>
                    @error('abn') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>
        </section>

        <section class="profile-form-section" aria-labelledby="contact-details-heading">
            <h2 id="contact-details-heading">Contact details</h2>
            <div class="row g-3">
                <div class="col-md-6">
                    <label for="phone" class="form-label">Phone <span class="text-muted">(optional)</span></label>
                    <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror" id="phone" value="{{ old('phone', $profile->phone) }}" autocomplete="tel">
                    @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label for="email" class="form-label">Business email <span class="text-muted">(optional)</span></label>
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" id="email" value="{{ old('email', $profile->email) }}" autocomplete="email">
                    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-12">
                    <label for="website" class="form-label">Website <span class="text-muted">(optional)</span></label>
                    <input type="url" name="website" class="form-control @error('website') is-invalid @enderror" id="website" value="{{ old('website', $profile->website) }}" placeholder="https://example.com" autocomplete="url">
                    @error('website') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>
        </section>

        <section class="profile-form-section" aria-labelledby="invoice-details-heading">
            <h2 id="invoice-details-heading">Invoice and banking details</h2>
            <div class="row g-3">
                <div class="col-md-6">
                    <label for="account_name" class="form-label">Account name <span class="text-muted">(optional)</span></label>
                    <input type="text" name="account_name" class="form-control @error('account_name') is-invalid @enderror" id="account_name" value="{{ old('account_name', $profile->account_name) }}">
                    @error('account_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label for="bsb" class="form-label">BSB <span class="text-muted">(optional)</span></label>
                    <input type="text" name="bsb" class="form-control @error('bsb') is-invalid @enderror" id="bsb" value="{{ old('bsb', $profile->bsb) }}">
                    @error('bsb') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label for="account_number" class="form-label">Account number <span class="text-muted">(optional)</span></label>
                    <input type="text" name="account_number" class="form-control @error('account_number') is-invalid @enderror" id="account_number" value="{{ old('account_number', $profile->account_number) }}">
                    @error('account_number') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label for="pay_id" class="form-label">Pay ID <span class="text-muted">(optional)</span></label>
                    <input type="text" name="pay_id" class="form-control @error('pay_id') is-invalid @enderror" id="pay_id" value="{{ old('pay_id', $profile->pay_id) }}">
                    @error('pay_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-12">
                    <label for="logo" class="form-label">Business logo <span class="text-muted">(optional)</span></label>
                    <input type="file" name="logo" class="form-control @error('logo') is-invalid @enderror" id="logo" accept="image/*">
                    <div class="form-text">Maximum 2MB. JPG, PNG, GIF or SVG.</div>
                    @error('logo') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    @if($profile->logo)
                        <img src="{{ asset('storage/' . preg_replace('#^public/#', '', $profile->logo)) }}" alt="Business logo" class="profile-logo-preview mt-3" id="logoPreview">
                    @endif
                </div>
            </div>
        </section>

        <div class="profile-form-actions">
            <button type="submit" class="btn btn-primary">Save changes</button>
            <a href="{{ route('profile.show') }}" class="btn btn-outline-secondary">Cancel</a>
        </div>
    </form>
</div>

@push('scripts')
<script>
    document.getElementById('logo')?.addEventListener('change', function (event) {
        const [file] = event.target.files;
        if (file) {
            const preview = document.getElementById('logoPreview') || document.createElement('img');
            preview.src = URL.createObjectURL(file);
            preview.alt = 'Business logo preview';
            preview.id = 'logoPreview';
            preview.className = 'profile-logo-preview mt-3';
            if (!preview.parentNode) event.target.parentNode.appendChild(preview);
        }
    });
</script>
@endpush
@endsection
