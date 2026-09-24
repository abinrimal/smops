<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreInvoiceRequest;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use Barryvdh\DomPDF\PDF;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class InvoiceController extends Controller
{
    public function index(Request $request)
    {
        $query = Invoice::query()
            ->with('client')
            ->where('user_id', Auth::id()); // 👈 Filter by logged-in user
    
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
        
        $clients = Auth::user()->clients()->get(); // Only user's clients
        
        return view('invoices.create', compact('clients'));
    }


    public function store(StoreInvoiceRequest $request)
    {
        DB::beginTransaction();

        try {
            $items = $request->input('items');

            $sequenceRow = DB::table('invoice_sequences')
                ->where('id', 1)
                ->lockForUpdate()
                ->first();
            $sequence = $sequenceRow->next_sequence;
            DB::table('invoice_sequences')
                ->where('id', 1)
                ->update([
                    'next_sequence' => $sequence + 1,
                    'updated_at' => now(),
                ]);

            // Prepare and normalize items with valid amounts
            $normalizedItems = collect($items)->map(function ($item) {
                $hasRateAndHours = isset($item['total_hours'], $item['rate']) &&
                                is_numeric($item['total_hours']) &&
                                is_numeric($item['rate']);

                // Use provided amount if available, otherwise calculate or fallback to 0
                $amount = isset($item['amount']) && is_numeric($item['amount'])
                    ? floatval($item['amount'])
                    : ($hasRateAndHours ? floatval($item['total_hours']) * floatval($item['rate']) : 0);

                return [
                    'name'         => $item['name'] ?? '-',
                    'description'  => $item['description'] ?? '-',
                    'date'         => $item['date'] ?? null,
                    'start_time'   => !empty($item['start_time']) ? $item['start_time'] . ':00' : null,
                    'end_time'     => !empty($item['end_time']) ? $item['end_time'] . ':00' : null,
                    'total_hours'  => $item['total_hours'] ?? null,
                    'rate'         => $item['rate'] ?? null,
                    'amount'       => $amount,
                ];
            });

            // Calculate subtotal from normalized items
            $subTotal = $normalizedItems->sum('amount');

            // Calculate tax and total
            $taxRate = $request->input('tax_rate', 0);
            $taxAmount = ($taxRate / 100) * $subTotal;
            $total = $subTotal + $taxAmount;

            // Save invoice
            $invoice = Invoice::create([
                'invoice_no'   => 'INV-' . $sequence,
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

            // Save invoice items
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
        
        // Ensure the invoice belongs to the authenticated user
        if ($invoice->user_id != Auth::id()) {
            return redirect()->route('invoices.index')->with('error', 'You are not authorized to modify this invoice.');
        }

        // Mark invoice as paid
        $invoice->update(['status' => 'paid']);

        return redirect()->route('invoices.index')->with('success', 'Invoice marked as paid!');
    }

    public function edit($id)
    {
        $invoice = Invoice::findOrFail($id);

        // Ensure the invoice belongs to the authenticated user
        if ($invoice->user_id != Auth::id()) {
            return redirect()->route('invoices.index')->with('error', 'You are not authorized to edit this invoice.');
        }

        $clients = Auth::user()->clients()->get();
        return view('invoices.edit', compact('invoice', 'clients'));
    }

    public function update(StoreInvoiceRequest $request, $id)
    {
        try {
            $invoice = Invoice::findOrFail($id);

            if ($invoice->user_id != Auth::id()) {
                return redirect()->route('invoices.index')->with('error', 'You are not authorized to update this invoice.');
            }

            $items = $request->input('items');

            $normalizedItems = collect($items)->map(function ($item) {
                $hasRateAndHours = isset($item['rate'], $item['total_hours']) &&
                                is_numeric($item['rate']) &&
                                is_numeric($item['total_hours']);

                $amount = null;

                if (isset($item['amount']) && is_numeric($item['amount'])) {
                    $amount = floatval($item['amount']);
                } elseif ($hasRateAndHours) {
                    $amount = floatval($item['rate']) * floatval($item['total_hours']);
                } else {
                    $amount = 0; // fallback if nothing provided
                }

                return [
                    'name'         => $item['name'] ?? '-',
                    'description'  => $item['description'] ?? '-',
                    'date'         => $item['date'] ?? null,
                    'start_time'   => !empty($item['start_time']) ? $item['start_time'] . ':00' : null,
                    'end_time'     => !empty($item['end_time']) ? $item['end_time'] . ':00' : null,
                    'total_hours'  => $item['total_hours'] ?? null,
                    'rate'         => $item['rate'] ?? null,
                    'amount'       => $amount,
                ];
            });

            // Calculate totals
            $subTotal = $normalizedItems->sum('amount');
            $taxRate = $request->input('tax_rate', 0);
            $taxAmount = ($taxRate / 100) * $subTotal;
            $total = $subTotal + $taxAmount;

            // Update invoice
            $invoice->update([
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

            // Replace items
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

        $pdf = app(PDF::class)->loadView('invoices.pdf', compact('invoice'));

        return $pdf->stream('invoice_' . $invoice->invoice_no . '.pdf');

        // return $pdf->download('invoice_' . $invoice->invoice_no . '.pdf'); // Download the PDF
    }

    // Bulk delete
    public function bulkDelete(Request $request)
    {
        Invoice::whereIn('id', $request->selected_invoices)->delete();
        return redirect()->route('invoices.index')->with('success', 'Selected invoices deleted successfully.');
    }


}
