<div class="hourly-invoice-page container-fluid py-3 py-md-4">
    <div class="page-header d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
        <div>
            <div class="text-muted small mb-1">Invoices / Hourly</div>
            <h1 class="h3 mb-1">Hourly Invoices</h1>
            <p class="text-muted mb-0">Track time-based work and see what is paid or still due.</p>
        </div>
        <a class="btn btn-primary" href="{{ route('invoices.create') }}">+ Create Hourly Invoice</a>
    </div>
    {{-- Alerts --}}
    @if (session()->has('message'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('message') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Filters --}}
    <div class="invoice-section mb-4">
        <div class="row g-3 align-items-end">
        <div class="col-sm-auto">
        <label for="hourly-per-page" class="form-label">Invoices per page</label>
        <select id="hourly-per-page" class="form-select" wire:model="perPage">
            <option value="10">10</option>
            <option value="23">23</option>
            <option value="50">50</option>
        </select>
        </div>
        <div class="col-sm-auto">
        <label for="hourly-status" class="form-label">Status</label>
        <select id="hourly-status" class="form-select" wire:model="filterStatus">
            <option value="">All</option>
            <option value="due">Due</option>
            <option value="paid">Paid</option>
        </select>
        </div>
        <div class="col-sm-auto">
        <button class="btn btn-outline-primary" wire:click="applyFilter">Apply filter</button>
        </div>
        </div>
    </div>

    {{-- Table --}}
    <div class="invoice-section table-responsive hourly-invoice-list">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Invoice</th>
                    <th>Status</th>
                    <th>Amount</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($invoices as $invoice)
                    <tr>
                        <td data-label="Select">
                            <label class="visually-hidden" for="invoice-select-{{ $invoice->id }}">Select invoice {{ $invoice->invoice_no }}</label>
                            <input id="invoice-select-{{ $invoice->id }}" type="checkbox" wire:model="selectedInvoices" value="{{ $invoice->id }}">
                        </td>
                        <td data-label="Invoice">
                            <strong>#{{ $invoice->invoice_no }}</strong><br>
                            <small>{{ \Carbon\Carbon::parse($invoice->invoice_date)->format('d/m/Y') }}</small><br>
                            <small class="text-primary">Customer: {{ $invoice->client->company ?? 'Unknown Customer' }}</small>
                        </td>
                        <td data-label="Status">
                            @if ($invoice->status === 'paid')
                                <span class="badge text-bg-success">Paid</span>
                            @else
                                <span class="badge text-bg-warning">Due</span>
                                <br>
                                <small class="text-muted">Due: {{ \Carbon\Carbon::parse($invoice->due_date)->format('M d, Y') }}</small>
                            @endif
                        </td>
                        <td data-label="Amount">${{ number_format($invoice->total, 2) }}</td>
                        <td data-label="Actions">
                            <a target="_blank" rel="noopener" href="{{ route('invoices.pdf', $invoice->id) }}" class="btn btn-sm btn-outline-dark">Download PDF</a>
                            <a href="{{ route('invoices.edit', $invoice->id) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                            <button class="btn btn-sm btn-outline-danger mt-1" wire:click="promptDelete({{ $invoice->id }})">Delete</button>
                            <button class="btn btn-sm btn-outline-success mt-1" wire:click="markAsPaid({{ $invoice->id }})">Mark as paid</button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">You don't have any hourly invoices yet. Create your first invoice to get started.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Bulk Actions --}}
    <div class="page-actions mt-4">
        <button class="btn btn-outline-danger" wire:click="bulkDelete" {{ empty($selectedInvoices) ? 'disabled' : '' }}>
            Bulk Delete Selected
        </button>
    </div>

    {{-- Pagination --}}
    <div class="mt-4">
        {{ $invoices->links('pagination::bootstrap-5') }}
    </div>

    {{-- Delete Confirmation Modal --}}
    <div wire:ignore.self class="modal fade" id="deleteConfirmModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Confirm Deletion</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    Are you sure you want to delete this invoice?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-danger" wire:click="confirmDelete">Yes, delete invoice</button>
                </div>
            </div>
        </div>
    </div>


</div>

{{-- Modal Events --}}
@push('scripts')
<script>
    document.addEventListener('livewire:init', () => {
        window.Livewire.on('show-delete-modal', () => {
            let modal = new bootstrap.Modal(document.getElementById('deleteConfirmModal'));
            modal.show();
        });

        window.Livewire.on('hide-delete-modal', () => {
            let modal = bootstrap.Modal.getInstance(document.getElementById('deleteConfirmModal'));
            if (modal) modal.hide();
        });
    });
</script>
@endpush




