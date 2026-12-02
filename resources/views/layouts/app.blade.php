<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="SUST Undergraduate Admission Helpline — campus routes, student associations, hotels, restaurants, and emergency guidance in Sylhet.">
    <title>@yield('title', config('app.name'))</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Noto+Sans+Bengali:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    @stack('styles')
</head>
<body>
    <header class="site-header">
        <div class="container nav-inner">
            <a class="brand" href="{{ route('home') }}">
                <span class="brand-mark" aria-hidden="true">S</span>
                <span>SUST Admission Helpline</span>
            </a>

            <button
                type="button"
                class="nav-toggle"
                data-nav-toggle
                aria-expanded="false"
                aria-controls="primary-nav"
            >
                Menu
            </button>

            <div class="nav-collapse" id="primary-nav" data-nav-collapse>
                <nav aria-label="Main navigation">
                    <ul class="nav-links">
                        <li><a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Home</a></li>
                        <li><a href="{{ route('transportation.index') }}" class="{{ request()->routeIs('transportation.*') ? 'active' : '' }}">Transportation</a></li>
                        <li><a href="{{ route('associations.index') }}" class="{{ request()->routeIs('associations.*') ? 'active' : '' }}">Associations</a></li>
                        <li><a href="{{ route('hotels.index') }}" class="{{ request()->routeIs('hotels.*') ? 'active' : '' }}">Hotels</a></li>
                        <li><a href="{{ route('restaurants.index') }}" class="{{ request()->routeIs('restaurants.*') ? 'active' : '' }}">Restaurants</a></li>
                        <li><a href="{{ route('emergency.index') }}" class="{{ request()->routeIs('emergency.*') ? 'active' : '' }}">Emergency</a></li>
                        <li><a href="{{ route('guide') }}" class="{{ request()->routeIs('guide') ? 'active' : '' }}">Guide</a></li>
                    </ul>
                </nav>
            </div>

            <div class="nav-actions">
                @auth
                    @can('admin')
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-sm btn-secondary">Admin Panel</a>
                    @endcan
                    <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-primary">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-sm btn-secondary">Admin Login</a>
                @endauth
            </div>
        </div>
    </header>

    <main class="page-main">
        <div class="container">
            <x-alert />
            @yield('content')
        </div>
    </main>

    <footer class="site-footer">
        <div class="container grid grid-3">
            <div>
                <h3>SUST Admission Helpline</h3>
                <p>শাহজালাল বিজ্ঞান ও প্রযুক্তি বিশ্ববিদ্যালয়ে স্নাতক ভর্তি পরীক্ষায় অংশগ্রহণকারী পরীক্ষার্থী ও অভিভাবকদের সহায়তার জন্য নির্মিত প্ল্যাটফর্ম।</p>
            </div>

            <div>
                <h3>Important Links</h3>
                <ul class="footer-links">
                    <li><a href="https://www.sust.edu" target="_blank" rel="noopener noreferrer">SUST Official Website</a></li>
                    <li><a href="https://admission.sust.edu.bd" target="_blank" rel="noopener noreferrer">SUST Admission Portal</a></li>
                    <li><a href="https://en.wikipedia.org/wiki/Shahjalal_University_of_Science_and_Technology" target="_blank" rel="noopener noreferrer">SUST on Wikipedia</a></li>
                    <li><a href="{{ route('emergency.index') }}">Sylhet Emergency Contacts</a></li>
                </ul>
            </div>

            <div>
                <h3>Project Credits</h3>
                <p>
                    Created by <strong>Minhazul Kabir</strong><br>
                    Supervised by <strong>Md. Mahadi Hasan Nahid</strong><br>
                    Department of Computer Science and Engineering (CSE)<br>
                    Shahjalal University of Science and Technology, Sylhet - 3114
                </p>
            </div>
        </div>
    </footer>

    <script src="{{ asset('js/app.js') }}" defer></script>
    @stack('scripts')
</body>
</html>
