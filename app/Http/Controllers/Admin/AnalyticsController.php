<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Item;
use App\Models\ReparAction;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AnalyticsController extends Controller
{
    /**
     * Display the analytics dashboard
     */
    public function index()
    {
        // Overall Statistics
        $overallStats = [
            'total_items' => Item::count(),
            'total_reparacteurs' => User::where('role', 'reparacteur')->where('is_approved', true)->count(),
            'total_events' => ReparAction::count(),
            'items_repaired' => Item::where('status', 'repaired')->count(),
        ];

        // Items by Status
        $itemsByStatus = Item::select('status', DB::raw('count(*) as count'))
            ->groupBy('status')
            ->get()
            ->pluck('count', 'status')
            ->toArray();

        // Items by Category
        $itemsByCategory = Item::select('category_id', DB::raw('count(*) as count'))
            ->with('category')
            ->groupBy('category_id')
            ->get()
            ->map(function ($item) {
                return [
                    'category' => $item->category->name ?? 'Unknown',
                    'count' => $item->count,
                ];
            });

        // Repair Success Rate
        $totalProcessedItems = Item::whereIn('status', ['repaired', 'unrepairable'])->count();
        $repairedItems = Item::where('status', 'repaired')->count();
        $repairSuccessRate = $totalProcessedItems > 0
            ? round(($repairedItems / $totalProcessedItems) * 100, 1)
            : 0;

        // Events Statistics
        $eventsStats = [
            'upcoming' => ReparAction::where('status', 'upcoming')->count(),
            'completed' => ReparAction::where('status', 'completed')->count(),
            'cancelled' => ReparAction::where('status', 'cancelled')->count(),
        ];

        // Items per Event
        $itemsPerEvent = ReparAction::withCount('items')
            ->orderBy('event_date', 'desc')
            ->limit(10)
            ->get()
            ->map(function ($event) {
                return [
                    'event' => $event->location . ' - ' . $event->event_date->format('M j, Y'),
                    'count' => $event->items_count,
                ];
            });

        // Top Répar-acteurs (by number of items assigned)
        $topReparacteurs = User::where('role', 'reparacteur')
            ->where('is_approved', true)
            ->withCount('assignedItems')
            ->orderBy('assigned_items_count', 'desc')
            ->limit(10)
            ->get()
            ->map(function ($user) {
                return [
                    'name' => $user->name,
                    'count' => $user->assigned_items_count,
                ];
            });

        // Monthly Trends (last 6 months)
        $monthlyTrends = [];
        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $monthStart = $date->copy()->startOfMonth();
            $monthEnd = $date->copy()->endOfMonth();

            $monthlyTrends[] = [
                'month' => $date->format('M Y'),
                'items_submitted' => Item::whereBetween('created_at', [$monthStart, $monthEnd])->count(),
                'items_repaired' => Item::where('status', 'repaired')
                    ->whereBetween('updated_at', [$monthStart, $monthEnd])
                    ->count(),
                'events_held' => ReparAction::where('status', 'completed')
                    ->whereBetween('event_date', [$monthStart, $monthEnd])
                    ->count(),
            ];
        }

        // Recent Activity (last 10 items)
        $recentActivity = Item::with(['category', 'assignedUser'])
            ->latest()
            ->limit(10)
            ->get();

        return view('admin.analytics.index', compact(
            'overallStats',
            'itemsByStatus',
            'itemsByCategory',
            'repairSuccessRate',
            'eventsStats',
            'itemsPerEvent',
            'topReparacteurs',
            'monthlyTrends',
            'recentActivity'
        ));
    }
}
