<?php

namespace App\Http\Controllers;

use App\Models\Resource;
use Illuminate\Http\Request;

/**
 * PreparednessController
 * Unit III — Advanced Routing (Parameter Constraints applied in routes/web.php)
 * Unit II  — Passing Data to Views
 */
class PreparednessController extends Controller
{
    /** GET /preparedness */
    public function index()
    {
        $resources = Resource::where('is_published', true)->get();
        return view('preparedness.index', compact('resources'));
    }

    /** GET /preparedness/checklist */
    public function checklist()
    {
        return view('preparedness.checklist');
    }

    /**
     * GET /preparedness/{type}
     * Unit III — Route Parameter with constraint: [a-z\-]+
     */
    public function guide(string $type)
    {
        $guides = [
            'emergency-kit'  => ['title' => 'Build Your Emergency Kit',     'icon' => '🎒'],
            'family-plan'    => ['title' => 'Create a Family Emergency Plan','icon' => '👨‍👩‍👧‍👦'],
            'evacuation'     => ['title' => 'Evacuation Planning Guide',     'icon' => '🚨'],
            'first-aid'      => ['title' => 'Basic First Aid Skills',        'icon' => '🏥'],
            'community-plan' => ['title' => 'Community Disaster Planning',   'icon' => '🏘️'],
            'flood'          => ['title' => 'Flood Preparedness',            'icon' => '🌊'],
            'earthquake'     => ['title' => 'Earthquake Preparedness',       'icon' => '🏚️'],
            'cyclone'        => ['title' => 'Cyclone Preparedness',          'icon' => '🌪️'],
        ];

        $guide = $guides[$type] ?? ['title' => ucwords(str_replace('-', ' ', $type)), 'icon' => '📋'];

        return view('preparedness.guide', compact('guide', 'type'));
    }
}
