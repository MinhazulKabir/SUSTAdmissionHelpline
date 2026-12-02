<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Transportation;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class TransportationController extends Controller
{
    public function __invoke(Request $request): View
    {
        $source = $request->string('source')->trim()->toString();
        $destination = $request->string('destination')->trim()->toString();
        $search = $request->string('q')->trim()->toString();

        $sources = Transportation::query()
            ->distinct()
            ->orderBy('source')
            ->pluck('source');

        $destinations = Transportation::query()
            ->distinct()
            ->orderBy('destination')
            ->pluck('destination');

        $routes = Transportation::query()
            ->matchingRoute($source, $destination)
            ->search($search)
            ->orderBy('id')
            ->get();

        return view('pages.transportations', [
            'routes' => $routes,
            'sources' => $sources,
            'destinations' => $destinations,
            'selectedSource' => $source,
            'selectedDestination' => $destination,
            'search' => $search,
            'googleMapsApiKey' => config('services.google_maps.key'),
        ]);
    }
}
