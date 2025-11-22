@extends('layouts.public')

@section('title', __('app.submit_item'))

@section('content')
<div class="py-12">
    <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
            <div class="p-6 sm:p-10">
                <h1 class="text-3xl font-bold text-gray-900 mb-2">{{ __('app.submit_item_title') }}</h1>
                <p class="text-gray-600 mb-8">{{ __('app.submit_item_description') }}</p>

                <form action="{{ route('public.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <!-- Item Name -->
                    <div class="mb-6">
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                            {{ __('app.item_name') }} <span class="text-red-500">*</span>
                        </label>
                        <input type="text"
                               name="name"
                               id="name"
                               value="{{ old('name') }}"
                               required
                               class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('name') border-red-500 @enderror">
                        @error('name')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Description -->
                    <div class="mb-6">
                        <label for="description" class="block text-sm font-medium text-gray-700 mb-2">
                            {{ __('app.description') }} <span class="text-red-500">*</span>
                        </label>
                        <textarea name="description"
                                  id="description"
                                  rows="4"
                                  required
                                  class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('description') border-red-500 @enderror">{{ old('description') }}</textarea>
                        @error('description')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Category -->
                    <div class="mb-6">
                        <label for="category_id" class="block text-sm font-medium text-gray-700 mb-2">
                            {{ __('app.category') }} <span class="text-red-500">*</span>
                        </label>
                        <select name="category_id"
                                id="category_id"
                                required
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('category_id') border-red-500 @enderror">
                            <option value="">{{ __('app.select_category') }}</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Client Information -->
                    <div class="mb-8 pb-6 border-b border-gray-200">
                        <h2 class="text-xl font-semibold text-gray-900 mb-4">{{ __('app.client_info') }}</h2>

                        <!-- Client Name -->
                        <div class="mb-6">
                            <label for="client_name" class="block text-sm font-medium text-gray-700 mb-2">
                                {{ __('app.client_name') }} <span class="text-red-500">*</span>
                            </label>
                            <input type="text"
                                   name="client_name"
                                   id="client_name"
                                   value="{{ old('client_name') }}"
                                   required
                                   class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('client_name') border-red-500 @enderror">
                            @error('client_name')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Client Email -->
                        <div class="mb-6">
                            <label for="client_email" class="block text-sm font-medium text-gray-700 mb-2">
                                {{ __('app.client_email') }} <span class="text-red-500">*</span>
                            </label>
                            <input type="email"
                                   name="client_email"
                                   id="client_email"
                                   value="{{ old('client_email') }}"
                                   required
                                   class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('client_email') border-red-500 @enderror">
                            @error('client_email')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Client Phone -->
                        <div class="mb-6">
                            <label for="client_phone" class="block text-sm font-medium text-gray-700 mb-2">
                                {{ __('app.client_phone') }} <span class="text-gray-500 text-xs">({{ __('app.optional') }})</span>
                            </label>
                            <input type="tel"
                                   name="client_phone"
                                   id="client_phone"
                                   value="{{ old('client_phone') }}"
                                   class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('client_phone') border-red-500 @enderror">
                            @error('client_phone')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Photos -->
                    <div class="mb-8">
                        <label for="photos" class="block text-sm font-medium text-gray-700 mb-2">
                            {{ __('app.upload_photos') }}
                        </label>
                        <input type="file"
                               name="photos[]"
                               id="photos"
                               multiple
                               accept="image/*"
                               class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                        <p class="mt-1 text-sm text-gray-500">{{ __('app.max_file_size') }}</p>
                        @error('photos.*')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Submit Button -->
                    <div class="flex items-center justify-end space-x-4">
                        <a href="{{ route('public.index') }}" class="px-6 py-3 bg-gray-200 text-gray-700 rounded-md font-semibold hover:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 transition ease-in-out duration-150">
                            {{ __('app.cancel') }}
                        </a>
                        <button type="submit" class="px-6 py-3 bg-primary-600 text-white rounded-md font-semibold hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500 transition ease-in-out duration-150">
                            {{ __('app.submit') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

