<div class="row">
    <div class="col-md-6 mb-3">
        <label for="contact_person" class="form-label">Contact Person</label>
        <input type="text" name="contact_person" id="contact_person" class="form-control" value="{{ old('contact_person', $client->contact_person ?? '') }}">
    </div>
    <div class="col-md-6 mb-3">
        <label for="company" class="form-label">Company</label>
        <input type="text" name="company" id="company" class="form-control" value="{{ old('company', $client->company ?? '') }}">
    </div>
    <div class="col-md-6 mb-3">
        <label for="abn" class="form-label">ABN</label>
        <input type="text" name="abn" id="abn" class="form-control" value="{{ old('abn', $client->abn ?? '') }}">
    </div>
    <div class="col-md-6 mb-3">
        <label for="phone" class="form-label">Phone</label>
        <input type="text" name="phone" id="phone" class="form-control" value="{{ old('phone', $client->phone ?? '') }}">
    </div>
    <div class="col-md-6 mb-3">
        <label for="email" class="form-label">Email</label>
        <input type="email" name="email" id="email" class="form-control" value="{{ old('email', $client->email ?? '') }}">
    </div>
    <div class="col-md-6 mb-3">
        <label for="website" class="form-label">Website</label>
        <input type="url" name="website" id="website" class="form-control" value="{{ old('website', $client->website ?? '') }}">
    </div>
    <div class="col-md-12 mb-3">
        <label for="address" class="form-label">Address</label>
        <textarea name="address" id="address" class="form-control">{{ old('address', $client->address ?? '') }}</textarea>
    </div>
    <div class="col-md-12 mb-3">
        <label for="logo" class="form-label">Logo</label>
        <input type="file" name="logo" id="logo" class="form-control">
        @if(!empty($client->logo))
            <div class="mt-2">
                <img src="{{ asset('storage/' . $client->logo) }}" alt="Client Logo" height="60">
            </div>
        @endif
    </div>
</div>
