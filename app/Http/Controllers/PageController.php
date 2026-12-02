<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Association;
use App\Models\EmergencyInfo;
use App\Models\Hotel;
use App\Models\Restaurant;
use App\Models\Transportation;
use Illuminate\Contracts\View\View;

class PageController extends Controller
{
    public function home(): View
    {
        return view('pages.home', [
            'stats' => [
                'routes' => Transportation::query()->count(),
                'associations' => Association::query()->count(),
                'hotels' => Hotel::query()->count(),
                'restaurants' => Restaurant::query()->count(),
                'emergencies' => EmergencyInfo::query()->count(),
            ],
        ]);
    }

    public function guide(): View
    {
        return view('pages.guide');
    }
}
