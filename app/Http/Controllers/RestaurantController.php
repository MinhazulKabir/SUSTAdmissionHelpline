<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Restaurant;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class RestaurantController extends Controller
{
    public function __invoke(Request $request): View
    {
        $search = $request->string('q', $request->string('search_restaurant')->toString())
            ->trim()
            ->toString();

        $restaurants = Restaurant::query()
            ->search($search)
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        return view('pages.restaurants', compact('restaurants', 'search'));
    }
}
