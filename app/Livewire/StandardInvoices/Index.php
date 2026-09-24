<?php

namespace App\Livewire\StandardInvoices;

use App\Models\StandardInvoice;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public $filterStatus = '';

    public function updatedFilterStatus(): void
    {
        $this->resetPage();
    }

    public function delete(int $id): void
    {
        StandardInvoice::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail()
            ->delete();

        session()->flash('success', 'Standard invoice deleted successfully.');
    }

    public function render()
    {
        $invoices = StandardInvoice::with('client')
            ->where('user_id', Auth::id())
            ->when($this->filterStatus, fn ($query) => $query->where('status', $this->filterStatus))
            ->latest('invoice_date')
            ->latest('id')
            ->paginate(10);

        return view('livewire.standard-invoices.index', compact('invoices'))
            ->layout('layouts.app');
    }
}
