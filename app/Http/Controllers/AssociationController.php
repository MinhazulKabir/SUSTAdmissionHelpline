<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Association;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class AssociationController extends Controller
{
    public function __invoke(Request $request): View
    {
        $search = $request->string('q', $request->string('search_association')->toString())
            ->trim()
            ->toString();

        $associations = Association::query()
            ->search($search)
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        return view('pages.associations', compact('associations', 'search'));
    }
}
