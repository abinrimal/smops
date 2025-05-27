<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreInvoiceRequest;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use Barryvdh\DomPDF\PDF;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class InvoiceController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('view invoice');

        $query = Invoice::query()->with('client');

        // Role-based access
        if (Auth::user()->hasRole('staff')) {
            $query->where('user_id', Auth::id());
        }

        if ($request->search) {
            $query->where('invoice_no', 'like', '%' . $request->search . '%');
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        $invoices = $query->orderBy('id', 'desc')->paginate(10);
        return view('invoices.index', compact('invoices'));
    }

    public function create()
    {
        $this->authorize('create invoice');

        $user = Auth::user();

        // Check if profile exists and has required fields filled
        if (!$user->profile) {
        return redirect()->route('profile.edit')
            ->with('error', 'Please complete your profile (e.g., logo and address) before creating an invoice.');
        }

        $clients = $user->clients()->get();

        return view('invoices.create', compact('clients'));
    }

    public function store(StoreInvoiceRequest $request)
    {
        $this->authorize('create invoice');

        DB::beginTransaction();

        try {
            $items = $request->input('items');
            $normalizedItems = collect($items)->map(function ($item) {
                $hasRateAndHours = isset($item['total_hours'], $item['rate']) &&
                    is_numeric($item['total_hours']) && is_numeric($item['rate']);

                $amount = isset($item['amount']) && is_numeric($item['amount'])
                    ? floatval($item['amount'])
                    : ($hasRateAndHours ? floatval($item['total_hours']) * floatval($item['rate']) : 0);

                return [
                    'name'        => $item['name'] ?? '-',
                    'description' => $item['description'] ?? '-',
                    'date'        => $item['date'] ?? null,
                    'start_time'  => !empty($item['start_time']) ? $item['start_time'] . ':00' : null,
                    'end_time'    => !empty($item['end_time']) ? $item['end_time'] . ':00' : null,
                    'total_hours' => $item['total_hours'] ?? null,
                    'rate'        => $item['rate'] ?? null,
                    'amount'      => $amount,
                ];
            });

            $subTotal = $normalizedItems->sum('amount');
            $taxRate = $request->input('tax_rate', 0);
            $taxAmount = ($taxRate / 100) * $subTotal;
            $total = $subTotal + $taxAmount;

            $invoice = Invoice::create([
                'invoice_no'   => $request->invoice_no,
                'invoice_date' => $request->invoice_date,
                'due_date'     => $request->due_date,
                'period_from'  => $request->period_from,
                'period_to'    => $request->period_to,
                'client_id'    => $request->client_id,
                'user_id'      => Auth::id(),
                'sub_total'    => $subTotal,
                'tax_rate'     => $taxRate,
                'tax_amount'   => $taxAmount,
                'total'        => $total,
                'status'       => 'due',
                'note'         => $request->note ?? null,
            ]);

            foreach ($normalizedItems as $item) {
                InvoiceItem::create(array_merge($item, ['invoice_id' => $invoice->id]));
            }

            DB::commit();
            return redirect()->route('invoices.index')->with('success', 'Invoice created successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Something went wrong: ' . $e->getMessage()]);
        }
    }

    public function markPaid($id)
    {
        $invoice = Invoice::findOrFail($id);

        // Admin or Account can mark any invoice
        if (Auth::user()->hasAnyRole(['admin', 'account']) || $invoice->user_id === Auth::id()) {
            $invoice->update(['status' => 'paid']);
            return redirect()->route('invoices.index')->with('success', 'Invoice marked as paid!');
        }

        return redirect()->route('invoices.index')->with('error', 'Unauthorized.');
    }

    public function edit($id)
    {
        $invoice = Invoice::findOrFail($id);

        if (!Auth::user()->hasRole('admin') && $invoice->user_id !== Auth::id()) {
            return redirect()->route('invoices.index')->with('error', 'Unauthorized.');
        }

        $clients = Auth::user()->clients()->get();
        return view('invoices.edit', compact('invoice', 'clients'));
    }

    public function update(StoreInvoiceRequest $request, $id)
    {
        $invoice = Invoice::findOrFail($id);

        if (!Auth::user()->hasRole('admin') && $invoice->user_id !== Auth::id()) {
            return redirect()->route('invoices.index')->with('error', 'Unauthorized.');
        }

        try {
            $items = $request->input('items');

            $normalizedItems = collect($items)->map(function ($item) {
                $hasRateAndHours = isset($item['rate'], $item['total_hours']) &&
                    is_numeric($item['rate']) && is_numeric($item['total_hours']);

                $amount = isset($item['amount']) && is_numeric($item['amount'])
                    ? floatval($item['amount'])
                    : ($hasRateAndHours ? floatval($item['rate']) * floatval($item['total_hours']) : 0);

                return [
                    'name'        => $item['name'] ?? '-',
                    'description' => $item['description'] ?? '-',
                    'date'        => $item['date'] ?? null,
                    'start_time'  => !empty($item['start_time']) ? $item['start_time'] . ':00' : null,
                    'end_time'    => !empty($item['end_time']) ? $item['end_time'] . ':00' : null,
                    'total_hours' => $item['total_hours'] ?? null,
                    'rate'        => $item['rate'] ?? null,
                    'amount'      => $amount,
                ];
            });

            $subTotal = $normalizedItems->sum('amount');
            $taxRate = $request->input('tax_rate', 0);
            $taxAmount = ($taxRate / 100) * $subTotal;
            $total = $subTotal + $taxAmount;

            $invoice->update([
                'invoice_no'   => $request->invoice_no,
                'invoice_date' => $request->invoice_date,
                'due_date'     => $request->due_date,
                'period_from'  => $request->period_from,
                'period_to'    => $request->period_to,
                'client_id'    => $request->client_id,
                'sub_total'    => $subTotal,
                'tax_rate'     => $taxRate,
                'tax_amount'   => $taxAmount,
                'total'        => $total,
                'status'       => $invoice->status,
                'note'         => $request->note,
            ]);

            $invoice->items()->delete();

            foreach ($normalizedItems as $item) {
                InvoiceItem::create(array_merge($item, ['invoice_id' => $invoice->id]));
            }

            return redirect()->route('invoices.index')->with('success', 'Invoice updated successfully!');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Something went wrong: ' . $e->getMessage()]);
        }
    }

    public function generatePDF($id)
    {
        $invoice = Invoice::with(['client', 'user.profile', 'items'])->findOrFail($id);

        // Restrict access if not owner or not admin/account
        if (!Auth::user()->hasAnyRole(['admin', 'account']) && $invoice->user_id !== Auth::id()) {
            return redirect()->route('invoices.index')->with('error', 'Unauthorized.');
        }

        $pdf = app(PDF::class)->loadView('invoices.pdf', compact('invoice'));
        return $pdf->stream('invoice_' . $invoice->invoice_no . '.pdf');
    }

    public function bulkDelete(Request $request)
    {
        $invoiceIds = $request->selected_invoices;

        if (Auth::user()->hasRole('staff')) {
            // Staff can delete only their invoices
            Invoice::whereIn('id', $invoiceIds)->where('user_id', Auth::id())->delete();
        } else {
            // Admin/Account can delete all
            Invoice::whereIn('id', $invoiceIds)->delete();
        }

        return redirect()->route('invoices.index')->with('success', 'Selected invoices deleted.');
    }
}
