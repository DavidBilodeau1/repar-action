@extends('layouts.admin')

@section('header', __('app.dashboard'))

@section('content')
<!-- Stats Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <!-- Pending Users -->
    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
        <div class="p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0 bg-yellow-500 rounded-md p-3">
                    <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                    </svg>
                </div>
                <div class="ml-5 w-0 flex-1">
                    <dl>
                        <dt class="text-sm font-medium text-gray-500 truncate">{{ __('app.pending_users') }}</dt>
                        <dd class="text-lg font-semibold text-gray-900">{{ $stats['pending_users'] }}</dd>
                    </dl>
                </div>
            </div>
            <div class="mt-4">
                <a href="{{ route('admin.users.index') }}?approved=no" class="text-sm text-indigo-600 hover:text-indigo-900">
                    {{ __('app.view_all') }} →
                </a>
            </div>
        </div>
    </div>

    <!-- Pending Items -->
    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
        <div class="p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0 bg-orange-500 rounded-md p-3">
                    <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                    </svg>
                </div>
                <div class="ml-5 w-0 flex-1">
                    <dl>
                        <dt class="text-sm font-medium text-gray-500 truncate">{{ __('app.pending_items') }}</dt>
                        <dd class="text-lg font-semibold text-gray-900">{{ $stats['pending_items'] }}</dd>
                    </dl>
                </div>
            </div>
            <div class="mt-4">
                <a href="{{ route('admin.items.index') }}?approved=no" class="text-sm text-indigo-600 hover:text-indigo-900">
                    {{ __('app.view_all') }} →
                </a>
            </div>
        </div>
    </div>

    <!-- Upcoming Events -->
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
                        <dt class="text-sm font-medium text-gray-500 truncate">{{ __('app.upcoming_events') }}</dt>
                        <dd class="text-lg font-semibold text-gray-900">{{ $stats['upcoming_events'] }}</dd>
                    </dl>
                </div>
            </div>
            <div class="mt-4">
                <a href="{{ route('admin.events.index') }}" class="text-sm text-indigo-600 hover:text-indigo-900">
                    {{ __('app.view_all') }} →
                </a>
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
                        <dd class="text-lg font-semibold text-gray-900">{{ $stats['total_reparacteurs'] }}</dd>
                    </dl>
                </div>
            </div>
            <div class="mt-4">
                <a href="{{ route('admin.users.index') }}?approved=yes" class="text-sm text-indigo-600 hover:text-indigo-900">
                    {{ __('app.view_all') }} →
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Recent Items & Upcoming Events -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <!-- Recent Items -->
    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
        <div class="p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">{{ __('app.recent_items') }}</h3>
            @if($recentItems->count() > 0)
                <div class="space-y-3">
                    @foreach($recentItems as $item)
                        <div class="flex items-center justify-between py-2 border-b border-gray-200 last:border-0">
                            <div class="flex-1">
                                <p class="text-sm font-medium text-gray-900">{{ $item->name }}</p>
                                <p class="text-xs text-gray-500">{{ $item->category->name ?? 'N/A' }} • {{ $item->client_name }}</p>
                            </div>
                            <span class="px-2 py-1 text-xs rounded-full {{ $item->is_approved ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                {{ $item->is_approved ? __('app.approved') : __('app.pending') }}
                            </span>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-sm text-gray-500">{{ __('app.no_items_yet') }}</p>
            @endif
        </div>
    </div>

    <!-- Upcoming Events -->
    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
        <div class="p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">{{ __('app.upcoming_events') }}</h3>
            @if($upcomingEvents->count() > 0)
                <div class="space-y-3">
                    @foreach($upcomingEvents as $event)
                        <div class="py-2 border-b border-gray-200 last:border-0">
                            <p class="text-sm font-medium text-gray-900">{{ $event->location }}</p>
                            <p class="text-xs text-gray-500">{{ $event->event_date->format('M j, Y g:i A') }}</p>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-sm text-gray-500">{{ __('app.no_upcoming_events') }}</p>
            @endif
        </div>
    </div>
</div>
@endsection

