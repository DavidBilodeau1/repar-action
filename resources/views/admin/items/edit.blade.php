@extends('layouts.admin')

@section('header', __('app.edit_item'))

@section('content')
<div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
    <div class="p-6">
        <form action="{{ route('admin.items.update', $item) }}" method="POST">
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
                </div>
            </div>

            <!-- Editable Fields -->
            <div class="space-y-6">
                <!-- Status -->
                <div>
                    <label for="status" class="block text-sm font-medium text-gray-700">{{ __('app.status') }}</label>
                    <select id="status" name="status" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="pending" {{ $item->status === 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="approved" {{ $item->status === 'approved' ? 'selected' : '' }}>Approved</option>
                        <option value="assigned" {{ $item->status === 'assigned' ? 'selected' : '' }}>Assigned</option>
                        <option value="in_progress" {{ $item->status === 'in_progress' ? 'selected' : '' }}>In Progress</option>
                        <option value="repaired" {{ $item->status === 'repaired' ? 'selected' : '' }}>Repaired</option>
                        <option value="unrepairable" {{ $item->status === 'unrepairable' ? 'selected' : '' }}>Unrepairable</option>
                        <option value="cancelled" {{ $item->status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                    @error('status')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Assign to Répar-acteur -->
                <div>
                    <label for="assigned_to" class="block text-sm font-medium text-gray-700">{{ __('app.assign_to_reparacteur') }}</label>
                    <select id="assigned_to" name="assigned_to" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="">{{ __('app.not_assigned') }}</option>
                        @foreach($reparacteurs as $reparacteur)
                            <option value="{{ $reparacteur->id }}" {{ $item->assigned_to == $reparacteur->id ? 'selected' : '' }}>
                                {{ $reparacteur->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('assigned_to')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Assign to Event -->
                <div>
                    <label for="repar_action_id" class="block text-sm font-medium text-gray-700">{{ __('app.assign_to_event') }}</label>
                    <select id="repar_action_id" name="repar_action_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="">{{ __('app.no_event') }}</option>
                        @foreach($reparActions as $event)
                            <option value="{{ $event->id }}" {{ $item->repar_action_id == $event->id ? 'selected' : '' }}>
                                {{ $event->location }} - {{ $event->event_date->format('M j, Y g:i A') }}
                            </option>
                        @endforeach
                    </select>
                    @error('repar_action_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Repair Notes -->
                <div>
                    <label for="repair_notes" class="block text-sm font-medium text-gray-700">{{ __('app.repair_notes') }}</label>
                    <textarea id="repair_notes" name="repair_notes" rows="4" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('repair_notes', $item->repair_notes) }}</textarea>
                    @error('repair_notes')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Actions -->
            <div class="mt-6 flex items-center justify-end space-x-3">
                <a href="{{ route('admin.items.index') }}" class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                    {{ __('app.cancel') }}
                </a>
                <button type="submit" class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                    {{ __('app.save_changes') }}
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

