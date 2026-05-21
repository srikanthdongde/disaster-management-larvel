<?php

namespace App\Http\Controllers;

use App\Models\Disaster;
use App\Models\Alert;
use App\Models\Resource;
use Illuminate\Http\Request;

/**
 * HomeController
 * Unit II  — Request Lifecycle, Views, Passing Data to Views
 * Unit III — Basic Controllers
 */
class HomeController extends Controller
{
    /**
     * Landing page.
     * Demonstrates: Passing Data to Views (Unit II)
     */
    public function index()
    {
        // Share data with the view
        $disasters    = Disaster::latest()->take(6)->get();
        $activeAlerts = Alert::where('is_active', true)->latest()->take(3)->get();
        $disasterCount = Disaster::count();
        $resourceCount = Resource::count();
        $alertCount    = Alert::where('is_active', true)->count();

        // Passing data to view (Unit II)
        return view('home.index', compact(
            'disasters',
            'activeAlerts',
            'disasterCount',
            'resourceCount',
            'alertCount'
        ));
    }

    /**
     * Authenticated user dashboard.
     */
    public function dashboard(Request $request)
    {
        $user         = $request->user();
        $activeAlerts = Alert::where('is_active', true)->latest()->get();
        $disasters    = Disaster::latest()->take(4)->get();

        return view('dashboard', compact('user', 'activeAlerts', 'disasters'));
    }
}
