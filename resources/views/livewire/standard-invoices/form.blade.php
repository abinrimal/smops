<div class="standard-invoice-page container-fluid py-3 py-md-4">
    <div class="page-header d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
        <div>
            <div class="text-muted small mb-1">Invoices / Standard</div>
            <h1 class="h3 mb-1">{{ $isEdit ? 'Edit Standard Invoice' : 'Create Standard Invoice' }}</h1>
            @if ($isEdit)
                <div class="text-muted">{{ $standardInvoice->invoice_no }}</div>
            @else
                <div class="text-muted">Invoice number will be generated automatically.</div>
            @endif
        </div>
        <a href="{{ route('standard-invoices.index') }}" class="btn btn-outline-secondary">Cancel</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form wire:submit="save">
        <section class="invoice-section mb-4" aria-labelledby="invoice-details-heading">
            <h2 id="invoice-details-heading" class="section-heading">1. Customer and invoice details</h2>
            <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Invoice Number</label>
                        <input type="text" class="form-control" value="{{ $isEdit ? $standardInvoice->invoice_no : 'Generated on save' }}" readonly>
                    </div>
                    <div class="col-md-4">
                        <label for="invoice_date" class="form-label">Invoice Date</label>
                        <input id="invoice_date" type="date" wire:model="invoice_date" class="form-control @error('invoice_date') is-invalid @enderror">
                        @error('invoice_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-4">
                        <label for="due_date" class="form-label">Due Date</label>
                        <input id="due_date" type="date" wire:model="due_date" class="form-control @error('due_date') is-invalid @enderror">
                        @error('due_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="client_id" class="form-label">Customer</label>
                        <select id="client_id" wire:model="client_id" class="form-select @error('client_id') is-invalid @enderror">
                            <option value="">Select client</option>
                            @foreach ($clients as $client)
                                <option value="{{ $client->id }}">{{ $client->company }}</option>
                            @endforeach
                        </select>
                        @error('client_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-3">
                        <label for="tax_rate" class="form-label">GST (%)</label>
                        <input id="tax_rate" type="number" min="0" max="100" step="0.01" wire:model.live="tax_rate" class="form-control @error('tax_rate') is-invalid @enderror">
                        @error('tax_rate') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    @if ($isEdit)
                        <div class="col-md-3">
                            <label for="status" class="form-label">Status</label>
                            <select id="status" wire:model="status" class="form-select @error('status') is-invalid @enderror">
                                <option value="due">Due</option>
                                <option value="partial">Partial</option>
                                <option value="paid">Paid</option>
                            </select>
                            @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    @endif
                    <div class="col-12">
                        <label for="note" class="form-label">Note</label>
                        <textarea id="note" wire:model="note" rows="3" class="form-control @error('note') is-invalid @enderror"></textarea>
                        @error('note') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
            </div>
        </section>

        <section class="invoice-section standard-invoice-items mb-4" aria-labelledby="line-items-heading">
            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-3">
                <div>
                    <h2 id="line-items-heading" class="section-heading mb-1">2. What did you do?</h2>
                    <p class="text-muted mb-0">Add each job or service as a separate line.</p>
                </div>
                <button type="button" wire:click="addItem" class="btn btn-outline-primary">+ Add item</button>
            </div>
            <div class="table-responsive">
                <table class="table mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Description</th>
                            <th style="width: 130px;">Quantity</th>
                            <th style="width: 150px;">Rate</th>
                            <th style="width: 150px;">Amount</th>
                            <th style="width: 90px;"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($items as $index => $item)
                            <tr wire:key="standard-invoice-item-{{ $index }}">
                                <td data-label="Description" class="item-description">
                                    <label for="item-description-{{ $index }}" class="visually-hidden">Description</label>
                                    <input id="item-description-{{ $index }}" type="text" wire:model.live="items.{{ $index }}.description" class="form-control @error('items.' . $index . '.description') is-invalid @enderror">
                                    @error('items.' . $index . '.description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </td>
                                <td data-label="Quantity">
                                    <label for="item-quantity-{{ $index }}" class="visually-hidden">Quantity</label>
                                    <input id="item-quantity-{{ $index }}" type="number" min="0.01" step="0.01" wire:model.live="items.{{ $index }}.quantity" class="form-control @error('items.' . $index . '.quantity') is-invalid @enderror">
                                    @error('items.' . $index . '.quantity') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </td>
                                <td data-label="Rate">
                                    <label for="item-rate-{{ $index }}" class="visually-hidden">Rate</label>
                                    <input id="item-rate-{{ $index }}" type="number" min="0" step="0.01" wire:model.live="items.{{ $index }}.rate" class="form-control @error('items.' . $index . '.rate') is-invalid @enderror">
                                    @error('items.' . $index . '.rate') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </td>
                                <td data-label="Amount" class="item-amount text-end">${{ number_format((float) ($item['amount'] ?? 0), 2) }}</td>
                                <td data-label="" class="item-action text-center">
                                    <button type="button" wire:click="removeItem({{ $index }})" class="btn btn-sm btn-outline-danger" @disabled(count($items) === 1)>Remove item</button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>

        <section class="row justify-content-end mb-4" aria-labelledby="totals-heading">
            <div class="col-md-5 col-lg-4">
                <div class="total-summary">
                    <h2 id="totals-heading" class="section-heading">3. Total</h2>
                <div class="d-flex justify-content-between border-bottom py-2">
                    <span>Subtotal</span><strong>${{ number_format($this->subtotal, 2) }}</strong>
                </div>
                <div class="d-flex justify-content-between border-bottom py-2">
                    <span>GST ({{ number_format((float) ($tax_rate ?: 0), 2) }}%)</span><strong>${{ number_format($this->taxAmount, 2) }}</strong>
                </div>
                <div class="d-flex justify-content-between py-2 grand-total">
                    <span>Total</span><strong>${{ number_format($this->total, 2) }}</strong>
                </div>
                </div>
            </div>
        </section>

        <div class="page-actions">
            <button type="submit" class="btn btn-primary">{{ $isEdit ? 'Save Changes' : 'Save Invoice' }}</button>
            <a href="{{ route('standard-invoices.index') }}" class="btn btn-outline-secondary">Cancel</a>
        </div>
    </form>
</div>
