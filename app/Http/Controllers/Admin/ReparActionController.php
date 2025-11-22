<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ReparAction;
use Illuminate\Http\Request;

class ReparActionController extends Controller
{
    /**
     * Display a listing of events
     */
    public function index()
    {
        $events = ReparAction::latest('event_date')->paginate(15);

        return view('admin.events.index', compact('events'));
    }

    /**
     * Show the form for creating a new event
     */
    public function create()
    {
        return view('admin.events.create');
    }

    /**
     * Store a newly created event
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'event_date' => 'required|date|after:now',
            'location' => 'required|string|max:255',
            'address' => 'nullable|string',
            'max_items' => 'nullable|integer|min:1',
            'max_reparacteurs' => 'nullable|integer|min:1',
            'status' => 'required|in:upcoming,completed,cancelled',
        ]);

        ReparAction::create($validated);

        return redirect()->route('admin.events.index')
            ->with('success', __('app.event_created'));
    }

    /**
     * Show the form for editing an event
     */
    public function edit(ReparAction $event)
    {
        return view('admin.events.edit', compact('event'));
    }

    /**
     * Update an event
     */
    public function update(Request $request, ReparAction $event)
    {
        $validated = $request->validate([
            'event_date' => 'required|date',
            'location' => 'required|string|max:255',
            'address' => 'nullable|string',
            'max_items' => 'nullable|integer|min:1',
            'max_reparacteurs' => 'nullable|integer|min:1',
            'status' => 'required|in:upcoming,completed,cancelled',
        ]);

        $event->update($validated);

        return redirect()->route('admin.events.index')
            ->with('success', __('app.event_updated'));
    }

    /**
     * Delete an event
     */
    public function destroy(ReparAction $event)
    {
        $event->delete();

        return redirect()->back()
            ->with('success', 'Event deleted successfully.');
    }
}
