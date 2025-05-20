<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="mb-4">All Invoices</h1>
        <a  class="btn btn-primary" href="{{route('invoices.create')}}">Add +</a>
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
    <div class="d-flex align-items-center gap-3 mb-4">
        <select class="form-select w-auto" wire:model="perPage">
            <option value="10">10</option>
            <option value="23">23</option>
            <option value="50">50</option>
        </select>

        <select class="form-select w-auto" wire:model="filterStatus">
            <option value="">All</option>
            <option value="due">Due</option>
            <option value="paid">Paid</option>
        </select>

        <button class="btn btn-primary" wire:click="applyFilter">Filter</button>
    </div>

    {{-- Table --}}
    <div class="table-responsive shadow-sm border rounded">
        <table class="table table-bordered table-hover align-middle mb-0">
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
                        <td>
                            <input type="checkbox" wire:model="selectedInvoices" value="{{ $invoice->id }}">
                        </td>
                        <td>
                            <strong>#{{ $invoice->invoice_no }}</strong><br>
                            <small>{{ \Carbon\Carbon::parse($invoice->invoice_date)->format('M d, Y') }}</small><br>
                            <small class="text-primary">To: {{ $invoice->client->company ?? 'Unknown Client' }}</small>
                        </td>
                        <td>
                            @if ($invoice->status === 'paid')
                                <span class="d-inline-flex align-items-center px-2 py-1 rounded small fw-medium bg-success text-light">Paid</span>
                            @else
                                <span class="d-inline-flex align-items-center px-2 py-1 rounded small fw-medium bg-warning text-dark">Due</span>
                                <br>
                                <small class="text-muted">Due: {{ \Carbon\Carbon::parse($invoice->due_date)->format('M d, Y') }}</small>
                            @endif
                        </td>
                        <td>${{ number_format($invoice->total, 2) }}</td>
                        <td>
                            <a target="_blank" href="{{ route('invoices.pdf', $invoice->id) }}" class="btn btn-sm btn-outline-primary">PDF</a>
                            <a href="{{ route('invoices.edit', $invoice->id) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                            <button class="btn btn-sm btn-danger mt-1" wire:click="promptDelete({{ $invoice->id }})">Delete</button>
                            <button class="btn btn-sm btn-success mt-1" wire:click="markAsPaid({{ $invoice->id }})">Mark as Paid</button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted">No invoices found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Bulk Actions --}}
    <div class="mt-4">
        <button class="btn btn-danger" wire:click="bulkDelete" {{ empty($selectedInvoices) ? 'disabled' : '' }}>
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
                    <button type="button" class="btn btn-danger" wire:click="confirmDelete">Yes, Delete</button>
                </div>
            </div>
        </div>
    </div>


</div>

{{-- Modal Events --}}
@push('scripts')
<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Bootstrap JS Bundle (includes Popper and Modal) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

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




