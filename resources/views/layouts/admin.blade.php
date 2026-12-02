<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin Panel') — {{ config('app.name') }}</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Noto+Sans+Bengali:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <div class="admin-shell">
        <aside class="admin-sidebar">
            <a href="{{ route('admin.dashboard') }}" class="admin-brand">
                <span class="brand-mark" aria-hidden="true">S</span>
                <span>SUST Helpline Admin</span>
            </a>

            <ul class="admin-nav">
                <li><a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">Dashboard</a></li>
                <li><a href="{{ route('admin.transportations.index') }}" class="{{ request()->routeIs('admin.transportations.*') ? 'active' : '' }}">Transportations</a></li>
                <li><a href="{{ route('admin.associations.index') }}" class="{{ request()->routeIs('admin.associations.*') ? 'active' : '' }}">Associations</a></li>
                <li><a href="{{ route('admin.hotels.index') }}" class="{{ request()->routeIs('admin.hotels.*') ? 'active' : '' }}">Hotels</a></li>
                <li><a href="{{ route('admin.restaurants.index') }}" class="{{ request()->routeIs('admin.restaurants.*') ? 'active' : '' }}">Restaurants</a></li>
                <li><a href="{{ route('admin.emergency-infos.index') }}" class="{{ request()->routeIs('admin.emergency-infos.*') ? 'active' : '' }}">Emergency Info</a></li>
                <li><a href="{{ route('admin.users.index') }}" class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}">Users</a></li>
                <li><a href="{{ route('admin.roles.index') }}" class="{{ request()->routeIs('admin.roles.*') ? 'active' : '' }}">Roles</a></li>
                <li><a href="{{ route('password.edit') }}" class="{{ request()->routeIs('password.edit') ? 'active' : '' }}">Change Password</a></li>
                <li>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit">Logout</button>
                    </form>
                </li>
            </ul>
        </aside>

        <div class="admin-main">
            <header class="admin-topbar">
                <div>
                    <strong>{{ auth()->user()->name }}</strong>
                    <span class="muted" style="font-size:0.86rem;">({{ auth()->user()->email }})</span>
                </div>
                <a href="{{ route('home') }}" class="btn btn-sm btn-secondary">View Public Site</a>
            </header>

            <main class="admin-content">
                <x-alert />
                @yield('content')
            </main>
        </div>
    </div>

    <script src="{{ asset('js/app.js') }}" defer></script>
</body>
</html>
