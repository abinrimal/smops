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
                <h2 class="fw-bold text-primary">56</h2>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm rounded-4 text-center p-4">
                <h6 class="text-muted">Active Invoices</h6>
                <h2 class="fw-bold text-success">14</h2>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm rounded-4 text-center p-4">
                <h6 class="text-muted">Pending Tasks</h6>
                <h2 class="fw-bold text-warning">8</h2>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm rounded-4 text-center p-4">
                <h6 class="text-muted">Support Tickets</h6>
                <h2 class="fw-bold text-danger">2</h2>
            </div>
        </div>
    </div>

    <!-- Charts and Notifications -->

    <div class="row mt-5">
        <div class="col-md-6">
            <div class="card shadow-sm rounded-4">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Performance Chart</h5>
                </div>
                <div class="card-body">
                    <!-- Placeholder for chart -->
                    <canvas id="dashboardChart" width="100%" height="200"></canvas>
                </div>
            </div>
        </div>

        <!-- Right Column: Notifications + Recent Activity stacked -->
        <div class="col-md-6 d-flex flex-column gap-4">
            <div class="card shadow-sm rounded-4">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Notifications</h5>
                </div>
                <div class="card-body">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">🔔 New client registered</li>
                        <li class="list-group-item">📄 Invoice #1024 sent</li>
                        <li class="list-group-item">⏳ Task deadline approaching</li>
                        <li class="list-group-item">✅ Profile updated successfully</li>
                    </ul>
                </div>
            </div>

            <div class="card shadow-sm rounded-4">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Recent Activity</h5>
                </div>
                <div class="card-body">
                    <ul class="list-unstyled mb-0">
                        <li class="mb-2">🧾 Invoice #1023 created for Acme Corp</li>
                        <li class="mb-2">👤 John Doe updated his profile</li>
                        <li class="mb-2">📌 Task "Clean Office HQ" marked completed</li>
                        <li class="mb-2">🚨 Ticket #784 resolved</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>    
</div>

<!-- Chart.js CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('dashboardChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri'],
            datasets: [
                {
                    label: 'Tasks Completed',
                    data: [5, 8, 6, 10, 7],
                    borderColor: '#0d6efd',
                    backgroundColor: 'rgba(13, 110, 253, 0.1)',
                    tension: 0.4,
                    fill: true
                },
                {
                    label: 'Invoices Created',
                    data: [15, 20, 18, 25, 22],
                    borderColor: '#198754',  // green
                    backgroundColor: 'rgba(25, 135, 84, 0.1)',
                    tension: 0.4,
                    fill: true
                },
                {
                    label: 'Paid Invoices',
                    data: [10, 15, 14, 20, 18],
                    borderColor: '#0dcaf0',  // cyan
                    backgroundColor: 'rgba(13, 202, 240, 0.1)',
                    tension: 0.4,
                    fill: true
                },
                {
                    label: 'Due Invoices',
                    data: [5, 5, 4, 5, 4],
                    borderColor: '#dc3545',  // red
                    backgroundColor: 'rgba(220, 53, 69, 0.1)',
                    tension: 0.4,
                    fill: true
                }
            ]
        },
        options: {
            responsive: true,
            scales: {
                y: { beginAtZero: true }
            }
        }
    });
</script>

@endsection
