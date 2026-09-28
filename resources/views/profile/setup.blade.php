@extends('layouts.auth')

@section('title')Business setup | @include('partials.brand-name')@endsection

@section('content')
<section class="auth-panel setup-panel" aria-labelledby="setup-heading">
    <div class="mb-4">
        <p class="setup-eyebrow">Business setup · Step 1 of 1</p>
        <h1 id="setup-heading">Let's get your business set up</h1>
        <p class="text-muted mb-0">Add your business details to get started. You can update them anytime from your profile.</p>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger" role="alert" aria-labelledby="setup-errors-heading">
            <strong id="setup-errors-heading">Please check the highlighted details.</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('setup.complete') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <section class="profile-form-section" aria-labelledby="setup-business-heading">
            <h2 id="setup-business-heading">Business details</h2>
            <div class="mb-3">
                <label for="company_name" class="form-label">Business name <span class="text-muted">(optional)</span></label>
                <input id="company_name" type="text" name="company_name" value="{{ old('company_name', $profile?->company_name) }}" class="form-control @error('company_name') is-invalid @enderror" autocomplete="organization" autofocus>
                @error('company_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label for="abn" class="form-label">ABN <span class="text-muted">(optional)</span></label>
                <input id="abn" type="text" name="abn" value="{{ old('abn', $profile?->abn) }}" class="form-control @error('abn') is-invalid @enderror" aria-describedby="abn-help">
                <div id="abn-help" class="form-text">Your Australian Business Number.</div>
                @error('abn') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label for="phone" class="form-label">Business phone <span class="text-muted">(optional)</span></label>
                <input id="phone" type="text" name="phone" value="{{ old('phone', $profile?->phone) }}" class="form-control @error('phone') is-invalid @enderror" autocomplete="tel">
                @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Business email <span class="text-muted">(optional)</span></label>
                <input id="email" type="email" name="email" value="{{ old('email', $profile?->email ?? Auth::user()->email) }}" class="form-control @error('email') is-invalid @enderror" autocomplete="email">
                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label for="website" class="form-label">Website <span class="text-muted">(optional)</span></label>
                <input id="website" type="url" name="website" value="{{ old('website', $profile?->website) }}" class="form-control @error('website') is-invalid @enderror" placeholder="https://example.com" autocomplete="url">
                @error('website') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div>
                <label for="logo" class="form-label">Business logo <span class="text-muted">(optional)</span></label>
                <input id="logo" type="file" name="logo" accept="image/*" class="form-control @error('logo') is-invalid @enderror">
                @error('logo') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </section>

        <div class="auth-actions mt-4">
            <button type="submit" class="btn btn-primary btn-lg">Save and continue</button>
        </div>
    </form>
</section>
@endsection
