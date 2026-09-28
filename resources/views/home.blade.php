@extends('layouts.app')

@section('title')Dashboard | @include('partials.brand-name')@endsection

@section('content')
@php
    $userName = Auth::user()->name ?? null;
    $hasCustomers = $totalClients > 0;
    $hasInvoices = ($paidInvoices + $unpaidInvoices) > 0;
@endphp

<div class="dashboard-page container-fluid py-3 py-md-4">
    <section class="dashboard-welcome" aria-labelledby="dashboard-heading">
        <div>
            <p class="dashboard-eyebrow">Dashboard</p>
            <h1 id="dashboard-heading">{{ $userName ? 'Welcome back, ' . $userName : 'Welcome back' }}</h1>
            <p class="dashboard-lead">Here is what is happening with your customers and invoices.</p>
        </div>
        <div class="dashboard-actions" aria-label="Quick actions">
            <a href="{{ route('clients.create') }}" class="btn btn-outline-primary">+ Add customer</a>
            <a href="{{ route('standard-invoices.create') }}" class="btn btn-primary">+ Create invoice</a>
        </div>
    </section>

    @if (session('status'))
        <div class="alert alert-success" role="status">{{ session('status') }}</div>
    @endif

    @if (!$hasCustomers || !$hasInvoices)
        <section class="dashboard-start" aria-labelledby="start-heading">
            <div>
                <p class="dashboard-eyebrow">A simple place to start</p>
                <h2 id="start-heading">{{ $hasCustomers ? 'Your business is ready' : 'Get your business organised' }}</h2>
                <p>{{ $hasCustomers ? 'Your next step is to create an invoice for your work.' : 'Add a customer first, then create an invoice when you are ready to bill them.' }}</p>
            </div>
            <ol>
                <li class="{{ $hasCustomers ? 'dashboard-step--complete' : '' }}"><span>{{ $hasCustomers ? '✓' : '1' }}</span><strong>{{ $hasCustomers ? 'Customer added' : 'Add your first customer' }}</strong></li>
                <li><span>{{ $hasInvoices ? '✓' : '2' }}</span><strong>{{ $hasInvoices ? 'Invoice created' : 'Create your first invoice' }}</strong></li>
                <li><span>3</span><strong>Keep your records together</strong></li>
            </ol>
        </section>
    @endif

    <section class="dashboard-summary" aria-labelledby="summary-heading">
        <div class="dashboard-section-heading">
            <div>
                <p class="dashboard-eyebrow">Your records</p>
                <h2 id="summary-heading">At a glance</h2>
            </div>
        </div>
        <div class="dashboard-summary-grid">
            <a href="{{ route('clients.index') }}" class="dashboard-stat">
                <span class="dashboard-stat__icon" aria-hidden="true"><i class="bi bi-people"></i></span>
                <span><strong>{{ $totalClients }}</strong><small>Customers</small><em>Customer records</em></span>
            </a>
            <a href="{{ route('invoices.index') }}" class="dashboard-stat">
                <span class="dashboard-stat__icon" aria-hidden="true"><i class="bi bi-receipt"></i></span>
                <span><strong>{{ $paidInvoices + $unpaidInvoices }}</strong><small>Invoices</small><em>Paid and due invoices</em></span>
            </a>
            <a href="{{ route('invoices.index') }}" class="dashboard-stat dashboard-stat--positive">
                <span class="dashboard-stat__icon" aria-hidden="true"><i class="bi bi-check2-circle"></i></span>
                <span><strong>{{ $paidInvoices }}</strong><small>Paid</small><em>Invoices marked paid</em></span>
            </a>
            <a href="{{ route('invoices.index') }}" class="dashboard-stat dashboard-stat--attention">
                <span class="dashboard-stat__icon" aria-hidden="true"><i class="bi bi-clock"></i></span>
                <span><strong>{{ $unpaidInvoices }}</strong><small>Due</small><em>Invoices awaiting payment</em></span>
            </a>
        </div>
    </section>

    <div class="dashboard-content-grid">
        <section class="dashboard-panel dashboard-report-panel" aria-labelledby="reports-heading">
            <div class="dashboard-section-heading">
                <div>
                    <p class="dashboard-eyebrow">Existing reports</p>
                    <h2 id="reports-heading">Invoice activity</h2>
                </div>
                <span class="dashboard-panel__hint">Counts by period</span>
            </div>
            <div class="dashboard-report-controls">
                <div>
                    <label for="yearSelect" class="form-label">Year</label>
                    <select id="yearSelect" class="form-select">
                        @foreach($years as $y)
                            <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="monthSelect" class="form-label">Month</label>
                    <select id="monthSelect" class="form-select">
                        <option value="">All months</option>
                        @foreach(range(1, 12) as $m)
                            <option value="{{ $m }}" {{ $month == $m ? 'selected' : '' }}>
                                {{ \Carbon\Carbon::create()->month($m)->format('F') }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="dashboard-report-actions">
                    <button id="exportCsvBtn" class="btn btn-outline-primary">Export CSV</button>
                    <button id="exportPdfBtn" class="btn btn-outline-secondary">Export PDF</button>
                </div>
            </div>
            <div class="dashboard-chart-wrap">
                <canvas id="dashboardChart" height="190" aria-label="Invoice activity chart" role="img"></canvas>
                <p id="chartSummary" class="visually-hidden">Invoice activity is shown for the selected period.</p>
            </div>
        </section>

        <aside class="dashboard-panel dashboard-next-panel" aria-labelledby="next-heading">
            <div class="dashboard-section-heading">
                <div>
                    <p class="dashboard-eyebrow">Choose your next step</p>
                    <h2 id="next-heading">Quick actions</h2>
                </div>
            </div>
            <div class="dashboard-quick-actions">
                <a href="{{ route('clients.create') }}"><i class="bi bi-person-plus" aria-hidden="true"></i><span><strong>Add customer</strong><small>Save customer details</small></span></a>
                <a href="{{ route('standard-invoices.create') }}"><i class="bi bi-receipt-cutoff" aria-hidden="true"></i><span><strong>Create standard invoice</strong><small>Invoice a fixed job or service</small></span></a>
                <a href="{{ route('invoices.create') }}"><i class="bi bi-clock-history" aria-hidden="true"></i><span><strong>Create hourly invoice</strong><small>Charge for time worked</small></span></a>
                <a href="{{ route('invoices.index') }}"><i class="bi bi-list-check" aria-hidden="true"></i><span><strong>View invoices</strong><small>Check paid and due invoices</small></span></a>
            </div>
            <div class="dashboard-help-action">
                <strong>Need help or have a request?</strong>
                <p>Tell us what you need and we will get back to you.</p>
                <a href="{{ route('enquiries.create') }}" class="btn btn-outline-primary">Contact us</a>
            </div>
        </aside>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    let chartInstance;
    const chartCanvas = document.getElementById('dashboardChart');
    const chartSummary = document.getElementById('chartSummary');
    const ctx = chartCanvas.getContext('2d');

    function fetchChartData(year, month) {
        const params = new URLSearchParams({ year });
        if (month) params.append('month', month);

        fetch(`/dashboard/chart-data?${params.toString()}`)
            .then(response => response.json())
            .then(data => updateChart(data));
    }

    function updateChart(data) {
        if (chartInstance) chartInstance.destroy();

        chartInstance = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: data.labels,
                datasets: [
                    { label: 'Invoices created', data: data.datasets.invoices, backgroundColor: '#1769aa' },
                    { label: 'Paid invoices', data: data.datasets.paid, backgroundColor: '#287d4b' },
                    { label: 'Due invoices', data: data.datasets.due, backgroundColor: '#b26a00' }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { position: 'bottom', labels: { usePointStyle: true, padding: 20 } } },
                scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
            }
        });

        chartSummary.textContent = `Invoice activity is shown for ${data.labels.length} periods. The chart includes invoices created, paid invoices and due invoices.`;
    }

    document.addEventListener('DOMContentLoaded', () => {
        const yearSelect = document.getElementById('yearSelect');
        const monthSelect = document.getElementById('monthSelect');

        fetchChartData(yearSelect.value, monthSelect.value);
        yearSelect.addEventListener('change', () => fetchChartData(yearSelect.value, monthSelect.value));
        monthSelect.addEventListener('change', () => fetchChartData(yearSelect.value, monthSelect.value));
        document.getElementById('exportCsvBtn').addEventListener('click', () => {
            const params = new URLSearchParams({ year: yearSelect.value });
            if (monthSelect.value) params.append('month', monthSelect.value);
            window.location.href = `/dashboard/export-csv?${params.toString()}`;
        });
        document.getElementById('exportPdfBtn').addEventListener('click', () => {
            const params = new URLSearchParams({ year: yearSelect.value });
            if (monthSelect.value) params.append('month', monthSelect.value);
            window.location.href = `/dashboard/export-pdf?${params.toString()}`;
        });
    });
</script>
@endpush
@endsection
