<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />

    <title>@yield('title', 'SmOps')</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net" />
    <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet" />

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />

    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    @livewireStyles
    @stack('styles')

    <style>
        html, body, #app { height: 100%; margin: 0; }
        #sidebarMenu { width: 220px; min-height: 100vh; }
        .flex-grow-1 { min-height: 100vh; display: flex; flex-direction: column; }
        .nav-link.active { font-weight: 600; color: #0d6efd; background-color: #e7f1ff; border-radius: 0.375rem; }
        .btn-primary:hover {
            box-shadow: 0 6px 10px rgba(13, 110, 253, 0.6);
            transform: translateY(-2px);
            transition: all 0.3s ease;
        }
        .btn-outline-primary:hover {
            background-color: #0d6efd;
            color: white;
            border-color: #0d6efd;
            transition: all 0.3s ease;
        }
        .smops-logo {
        max-height: 100%;
        width: auto;
    }
    </style>
</head>
<body>
    <div id="app" class="d-flex">

        <!-- Sidebar -->
        <nav id="sidebarMenu" class="d-md-block bg-light sidebar collapse">
            <div class="position-sticky pt-3 d-flex flex-column h-100">
                <ul class="nav flex-column">
                    <li class="nav-item mb-3 px-3">
                        <a class="navbar-brand" href="{{ url('/') }}">
                            <img src="{{ asset('images/logo.png') }}" alt="SmOps Logo" class="img-fluid" style="max-height: 100%;">
                        </a>
                    </li>


                    @auth
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('home') ? 'active' : '' }}" href="{{ url('/home') }}">
                            <i class="bi bi-speedometer2"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('clients*') ? 'active' : '' }}" href="{{ route('clients.index') }}">
                            <i class="bi bi-people"></i> Clients
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('standard-invoices*') ? 'active' : '' }}" href="{{ route('standard-invoices.index') }}">
                            <i class="bi bi-receipt-cutoff"></i> Standard Invoices
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('invoices*') ? 'active' : '' }}" href="{{ route('invoices.index') }}">
                            <i class="bi bi-receipt"></i> Hourly Invoices
                        </a>
                    </li>
                    
                    @endauth
                </ul>

                <div class="mt-auto px-3 pt-3 border-top">
                    @guest
                        <div class="text-center mb-3">
                            <p class="mb-2 fw-semibold" style="font-size: 1.1rem; color: #0d6efd;">
                                👋 Welcome! Ready to simplify your service operations?
                            </p>
                        </div>
                        <a href="{{ route('login') }}" 
                           class="btn btn-primary btn-lg w-100 mb-3">
                            <i class="bi bi-box-arrow-in-right me-2"></i> Login to Manage Your Business
                        </a>
                        <a href="{{ route('register') }}" 
                           class="btn btn-outline-primary btn-lg w-100">
                            <i class="bi bi-person-plus-fill me-2"></i> Join SmOps Today — Free Sign Up!
                        </a>
                    @endguest
                </div>
            </div>
        </nav>

        <!-- Main Content -->
        <div class="flex-grow-1">
            <nav class="navbar navbar-light bg-white shadow-sm">
                <div class="container-fluid d-flex justify-content-between align-items-center">
                    <div>
                        <button class="btn btn-primary d-md-none" type="button" data-bs-toggle="collapse" data-bs-target="#sidebarMenu" aria-controls="sidebarMenu" aria-expanded="false" aria-label="Toggle menu">
                            <i class="bi bi-list"></i>
                        </button>
                        <span class="navbar-brand d-md-none">
                            <img src="{{ asset('images/logo.png') }}" alt="SmOps Logo" class="img-fluid" style="max-height: 100%;">
                        </span>
                    </div>

                    @auth
                    <div class="dropdown">
                        <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle" id="profileDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-person-circle fs-4 me-2"></i>
                            <span>{{ Auth::user()->name }}</span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="profileDropdown">
                            <li>
                                <a class="dropdown-item" href="{{ route('profile.show') }}">
                                    <i class="bi bi-person"></i> Profile
                                </a>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <a class="dropdown-item text-danger" href="{{ route('logout') }}"
                                   onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                    <i class="bi bi-box-arrow-right"></i> Logout
                                </a>
                                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
                            </li>
                        </ul>
                    </div>
                    @endauth
                </div>
            </nav>

            <main class="py-4 container">
                @isset($slot)
                    {{ $slot }}
                @else
                    @yield('content')
                @endisset
            </main>
        </div>
    </div>

    @livewireScripts
    @stack('scripts')
</body>
</html>
