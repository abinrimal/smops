<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Simple invoicing and customer management for Australian tradies and small businesses. Create professional standard and hourly invoices and keep customer details organised.">
    <meta name="robots" content="index,follow">
    <title>Simple invoicing software for Australian tradies | @include('partials.brand-name')</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}" type="image/x-icon">
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>
<body class="homepage-body">
    <header class="homepage-header">
        <nav class="homepage-nav" aria-label="Public navigation">
            <a href="{{ url('/') }}" aria-label="@include('partials.brand-name') home">
                <x-brand-mark :show-name="true" />
            </a>
            <div class="homepage-nav__links">
                <a href="#how-it-works">How it works</a>
                <a href="#features">Features</a>
                <a href="{{ route('login') }}" class="btn btn-outline-primary">Sign in</a>
                <a href="{{ route('register') }}" class="btn btn-primary">Get started</a>
            </div>
        </nav>
    </header>

    <main>
        <section class="homepage-hero" aria-labelledby="hero-heading">
            <div class="homepage-container homepage-hero__grid">
                <div class="homepage-hero__copy">
                    <p class="homepage-eyebrow">Built for Australian tradies</p>
                    <h1 id="hero-heading">Less paperwork. More time doing the job.</h1>
                    <p class="homepage-lead">Simple invoicing and customer management for Australian tradies and small businesses. Create professional invoices, manage customer details and keep your business organised without complicated software.</p>
                    <div class="homepage-actions">
                        <a href="{{ route('register') }}" class="btn btn-primary btn-lg">Create your account</a>
                        <a href="#how-it-works" class="btn btn-outline-secondary btn-lg">See how it works</a>
                    </div>
                </div>
                <div class="homepage-product-preview" aria-label="Example customer and invoice screens">
                    <div class="demo-window demo-window--customer">
                        <div class="demo-window__bar"><span></span><span></span><span></span><strong>Customers</strong></div>
                        <div class="demo-customer-row"><span class="demo-avatar">AP</span><span><strong>ABC Plumbing</strong><small>0412 555 018</small></span></div>
                        <div class="demo-customer-row"><span class="demo-avatar demo-avatar--light">SH</span><span><strong>Smith Home Repairs</strong><small>Brisbane, QLD</small></span></div>
                    </div>
                    <div class="demo-window demo-window--invoice">
                        <div class="demo-window__bar"><span></span><span></span><span></span><strong>Invoice INV-204</strong></div>
                        <div class="demo-invoice-heading"><span><strong>ABC Plumbing</strong><small>Standard invoice</small></span><span class="demo-status">Due</span></div>
                        <div class="demo-line"><span>Bathroom repair</span><strong>$450.00</strong></div>
                        <div class="demo-line"><span>GST</span><strong>$45.00</strong></div>
                        <div class="demo-total"><span>Total</span><strong>$495.00</strong></div>
                    </div>
                </div>
            </div>
        </section>

        <section id="features" class="homepage-section" aria-labelledby="features-heading">
            <div class="homepage-container">
                <div class="homepage-section-heading">
                    <p class="homepage-eyebrow">The essentials, kept clear</p>
                    <h2 id="features-heading">Everything you need to stay on top of customers and invoices</h2>
                </div>
                <div class="homepage-feature-grid">
                    <article class="homepage-feature">
                        <i class="bi bi-person-lines-fill" aria-hidden="true"></i>
                        <h3>Customer management</h3>
                        <p>Keep customer names, contact details and business information in one place.</p>
                    </article>
                    <article class="homepage-feature">
                        <i class="bi bi-receipt" aria-hidden="true"></i>
                        <h3>Simple invoicing</h3>
                        <p>Create professional standard invoices or use hourly invoicing when you charge for time.</p>
                    </article>
                    <article class="homepage-feature">
                        <i class="bi bi-folder2-open" aria-hidden="true"></i>
                        <h3>Stay organised</h3>
                        <p>Find the customer or invoice you need without digging through notebooks and messages.</p>
                    </article>
                </div>
            </div>
        </section>

        <section id="how-it-works" class="homepage-section homepage-section--tinted" aria-labelledby="workflow-heading">
            <div class="homepage-container">
                <div class="homepage-section-heading">
                    <p class="homepage-eyebrow">A straightforward workflow</p>
                    <h2 id="workflow-heading">From finished job to invoice</h2>
                </div>
                <ol class="homepage-steps">
                    <li><span>01</span><div><h3>Add your customer</h3><p>Save the customer's details once.</p></div></li>
                    <li><span>02</span><div><h3>Record the work</h3><p>Add the work or services you are charging for.</p></div></li>
                    <li><span>03</span><div><h3>Create the invoice</h3><p>Choose a standard or hourly invoice for the job.</p></div></li>
                    <li><span>04</span><div><h3>Send it to your customer</h3><p>Use the professional invoice generated by the application.</p></div></li>
                    <li><span>05</span><div><h3>Keep your records organised</h3><p>Keep customer and invoice information together.</p></div></li>
                </ol>
            </div>
        </section>

        <section class="homepage-section" aria-labelledby="preview-heading">
            <div class="homepage-container homepage-preview-grid">
                <div class="homepage-section-heading homepage-section-heading--left">
                    <p class="homepage-eyebrow">A clear view of your work</p>
                    <h2 id="preview-heading">See your business at a glance</h2>
                    <p>Customer details and invoice records sit in one straightforward system, so the information you need is easy to find.</p>
                    <a href="{{ route('register') }}" class="btn btn-primary">Get started</a>
                </div>
                <div class="demo-dashboard" aria-label="Fictional example of a customer and invoice list">
                    <div class="demo-dashboard__top"><strong>Recent invoices</strong><span>All statuses</span></div>
                    <div class="demo-dashboard__row"><span><strong>INV-204</strong><small>ABC Plumbing</small></span><strong>$495.00</strong><em class="demo-status">Due</em></div>
                    <div class="demo-dashboard__row"><span><strong>INV-203</strong><small>Smith Home Repairs</small></span><strong>$820.00</strong><em class="demo-status demo-status--paid">Paid</em></div>
                    <div class="demo-dashboard__row"><span><strong>INV-202</strong><small>Riverbend Maintenance</small></span><strong>$310.00</strong><em class="demo-status">Due</em></div>
                </div>
            </div>
        </section>

        <section class="homepage-section homepage-section--tinted" aria-labelledby="trades-heading">
            <div class="homepage-container homepage-trades">
                <div class="homepage-section-heading">
                    <p class="homepage-eyebrow">Made for small businesses</p>
                    <h2 id="trades-heading">Built for small trade businesses</h2>
                    <p>Whether you work from a van, a workshop or a small office, your software should help with the paperwork, not create more of it.</p>
                </div>
                <div class="homepage-trade-list" aria-label="Trade businesses this product suits">
                    <span>Electrical</span><span>Plumbing</span><span>Building</span><span>Carpentry</span><span>Landscaping</span><span>Cleaning</span><span>Handyman</span><span>Maintenance</span><span>Other services</span>
                </div>
            </div>
        </section>

        <section class="homepage-section" aria-labelledby="simplicity-heading">
            <div class="homepage-container homepage-simplicity">
                <div>
                    <p class="homepage-eyebrow">Keep it straightforward</p>
                    <h2 id="simplicity-heading">Software shouldn't become another job to learn</h2>
                </div>
                <div class="homepage-simplicity__copy">
                    <p>You already have enough to manage. SmOps is designed to keep customer and invoicing tasks straightforward, with clear screens, readable information and simple workflows.</p>
                    <ul>
                        <li><i class="bi bi-check2" aria-hidden="true"></i> Clear screens</li>
                        <li><i class="bi bi-check2" aria-hidden="true"></i> Straightforward forms</li>
                        <li><i class="bi bi-check2" aria-hidden="true"></i> Easy-to-read information</li>
                        <li><i class="bi bi-check2" aria-hidden="true"></i> Works on desktop and mobile</li>
                    </ul>
                </div>
            </div>
        </section>

        <section class="homepage-cta" aria-labelledby="cta-heading">
            <div class="homepage-container homepage-cta__inner">
                <div>
                    <p class="homepage-eyebrow">Ready when you are</p>
                    <h2 id="cta-heading">Ready to spend less time on paperwork?</h2>
                    <p>Create your account and start organising your customers and invoices in one place.</p>
                </div>
                <div class="homepage-actions">
                    <a href="{{ route('register') }}" class="btn btn-primary btn-lg">Get started</a>
                    <a href="{{ route('login') }}" class="btn btn-outline-secondary btn-lg">Sign in</a>
                </div>
            </div>
        </section>
    </main>

    <footer class="homepage-footer">
        <div class="homepage-container homepage-footer__inner">
            <div>
                <x-brand-mark :show-name="true" alt="SmOps">
                </x-brand-mark>
                <p>Simple customer management and invoicing for Australian tradies and small businesses.</p>
            </div>
            <nav aria-label="Footer navigation" class="homepage-footer__links">
                <a href="#features">Features</a>
                <a href="#how-it-works">How it works</a>
                <a href="{{ route('login') }}">Sign in</a>
                <a href="{{ route('register') }}">Get started</a>
            </nav>
            <small>&copy; {{ date('Y') }} @include('partials.brand-name')</small>
        </div>
    </footer>
</body>
</html>
