<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\EmergencyInfo;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class EmergencyController extends Controller
{
    public function __invoke(Request $request): View
    {
        $search = $request->string('q')->trim()->toString();

        $emergencies = EmergencyInfo::query()
            ->search($search)
            ->orderBy('id')
            ->get();

        return view('pages.emergency', compact('emergencies', 'search'));
    }
}
