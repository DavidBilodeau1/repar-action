@extends('layouts.admin')

@section('header', __('app.analytics'))

@section('content')
<!-- Overall Statistics -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <!-- Total Items -->
    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
        <div class="p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0 bg-primary-500 rounded-md p-3">
                    <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                    </svg>
                </div>
                <div class="ml-5 w-0 flex-1">
                    <dl>
                        <dt class="text-sm font-medium text-gray-500 truncate">{{ __('app.total_items') }}</dt>
                        <dd class="text-lg font-semibold text-gray-900">{{ $overallStats['total_items'] }}</dd>
                    </dl>
                </div>
            </div>
        </div>
    </div>

    <!-- Total Répar-acteurs -->
    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
        <div class="p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0 bg-green-500 rounded-md p-3">
                    <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                </div>
                <div class="ml-5 w-0 flex-1">
                    <dl>
                        <dt class="text-sm font-medium text-gray-500 truncate">{{ __('app.total_reparacteurs') }}</dt>
                        <dd class="text-lg font-semibold text-gray-900">{{ $overallStats['total_reparacteurs'] }}</dd>
                    </dl>
                </div>
            </div>
        </div>
    </div>

    <!-- Total Events -->
    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
        <div class="p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0 bg-blue-500 rounded-md p-3">
                    <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                </div>
                <div class="ml-5 w-0 flex-1">
                    <dl>
                        <dt class="text-sm font-medium text-gray-500 truncate">{{ __('app.total_events') }}</dt>
                        <dd class="text-lg font-semibold text-gray-900">{{ $overallStats['total_events'] }}</dd>
                    </dl>
                </div>
            </div>
        </div>
    </div>

    <!-- Items Repaired -->
    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
        <div class="p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0 bg-emerald-500 rounded-md p-3">
                    <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <div class="ml-5 w-0 flex-1">
                    <dl>
                        <dt class="text-sm font-medium text-gray-500 truncate">{{ __('app.items_repaired') }}</dt>
                        <dd class="text-lg font-semibold text-gray-900">{{ $overallStats['items_repaired'] }}</dd>
                    </dl>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Repair Success Rate -->
<div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-8">
    <div class="p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">{{ __('app.repair_success_rate') }}</h3>
        <div class="flex items-center">
            <div class="flex-1">
                <div class="relative pt-1">
                    <div class="flex mb-2 items-center justify-between">
                        <div>
                            <span class="text-xs font-semibold inline-block py-1 px-2 uppercase rounded-full text-emerald-600 bg-emerald-200">
                                {{ __('app.success_rate') }}
                            </span>
                        </div>
                        <div class="text-right">
                            <span class="text-xs font-semibold inline-block text-emerald-600">
                                {{ $repairSuccessRate }}%
                            </span>
                        </div>
                    </div>
                    <div class="overflow-hidden h-2 mb-4 text-xs flex rounded bg-emerald-200">
                        <div style="width:{{ $repairSuccessRate }}%" class="shadow-none flex flex-col text-center whitespace-nowrap text-white justify-center bg-emerald-500"></div>
                    </div>
                </div>
            </div>
            <div class="ml-6 text-center">
                <div class="text-3xl font-bold text-emerald-600">{{ $repairSuccessRate }}%</div>
                <div class="text-sm text-gray-500">{{ __('app.of_items_repaired') }}</div>
            </div>
        </div>
    </div>
</div>

<!-- Charts Row -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
    <!-- Items by Status -->
    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
        <div class="p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">{{ __('app.items_by_status') }}</h3>
            <div class="space-y-3">
                @foreach(['pending' => 'yellow', 'approved' => 'blue', 'assigned' => 'purple', 'in_progress' => 'primary', 'repaired' => 'green', 'unrepairable' => 'red', 'cancelled' => 'gray'] as $status => $color)
                    @php
                        $count = $itemsByStatus[$status] ?? 0;
                        $percentage = $overallStats['total_items'] > 0 ? round(($count / $overallStats['total_items']) * 100, 1) : 0;
                    @endphp
                    <div>
                        <div class="flex items-center justify-between mb-1">
                            <span class="text-sm font-medium text-gray-700 capitalize">{{ str_replace('_', ' ', $status) }}</span>
                            <span class="text-sm font-semibold text-gray-900">{{ $count }} ({{ $percentage }}%)</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            <div class="bg-{{ $color }}-500 h-2 rounded-full" style="width: {{ $percentage }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Items by Category -->
    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
        <div class="p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">{{ __('app.items_by_category') }}</h3>
            <div class="space-y-3">
                @foreach($itemsByCategory as $item)
                    @php
                        $percentage = $overallStats['total_items'] > 0 ? round(($item['count'] / $overallStats['total_items']) * 100, 1) : 0;
                    @endphp
                    <div>
                        <div class="flex items-center justify-between mb-1">
                            <span class="text-sm font-medium text-gray-700">{{ $item['category'] }}</span>
                            <span class="text-sm font-semibold text-gray-900">{{ $item['count'] }} ({{ $percentage }}%)</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            <div class="bg-primary-500 h-2 rounded-full" style="width: {{ $percentage }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

<!-- Monthly Trends -->
<div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-8">
    <div class="p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">{{ __('app.monthly_trends') }}</h3>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('app.month') }}</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('app.items_submitted') }}</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('app.items_repaired') }}</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('app.events_held') }}</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($monthlyTrends as $trend)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $trend['month'] }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $trend['items_submitted'] }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $trend['items_repaired'] }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $trend['events_held'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Two Column Layout -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
    <!-- Top Répar-acteurs -->
    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
        <div class="p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">{{ __('app.top_reparacteurs') }}</h3>
            @if($topReparacteurs->count() > 0)
                <div class="space-y-3">
                    @foreach($topReparacteurs as $index => $reparacteur)
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 h-8 w-8 rounded-full bg-indigo-100 flex items-center justify-center">
                                    <span class="text-sm font-semibold text-indigo-600">{{ $index + 1 }}</span>
                                </div>
                                <span class="ml-3 text-sm font-medium text-gray-900">{{ $reparacteur['name'] }}</span>
                            </div>
                            <span class="text-sm font-semibold text-gray-600">{{ $reparacteur['count'] }} {{ __('app.items') }}</span>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-sm text-gray-500">{{ __('app.no_data_available') }}</p>
            @endif
        </div>
    </div>

    <!-- Items per Event -->
    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
        <div class="p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">{{ __('app.items_per_event') }}</h3>
            @if($itemsPerEvent->count() > 0)
                <div class="space-y-3">
                    @foreach($itemsPerEvent as $event)
                        <div class="flex items-center justify-between">
                            <span class="text-sm font-medium text-gray-700">{{ $event['event'] }}</span>
                            <span class="text-sm font-semibold text-gray-900">{{ $event['count'] }} {{ __('app.items') }}</span>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-sm text-gray-500">{{ __('app.no_data_available') }}</p>
            @endif
        </div>
    </div>
</div>

<!-- Events Statistics -->
<div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-8">
    <div class="p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">{{ __('app.events_statistics') }}</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="text-center">
                <div class="text-3xl font-bold text-blue-600">{{ $eventsStats['upcoming'] }}</div>
                <div class="text-sm text-gray-500 mt-1">{{ __('app.upcoming_events') }}</div>
            </div>
            <div class="text-center">
                <div class="text-3xl font-bold text-green-600">{{ $eventsStats['completed'] }}</div>
                <div class="text-sm text-gray-500 mt-1">{{ __('app.completed_events') }}</div>
            </div>
            <div class="text-center">
                <div class="text-3xl font-bold text-gray-600">{{ $eventsStats['cancelled'] }}</div>
                <div class="text-sm text-gray-500 mt-1">{{ __('app.cancelled_events') }}</div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Activity -->
<div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
    <div class="p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">{{ __('app.recent_activity') }}</h3>
        @if($recentActivity->count() > 0)
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('app.item') }}</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('app.category') }}</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('app.status') }}</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('app.assigned_to') }}</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('app.submitted') }}</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($recentActivity as $item)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $item->name }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $item->category->name ?? 'N/A' }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full
                                        @if($item->status === 'pending') bg-yellow-100 text-yellow-800
                                        @elseif($item->status === 'approved') bg-blue-100 text-blue-800
                                        @elseif($item->status === 'assigned') bg-purple-100 text-purple-800
                                        @elseif($item->status === 'in_progress') bg-indigo-100 text-indigo-800
                                        @elseif($item->status === 'repaired') bg-green-100 text-green-800
                                        @elseif($item->status === 'unrepairable') bg-red-100 text-red-800
                                        @else bg-gray-100 text-gray-800
                                        @endif">
                                        {{ ucfirst(str_replace('_', ' ', $item->status)) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $item->assignedUser->name ?? '-' }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $item->created_at->diffForHumans() }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="text-sm text-gray-500">{{ __('app.no_recent_activity') }}</p>
        @endif
    </div>
</div>
@endsection

