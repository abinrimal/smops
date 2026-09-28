@extends('layouts.auth')

@section('content')
<section class="auth-panel" aria-labelledby="reset-password-heading">
                    <div class="mb-4">
                        <h1 id="reset-password-heading" class="mb-2">Choose a new password</h1>
                        <p class="text-muted mb-0">Enter your email address and choose a new password.</p>
                    </div>
                    <form method="POST" action="{{ route('password.update') }}">
                        @csrf

                        <input type="hidden" name="token" value="{{ $token }}">

                        <div class="mb-3">
                            <label for="email" class="form-label">Email address</label>
                            <div>
                                <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ $email ?? old('email') }}" required autocomplete="email" autofocus>

                                @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">New password</label>
                            <div>
                                <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="new-password">

                                @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="password-confirm" class="form-label">Confirm new password</label>
                            <div>
                                <input id="password-confirm" type="password" class="form-control" name="password_confirmation" required autocomplete="new-password">
                            </div>
                        </div>

                        <div class="auth-actions">
                            <button type="submit" class="btn btn-primary btn-lg">Reset password</button>
                        </div>
                        <div class="auth-links">
                            <a href="{{ route('login') }}">Back to sign in</a>
                        </div>
                    </form>
</section>
@endsection
