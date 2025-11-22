<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('app.update_item') }}
            </h2>
            <div class="flex items-center space-x-4">
                <!-- Language Switcher -->
                <div class="flex items-center space-x-2">
                    <a href="{{ route('lang.switch', 'en') }}" class="px-3 py-1 rounded-md text-sm {{ app()->getLocale() == 'en' ? 'bg-indigo-100 text-indigo-700' : 'text-gray-600 hover:bg-gray-100' }}">
                        EN
                    </a>
                    <a href="{{ route('lang.switch', 'fr') }}" class="px-3 py-1 rounded-md text-sm {{ app()->getLocale() == 'fr' ? 'bg-indigo-100 text-indigo-700' : 'text-gray-600 hover:bg-gray-100' }}">
                        FR
                    </a>
                </div>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form action="{{ route('reparacteur.items.update', $item) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <!-- Item Details (Read-only) -->
                        <div class="mb-6 pb-6 border-b border-gray-200">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">{{ __('app.item_details') }}</h3>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">{{ __('app.item_name') }}</label>
                                    <p class="mt-1 text-sm text-gray-900">{{ $item->name }}</p>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700">{{ __('app.category') }}</label>
                                    <p class="mt-1 text-sm text-gray-900">{{ $item->category->name ?? 'N/A' }}</p>
                                </div>

                                <div class="md:col-span-2">
                                    <label class="block text-sm font-medium text-gray-700">{{ __('app.description') }}</label>
                                    <p class="mt-1 text-sm text-gray-900">{{ $item->description }}</p>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700">{{ __('app.client_name') }}</label>
                                    <p class="mt-1 text-sm text-gray-900">{{ $item->client_name }}</p>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700">{{ __('app.client_email') }}</label>
                                    <p class="mt-1 text-sm text-gray-900">{{ $item->client_email }}</p>
                                </div>

                                @if($item->client_phone)
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">{{ __('app.client_phone') }}</label>
                                        <p class="mt-1 text-sm text-gray-900">{{ $item->client_phone }}</p>
                                    </div>
                                @endif

                                @if($item->reparAction)
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">{{ __('app.event') }}</label>
                                        <p class="mt-1 text-sm text-gray-900">
                                            {{ $item->reparAction->location }} - {{ $item->reparAction->event_date->format('M j, Y g:i A') }}
                                        </p>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- Editable Fields -->
                        <div class="space-y-6">
                            <!-- Status -->
                            <div>
                                <label for="status" class="block text-sm font-medium text-gray-700">{{ __('app.status') }} *</label>
                                <select id="status" name="status" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                    <option value="assigned" {{ $item->status === 'assigned' ? 'selected' : '' }}>{{ __('app.status_assigned') }}</option>
                                    <option value="in_progress" {{ $item->status === 'in_progress' ? 'selected' : '' }}>{{ __('app.status_in_progress') }}</option>
                                    <option value="repaired" {{ $item->status === 'repaired' ? 'selected' : '' }}>{{ __('app.status_repaired') }}</option>
                                    <option value="unrepairable" {{ $item->status === 'unrepairable' ? 'selected' : '' }}>{{ __('app.status_unrepairable') }}</option>
                                </select>
                                <p class="mt-1 text-sm text-gray-500">{{ __('app.status_help_text') }}</p>
                                @error('status')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Repair Notes -->
                            <div>
                                <label for="repair_notes" class="block text-sm font-medium text-gray-700">{{ __('app.repair_notes') }}</label>
                                <textarea id="repair_notes" name="repair_notes" rows="6" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" placeholder="{{ __('app.repair_notes_placeholder') }}">{{ old('repair_notes', $item->repair_notes) }}</textarea>
                                <p class="mt-1 text-sm text-gray-500">{{ __('app.repair_notes_help_text') }}</p>
                                @error('repair_notes')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Actions -->
                        <div class="mt-6 flex items-center justify-end space-x-3">
                            <a href="{{ route('reparacteur.dashboard') }}" class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                {{ __('app.cancel') }}
                            </a>
                            <button type="submit" class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                {{ __('app.save_changes') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

