<?php

namespace App\Http\Controllers;

use App\Models\Disaster;
use App\Http\Requests\StoreDisasterRequest;
use Illuminate\Http\Request;

/**
 * DisasterController — RESTful Resource Controller
 *
 * Unit III — Restful Resource Controllers
 * Unit V   — Form Validation via StoreDisasterRequest
 * Unit VI  — CRUD using Query Builder / Eloquent
 *
 * All 7 RESTful actions: index, create, store, show, edit, update, destroy
 */
class DisasterController extends Controller
{
    /**
     * Constructor — apply middleware to protect write actions.
     * Unit III — Controller Middleware
     */
    public function __construct()
    {
        $this->middleware(['auth', 'admin'])->except(['index', 'show']);
    }

    /**
     * GET /disasters
     * List all disaster types with pagination.
     * Unit VI — Query Builder / Eloquent
     */
    public function index()
    {
        $disasters = Disaster::orderBy('category')->orderBy('name')->paginate(12);
        return view('disasters.index', compact('disasters'));
    }

    /**
     * GET /disasters/create
     * Show the form to add a new disaster type.
     */
    public function create()
    {
        return view('disasters.create');
    }

    /**
     * POST /disasters
     * Store a new disaster in the database.
     * Unit V  — Form Validation via StoreDisasterRequest
     * Unit VI — Eloquent create()
     */
    public function store(StoreDisasterRequest $request)
    {
        // Validated data from Form Request (Unit V)
        $validated = $request->validated();

        $validated = $this->normalizeListFields($validated);

        Disaster::create($validated);

        // Unit II — Redirect with session flash
        return redirect()->route('disasters.index')
            ->with('success', 'Disaster type "' . $validated['name'] . '" added successfully!');
    }

    /**
     * GET /disasters/{disaster}
     * Show a single disaster type.
     * Unit II — Route Model Binding
     */
    public function show(Disaster $disaster)
    {
        // Related disasters in the same category
        $related = Disaster::where('category', $disaster->category)
            ->where('id', '!=', $disaster->id)
            ->take(3)
            ->get();

        return view('disasters.show', compact('disaster', 'related'));
    }

    /**
     * GET /disasters/{disaster}/edit
     */
    public function edit(Disaster $disaster)
    {
        return view('disasters.create', compact('disaster'));
    }

    /**
     * PUT /disasters/{disaster}
     * Unit VI — Eloquent update()
     */
    public function update(StoreDisasterRequest $request, Disaster $disaster)
    {
        $validated = $request->validated();

        $validated = $this->normalizeListFields($validated);

        $disaster->update($validated);

        return redirect()->route('disasters.show', $disaster)
            ->with('success', 'Disaster type updated successfully!');
    }

    /**
     * DELETE /disasters/{disaster}
     * Unit VI — Eloquent delete()
     */
    public function destroy(Disaster $disaster)
    {
        $name = $disaster->name;
        $disaster->delete();

        return redirect()->route('disasters.index')
            ->with('success', '"' . $name . '" has been removed.');
    }

    private function normalizeListFields(array $validated): array
    {
        foreach (['warning_signs', 'before_tips', 'during_tips', 'after_tips', 'kit_items'] as $field) {
            if (! array_key_exists($field, $validated)) {
                continue;
            }

            $validated[$field] = array_values(array_filter(
                array_map('trim', explode("\n", (string) $validated[$field]))
            ));
        }

        return $validated;
    }
}
