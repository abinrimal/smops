<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Invoice;
use Illuminate\Support\Facades\Auth;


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
        $invoice = Invoice::where('id', $this->invoiceToDelete)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $invoice->delete();
        $this->invoiceToDelete = null;

        session()->flash('message', 'Invoice deleted successfully.');
        $this->dispatchBrowserEvent('hide-delete-modal');
    }


    public function markAsPaid($id)
    {
        $invoice = Invoice::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $invoice->status = 'paid';
        $invoice->save();

        session()->flash('message', 'Invoice marked as paid.');
    }


    public function bulkDelete()
    {
        Invoice::whereIn('id', $this->selectedInvoices)
            ->where('user_id', Auth::id())
            ->delete();

        $this->selectedInvoices = [];
        session()->flash('message', 'Selected invoices deleted.');
    }

    public function render()
    {
        $invoices = Invoice::with('client')
            ->where('user_id', Auth::id()) // Only fetch invoices of logged-in user
            ->when($this->filterStatus, fn($query) => $query->where('status', $this->filterStatus))
            ->latest()
            ->paginate($this->perPage);

        return view('livewire.invoices-table', compact('invoices'));
    }

}

