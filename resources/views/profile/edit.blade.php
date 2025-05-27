@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h2 class="mb-4">Edit Profile</h2>

    @if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" id="profileForm">
        @csrf
        @method('PUT')

        <div class="row g-4">
            <!-- Left Column -->
            <div class="col-md-6">
                <div class="mb-3">
                    <label for="company_name" class="form-label">Company Name</label>
                    <input type="text" name="company_name" class="form-control" id="company_name" 
                        value="{{ old('company_name', $profile->company_name) }}" placeholder="Enter your company name">
                </div>

                <div class="mb-3">
                    <label for="abn" class="form-label">ABN 
                        <small class="text-muted">(Australian Business Number)</small>
                    </label>
                    <input type="text" name="abn" class="form-control" id="abn" 
                        value="{{ old('abn', $profile->abn) }}" placeholder="e.g. 123 456 789">
                    <small class="form-text text-muted">ABN must be 11 digits.</small>
                </div>

                <div class="mb-3">
                    <label for="phone" class="form-label">Phone</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-telephone"></i></span>
                        <input type="text" name="phone" class="form-control" id="phone" 
                            value="{{ old('phone', $profile->phone) }}" placeholder="Enter phone number">
                    </div>
                </div>

                <div class="mb-3">
                    <label for="website" class="form-label">Website</label>
                    <input type="url" name="website" class="form-control" id="website" 
                        value="{{ old('website', $profile->website) }}" placeholder="https://example.com">
                </div>
                <div class="mb-3">
                    <label for="address" class="form-label">Address</label>
                    <input type="text" name="address" class="form-control" id="address" 
                        value="{{ old('address', $profile->address) }}" placeholder="217 Miller Street,North Sydney, NSW, Australia">
                </div>
            </div>

            <!-- Right Column -->
            <div class="col-md-6">
                <div class="mb-3">
                    <label for="account_name" class="form-label">Account Name</label>
                    <input type="text" name="account_name" class="form-control" id="account_name" 
                        value="{{ old('account_name', $profile->account_name) }}" placeholder="Account holder's name">
                </div>

                <div class="mb-3">
                    <label for="bsb" class="form-label">BSB</label>
                    <input type="text" name="bsb" class="form-control" id="bsb" 
                        value="{{ old('bsb', $profile->bsb) }}" placeholder="e.g. 123-456">
                    <small class="form-text text-muted">6-digit Bank State Branch number</small>
                </div>

                <div class="mb-3">
                    <label for="account_number" class="form-label">Account Number</label>
                    <input type="text" name="account_number" class="form-control" id="account_number" 
                        value="{{ old('account_number', $profile->account_number) }}" placeholder="Bank account number">
                </div>

                <div class="mb-3">
                    <label for="pay_id" class="form-label">Pay ID</label>
                    <input type="text" name="pay_id" class="form-control" id="pay_id" 
                        value="{{ old('pay_id', $profile->pay_id) }}" placeholder="Optional">
                </div>

                <div class="mb-3">
                    <label for="logo" class="form-label">Logo</label>
                    <input type="file" name="logo" class="form-control" id="logo" accept="image/*">
                    <small class="form-text text-muted">Max size 2MB. Allowed types: jpg, png, gif.</small>

                    <div class="mt-3">
                        @if($profile->logo)
                            <img src="{{ asset('storage/' . $profile->logo) }}" alt="Logo" class="img-thumbnail" id="logoPreview" style="max-width: 150px;">
                        @else
                            <img src="{{ asset('default-logo.png') }}" alt="Default Logo" class="img-thumbnail" id="logoPreview" style="max-width: 150px; display:none;">
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-4 text-center">
            <button type="submit" class="btn btn-primary btn-lg px-5">Update Profile</button>
        </div>
    </form>
</div>

{{-- Add Bootstrap Icons CDN (if not already included) --}}
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

{{-- JS for live logo preview --}}
<script>
    document.getElementById('logo').addEventListener('change', function(event) {
        const [file] = event.target.files;
        if (file) {
            const preview = document.getElementById('logoPreview');
            preview.src = URL.createObjectURL(file);
            preview.style.display = 'block';
        }
    });
</script>
@endsection
