<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Sign In') — {{ config('app.name') }}</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <main class="auth-page">
        <div class="auth-card stack">
            <div style="text-align:center;">
                <a href="{{ route('home') }}" class="brand" style="justify-content:center;">
                    <span class="brand-mark" aria-hidden="true">S</span>
                    <span>SUST Admission Helpline</span>
                </a>
            </div>

            <x-alert />

            <div class="card">
                @yield('content')
            </div>

            <p style="text-align:center; font-size:0.88rem;" class="muted">
                <a href="{{ route('home') }}">&larr; Back to public helpline</a>
            </p>
        </div>
    </main>
    <script src="{{ asset('js/app.js') }}" defer></script>
</body>
</html>
