@extends('layouts.auth')

@section('content')
<section class="auth-panel" aria-labelledby="forgot-password-heading">
                    <div class="mb-4">
                        <h1 id="forgot-password-heading" class="mb-2">Forgot your password?</h1>
                        <p class="text-muted mb-0">Enter your email address and we will send you a password reset link.</p>
                    </div>
                    @if (session('status'))
                        <div class="alert alert-success" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('password.email') }}">
                        @csrf

                        <div class="mb-3">
                            <label for="email" class="form-label">Email address</label>
                            <div>
                                <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>

                                @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="auth-actions">
                            <button type="submit" class="btn btn-primary btn-lg">Send reset link</button>
                        </div>
                        <div class="auth-links">
                            <a href="{{ route('login') }}">Back to sign in</a>
                        </div>
                    </form>
</section>
@endsection
