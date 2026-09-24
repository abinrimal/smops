<?php

namespace App\Http\Controllers;

use App\Models\StandardInvoice;
use Barryvdh\DomPDF\PDF;
use Illuminate\Support\Facades\Auth;

class StandardInvoicePdfController extends Controller
{
    public function __invoke(StandardInvoice $standardInvoice)
    {
        abort_unless($standardInvoice->user_id === Auth::id(), 404);

        $standardInvoice->load(['client', 'user.profile', 'items']);
        $pdf = app(PDF::class)->loadView('standard-invoices.pdf', [
            'invoice' => $standardInvoice,
            'profileLogo' => $standardInvoice->user->profile?->logo,
        ]);

        return $pdf->stream('standard-invoice_' . $standardInvoice->invoice_no . '.pdf');
    }
}
