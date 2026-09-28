@extends('layouts.auth')

@section('content')
<section class="auth-panel" aria-labelledby="verify-email-heading">
                    <div class="mb-4">
                        <h1 id="verify-email-heading" class="mb-2">Verify your email address</h1>
                        <p class="text-muted mb-0">Check your inbox for a verification link before continuing.</p>
                    </div>
                    @if (session('resent'))
                        <div class="alert alert-success" role="alert">
                            {{ __('A fresh verification link has been sent to your email address.') }}
                        </div>
                    @endif

                    <p class="mb-3">If you did not receive the email, request another verification link below.</p>
                    <form method="POST" action="{{ route('verification.resend') }}">
                        @csrf
                        <div class="auth-actions">
                            <button type="submit" class="btn btn-primary btn-lg">Send verification email again</button>
                        </div>
                    </form>
</section>
@endsection
