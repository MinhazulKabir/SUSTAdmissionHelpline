@extends('layouts.auth')

@section('title', 'Forgot Password')

@section('content')
<div class="stack">
    <div>
        <h1 style="margin:0; font-size:1.35rem;">Reset Password</h1>
        <p class="muted" style="margin:0.2rem 0 0; font-size:0.9rem;">Enter your email address and we will send a password reset link.</p>
    </div>

    <form method="POST" action="{{ route('password.email') }}" class="stack">
        @csrf

        <x-form-field
            name="email"
            label="Email Address"
            type="email"
            :required="true"
            autofocus
        />

        <button type="submit" class="btn btn-primary" style="width:100%;">Send Reset Link</button>
    </form>

    <p style="margin:0; text-align:center; font-size:0.88rem;">
        <a href="{{ route('login') }}">Back to sign in</a>
    </p>
</div>
@endsection
