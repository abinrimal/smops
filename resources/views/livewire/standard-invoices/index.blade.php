<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Standard Invoices</h1>
        <a href="{{ route('standard-invoices.create') }}" class="btn btn-primary">Create Standard Invoice</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span class="fw-semibold">Invoice List</span>
            <select wire:model.live="filterStatus" class="form-select" style="max-width: 160px;">
                <option value="">All statuses</option>
                <option value="due">Due</option>
                <option value="partial">Partial</option>
                <option value="paid">Paid</option>
            </select>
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
                            <td class="fw-semibold">{{ $invoice->invoice_no }}</td>
                            <td>{{ $invoice->client->company }}</td>
                            <td>{{ $invoice->invoice_date?->format('Y-m-d') }}</td>
                            <td>{{ $invoice->due_date?->format('Y-m-d') ?? '-' }}</td>
                            <td class="text-end">${{ number_format((float) $invoice->total, 2) }}</td>
                            <td><span class="badge text-bg-{{ $invoice->status === 'paid' ? 'success' : ($invoice->status === 'partial' ? 'warning' : 'secondary') }}">{{ ucfirst($invoice->status) }}</span></td>
                            <td class="text-end">
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('standard-invoices.show', $invoice) }}" class="btn btn-outline-secondary">View</a>
                                    <a href="{{ route('standard-invoices.edit', $invoice) }}" class="btn btn-outline-primary">Edit</a>
                                    <a href="{{ route('standard-invoices.pdf', $invoice) }}" class="btn btn-outline-dark">PDF</a>
                                    <button type="button" wire:click="delete({{ $invoice->id }})" wire:confirm="Delete this standard invoice?" class="btn btn-outline-danger">Delete</button>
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
            <div class="card-footer">{{ $invoices->links() }}</div>
        @endif
    </div>
</div>
