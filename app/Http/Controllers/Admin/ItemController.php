<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Item;
use App\Models\ReparAction;
use App\Models\User;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    /**
     * Display a listing of items
     */
    public function index(Request $request)
    {
        $query = Item::with(['category', 'assignedUser', 'reparAction']);

        // Filter by status
        if ($request->has('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        // Filter by approval
        if ($request->has('approved')) {
            $query->where('is_approved', $request->approved === 'yes');
        }

        $items = $query->latest()->paginate(15);

        return view('admin.items.index', compact('items'));
    }

    /**
     * Show the form for editing an item
     */
    public function edit(Item $item)
    {
        $reparacteurs = User::where('role', 'reparacteur')
            ->where('is_approved', true)
            ->get();

        $reparActions = ReparAction::upcoming()->get();

        return view('admin.items.edit', compact('item', 'reparacteurs', 'reparActions'));
    }

    /**
     * Update an item
     */
    public function update(Request $request, Item $item)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,approved,assigned,in_progress,repaired,unrepairable,cancelled',
            'assigned_to' => 'nullable|exists:users,id',
            'repar_action_id' => 'nullable|exists:repar_actions,id',
            'repair_notes' => 'nullable|string',
        ]);

        $item->update($validated);

        return redirect()->route('admin.items.index')
            ->with('success', 'Item updated successfully.');
    }

    /**
     * Approve an item
     */
    public function approve(Item $item)
    {
        $item->update([
            'is_approved' => true,
            'approved_at' => now(),
            'status' => 'approved',
        ]);

        return redirect()->back()
            ->with('success', __('app.item_approved'));
    }

    /**
     * Assign item to reparacteur and event
     */
    public function assign(Request $request, Item $item)
    {
        $validated = $request->validate([
            'assigned_to' => 'required|exists:users,id',
            'repar_action_id' => 'required|exists:repar_actions,id',
        ]);

        $item->update([
            'assigned_to' => $validated['assigned_to'],
            'repar_action_id' => $validated['repar_action_id'],
            'status' => 'assigned',
        ]);

        return redirect()->back()
            ->with('success', __('app.item_assigned'));
    }

    /**
     * Delete an item
     */
    public function destroy(Item $item)
    {
        $item->delete();

        return redirect()->back()
            ->with('success', 'Item deleted successfully.');
    }
}
