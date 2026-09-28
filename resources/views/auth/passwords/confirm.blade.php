@extends('layouts.auth')

@section('content')
<section class="auth-panel" aria-labelledby="confirm-password-heading">
                    <div class="mb-4">
                        <h1 id="confirm-password-heading" class="mb-2">Confirm your password</h1>
                        <p class="text-muted mb-0">Please confirm your password before continuing.</p>
                    </div>

                    <form method="POST" action="{{ route('password.confirm') }}">
                        @csrf

                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <div>
                                <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="current-password">

                                @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="auth-actions">
                                <button type="submit" class="btn btn-primary btn-lg">Confirm password</button>

                                @if (Route::has('password.request'))
                                    <a class="btn btn-outline-secondary" href="{{ route('password.request') }}">Forgot your password?</a>
                                @endif
                        </div>
                    </form>
</section>
@endsection
