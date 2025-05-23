@extends('layouts.app')

@section('content')
<div class="container py-5">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col text-center">
            <h2 class="text-primary fw-bold">Welcome to SmOps Dashboard 👋</h2>
            <p class="text-muted">Monitor your operations and stay up to date.</p>
        </div>
    </div>

    <!-- Session Message -->
    @if (session('status'))
        <div class="alert alert-success text-center" role="alert">
            {{ session('status') }}
        </div>
    @endif

    <!-- KPIs -->
    <div class="row g-4">
        <div class="col-md-3">
            <div class="card shadow-sm rounded-4 text-center p-4">
                <h6 class="text-muted">Total Clients</h6>
                <h2 class="fw-bold text-primary">{{ $totalClients }}</h2>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm rounded-4 text-center p-4">
                <h6 class="text-muted">Paid Invoices</h6>
                <h2 class="fw-bold text-success">{{ $paidInvoices }}</h2>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm rounded-4 text-center p-4">
                <h6 class="text-muted">Unpaid Invoices</h6>
                <h2 class="fw-bold text-warning">{{ $unpaidInvoices }}</h2>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm rounded-4 text-center p-4">
                <h6 class="text-muted">Attached Receipts</h6>
                <h2 class="fw-bold text-danger">2</h2>
            </div>
        </div>
    </div>

    <!-- Filters & Export Buttons -->
    <div class="row mt-5 mb-3 align-items-center">
        <div class="col-md-6 d-flex gap-2">
            <select id="yearSelect" class="form-select w-auto">
                @foreach($years as $y)
                    <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
                @endforeach
            </select>

            <select id="monthSelect" class="form-select w-auto">
                <option value="">-- All Months --</option>
                @foreach(range(1, 12) as $m)
                    <option value="{{ $m }}" {{ $month == $m ? 'selected' : '' }}>
                        {{ \Carbon\Carbon::create()->month($m)->format('F') }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-6 text-end">
            <button id="exportCsvBtn" class="btn btn-outline-primary me-2">Export CSV</button>
            <button id="exportPdfBtn" class="btn btn-outline-danger">Export PDF</button>
        </div>
    </div>

    <!-- Chart -->
    <div class="row">
        <div class="col-md-12">
            <div class="card shadow-sm rounded-4">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Performance Chart</h5>
                </div>
                <div class="card-body">
                    <canvas id="dashboardChart" height="200"></canvas>
                </div>
            </div>
        </div>
    </div>    
</div>

<!-- Chart.js CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    let chartInstance;
    const ctx = document.getElementById('dashboardChart').getContext('2d');

    function fetchChartData(year, month) {
        const params = new URLSearchParams({ year });
        if(month) params.append('month', month);

        fetch(`/dashboard/chart-data?${params.toString()}`)
            .then(response => response.json())
            .then(data => {
                updateChart(data);
            });
    }

    function updateChart(data) {
        if(chartInstance) {
            chartInstance.destroy();
        }

        chartInstance = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: data.labels,
                datasets: [
                    {
                        label: 'Invoices Created',
                        data: data.datasets.invoices,
                        backgroundColor: '#198754'
                    },
                    {
                        label: 'Paid Invoices',
                        data: data.datasets.paid,
                        backgroundColor: '#0dcaf0'
                    },
                    {
                        label: 'Unpaid Invoices',
                        data: data.datasets.due,
                        backgroundColor: '#dc3545'
                    }
                ]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: true,
                        onClick: (e, legendItem, legend) => {
                            const index = legendItem.datasetIndex;
                            const ci = legend.chart;
                            const meta = ci.getDatasetMeta(index);
                            meta.hidden = !meta.hidden;
                            ci.update();
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    }

    document.addEventListener('DOMContentLoaded', () => {
        const yearSelect = document.getElementById('yearSelect');
        const monthSelect = document.getElementById('monthSelect');
        const exportCsvBtn = document.getElementById('exportCsvBtn');
        const exportPdfBtn = document.getElementById('exportPdfBtn');

        // Initial fetch
        fetchChartData(yearSelect.value, monthSelect.value);

        yearSelect.addEventListener('change', () => {
            fetchChartData(yearSelect.value, monthSelect.value);
        });

        monthSelect.addEventListener('change', () => {
            fetchChartData(yearSelect.value, monthSelect.value);
        });

        exportCsvBtn.addEventListener('click', () => {
            const params = new URLSearchParams({ year: yearSelect.value });
            if(monthSelect.value) params.append('month', monthSelect.value);

            window.location.href = `/dashboard/export-csv?${params.toString()}`;
        });

        exportPdfBtn.addEventListener('click', () => {
            const params = new URLSearchParams({ year: yearSelect.value });
            if(monthSelect.value) params.append('month', monthSelect.value);

            window.location.href = `/dashboard/export-pdf?${params.toString()}`;
        });
    });
</script>
@endsection
