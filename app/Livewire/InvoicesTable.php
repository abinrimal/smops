<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Invoice;

class InvoicesTable extends Component
{
    use WithPagination;

    public $perPage = 10;
    public $filterStatus = '';
    public $selectedInvoices = [];

    public $invoiceToDelete = null; // Add this

    public function applyFilter()
    {
        $this->resetPage();
    }

    public function promptDelete($id)
    {
        $this->invoiceToDelete = $id;
        $this->$this->dispatchBrowserEvent('show-delete-modal');

    }

    public function confirmDelete()
    {
        Invoice::findOrFail($this->invoiceToDelete)->delete();
        $this->invoiceToDelete = null;

        session()->flash('message', 'Invoice deleted successfully.');

        $this->dispatchBrowserEvent('hide-delete-modal');
    }

    public function markAsPaid($id)
    {
        $invoice = Invoice::findOrFail($id);
        $invoice->status = 'paid';
        $invoice->save();
        session()->flash('message', 'Invoice marked as paid.');
    }

    public function bulkDelete()
    {
        Invoice::whereIn('id', $this->selectedInvoices)->delete();
        $this->selectedInvoices = [];
        session()->flash('message', 'Selected invoices deleted.');
    }

    public function render()
    {
        $invoices = Invoice::with('client')
            ->when($this->filterStatus, fn($query) => $query->where('status', $this->filterStatus))
            ->latest()
            ->paginate($this->perPage);

        return view('livewire.invoices-table', compact('invoices'));
    }
}

