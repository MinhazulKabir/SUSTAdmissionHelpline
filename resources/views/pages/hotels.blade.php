@extends('layouts.app')

@section('title', 'Hotel Information — SUST Admission Helpline')

@section('content')
<div class="stack">
    <x-page-header
        title="Hotels &amp; Accommodation"
        subtitle="Verified hotels and lodges around Sylhet city with easy transport access to SUST campus."
    >
        <x-search-bar
            :action="route('hotels.index')"
            :value="$search"
            placeholder="Search hotel name or area..."
        />
    </x-page-header>

    @if ($hotels->isEmpty())
        <div class="card empty-state">
            <p style="margin:0;">No hotels matched your search. Try another name or area.</p>
        </div>
    @else
        <div class="grid grid-3">
            @foreach ($hotels as $hotel)
                <article class="card stack-sm">
                    <h2 style="margin:0; font-size:1.1rem;">{{ $hotel->name }}</h2>

                    <div style="display:flex; flex-wrap:wrap; gap:0.4rem;">
                        @if ($hotel->address)
                            <span class="badge badge-muted">{{ $hotel->address }}</span>
                        @endif
                        @if ($hotel->phone)
                            <a href="tel:{{ preg_replace('/[^0-9+]/', '', $hotel->phone) }}" class="badge">
                                Call: {{ $hotel->phone }}
                            </a>
                        @endif
                    </div>

                    <div class="prose">
                        {!! $hotel->safeDescription() !!}
                    </div>
                </article>
            @endforeach
        </div>

        {{ $hotels->links() }}
    @endif
</div>
@endsection
