<?php

namespace App\Http\Controllers;

use App\Models\Alert;
use App\Http\Requests\ContactRequest;
use Illuminate\Http\Request;

/**
 * AlertController
 * Unit II  — JSON Response, Attaching Headers
 * Unit III — Controller Middleware
 */
class AlertController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'admin'])->only(['create', 'store', 'destroy']);
    }

    /** GET /alerts — List all alerts */
    public function index()
    {
        $activeAlerts = Alert::where('is_active', true)->latest()->get();
        $pastAlerts   = Alert::where('is_active', false)
            ->where('created_at', '>=', now()->subDays(30))
            ->latest()->get();

        $counts = Alert::where('is_active', true)
            ->selectRaw('severity, count(*) as total')
            ->groupBy('severity')
            ->pluck('total', 'severity')
            ->toArray();

        return view('alerts.index', compact('activeAlerts', 'pastAlerts', 'counts'));
    }

    /** GET /alerts/{alert} */
    public function show(Alert $alert)
    {
        return view('alerts.show', compact('alert'));
    }

    /** GET /admin/alerts/create */
    public function create()
    {
        return view('alerts.create');
    }

    /** POST /admin/alerts */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'        => 'required|string|max:200',
            'description'  => 'required|string',
            'region'       => 'required|string|max:100',
            'severity'     => 'required|in:Low,Medium,High,Extreme',
            'instructions' => 'nullable|string',
            'issued_by'    => 'nullable|string|max:100',
        ]);

        $validated['is_active'] = true;
        $validated['issued_by'] = $validated['issued_by'] ?? auth()->user()->name;

        Alert::create($validated);

        // Send email notifications to users (handled via queue in production)
        // dispatch(new SendAlertNotifications($alert));

        return redirect()->route('alerts.index')
            ->with('success', 'Alert issued successfully and notifications sent.');
    }

    /** DELETE /admin/alerts/{alert} */
    public function destroy(Alert $alert)
    {
        $alert->update(['is_active' => false]);

        return redirect()->route('alerts.index')
            ->with('success', 'Alert marked as resolved.');
    }
}
