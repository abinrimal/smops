<div class="customer-form">
    <section class="customer-form-section" aria-labelledby="customer-details-heading">
        <h2 id="customer-details-heading" class="customer-section-heading">Customer details</h2>
        <div class="row g-3">
            <div class="col-md-6">
                <label for="contact_person" class="form-label">Contact person</label>
                <input type="text" name="contact_person" id="contact_person" class="form-control @error('contact_person') is-invalid @enderror" value="{{ old('contact_person', $client->contact_person ?? '') }}" required>
                @error('contact_person') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6">
                <label for="company" class="form-label">Customer or business name</label>
                <input type="text" name="company" id="company" class="form-control @error('company') is-invalid @enderror" value="{{ old('company', $client->company ?? '') }}" required>
                @error('company') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6">
                <label for="abn" class="form-label">ABN</label>
                <input type="text" name="abn" id="abn" class="form-control @error('abn') is-invalid @enderror" value="{{ old('abn', $client->abn ?? '') }}">
                @error('abn') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6">
                <label for="phone" class="form-label">Phone</label>
                <input type="text" name="phone" id="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone', $client->phone ?? '') }}" required>
                @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>
    </section>

    <section class="customer-form-section" aria-labelledby="customer-contact-heading">
        <h2 id="customer-contact-heading" class="customer-section-heading">Contact</h2>
        <div class="row g-3">
            <div class="col-md-6">
                <label for="email" class="form-label">Email</label>
                <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $client->email ?? '') }}">
                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6">
                <label for="website" class="form-label">Website</label>
                <input type="url" name="website" id="website" class="form-control @error('website') is-invalid @enderror" value="{{ old('website', $client->website ?? '') }}">
                @error('website') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>
    </section>

    <section class="customer-form-section" aria-labelledby="customer-address-heading">
        <h2 id="customer-address-heading" class="customer-section-heading">Address and logo</h2>
        <div class="row g-3">
            <div class="col-md-12">
                <label for="address" class="form-label">Address</label>
                <textarea name="address" id="address" class="form-control @error('address') is-invalid @enderror" rows="3" required>{{ old('address', $client->address ?? '') }}</textarea>
                @error('address') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-12">
                <label for="logo" class="form-label">Logo</label>
                <input type="file" name="logo" id="logo" class="form-control @error('logo') is-invalid @enderror" accept="image/*">
                @error('logo') <div class="invalid-feedback">{{ $message }}</div> @enderror
                @if(!empty($client->logo))
                    <div class="mt-3">
                        <p class="mb-1">Current logo</p>
                        <img src="{{ asset('storage/' . $client->logo) }}" alt="{{ $client->company }} logo" class="img-thumbnail" height="80">
                    </div>
                @endif
            </div>
        </div>
    </section>
</div>
