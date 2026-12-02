@extends('layouts.app')

@section('title', 'Restaurant Information — SUST Admission Helpline')

@section('content')
<div class="stack">
    <x-page-header
        title="Restaurants &amp; Dining"
        subtitle="Popular dining spots near SUST campus and across Sylhet city."
    >
        <x-search-bar
            :action="route('restaurants.index')"
            :value="$search"
            placeholder="Search restaurant or location..."
        />
    </x-page-header>

    @if ($restaurants->isEmpty())
        <div class="card empty-state">
            <p style="margin:0;">No restaurants matched your search. Try another keyword.</p>
        </div>
    @else
        <div class="grid grid-3">
            @foreach ($restaurants as $restaurant)
                <article class="card stack-sm">
                    <h2 style="margin:0; font-size:1.1rem;">{{ $restaurant->name }}</h2>

                    <div style="display:flex; flex-wrap:wrap; gap:0.4rem;">
                        @if ($restaurant->address)
                            <span class="badge badge-muted">{{ $restaurant->address }}</span>
                        @endif
                        @if ($restaurant->phone)
                            <a href="tel:{{ preg_replace('/[^0-9+]/', '', $restaurant->phone) }}" class="badge">
                                Call: {{ $restaurant->phone }}
                            </a>
                        @endif
                    </div>

                    <div class="prose">
                        {!! $restaurant->safeDescription() !!}
                    </div>
                </article>
            @endforeach
        </div>

        {{ $restaurants->links() }}
    @endif
</div>
@endsection
