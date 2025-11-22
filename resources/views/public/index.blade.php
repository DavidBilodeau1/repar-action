@extends('layouts.public')

@section('title', __('app.upcoming_events'))

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <!-- Hero Section -->
        <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg mb-8">
            <div class="p-6 sm:p-10 bg-gradient-to-r from-primary-500 to-primary-600 text-white">
                <h1 class="text-4xl font-bold mb-4">{{ __('app.public_title') }}</h1>
                <p class="text-xl">{{ __('app.public_subtitle') }}</p>
            </div>
        </div>

        <!-- Upcoming Events -->
        <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
            <div class="p-6 sm:p-10">
                <h2 class="text-2xl font-bold text-gray-900 mb-6">{{ __('app.upcoming_events') }}</h2>

                @if($upcomingEvents->count() > 0)
                    <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                        @foreach($upcomingEvents as $event)
                            <div class="border border-gray-200 rounded-lg p-6 hover:shadow-lg transition duration-150">
                                <div class="flex items-center mb-4">
                                    <svg class="w-6 h-6 text-primary-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                    <h3 class="text-lg font-semibold text-gray-900">
                                        {{ $event->event_date->format('F j, Y') }}
                                    </h3>
                                </div>

                                <div class="space-y-2 text-gray-600">
                                    <div class="flex items-start">
                                        <svg class="w-5 h-5 text-gray-400 mr-2 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                        <span>{{ $event->event_date->format('g:i A') }}</span>
                                    </div>

                                    <div class="flex items-start">
                                        <svg class="w-5 h-5 text-gray-400 mr-2 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        </svg>
                                        <div>
                                            <div class="font-medium">{{ $event->location }}</div>
                                            @if($event->address)
                                                <div class="text-sm">{{ $event->address }}</div>
                                            @endif
                                        </div>
                                    </div>

                                    @if($event->max_items)
                                        <div class="flex items-center">
                                            <svg class="w-5 h-5 text-gray-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                                            </svg>
                                            <span class="text-sm">{{ __('app.max_items') }}: {{ $event->max_items }}</span>
                                        </div>
                                    @endif
                                </div>

                                <div class="mt-4 pt-4 border-t border-gray-200">
                                    <a href="{{ route('public.submit') }}" class="text-primary-600 hover:text-primary-800 font-medium text-sm">
                                        {{ __('app.submit_item') }} →
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-12">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                        <h3 class="mt-2 text-sm font-medium text-gray-900">{{ __('app.no_upcoming_events') }}</h3>
                        <p class="mt-1 text-sm text-gray-500">{{ __('app.check_back_later') }}</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Call to Action -->
        <div class="mt-8 bg-primary-50 overflow-hidden shadow-xl sm:rounded-lg">
            <div class="p-6 sm:p-10 text-center">
                <h3 class="text-2xl font-bold text-gray-900 mb-4">{{ __('app.have_broken_item') }}</h3>
                <p class="text-gray-600 mb-6">{{ __('app.submit_item_cta') }}</p>
                <a href="{{ route('public.submit') }}" class="inline-flex items-center px-6 py-3 bg-primary-600 border border-transparent rounded-md font-semibold text-white hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500 transition ease-in-out duration-150">
                    {{ __('app.submit_item') }}
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

