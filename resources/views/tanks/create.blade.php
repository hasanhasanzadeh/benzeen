@extends('layouts.app')

@section('title', __('app.add') . ' ' . __('app.tank'))
@section('heading', __('app.add') . ' ' . __('app.tank'))

@section('content')
    <form method="POST" action="{{ route('tanks.store') }}" class="max-w-xl space-y-4">
        @csrf
        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label for="name" class="block text-sm font-medium text-slate-700">{{ __('app.name_label') }}</label>
                <input type="text" name="name" id="name" value="{{ old('name') }}" required class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 shadow-sm focus:border-amber-500 focus:ring-1 focus:ring-amber-500 @error('name') border-red-500 @enderror">
                @error('name')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="fuel_type" class="block text-sm font-medium text-slate-700">{{ __('app.fuel_type') }}</label>
                <input type="text" name="fuel_type" id="fuel_type" value="{{ old('fuel_type', 'بنزین') }}" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 shadow-sm focus:border-amber-500 focus:ring-1 focus:ring-amber-500">
                @error('fuel_type')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
        </div>
        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label for="capacity" class="block text-sm font-medium text-slate-700">{{ __('app.capacity') }} ({{ __('app.liter') }})</label>
                <input type="number" name="capacity" id="capacity" value="{{ old('capacity') }}" step="0.01" min="0" required class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 shadow-sm focus:border-amber-500 focus:ring-1 focus:ring-amber-500 @error('capacity') border-red-500 @enderror">
                @error('capacity')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="current_quantity" class="block text-sm font-medium text-slate-700">{{ __('app.current_quantity') }}</label>
                <input type="number" name="current_quantity" id="current_quantity" value="{{ old('current_quantity', 0) }}" step="0.01" min="0" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 shadow-sm focus:border-amber-500 focus:ring-1 focus:ring-amber-500">
                @error('current_quantity')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
        </div>
        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label for="min_threshold" class="block text-sm font-medium text-slate-700">{{ __('app.min_threshold') }}</label>
                <input type="number" name="min_threshold" id="min_threshold" value="{{ old('min_threshold') }}" step="0.01" min="0" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 shadow-sm focus:border-amber-500 focus:ring-1 focus:ring-amber-500">
                @error('min_threshold')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
            <div class="flex items-end pb-2">
                <label class="flex items-center gap-2">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }} class="rounded border-slate-300 text-amber-500 focus:ring-amber-500">
                    <span class="text-sm text-slate-700">{{ __('app.active') }}</span>
                </label>
            </div>
        </div>
        <div class="flex gap-3 pt-2">
            <button type="submit" class="rounded-lg bg-amber-500 px-4 py-2 text-sm font-medium text-slate-900 shadow hover:bg-amber-400">{{ __('app.save') }}</button>
            <a href="{{ route('tanks.index') }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">{{ __('app.cancel') }}</a>
        </div>
    </form>
@endsection
