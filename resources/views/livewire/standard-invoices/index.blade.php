<div class="standard-invoice-page container-fluid py-3 py-md-4">
    <div class="page-header d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
        <div>
            <div class="text-muted small mb-1">Invoices</div>
            <h1 class="h3 mb-1">Standard Invoices</h1>
            <p class="text-muted mb-0">Create and manage simple customer invoices.</p>
        </div>
        <a href="{{ route('standard-invoices.create') }}" class="btn btn-primary">+ Create Standard Invoice</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="invoice-section">
        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-3">
            <h2 class="h5 mb-0">Your invoices</h2>
            <div class="d-flex align-items-center gap-2">
                <label for="standard-invoice-status" class="form-label mb-0 text-nowrap">Show</label>
                <select id="standard-invoice-status" wire:model.live="filterStatus" class="form-select">
                <option value="">All statuses</option>
                <option value="due">Due</option>
                <option value="partial">Partial</option>
                <option value="paid">Paid</option>
                </select>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Invoice Number</th>
                        <th>Client</th>
                        <th>Invoice Date</th>
                        <th>Due Date</th>
                        <th class="text-end">Total</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($invoices as $invoice)
                        <tr>
                            <td data-label="Invoice number" class="fw-semibold">{{ $invoice->invoice_no }}</td>
                            <td data-label="Customer">{{ $invoice->client->company }}</td>
                            <td data-label="Invoice date">{{ $invoice->invoice_date?->format('d/m/Y') }}</td>
                            <td data-label="Due date">{{ $invoice->due_date?->format('d/m/Y') ?? '-' }}</td>
                            <td data-label="Total" class="text-end">${{ number_format((float) $invoice->total, 2) }}</td>
                            <td data-label="Status"><span class="badge text-bg-{{ $invoice->status === 'paid' ? 'success' : ($invoice->status === 'partial' ? 'warning' : 'secondary') }}">{{ ucfirst($invoice->status) }}</span></td>
                            <td data-label="Actions" class="text-end">
                                <div class="d-flex flex-wrap justify-content-end gap-2">
                                    <a href="{{ route('standard-invoices.show', $invoice) }}" class="btn btn-sm btn-outline-secondary">View</a>
                                    <a href="{{ route('standard-invoices.edit', $invoice) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                                    <a href="{{ route('standard-invoices.pdf', $invoice) }}" class="btn btn-sm btn-outline-dark">Download PDF</a>
                                    <button type="button" wire:click="delete({{ $invoice->id }})" wire:confirm="Delete this standard invoice?" class="btn btn-sm btn-outline-danger">Delete</button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center py-4 text-muted">No standard invoices found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($invoices->hasPages())
            <div class="pt-3">{{ $invoices->links() }}</div>
        @endif
    </div>
</div>
