<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>@include('partials.brand-name') | Simple invoicing for Australian businesses</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}" type="image/x-icon">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" />
    <script src="https://unpkg.com/@lottiefiles/lottie-player@latest/dist/lottie-player.js"></script>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
        }
        .hover-shadow:hover {
            transform: translateY(-5px);
            transition: all 0.3s ease;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }
        footer {
            padding-top: 4rem;
            padding-bottom: 3rem;
        }
        footer .list-unstyled li a {
            transition: color 0.3s ease;
        }
        footer .list-unstyled li a:hover {
            color: #0d6efd; /* Bootstrap primary color */
        }
        /* Footer animations container */
        .footer-animations {
            position: absolute;
            bottom: 1rem;
            right: 1rem;
            display: flex;
            gap: 1rem;
            pointer-events: none;
            z-index: 10;
        }
        .footer-animations lottie-player {
            width: 50px;
            height: 50px;
            opacity: 0.6;
            filter: drop-shadow(0 0 2px rgba(13, 110, 253, 0.5));
        }
    </style>
</head>
<body>

<!-- Header -->
<header class="bg-white shadow-sm py-3 mb-5">
    <div class="container d-flex justify-content-between align-items-center">
        <a href="{{ url('/') }}" class="text-decoration-none"><x-brand-mark :show-name="true" /></a>
        <nav>
            <a href="#features" class="text-decoration-none text-dark me-3">Learn</a>
            <a href="#trusted" class="text-decoration-none text-dark me-3">Support</a>
            <a href="{{ route('login') }}" class="btn btn-outline-primary">Login</a>
            <a href="{{ route('register') }}" class="btn btn-primary">Register</a>
        </nav>
    </div>
</header>

<!-- Hero Section -->
<section class="container text-center mb-5">
    <div class="row align-items-center flex-column-reverse flex-md-row">
        <div class="col-md-6">
            <h1 class="display-4 fw-bold">Simple business tools for tradies</h1>
            <p class="lead text-muted mt-3">Manage clients, automate invoicing & streamline operations — all in one platform.</p>
            <div class="mt-4 d-grid gap-3 d-md-flex justify-content-md-start justify-content-center">
                <a href="{{ route('clients.index') }}" class="btn btn-primary btn-lg px-4">Get Started</a>
                <a href="{{ route('profile.show') }}" class="btn btn-outline-secondary btn-lg px-4">View Profile</a>
            </div>
        </div>
        <div class="col-md-6 mb-4 mb-md-0">
            <lottie-player src="https://assets10.lottiefiles.com/packages/lf20_4kx2q32n.json"
                           background="transparent" speed="1" loop autoplay style="width: 100%; height: 300px;"></lottie-player>
        </div>
    </div>
</section>

<!-- Features Section -->
<section id="features" class="container mb-5">
    <div class="text-center mb-4">
        <h2 class="fw-bold">What You Can Do</h2>
        <p class="text-muted">Essential tools for every service-based business.</p>
    </div>
    <div class="row g-4">
        <div class="col-sm-12 col-md-6 col-lg-4">
            <div class="card h-100 border-0 shadow hover-shadow text-center p-4">
                <lottie-player src="https://assets1.lottiefiles.com/packages/lf20_ygiuluqn.json"
                               background="transparent" speed="1" loop autoplay style="height: 200px;"></lottie-player>
                <h5 class="fw-bold mt-3">Client & Location Management</h5>
                <p class="text-muted">Organize and manage clients and locations with ease.</p>
            </div>
        </div>
        <div class="col-sm-12 col-md-6 col-lg-4">
            <div class="card h-100 border-0 shadow hover-shadow text-center p-4">
                
                <lottie-player src="https://lottie.host/98261fd0-5d0a-4968-8c79-60749cdb32ca/P6TCkBEm3k.json" background="transparent" speed="1" loop autoplay style="height: 200px;"></lottie-player>
                <h5 class="fw-bold mt-3">Automated Invoicing</h5>
                <p class="text-muted">Generate & send invoices automatically, reducing errors.</p>
            </div>
        </div>
        <div class="col-sm-12 col-md-6 col-lg-4">
            <div class="card h-100 border-0 shadow hover-shadow text-center p-4">
                <lottie-player src="https://lottie.host/72aa8b93-3fa6-4221-8c76-5cf65f0e5732/EGaBRvG1SR.json"
                               background="transparent" speed="1" loop autoplay style="height: 200px;"></lottie-player>
                <h5 class="fw-bold mt-3">Roles & Permissions</h5>
                <p class="text-muted">Super Admin or Business User — your team, your rules.</p>
            </div>
        </div>
    </div>
</section>

<!-- Trusted By Section -->
<section id="trusted" class="py-5 bg-light text-center">
    <div class="container">
        <h2 class="fw-bold mb-4">Trusted by 245,000+ customers</h2>
        <p class="text-muted mb-5">From startups to global enterprises</p>
        <div class="row justify-content-center text-center g-4">
            @php
                $brands = ['HoltCatBlack', 'Universal Music Group', 'Coca Cola', 'Lionsgate', 'Carrefour'];
            @endphp
            @foreach ($brands as $brand)
                <div class="col-6 col-md-2">
                    <div class="bg-white p-3 shadow-sm rounded fw-bold">{{ $brand }}</div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Footer -->
<!-- Footer -->
<footer class="bg-white text-muted pt-5 pb-4 mt-5 border-top">
    <div class="container">
        <div class="row gx-5 gy-4">

            <!-- Logo + General Links -->
            <div class="col-12 col-md-4 col-lg-3">
                <a href="/" class="d-inline-block mb-3">
                    <x-brand-mark :show-name="true" alt="SmOps" />
                </a>
                <p class="small">Simple tools for managing customers and invoices.</p>

                <!-- Social icons -->
                <div class="d-flex gap-3 mt-3">
                    <a href="#" class="text-muted fs-5"><i class="bi bi-facebook"></i></a>
                    <a href="#" class="text-muted fs-5"><i class="bi bi-twitter-x"></i></a>
                    <a href="#" class="text-muted fs-5"><i class="bi bi-instagram"></i></a>
                    <a href="#" class="text-muted fs-5"><i class="bi bi-linkedin"></i></a>
                </div>
            </div>

            <!-- Footer columns -->
            <div class="col-6 col-md-4 col-lg-2">
                <h6 class="text-dark fw-semibold mb-3">Features</h6>
                <ul class="list-unstyled small">
                    <li class="mb-2"><a href="/docs" class="text-muted text-decoration-none">Docs</a></li>
                    <li class="mb-2"><a href="/integrations" class="text-muted text-decoration-none">Integrations</a></li>
                    <li class="mb-2"><a href="/automations" class="text-muted text-decoration-none">Automations</a></li>
                    <li class="mb-2"><a href="/ai" class="text-muted text-decoration-none">AI</a></li>
                    <li class="mb-2"><a href="/kanban" class="text-muted text-decoration-none">Kanban</a></li>
                </ul>
            </div>

            <div class="col-6 col-md-4 col-lg-2">
                <h6 class="text-dark fw-semibold mb-3">Services</h6>
                <ul class="list-unstyled small">
                    <li class="mb-2"><a href="https://smallbusinesswebsitedesign.xyz/" class="text-muted text-decoration-none">Website Development</a></li>
                    <li class="mb-2"><a href="https://smallbusinesswebsitedesign.xyz/" class="text-muted text-decoration-none">Social Media Marketing</a></li>
                    <li class="mb-2"><a href="https://smallbusinesswebsitedesign.xyz/" class="text-muted text-decoration-none">Ecommerce Development</a></li>
                    <li class="mb-2"><a href="https://smallbusinesswebsitedesign.xyz/" class="text-muted text-decoration-none">Graphics Design</a></li>
                    <li class="mb-2"><a href="https://smallbusinesswebsitedesign.xyz/" class="text-muted text-decoration-none">Domain Registration & Hosting</a></li>
                </ul>
            </div>

            <div class="col-6 col-md-4 col-lg-2">
                <h6 class="text-dark fw-semibold mb-3">Company</h6>
                <ul class="list-unstyled small">
                    <li class="mb-2"><a href="/about" class="text-muted text-decoration-none">About Us</a></li>
                    <li class="mb-2"><a href="/careers" class="text-muted text-decoration-none">Careers</a></li>
                    <li class="mb-2"><a href="/blog" class="text-muted text-decoration-none">Blog</a></li>
                    <li class="mb-2"><a href="/partners" class="text-muted text-decoration-none">Partners</a></li>
                </ul>
            </div>

            <!-- Newsletter Signup -->
            <div class="col-12 col-md-6 col-lg-3">
                <h6 class="text-dark fw-semibold mb-3">Stay Updated</h6>
                <p class="small">Subscribe to our newsletter to get the latest updates.</p>
                <form action="#" method="post" class="d-flex flex-column flex-sm-row gap-2">
                    <input type="email" name="email" class="form-control" placeholder="Your email" required>
                    <button type="submit" class="btn btn-primary">Subscribe</button>
                </form>
            </div>

        </div>

        <hr class="my-4" />

        <!-- Bottom row -->
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3 mt-3">
            <small class="text-muted">&copy; 2025 SmOps. All rights reserved.</small>

            <div class="d-flex gap-2">
                <a href="#" target="_blank" rel="noopener">
                    <img src="https://developer.apple.com/assets/elements/badges/download-on-the-app-store.svg"
                         alt="App Store" style="height: 40px;" />
                </a>
                <a href="#" target="_blank" rel="noopener">
                    <img src="https://play.google.com/intl/en_us/badges/static/images/badges/en_badge_web_generic.png"
                         alt="Google Play" style="height: 40px;" />
                </a>
            </div>
        </div>
    </div>
     <!-- Footer animations -->
  <div class="footer-animations">
    <lottie-player src="https://assets3.lottiefiles.com/packages/lf20_x62chJ.json" background="transparent" speed="0.7" loop autoplay></lottie-player>
  </div>
</footer>

</body>
</html>
