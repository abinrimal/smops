<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use PDF;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        $year = $request->input('year', now()->year);
        $month = $request->input('month', null); // nullable, 1-12 or null

        $totalClients = $user->clients()->count();
        $paidInvoices = $user->invoices()->where('status', 'paid')->count();
        $unpaidInvoices = $user->invoices()->where('status', 'due')->count();

        $years = $user->invoices()
            ->selectRaw('YEAR(created_at) as year')
            ->distinct()
            ->pluck('year')
            ->sortDesc();

        return view('home', compact('totalClients', 'paidInvoices', 'unpaidInvoices', 'years', 'year', 'month'));
    }

    public function getChartData(Request $request)
    {
        $user = Auth::user();
        $year = $request->input('year', now()->year);
        $month = $request->input('month');

        $labels = [];
        $invoices = [];
        $paid = [];
        $due = [];

        if ($month) {
            $daysInMonth = Carbon::create($year, $month)->daysInMonth;
            for ($day = 1; $day <= $daysInMonth; $day++) {
                $labels[] = $day;

                $invoices[] = $user->invoices()
                    ->whereYear('created_at', $year)
                    ->whereMonth('created_at', $month)
                    ->whereDay('created_at', $day)
                    ->count();

                $paid[] = $user->invoices()
                    ->whereYear('created_at', $year)
                    ->whereMonth('created_at', $month)
                    ->whereDay('created_at', $day)
                    ->where('status', 'paid')
                    ->count();

                $due[] = $user->invoices()
                    ->whereYear('created_at', $year)
                    ->whereMonth('created_at', $month)
                    ->whereDay('created_at', $day)
                    ->where('status', 'due')
                    ->count();
            }
        } else {
            for ($m = 1; $m <= 12; $m++) {
                $date = Carbon::create($year, $m, 1);
                $labels[] = $date->format('M');

                $invoices[] = $user->invoices()
                    ->whereYear('created_at', $year)
                    ->whereMonth('created_at', $m)
                    ->count();

                $paid[] = $user->invoices()
                    ->whereYear('created_at', $year)
                    ->whereMonth('created_at', $m)
                    ->where('status', 'paid')
                    ->count();

                $due[] = $user->invoices()
                    ->whereYear('created_at', $year)
                    ->whereMonth('created_at', $m)
                    ->where('status', 'due')
                    ->count();
            }
        }

        return response()->json([
            'labels' => $labels,
            'datasets' => [
                'invoices' => $invoices,
                'paid' => $paid,
                'due' => $due,
            ],
        ]);
    }

    public function exportCSV(Request $request)
    {
        $user = Auth::user();
        $year = $request->input('year', now()->year);
        $month = $request->input('month');

        $headers = ['Period', 'Invoices', 'Paid', 'due'];
        $rows = [];

        if ($month) {
            $daysInMonth = Carbon::create($year, $month)->daysInMonth;
            for ($day = 1; $day <= $daysInMonth; $day++) {
                $label = $day;

                $invoiceCount = $user->invoices()
                    ->whereYear('created_at', $year)
                    ->whereMonth('created_at', $month)
                    ->whereDay('created_at', $day)
                    ->count();

                $paidCount = $user->invoices()
                    ->whereYear('created_at', $year)
                    ->whereMonth('created_at', $month)
                    ->whereDay('created_at', $day)
                    ->where('status', 'paid')
                    ->count();

                $dueCount = $user->invoices()
                    ->whereYear('created_at', $year)
                    ->whereMonth('created_at', $month)
                    ->whereDay('created_at', $day)
                    ->where('status', 'due')
                    ->count();

                $rows[] = [$label, $invoiceCount, $paidCount, $dueCount];
            }
        } else {
            for ($m = 1; $m <= 12; $m++) {
                $date = Carbon::create($year, $m, 1);
                $label = $date->format('M');

                $invoiceCount = $user->invoices()
                    ->whereYear('created_at', $year)
                    ->whereMonth('created_at', $m)
                    ->count();

                $paidCount = $user->invoices()
                    ->whereYear('created_at', $year)
                    ->whereMonth('created_at', $m)
                    ->where('status', 'paid')
                    ->count();

                $dueCount = $user->invoices()
                    ->whereYear('created_at', $year)
                    ->whereMonth('created_at', $m)
                    ->where('status', 'due')
                    ->count();

                $rows[] = [$label, $invoiceCount, $paidCount, $dueCount];
            }
        }

        $filename = "invoice_report_{$year}" . ($month ? "_{$month}" : "") . ".csv";

        $callback = function () use ($headers, $rows) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $headers);
            foreach ($rows as $row) {
                fputcsv($file, $row);
            }
            fclose($file);
        };

        return response()->streamDownload($callback, $filename, [
            'Content-Type' => 'text/csv',
        ]);
    }

    public function exportPDF(Request $request)
    {
        $user = Auth::user();
        $year = $request->input('year', now()->year);
        $month = $request->input('month');

        $data = [];

        if ($month) {
            $daysInMonth = Carbon::create($year, $month)->daysInMonth;
            for ($day = 1; $day <= $daysInMonth; $day++) {
                $label = $day;

                $invoiceCount = $user->invoices()
                    ->whereYear('created_at', $year)
                    ->whereMonth('created_at', $month)
                    ->whereDay('created_at', $day)
                    ->count();

                $paidCount = $user->invoices()
                    ->whereYear('created_at', $year)
                    ->whereMonth('created_at', $month)
                    ->whereDay('created_at', $day)
                    ->where('status', 'paid')
                    ->count();

                $dueCount = $user->invoices()
                    ->whereYear('created_at', $year)
                    ->whereMonth('created_at', $month)
                    ->whereDay('created_at', $day)
                    ->where('status', 'due')
                    ->count();

                $data[] = [
                    'label' => $label,
                    'invoiceCount' => $invoiceCount,
                    'paidCount' => $paidCount,
                    'dueCount' => $dueCount,
                ];
            }
        } else {
            for ($m = 1; $m <= 12; $m++) {
                $date = Carbon::create($year, $m, 1);
                $label = $date->format('M');

                $invoiceCount = $user->invoices()
                    ->whereYear('created_at', $year)
                    ->whereMonth('created_at', $m)
                    ->count();

                $paidCount = $user->invoices()
                    ->whereYear('created_at', $year)
                    ->whereMonth('created_at', $m)
                    ->where('status', 'paid')
                    ->count();

                $dueCount = $user->invoices()
                    ->whereYear('created_at', $year)
                    ->whereMonth('created_at', $m)
                    ->where('status', 'due')
                    ->count();

                $data[] = [
                    'label' => $label,
                    'invoiceCount' => $invoiceCount,
                    'paidCount' => $paidCount,
                    'dueCount' => $dueCount,
                ];
            }
        }

        $pdf = PDF::loadView('exports.chart_pdf', compact('data', 'year', 'month'));

        return $pdf->download("invoice_report_{$year}" . ($month ? "_{$month}" : "") . ".pdf");
    }
}
