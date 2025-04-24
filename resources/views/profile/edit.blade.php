@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Edit Profile</h2>

    @if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="row">
            <div class="col-md-6">
                <div class="form-group mb-3">
                    <label for="company_name">Company Name</label>
                    <input type="text" name="company_name" class="form-control" id="company_name" value="{{ old('company_name', $profile->company_name) }}">
                </div>
                <div class="form-group mb-3">
                    <label for="abn">ABN</label>
                    <input type="text" name="abn" class="form-control" id="abn" value="{{ old('abn', $profile->abn) }}">
                </div>
                <div class="form-group mb-3">
                    <label for="phone">Phone</label>
                    <input type="text" name="phone" class="form-control" id="phone" value="{{ old('phone', $profile->phone) }}">
                </div>
                <div class="form-group mb-3">
                    <label for="website">Website</label>
                    <input type="url" name="website" class="form-control" id="website" value="{{ old('website', $profile->website) }}">
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group mb-3">
                    <label for="account_name">Account Name</label>
                    <input type="text" name="account_name" class="form-control" id="account_name" value="{{ old('account_name', $profile->account_name) }}">
                </div>
                <div class="form-group mb-3">
                    <label for="bsb">BSB</label>
                    <input type="text" name="bsb" class="form-control" id="bsb" value="{{ old('bsb', $profile->bsb) }}">
                </div>
                <div class="form-group mb-3">
                    <label for="account_number">Account Number</label>
                    <input type="text" name="account_number" class="form-control" id="account_number" value="{{ old('account_number', $profile->account_number) }}">
                </div>
                <div class="form-group mb-3">
                    <label for="pay_id">Pay ID</label>
                    <input type="text" name="pay_id" class="form-control" id="pay_id" value="{{ old('pay_id', $profile->pay_id) }}">
                </div>

                <div class="form-group mb-3">
                    <label for="logo">Logo</label>
                    <input type="file" name="logo" class="form-control-file" id="logo">
                    @if($profile->logo)
                        <div class="mt-2">
                            <img src="{{ asset('storage/' . $profile->logo) }}" alt="Logo" class="img-fluid" style="max-width: 150px;">
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <button type="submit" class="btn btn-primary">Update Profile</button>
    </form>
</div>
@endsection
