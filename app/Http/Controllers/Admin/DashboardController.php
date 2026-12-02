<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Association;
use App\Models\EmergencyInfo;
use App\Models\Hotel;
use App\Models\Restaurant;
use App\Models\Role;
use App\Models\Transportation;
use App\Models\User;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'metrics' => [
                ['label' => 'Transport Routes', 'count' => Transportation::query()->count(), 'trashed' => Transportation::onlyTrashed()->count(), 'route' => route('admin.transportations.index')],
                ['label' => 'Associations', 'count' => Association::query()->count(), 'trashed' => Association::onlyTrashed()->count(), 'route' => route('admin.associations.index')],
                ['label' => 'Hotels', 'count' => Hotel::query()->count(), 'trashed' => Hotel::onlyTrashed()->count(), 'route' => route('admin.hotels.index')],
                ['label' => 'Restaurants', 'count' => Restaurant::query()->count(), 'trashed' => Restaurant::onlyTrashed()->count(), 'route' => route('admin.restaurants.index')],
                ['label' => 'Emergency Info', 'count' => EmergencyInfo::query()->count(), 'trashed' => EmergencyInfo::onlyTrashed()->count(), 'route' => route('admin.emergency-infos.index')],
                ['label' => 'Users', 'count' => User::query()->count(), 'trashed' => 0, 'route' => route('admin.users.index')],
                ['label' => 'Roles', 'count' => Role::query()->count(), 'trashed' => 0, 'route' => route('admin.roles.index')],
            ],
        ]);
    }
}
