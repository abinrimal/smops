@extends('layouts.auth')

@section('content')
<section class="auth-panel" aria-labelledby="login-heading">
            <div class="mb-4">
                <h1 id="login-heading" class="mb-2">Sign in</h1>
                <p class="text-muted mb-0">Sign in to manage your customers and invoices.</p>
            </div>

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="mb-3">
                    <label for="email" class="form-label">Email address</label>
                    <input id="email" type="email"
                           class="form-control form-control-lg @error('email') is-invalid @enderror"
                           name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>

                    @error('email')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input id="password" type="password"
                           class="form-control form-control-lg @error('password') is-invalid @enderror"
                           name="password" required autocomplete="current-password">

                    @error('password')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3 form-check">
                    <input class="form-check-input" type="checkbox" name="remember"
                           id="remember" {{ old('remember') ? 'checked' : '' }}>
                    <label class="form-check-label" for="remember">
                        Remember me
                    </label>
                </div>

                <div class="auth-actions">
                    <button type="submit" class="btn btn-primary btn-lg">Sign in</button>
                </div>

                @if (Route::has('password.request'))
                    <div class="auth-links">
                        <a href="{{ route('password.request') }}">Forgot your password?</a>
                        @if (Route::has('register'))
                            <span class="text-muted">|</span>
                            <a href="{{ route('register') }}">Create an account</a>
                        @endif
                    </div>
                @endif

                <hr class="my-4">
                <div class="text-center text-muted small mb-2">Other sign-in options</div>
                <div class="d-flex flex-column flex-sm-row gap-2">
                    <a href="#" class="btn btn-outline-secondary">Google</a>
                    <a href="#" class="btn btn-outline-secondary">Facebook</a>
                </div>
            </form>
</section>
@endsection
