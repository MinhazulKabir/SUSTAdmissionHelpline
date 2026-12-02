@extends('layouts.auth')

@section('title', 'Set New Password')

@section('content')
<div class="stack">
    <div>
        <h1 style="margin:0; font-size:1.35rem;">Set New Password</h1>
        <p class="muted" style="margin:0.2rem 0 0; font-size:0.9rem;">Choose a strong new password for your account.</p>
    </div>

    <form method="POST" action="{{ route('password.update') }}" class="stack">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">

        <x-form-field
            name="email"
            label="Email Address"
            type="email"
            :value="$email"
            :required="true"
        />

        <x-form-field
            name="password"
            label="New Password"
            type="password"
            :required="true"
        />

        <x-form-field
            name="password_confirmation"
            label="Confirm Password"
            type="password"
            :required="true"
        />

        <button type="submit" class="btn btn-primary" style="width:100%;">Reset Password</button>
    </form>
</div>
@endsection
