<div class="standard-invoice-page container-fluid py-3 py-md-4">
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="page-header d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
        <div>
            <div class="text-muted small mb-1">Invoices / Standard</div>
            <h1 class="h3 mb-1">{{ $standardInvoice->invoice_no }}</h1>
            <span class="badge text-bg-{{ $standardInvoice->status === 'paid' ? 'success' : ($standardInvoice->status === 'partial' ? 'warning' : 'secondary') }}">{{ ucfirst($standardInvoice->status) }}</span>
        </div>
        <div class="page-actions">
            <a href="{{ route('standard-invoices.index') }}" class="btn btn-outline-secondary">Back</a>
            <a href="{{ route('standard-invoices.edit', $standardInvoice) }}" class="btn btn-outline-primary">Edit</a>
            <a href="{{ route('standard-invoices.pdf', $standardInvoice) }}" class="btn btn-dark">Download PDF</a>
            <button type="button" wire:click="delete" wire:confirm="Delete this standard invoice?" class="btn btn-outline-danger">Delete</button>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-md-6">
            <div class="card h-100">
                <div class="card-header fw-semibold">Business Information</div>
                <div class="card-body">
                    @if ($profileLogo)
                        <img src="{{ asset('storage/' . ltrim(preg_replace('#^public/#', '', $profileLogo), '/')) }}" alt="Business logo" class="img-thumbnail mb-3" style="max-width: 180px; max-height: 100px; object-fit: contain;">
                    @endif
                    <div class="fw-semibold">{{ $standardInvoice->user->profile->company_name ?? $standardInvoice->user->name }}</div>
                    <div>ABN: {{ $standardInvoice->user->profile->abn ?? 'N/A' }}</div>
                    <div>Phone: {{ $standardInvoice->user->profile->phone ?? $standardInvoice->user->phone ?? 'N/A' }}</div>
                    <div>Email: {{ $standardInvoice->user->profile->email ?? $standardInvoice->user->email }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card h-100">
                <div class="card-header fw-semibold">Client</div>
                <div class="card-body">
                    <div class="fw-semibold">{{ $standardInvoice->client->company }}</div>
                    <div>Contact: {{ $standardInvoice->client->contact_person }}</div>
                    <div>ABN: {{ $standardInvoice->client->abn }}</div>
                    <div>Address: {{ $standardInvoice->client->address ?? 'N/A' }}</div>
                    <div>Email: {{ $standardInvoice->client->email ?? 'N/A' }}</div>
                    <div>Phone: {{ $standardInvoice->client->phone ?? 'N/A' }}</div>
                </div>
            </div>
        </div>
    </div>

    <section class="invoice-section mb-4" aria-labelledby="invoice-summary-heading">
        <div class="card-body">
            <h2 id="invoice-summary-heading" class="section-heading">Invoice details</h2>
            <div class="row g-3">
                <div class="col-md-4"><strong>Invoice Date:</strong> {{ $standardInvoice->invoice_date?->format('Y-m-d') }}</div>
                <div class="col-md-4"><strong>Due Date:</strong> {{ $standardInvoice->due_date?->format('Y-m-d') ?? '-' }}</div>
                <div class="col-md-4"><strong>Status:</strong> {{ ucfirst($standardInvoice->status) }}</div>
            </div>
        </div>
    </section>

    <section class="invoice-section mb-4" aria-labelledby="invoice-items-heading">
        <h2 id="invoice-items-heading" class="section-heading">What you did</h2>
        <div class="table-responsive">
                    <table class="table mb-0">
                <thead class="table-light"><tr><th>Description</th><th class="text-end">Quantity</th><th class="text-end">Rate</th><th class="text-end">Amount</th></tr></thead>
                <tbody>
                    @foreach ($standardInvoice->items as $item)
                        <tr>
                            <td>{{ $item->description }}</td>
                            <td class="text-end">{{ number_format((float) $item->quantity, 2) }}</td>
                            <td class="text-end">${{ number_format((float) $item->rate, 2) }}</td>
                            <td class="text-end">${{ number_format((float) $item->amount, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="card-body">
            <div class="row justify-content-end">
                <div class="col-md-5 col-lg-4">
                    <div class="d-flex justify-content-between border-bottom py-2"><span>Subtotal</span><strong>${{ number_format((float) $standardInvoice->sub_total, 2) }}</strong></div>
                    <div class="d-flex justify-content-between border-bottom py-2"><span>GST ({{ number_format((float) $standardInvoice->tax_rate, 2) }}%)</span><strong>${{ number_format((float) $standardInvoice->tax_amount, 2) }}</strong></div>
                    <div class="d-flex justify-content-between py-2 fs-5"><span>Total</span><strong>${{ number_format((float) $standardInvoice->total, 2) }}</strong></div>
                </div>
            </div>
        </div>
    </section>

    @if ($standardInvoice->note)
        <div class="card"><div class="card-header fw-semibold">Note</div><div class="card-body">{!! nl2br(e($standardInvoice->note)) !!}</div></div>
    @endif
</div>
