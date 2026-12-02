<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Hotel;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class HotelController extends Controller
{
    public function __invoke(Request $request): View
    {
        $search = $request->string('q', $request->string('search_hotel')->toString())
            ->trim()
            ->toString();

        $hotels = Hotel::query()
            ->search($search)
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        return view('pages.hotels', compact('hotels', 'search'));
    }
}
