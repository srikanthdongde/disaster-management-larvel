<?php

namespace App\Http\Controllers;

use App\Models\Alert;
use App\Models\Disaster;
use App\Models\Resource;
use App\Models\User;

/**
 * AdminController
 * Unit III — Controller Middleware (admin middleware applied in routes)
 */
class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'admin']);
    }

    public function index()
    {
        $disasterCount = Disaster::count();
        $activeAlerts  = Alert::where('is_active', true)->count();
        $userCount     = User::count();
        $resourceCount = Resource::count();
        $recentAlerts  = Alert::latest()->take(10)->get();

        return view('admin.dashboard', compact(
            'disasterCount', 'activeAlerts', 'userCount', 'resourceCount', 'recentAlerts'
        ));
    }
}
