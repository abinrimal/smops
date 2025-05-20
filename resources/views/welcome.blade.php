@extends('layouts.app')
@vite(['resources/sass/app.scss', 'resources/js/app.js'])

@section('content')
<div class="container py-5">
    <div class="text-center mb-5">
        <h1 class="display-4 fw-bold">Welcome to <span class="text-primary">SmOps</span></h1>
        <p class="lead text-muted">
            A Smart Service Management & Invoicing Platform designed to streamline your business operations.
        </p>
        <p>
            Start managing your <strong>Clients & Locations</strong>, automate your <strong>Invoicing</strong>, and assign roles for <strong>Super Admin</strong> and <strong>Business User</strong>.
        </p>
    </div>

    <div class="row g-4">
        <!-- Feature: Client & Location Management -->
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 shadow-sm border-primary">
                <div class="card-body text-center">
                    <div class="mb-3">
                        <i class="bi bi-people-fill fs-1 text-primary"></i>
                    </div>
                    <h5 class="card-title fw-bold">Client & Location Management</h5>
                    <p class="card-text text-muted">
                        Easily add, update, and manage your clients and their locations to keep all your service data organized in one place.
                    </p>
                </div>
            </div>
        </div>

        <!-- Feature: Automated Invoicing -->
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 shadow-sm border-success">
                <div class="card-body text-center">
                    <div class="mb-3">
                        <i class="bi bi-receipt-cutoff fs-1 text-success"></i>
                    </div>
                    <h5 class="card-title fw-bold">Automated Invoicing</h5>
                    <p class="card-text text-muted">
                        Generate and send invoices automatically, saving you time and reducing errors in billing your clients.
                    </p>
                </div>
            </div>
        </div>

        <!-- Feature: User Roles -->
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 shadow-sm border-warning">
                <div class="card-body text-center">
                    <div class="mb-3">
                        <i class="bi bi-person-badge-fill fs-1 text-warning"></i>
                    </div>
                    <h5 class="card-title fw-bold">Roles & Permissions</h5>
                    <p class="card-text text-muted">
                        Define user roles like <strong>Super Admin</strong> and <strong>Business User</strong> to control access and streamline your team’s workflow.
                    </p>
                </div>
            </div>
        </div>

        <!-- Bonus: Quick Actions -->
        <div class="col-12 mt-5">
            <h3 class="mb-4 text-center text-secondary">Quick Actions</h3>
            <div class="d-flex justify-content-center gap-3 flex-wrap">
                <a href="{{ route('clients.index') }}" class="btn btn-primary btn-lg">
                    Manage Clients
                </a>
                <a href="{{ route('invoices.index') }}" class="btn btn-success btn-lg">
                    View Invoices
                </a>
                <a href="{{ route('profile.show') }}" class="btn btn-warning btn-lg">
                    Your Profile
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
