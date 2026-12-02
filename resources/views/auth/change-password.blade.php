@extends(auth()->user()?->isAdmin() ? 'layouts.admin' : 'layouts.app')

@section('title', 'Change Password')

@section('content')
<div class="stack" style="max-width:560px;">
    <x-page-header
        title="Change Password"
        subtitle="Update your account password. Use at least 8 characters."
    />

    <div class="card">
        <form method="POST" action="{{ route('password.change') }}" class="stack">
            @csrf
            @method('PATCH')

            <x-form-field
                name="current_password"
                label="Current Password"
                type="password"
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
                label="Confirm New Password"
                type="password"
                :required="true"
            />

            <div style="display:flex; gap:0.6rem;">
                <button type="submit" class="btn btn-primary">Update Password</button>
                <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
