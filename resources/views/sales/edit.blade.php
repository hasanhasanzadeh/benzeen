@extends('layouts.app')

@section('title', __('app.edit') . ' ' . __('app.sales'))
@section('heading', __('app.edit') . ' ' . __('app.sales'))

@section('content')
    <form method="POST" action="{{ route('sales.update', $sale) }}" class="max-w-xl space-y-4">
        @csrf
        @method('PUT')
        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label for="tank_id" class="block text-sm font-medium text-slate-700">{{ __('app.tank') }}</label>
                <select name="tank_id" id="tank_id" required class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 shadow-sm focus:border-amber-500 focus:ring-1 focus:ring-amber-500">
                    @foreach($tanks as $t)
                        <option value="{{ $t->id }}" {{ old('tank_id', $sale->tank_id) == $t->id ? 'selected' : '' }}>{{ $t->name }} ({{ number_format($t->current_quantity, 1) }} ل)</option>
                    @endforeach
                </select>
                @error('tank_id')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="sale_date" class="block text-sm font-medium text-slate-700">{{ __('app.date') }}</label>
                <input type="date" name="sale_date" id="sale_date" value="{{ old('sale_date', $sale->sale_date->format('Y-m-d')) }}" required class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 shadow-sm focus:border-amber-500 focus:ring-1 focus:ring-amber-500">
                @error('sale_date')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
        </div>
        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label for="quantity" class="block text-sm font-medium text-slate-700">{{ __('app.quantity') }}</label>
                <input type="number" name="quantity" id="quantity" value="{{ old('quantity', $sale->quantity) }}" step="0.01" min="0.01" required class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 shadow-sm focus:border-amber-500 focus:ring-1 focus:ring-amber-500">
                @error('quantity')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="unit_price" class="block text-sm font-medium text-slate-700">{{ __('app.unit_price') }} ({{ __('app.currency') }})</label>
                <input type="number" name="unit_price" id="unit_price" value="{{ old('unit_price', $sale->unit_price) }}" step="0.01" min="0" required class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 shadow-sm focus:border-amber-500 focus:ring-1 focus:ring-amber-500">
                @error('unit_price')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
        </div>
        <div class="rounded-lg border border-slate-200 bg-slate-50 p-4">
            <label class="flex items-center gap-2">
                <input type="checkbox" name="is_credit" id="is_credit" value="1" {{ old('is_credit', $sale->is_credit) ? 'checked' : '' }} class="rounded border-slate-300 text-amber-500 focus:ring-amber-500">
                <span class="text-sm font-medium text-slate-700">{{ __('app.is_credit') }}</span>
            </label>
        </div>
        <div id="credit-fields" class="grid gap-4 sm:grid-cols-2 {{ old('is_credit', $sale->is_credit) ? '' : 'hidden' }}">
            <div>
                <label for="customer_name" class="block text-sm font-medium text-slate-700">{{ __('app.customer_name') }}</label>
                <input type="text" name="customer_name" id="customer_name" value="{{ old('customer_name', $sale->customer_name) }}" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 shadow-sm focus:border-amber-500 focus:ring-1 focus:ring-amber-500">
                @error('customer_name')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="customer_phone" class="block text-sm font-medium text-slate-700">{{ __('app.customer_phone') }}</label>
                <input type="text" name="customer_phone" id="customer_phone" value="{{ old('customer_phone', $sale->customer_phone) }}" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 shadow-sm focus:border-amber-500 focus:ring-1 focus:ring-amber-500">
            </div>
        </div>
        <div>
            <label for="notes" class="block text-sm font-medium text-slate-700">{{ __('app.notes') }}</label>
            <textarea name="notes" id="notes" rows="2" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 shadow-sm focus:border-amber-500 focus:ring-1 focus:ring-amber-500">{{ old('notes', $sale->notes) }}</textarea>
        </div>
        <div class="flex gap-3 pt-2">
            <button type="submit" class="rounded-lg bg-amber-500 px-4 py-2 text-sm font-medium text-slate-900 shadow hover:bg-amber-400">{{ __('app.save') }}</button>
            <a href="{{ route('sales.index') }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">{{ __('app.cancel') }}</a>
        </div>
    </form>
    <script>
        document.getElementById('is_credit').addEventListener('change', function() {
            document.getElementById('credit-fields').classList.toggle('hidden', !this.checked);
        });
    </script>
@endsection
