@extends('layouts.app')

@section('title')Contact Us | @include('partials.brand-name')@endsection

@section('content')
<div class="enquiry-page container-fluid py-3 py-md-4">
    <div class="enquiry-page__header">
        <p class="enquiry-eyebrow">Contact us</p>
        <h1>Tell us what you need</h1>
        <p>Share your requirements and we will get back to you using the details below.</p>
    </div>

    @if (session('success'))
        <div class="alert alert-success" role="status">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger" role="alert">{{ session('error') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger" role="alert">
            <strong>Please check the highlighted details.</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('enquiries.store') }}" method="POST" enctype="multipart/form-data" class="enquiry-form-surface">
        @csrf
        <section class="enquiry-form-section" aria-labelledby="enquiry-contact-heading">
            <h2 id="enquiry-contact-heading">Your contact details</h2>
            <div class="row g-3">
                <div class="col-md-6">
                    <label for="name" class="form-label">Name <span class="text-danger">*</span></label>
                    <input id="name" type="text" name="name" value="{{ old('name', Auth::user()->name) }}" class="form-control @error('name') is-invalid @enderror" required autocomplete="name">
                    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label for="telephone" class="form-label">Telephone <span class="text-danger">*</span></label>
                    <input id="telephone" type="tel" name="telephone" value="{{ old('telephone', Auth::user()->phone) }}" class="form-control @error('telephone') is-invalid @enderror" required autocomplete="tel">
                    @error('telephone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                    <input id="email" type="email" name="email" value="{{ old('email', Auth::user()->email) }}" class="form-control @error('email') is-invalid @enderror" required autocomplete="email">
                    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label for="industry" class="form-label">Business or industry <span class="text-danger">*</span></label>
                    <select id="industry" name="industry" class="form-select @error('industry') is-invalid @enderror" required>
                        <option value="">Select an industry</option>
                        @foreach (['Electrical', 'Plumbing', 'Construction', 'Carpentry', 'Landscaping', 'Cleaning', 'Maintenance', 'Logistics', 'Handyman', 'Other'] as $industry)
                            <option value="{{ $industry }}" @selected(old('industry') === $industry)>{{ $industry }}</option>
                        @endforeach
                    </select>
                    @error('industry') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-12">
                    <label for="address" class="form-label">Address <span class="text-muted">(optional)</span></label>
                    <textarea id="address" name="address" rows="2" class="form-control @error('address') is-invalid @enderror" autocomplete="street-address">{{ old('address') }}</textarea>
                    @error('address') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>
        </section>

        <section class="enquiry-form-section" aria-labelledby="enquiry-requirements-heading">
            <h2 id="enquiry-requirements-heading">Your requirements</h2>
            <div class="mb-3">
                <label for="requirements" class="form-label">Tell us what you need <span class="text-danger">*</span></label>
                <textarea id="requirements" name="requirements" rows="7" class="form-control @error('requirements') is-invalid @enderror" required aria-describedby="requirements-help">{{ old('requirements') }}</textarea>
                <div id="requirements-help" class="form-text">Tell us about your requirements, the work you do, or anything else you would like us to know.</div>
                @error('requirements') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div>
                <label for="documents" class="form-label">Documents <span class="text-muted">(optional)</span></label>
                <input id="documents" type="file" name="documents[]" multiple class="form-control @error('documents') is-invalid @enderror @error('documents.*') is-invalid @enderror" accept=".pdf,.doc,.docx,.xls,.xlsx,.jpg,.jpeg,.png">
                <div class="form-text">Attach up to 5 PDF, Word, Excel or image files. Each file can be up to 10MB.</div>
                @error('documents') <div class="invalid-feedback">{{ $message }}</div> @enderror
                @error('documents.*') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </section>

        <div class="enquiry-form-actions">
            <button type="submit" class="btn btn-primary">Send enquiry</button>
            <a href="{{ route('dashboard.index') }}" class="btn btn-outline-secondary">Back to dashboard</a>
        </div>
    </form>
</div>
@endsection
