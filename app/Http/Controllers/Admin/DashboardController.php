<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Pokemon;
use App\Models\Collection;
use App\Models\Team;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'users' => User::count(),
            'pokemon' => Pokemon::count(),
            'collections' => Collection::count(),
            'teams' => Team::count(),
            'admins' => User::whereIn('role', ['owner', 'admin'])->count(),
        ];

        return view('admin.dashboard', compact('stats'));
    }
}
