@extends('layouts.app')

@section('title', 'Emergency Information & Tips — SUST Admission Helpline')

@section('content')
<div class="stack">
    <x-page-header
        title="Emergency Contacts &amp; Admission Tips"
        subtitle="Important police, medical, and admission-day guidelines for candidates and guardians in Sylhet."
    >
        <x-search-bar
            :action="route('emergency.index')"
            :value="$search"
            placeholder="Search contacts or tips..."
        />
    </x-page-header>

    <section class="card" style="display:flex; flex-wrap:wrap; gap:0.65rem; align-items:center;">
        <strong>Quick Dial:</strong>
        <a href="tel:999" class="badge badge-danger">999 — National Emergency</a>
        <a href="tel:16263" class="badge badge-info">16263 — Health Helpline</a>
        <a href="tel:01320069998" class="badge">01320-069998 — SMP Control Room</a>
        <a href="tel:333" class="badge badge-amber">333 — National Info Center</a>
    </section>

    @if ($emergencies->isEmpty())
        <div class="card empty-state">
            <p style="margin:0;">No emergency records matched your search.</p>
        </div>
    @else
        <div class="grid grid-2">
            @foreach ($emergencies as $item)
                <article class="card stack-sm">
                    <div style="display:flex; justify-content:space-between; align-items:flex-start; gap:0.5rem;">
                        <h2 style="margin:0; font-size:1.08rem;">{{ $item->title }}</h2>
                        @if ($item->category)
                            <span class="badge {{ strtolower($item->category) === 'emergency' ? 'badge-danger' : 'badge-amber' }}">
                                {{ $item->category }}
                            </span>
                        @endif
                    </div>

                    @if ($item->phone)
                        <div>
                            <a href="tel:{{ preg_replace('/[^0-9+]/', '', $item->phone) }}" class="badge">
                                Call: {{ $item->phone }}
                            </a>
                        </div>
                    @endif

                    <div class="prose">
                        {!! $item->safeDescription() !!}
                    </div>
                </article>
            @endforeach
        </div>
    @endif
</div>
@endsection
