@extends('layouts.auth')

@section('title', 'Admin Sign In')

@section('content')
<div class="stack">
    <div>
        <h1 style="margin:0; font-size:1.35rem;">Sign In</h1>
        <p class="muted" style="margin:0.2rem 0 0; font-size:0.9rem;">Access the SUST Admission Helpline admin panel.</p>
    </div>

    <form method="POST" action="{{ route('login.store') }}" class="stack">
        @csrf

        <x-form-field
            name="email"
            label="Email Address"
            type="email"
            :required="true"
            placeholder="admin@admin.com"
            autofocus
        />

        <x-form-field
            name="password"
            label="Password"
            type="password"
            :required="true"
            placeholder="••••••••"
        />

        <div style="display:flex; align-items:center; justify-content:space-between; gap:0.5rem;">
            <label style="display:inline-flex; align-items:center; gap:0.45rem; font-size:0.88rem; cursor:pointer;">
                <input type="checkbox" name="remember" value="1">
                <span>Remember me</span>
            </label>
            <a href="{{ route('password.request') }}" style="font-size:0.88rem;">Forgot password?</a>
        </div>

        <button type="submit" class="btn btn-primary" style="width:100%;">Sign In</button>
    </form>
</div>
@endsection
