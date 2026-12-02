@extends('layouts.app')

@section('title', 'SUST Admission Helpline — Campus Guide & Student Support')

@section('content')
<div class="stack-lg">
    <section class="hero">
        <div class="hero-grid">
            <div class="stack-sm">
                <span class="hero-pill">Shahjalal University of Science and Technology, Sylhet</span>
                <h1>SUST Undergraduate Admission Helpline</h1>
                <p>
                    Find verified Sylhet transport routes and fares to Kumargaon campus, district student associations,
                    hotels, restaurants, and 24/7 emergency contacts in one fast, mobile-friendly guide.
                </p>
                <div style="display:flex; flex-wrap:wrap; gap:0.65rem; padding-top:0.4rem;">
                    <a href="{{ route('transportation.index') }}" class="btn btn-light">Find Campus Routes</a>
                    <a href="{{ route('associations.index') }}" class="btn btn-secondary" style="background:rgba(255,255,255,0.14); color:#fff; border-color:rgba(255,255,255,0.3);">District Associations</a>
                    <a href="{{ route('emergency.index') }}" class="btn btn-secondary" style="background:rgba(255,255,255,0.14); color:#fff; border-color:rgba(255,255,255,0.3);">Emergency (999)</a>
                </div>
            </div>

            <div class="hero-stats">
                <a href="{{ route('transportation.index') }}" class="hero-stat" style="color:#fff; text-decoration:none;">
                    <span class="hero-stat-value">{{ $stats['routes'] }}</span>
                    <span class="hero-stat-label">Transport Routes</span>
                </a>
                <a href="{{ route('associations.index') }}" class="hero-stat" style="color:#fff; text-decoration:none;">
                    <span class="hero-stat-value">{{ $stats['associations'] }}</span>
                    <span class="hero-stat-label">District Associations</span>
                </a>
                <a href="{{ route('hotels.index') }}" class="hero-stat" style="color:#fff; text-decoration:none;">
                    <span class="hero-stat-value">{{ $stats['hotels'] }}</span>
                    <span class="hero-stat-label">Nearby Hotels</span>
                </a>
                <a href="{{ route('restaurants.index') }}" class="hero-stat" style="color:#fff; text-decoration:none;">
                    <span class="hero-stat-value">{{ $stats['restaurants'] }}</span>
                    <span class="hero-stat-label">Dining Spots</span>
                </a>
            </div>
        </div>
    </section>

    <section class="grid grid-3">
        <a href="{{ route('transportation.index') }}" class="card card-hover" style="color:inherit; text-decoration:none;">
            <span class="badge">Transport &amp; Map</span>
            <h2 style="margin:0.65rem 0 0.35rem; font-size:1.15rem;">Campus Transportation</h2>
            <p class="muted" style="margin:0;">Check CNG, auto, and town-bus routes from Railway Station, Kadamtali, Ambarkhana, and Airport to SUST Gate with estimated fares.</p>
        </a>

        <a href="{{ route('associations.index') }}" class="card card-hover" style="color:inherit; text-decoration:none;">
            <span class="badge">Student Support</span>
            <h2 style="margin:0.65rem 0 0.35rem; font-size:1.15rem;">District Associations</h2>
            <p class="muted" style="margin:0;">Connect with your home district's SUST student association for exam-day assistance, accommodation help, and campus directions.</p>
        </a>

        <a href="{{ route('emergency.index') }}" class="card card-hover" style="color:inherit; text-decoration:none;">
            <span class="badge badge-danger">Urgent Help</span>
            <h2 style="margin:0.65rem 0 0.35rem; font-size:1.15rem;">Emergency &amp; Tips</h2>
            <p class="muted" style="margin:0;">Quick access to Bangladesh 999, Sylhet Metropolitan Police, Health Helpline 16263, official admission links, and exam-day advice.</p>
        </a>
    </section>

    <article class="card stack">
        <div>
            <span class="badge">Campus Overview</span>
            <h2 style="margin:0.5rem 0 0.25rem;">শাহজালাল বিজ্ঞান ও প্রযুক্তি বিশ্ববিদ্যালয় (SUST)</h2>
            <p class="muted" style="margin:0;">সিলেট শহর থেকে প্রায় ৫ কিলোমিটার দূরে কুমারগাঁওয়ে অবস্থিত বাংলাদেশের অন্যতম শীর্ষ সরকারি বিজ্ঞান ও প্রযুক্তি বিশ্ববিদ্যালয়।</p>
        </div>

        <div class="grid grid-2">
            <div class="stack-sm">
                <h3 style="margin:0; font-size:1.05rem;">সংক্ষিপ্ত ইতিহাস ও একাডেমিক কাঠামো</h3>
                <p class="muted" style="margin:0;">
                    ১৯৮৬ সালের ২৫শে আগস্ট প্রতিষ্ঠিত হয়ে ১৯৯১ সালের ১৩ই ফেব্রুয়ারি তিনটি বিভাগ নিয়ে সাস্টের একাডেমিক কার্যক্রম শুরু হয়।
                    বাংলাদেশে প্রথম সমন্বিত সম্মান কোর্স এবং ১৯৯৬–৯৭ সেশন থেকে আমেরিকান সেমিস্টার ক্রেডিট পদ্ধতি প্রবর্তন করে বিশ্ববিদ্যালয়টি।
                    এছাড়া বাংলাদেশের প্রথম বাংলা সার্চ ইঞ্জিন <strong>“পিপীলিকা”</strong> এবং এসএমএস-ভিত্তিক স্বয়ংক্রিয় ভর্তি নিবন্ধন ব্যবস্থার উদ্ভাবন এই বিশ্ববিদ্যালয়েরই অবদান।
                </p>
                <p class="muted" style="margin:0;">
                    ক্যাম্পাসে একাধিক অনুষদের (School) অধীনে ২৭টি প্রতিষ্ঠিত বিভাগ এবং ইনস্টিটিউট অব ইনফরমেশন অ্যান্ড কমিউনিকেশন টেকনোলজি (IICT) সহ গবেষণা কেন্দ্র পরিচালিত হয়।
                    অফিশিয়াল ভর্তি তথ্যের জন্য ভিজিট করুন:
                    <a href="https://admission.sust.edu.bd" target="_blank" rel="noopener noreferrer">admission.sust.edu.bd</a>
                </p>
            </div>

            <div class="stack-sm">
                <h3 style="margin:0; font-size:1.05rem;">অনুষদ ও উল্লেখযোগ্য বিভাগসমূহ</h3>
                <ul class="muted" style="margin:0; padding-left:1.2rem;">
                    <li><strong>School of Applied Sciences &amp; Technology:</strong> ARC, CEP, CEE, CSE, EEE, FET, IPE, MEE, PME (ও IICT-এর অধীনে SWE)</li>
                    <li><strong>School of Physical Sciences:</strong> Chemistry, Geography &amp; Environment, Mathematics, Physics, Statistics, Oceanography</li>
                    <li><strong>School of Life Sciences:</strong> Biochemistry &amp; Molecular Biology (BMB), Genetic Engineering &amp; Biotechnology (GEB)</li>
                    <li><strong>School of Social Sciences:</strong> Anthropology, Bangla, Economics, English, Political Studies, Public Administration, Social Work, Sociology</li>
                    <li><strong>School of Agriculture &amp; Mineral Sciences:</strong> Forestry &amp; Environmental Science (FES)</li>
                    <li><strong>School of Management &amp; Business Administration:</strong> Business Administration (BUS)</li>
                </ul>
            </div>
        </div>

        <hr style="border:0; border-top:1px solid var(--border); margin:0.5rem 0;">

        <div class="grid grid-2">
            <div class="stack-sm">
                <h3 style="margin:0; font-size:1.05rem;">আবাসিক হলসমূহ</h3>
                <ul class="muted" style="margin:0; padding-left:1.2rem;">
                    <li>শাহপরান হল</li>
                    <li>বিজয় ২৪ হল</li>
                    <li>সৈয়দ মুজতবা আলী হল</li>
                    <li>আয়েশা সিদ্দিকা হল</li>
                    <li>বেগম সিরাজুন্নেসা চৌধুরী হল</li>
                    <li>ফাতেমাতুজ জোহরা হল</li>
                </ul>
            </div>

            <div class="stack-sm">
                <h3 style="margin:0; font-size:1.05rem;">উপাচার্যবৃন্দ (সংক্ষিপ্ত তালিকা)</h3>
                <ol class="muted" style="margin:0; padding-left:1.25rem; font-size:0.9rem;">
                    <li>অধ্যাপক ড. ছদরুদ্দিন আহমেদ চৌধুরী (১৯৮৯–১৯৯৩)</li>
                    <li>অধ্যাপক ড. সৈয়দ মুহিব উদ্দিন আহমেদ (১৯৯৩–১৯৯৭)</li>
                    <li>অধ্যাপক মোহাম্মদ হাবিবুর রহমান (১৯৯৭–২০০১)</li>
                    <li>অধ্যাপক ড. মোঃ সালেহ উদ্দিন (২০০১ ও ২০০৯–২০১৩)</li>
                    <li>অধ্যাপক মোঃ শফিকুর রহমান (২০০২–২০০৩)</li>
                    <li>অধ্যাপক ড. মুসলেহ উদ্দিন আহমেদ (২০০৩–২০০৬)</li>
                    <li>অধ্যাপক মোঃ আমিনুল ইসলাম (২০০৬–২০০৯)</li>
                    <li>অধ্যাপক ড. মোঃ আমিনুল হক ভুঁইয়া (২০১৩–২০১৭)</li>
                    <li>অধ্যাপক ফরিদ উদ্দিন আহমেদ (২০১৭–২০২৪)</li>
                    <li>অধ্যাপক ড. এ. এম. সরওয়ারউদ্দিন চৌধুরী (২০২৪–২০২৬)</li>
                    <li><strong>অধ্যাপক ড. মোঃ খাইরুল ইসলাম</strong> (মে ২০২৬ – বর্তমান)</li>
                </ol>
            </div>
        </div>
    </article>
</div>
@endsection
