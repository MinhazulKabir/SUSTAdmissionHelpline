@extends('layouts.app')

@section('title', 'Transportation & Campus Routes — SUST Admission Helpline')

@push('styles')
    <link
        rel="stylesheet"
        href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
        crossorigin=""
    >
@endpush

@section('content')
<div class="stack">
    <x-page-header
        title="Campus Transportation &amp; Fares"
        subtitle="Select your starting point and destination in Sylhet to view available routes, stops, estimated fares, and map directions."
    />

    <section class="card">
        <form action="{{ route('transportation.index') }}" method="GET" class="route-filter-grid">
            <div class="form-group">
                <label for="source" class="form-label">Starting Point (A)</label>
                <select id="source" name="source" class="form-control">
                    <option value="">All starting points</option>
                    @foreach ($sources as $sourceOption)
                        <option value="{{ $sourceOption }}" @selected($selectedSource === $sourceOption)>
                            {{ $sourceOption }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="destination" class="form-label">Ending Point (B)</label>
                <select id="destination" name="destination" class="form-control">
                    <option value="">All destinations</option>
                    @foreach ($destinations as $destOption)
                        <option value="{{ $destOption }}" @selected($selectedDestination === $destOption)>
                            {{ $destOption }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="q" class="form-label">Keyword (optional)</label>
                <input
                    id="q"
                    type="search"
                    name="q"
                    value="{{ $search }}"
                    placeholder="e.g. Ambarkhana, CNG, Airport"
                    class="form-control"
                >
            </div>

            <div style="display:flex; flex-wrap:wrap; gap:0.5rem;">
                <button type="submit" class="btn btn-primary">Filter Routes</button>
                <button type="button" id="swap-points" class="btn btn-secondary">Swap</button>
                @if ($selectedSource !== '' || $selectedDestination !== '' || $search !== '')
                    <a href="{{ route('transportation.index') }}" class="btn btn-secondary">Reset</a>
                @endif
            </div>
        </form>
    </section>

    <section class="card stack-sm">
        <div style="display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:0.75rem;">
            <div>
                <h2 style="margin:0; font-size:1.15rem;">Sylhet &rarr; SUST Route Map</h2>
                <p id="map-status" class="muted" style="margin:0.15rem 0 0; font-size:0.88rem;">
                    Centered on Shahjalal University of Science &amp; Technology (Kumargaon, Sylhet).
                </p>
            </div>
            <div style="display:flex; flex-wrap:wrap; gap:0.5rem;">
                <button type="button" id="use-my-location" class="btn btn-sm btn-secondary">Use My GPS Location</button>
                <a
                    id="open-google-maps"
                    href="https://www.google.com/maps/dir/?api=1&origin=Ambarkhana,Sylhet&destination=Shahjalal+University+of+Science+and+Technology,Sylhet"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="btn btn-sm btn-primary"
                >
                    Open in Google Maps
                </a>
            </div>
        </div>

        <div id="sust-route-map" class="map-frame" aria-label="Interactive route map centered on SUST Sylhet"></div>
    </section>

    <section class="stack-sm">
        <h2 style="margin:0; font-size:1.15rem;">Available Routes ({{ $routes->count() }})</h2>

        @if ($routes->isEmpty())
            <div class="card empty-state">
                <p style="margin:0;">No matching routes found. Try clearing your filter or selecting a different starting point.</p>
            </div>
        @else
            <div class="grid grid-2">
                @foreach ($routes as $route)
                    <article class="card stack-sm">
                        <div style="display:flex; justify-content:space-between; align-items:flex-start; gap:0.75rem;">
                            <span class="badge">{{ $route->formattedCost() }}</span>
                            <a
                                href="https://www.google.com/maps/dir/?api=1&origin={{ urlencode($route->source) }}&destination={{ urlencode($route->destination) }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                style="font-size:0.84rem; font-weight:600;"
                            >
                                Directions &rarr;
                            </a>
                        </div>

                        <div class="route-path">
                            <span>{{ $route->source }}</span>
                            @if (filled($route->middle_point))
                                <span class="route-arrow">&rarr;</span>
                                <span class="muted" style="font-weight:500;">{{ $route->middle_point }}</span>
                            @endif
                            <span class="route-arrow">&rarr;</span>
                            <span>{{ $route->destination }}</span>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </section>
</div>
@endsection

@push('scripts')
    <script
        src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
        crossorigin=""
        defer
    ></script>
    @if ($googleMapsApiKey)
        <script
            src="https://maps.googleapis.com/maps/api/js?key={{ urlencode($googleMapsApiKey) }}"
            async
            defer
        ></script>
    @endif
@endpush
