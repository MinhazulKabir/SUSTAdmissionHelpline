@extends('layouts.app')

@section('title', 'How to Use — SUST Admission Helpline')

@section('content')
<div class="stack">
    <x-page-header
        title="কিভাবে ব্যবহার করবেন? (User Guide)"
        subtitle="সাস্ট অ্যাডমিশন হেল্পলাইন অ্যাপের প্রতিটি সেকশন ব্যবহারের সহজ নির্দেশিকা।"
    />

    <div class="grid grid-2">
        <article class="card stack-sm">
            <span class="badge">1. Transportation</span>
            <h2 style="margin:0; font-size:1.1rem;">যাতায়াত ও ভাড়ার তথ্য</h2>
            <p class="muted" style="margin:0;">
                <strong>Starting Point (A)</strong> এবং <strong>Ending Point (B)</strong> নির্বাচন করে <strong>Filter Routes</strong> চাপুন।
                রেলওয়ে স্টেশন, কদমতলী বাস টার্মিনাল, আম্বরখানা বা বিমানবন্দর থেকে সাস্ট গেট পর্যন্ত সম্ভাব্য ভাড়া, মধ্যবর্তী স্টপেজ ও ম্যাপ নির্দেশনা দেখতে পাবেন।
                প্রয়োজনে <strong>Use My GPS Location</strong> অথবা <strong>Open in Google Maps</strong> ব্যবহার করতে পারেন।
            </p>
        </article>

        <article class="card stack-sm">
            <span class="badge">2. Associations</span>
            <h2 style="margin:0; font-size:1.1rem;">জেলাভিত্তিক ছাত্র সংগঠন</h2>
            <p class="muted" style="margin:0;">
                সাস্টে অধ্যয়নরত আপনার নিজ জেলার সিনিয়র শিক্ষার্থীদের সংগঠন খুঁজে পেতে সার্চ বক্সে জেলার নাম (যেমন: <em>Dhaka</em>, <em>Cumilla</em>, <em>Dinajpur</em>) লিখে সার্চ দিন।
                ভর্তি পরীক্ষার দিন ক্যাম্পাস গেটের হেল্প ডেস্ক ও থাকা-খাওয়ার পরামর্শ পেতে পারবেন।
            </p>
        </article>

        <article class="card stack-sm">
            <span class="badge">3. Hotels</span>
            <h2 style="margin:0; font-size:1.1rem;">হোটেল ও আবাসন তথ্য</h2>
            <p class="muted" style="margin:0;">
                সিলেট শহরে অবস্থিত পরিচিত হোটেল ও লজের ঠিকানা, ফোন নম্বর এবং সাস্ট ক্যাম্পাসে যাতায়াতের সুবিধাসমূহ এখানে পাবেন।
                হোটেলের নাম বা এলাকার নাম (যেমন: <em>Dargah Gate</em>, <em>Ambarkhana</em>) লিখে সার্চ দিন।
            </p>
        </article>

        <article class="card stack-sm">
            <span class="badge">4. Restaurants</span>
            <h2 style="margin:0; font-size:1.1rem;">রেস্তোরাঁ ও খাবারের তথ্য</h2>
            <p class="muted" style="margin:0;">
                সিলেট শহর ও সাস্ট ক্যাম্পাসের আশেপাশে সাশ্রয়ী এবং জনপ্রিয় খাবারের রেস্তোরাঁর ঠিকানা ও যোগাযোগ নম্বর সার্চ করে সহজেই খুঁজে নিন।
            </p>
        </article>

        <article class="card stack-sm">
            <span class="badge badge-danger">5. Emergency</span>
            <h2 style="margin:0; font-size:1.1rem;">জরুরি যোগাযোগ ও সতর্কতা</h2>
            <p class="muted" style="margin:0;">
                জাতীয় জরুরি সেবা <strong>999</strong>, স্বাস্থ্য বাতায়ন <strong>16263</strong>, সিলেট মেট্রোপলিটন পুলিশ কন্ট্রোল রুম এবং ভর্তি পরীক্ষার দিনের গুরুত্বপূর্ণ নির্দেশনা একসাথে এখানে পাবেন।
            </p>
        </article>

        <article class="card stack-sm">
            <span class="badge badge-info">6. Official Links</span>
            <h2 style="margin:0; font-size:1.1rem;">অফিশিয়াল ভর্তি পোর্টাল</h2>
            <p class="muted" style="margin:0;">
                আবেদন, প্রবেশপত্র, আসন বিন্যাস ও ফলাফলের জন্য সর্বদা বিশ্ববিদ্যালয়ের অফিশিয়াল ওয়েবসাইট
                <a href="https://admission.sust.edu.bd" target="_blank" rel="noopener noreferrer">admission.sust.edu.bd</a>
                এবং
                <a href="https://www.sust.edu" target="_blank" rel="noopener noreferrer">www.sust.edu</a>
                অনুসরণ করুন।
            </p>
        </article>
    </div>
</div>
@endsection
