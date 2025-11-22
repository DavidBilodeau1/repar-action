<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Item;
use App\Models\ReparAction;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'pending_users' => User::where('is_approved', false)->count(),
            'pending_items' => Item::where('is_approved', false)->count(),
            'upcoming_events' => ReparAction::upcoming()->count(),
            'total_reparacteurs' => User::where('role', 'reparacteur')->where('is_approved', true)->count(),
        ];

        $recentItems = Item::with(['category', 'assignedUser'])
            ->latest()
            ->limit(5)
            ->get();

        $upcomingEvents = ReparAction::upcoming()->limit(3)->get();

        return view('admin.dashboard', compact('stats', 'recentItems', 'upcomingEvents'));
    }
}
