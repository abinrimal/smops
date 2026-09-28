<?php

namespace App\Livewire\StandardInvoices;

use App\Models\StandardInvoice;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Show extends Component
{
    public StandardInvoice $standardInvoice;

    public function mount(StandardInvoice $standardInvoice): void
    {
        abort_unless($standardInvoice->user_id === Auth::id(), 404);
        $this->standardInvoice = $standardInvoice->load(['client', 'user.profile', 'items']);
    }

    public function delete()
    {
        abort_unless($this->standardInvoice->user_id === Auth::id(), 404);
        $this->standardInvoice->delete();

        session()->flash('success', 'Standard invoice deleted successfully.');

        return $this->redirectRoute('standard-invoices.index');
    }

    public function render()
    {
        return view('livewire.standard-invoices.show', [
            'profileLogo' => $this->standardInvoice->user->profile?->logo,
        ])
            ->layout('layouts.app');
    }
}
