<?php

namespace App\Http\Controllers\Reparacteur;

use App\Http\Controllers\Controller;
use App\Models\Item;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Display the répar-acteur dashboard
     */
    public function index()
    {
        $user = auth()->user();

        // Get assigned items
        $assignedItems = Item::where('assigned_to', $user->id)
            ->with(['category', 'reparAction'])
            ->latest()
            ->get();

        // Get stats
        $stats = [
            'total_assigned' => $assignedItems->count(),
            'in_progress' => $assignedItems->where('status', 'in_progress')->count(),
            'repaired' => $assignedItems->where('status', 'repaired')->count(),
            'unrepairable' => $assignedItems->where('status', 'unrepairable')->count(),
        ];

        return view('reparacteur.dashboard', compact('assignedItems', 'stats'));
    }

    /**
     * Show the form for editing an assigned item
     */
    public function edit(Item $item)
    {
        // Ensure the item is assigned to the current user
        if ($item->assigned_to !== auth()->id()) {
            abort(403, 'Unauthorized action.');
        }

        return view('reparacteur.edit', compact('item'));
    }

    /**
     * Update an assigned item
     */
    public function update(Request $request, Item $item)
    {
        // Ensure the item is assigned to the current user
        if ($item->assigned_to !== auth()->id()) {
            abort(403, 'Unauthorized action.');
        }

        $validated = $request->validate([
            'status' => 'required|in:assigned,in_progress,repaired,unrepairable',
            'repair_notes' => 'nullable|string',
        ]);

        $item->update($validated);

        return redirect()->route('reparacteur.dashboard')
            ->with('success', __('app.item_updated'));
    }
}
