<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }} - @yield('title')</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <!-- Styles -->
        @livewireStyles
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-gray-100">
            <!-- Navigation -->
            <nav class="bg-white border-b border-gray-100">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="flex justify-between h-16">
                        <div class="flex">
                            <!-- Logo -->
                            <div class="shrink-0 flex items-center">
                                <a href="{{ route('public.index') }}" class="text-xl font-bold text-gray-800">
                                    {{ __('app.app_name') }}
                                </a>
                            </div>

                            <!-- Navigation Links -->
                            <div class="hidden space-x-8 sm:-my-px sm:ml-10 sm:flex">
                                <a href="{{ route('public.index') }}" class="inline-flex items-center px-1 pt-1 border-b-2 {{ request()->routeIs('public.index') ? 'border-primary-500' : 'border-transparent' }} text-sm font-medium leading-5 text-gray-900 focus:outline-none focus:border-primary-700 transition duration-150 ease-in-out">
                                    {{ __('app.upcoming_events') }}
                                </a>
                                <a href="{{ route('public.submit') }}" class="inline-flex items-center px-1 pt-1 border-b-2 {{ request()->routeIs('public.submit') ? 'border-primary-500' : 'border-transparent' }} text-sm font-medium leading-5 text-gray-900 focus:outline-none focus:border-primary-700 transition duration-150 ease-in-out">
                                    {{ __('app.submit_item') }}
                                </a>
                            </div>
                        </div>

                        <div class="hidden sm:flex sm:items-center sm:ml-6">
                            <!-- Language Switcher -->
                            <div class="ml-3 relative flex items-center space-x-2">
                                <a href="{{ route('lang.switch', 'en') }}" class="px-3 py-2 rounded-md text-sm font-medium {{ app()->getLocale() == 'en' ? 'bg-primary-100 text-primary-700' : 'text-gray-700 hover:bg-gray-100' }}">
                                    EN
                                </a>
                                <a href="{{ route('lang.switch', 'fr') }}" class="px-3 py-2 rounded-md text-sm font-medium {{ app()->getLocale() == 'fr' ? 'bg-primary-100 text-primary-700' : 'text-gray-700 hover:bg-gray-100' }}">
                                    FR
                                </a>
                            </div>

                            <!-- Login Link -->
                            @auth
                                <a href="{{ route('dashboard') }}" class="ml-4 px-4 py-2 bg-primary-600 text-white rounded-md text-sm font-medium hover:bg-primary-700">
                                    {{ __('app.dashboard') }}
                                </a>
                            @else
                                <a href="{{ route('login') }}" class="ml-4 px-4 py-2 bg-primary-600 text-white rounded-md text-sm font-medium hover:bg-primary-700">
                                    {{ __('app.login') }}
                                </a>
                            @endauth
                        </div>

                        <!-- Hamburger -->
                        <div class="-mr-2 flex items-center sm:hidden">
                            <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 focus:text-gray-500 transition duration-150 ease-in-out">
                                <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                                    <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                                    <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Responsive Navigation Menu -->
                <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden" x-data="{ open: false }">
                    <div class="pt-2 pb-3 space-y-1">
                        <a href="{{ route('public.index') }}" class="block pl-3 pr-4 py-2 border-l-4 {{ request()->routeIs('public.index') ? 'border-primary-500 bg-primary-50' : 'border-transparent' }} text-base font-medium text-gray-700 hover:bg-gray-50 hover:border-gray-300 focus:outline-none focus:bg-gray-50 focus:border-gray-300 transition duration-150 ease-in-out">
                            {{ __('app.upcoming_events') }}
                        </a>
                        <a href="{{ route('public.submit') }}" class="block pl-3 pr-4 py-2 border-l-4 {{ request()->routeIs('public.submit') ? 'border-primary-500 bg-primary-50' : 'border-transparent' }} text-base font-medium text-gray-700 hover:bg-gray-50 hover:border-gray-300 focus:outline-none focus:bg-gray-50 focus:border-gray-300 transition duration-150 ease-in-out">
                            {{ __('app.submit_item') }}
                        </a>
                    </div>

                    <!-- Responsive Settings Options -->
                    <div class="pt-4 pb-1 border-t border-gray-200">
                        <div class="flex items-center px-4 space-x-2">
                            <a href="{{ route('lang.switch', 'en') }}" class="px-3 py-2 rounded-md text-sm font-medium {{ app()->getLocale() == 'en' ? 'bg-primary-100 text-primary-700' : 'text-gray-700' }}">
                                EN
                            </a>
                            <a href="{{ route('lang.switch', 'fr') }}" class="px-3 py-2 rounded-md text-sm font-medium {{ app()->getLocale() == 'fr' ? 'bg-primary-100 text-primary-700' : 'text-gray-700' }}">
                                FR
                            </a>
                        </div>
                        <div class="mt-3 space-y-1">
                            @auth
                                <a href="{{ route('dashboard') }}" class="block pl-3 pr-4 py-2 text-base font-medium text-gray-600 hover:text-gray-800 hover:bg-gray-50 focus:outline-none focus:text-gray-800 focus:bg-gray-50 transition duration-150 ease-in-out">
                                    {{ __('app.dashboard') }}
                                </a>
                            @else
                                <a href="{{ route('login') }}" class="block pl-3 pr-4 py-2 text-base font-medium text-gray-600 hover:text-gray-800 hover:bg-gray-50 focus:outline-none focus:text-gray-800 focus:bg-gray-50 transition duration-150 ease-in-out">
                                    {{ __('app.login') }}
                                </a>
                            @endauth
                        </div>
                    </div>
                </div>
            </nav>

            <!-- Page Content -->
            <main>
                @if (session('success'))
                    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                            <span class="block sm:inline">{{ session('success') }}</span>
                        </div>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>

        @livewireScripts
    </body>
</html>

