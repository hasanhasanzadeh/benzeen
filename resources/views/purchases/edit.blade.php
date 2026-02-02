@extends('layouts.app')

@section('title', __('app.edit') . ' ' . __('app.purchases'))
@section('heading', __('app.edit') . ' ' . __('app.purchases'))

@section('content')
    <form method="POST" action="{{ route('purchases.update', $purchase) }}" class="max-w-xl space-y-4">
        @csrf
        @method('PUT')
        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label for="tank_id" class="block text-sm font-medium text-slate-700">{{ __('app.tank') }}</label>
                <select name="tank_id" id="tank_id" required class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 shadow-sm focus:border-amber-500 focus:ring-1 focus:ring-amber-500 @error('tank_id') border-red-500 @enderror">
                    @foreach($tanks as $t)
                        <option value="{{ $t->id }}" {{ old('tank_id', $purchase->tank_id) == $t->id ? 'selected' : '' }}>{{ $t->name }} ({{ $t->fuel_type }})</option>
                    @endforeach
                </select>
                @error('tank_id')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="purchase_date" class="block text-sm font-medium text-slate-700">{{ __('app.date') }}</label>
                <input type="date" name="purchase_date" id="purchase_date" value="{{ old('purchase_date', $purchase->purchase_date->format('Y-m-d')) }}" required class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 shadow-sm focus:border-amber-500 focus:ring-1 focus:ring-amber-500">
                @error('purchase_date')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
        </div>
        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label for="quantity" class="block text-sm font-medium text-slate-700">{{ __('app.quantity') }}</label>
                <input type="number" name="quantity" id="quantity" value="{{ old('quantity', $purchase->quantity) }}" step="0.01" min="0.01" required class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 shadow-sm focus:border-amber-500 focus:ring-1 focus:ring-amber-500 @error('quantity') border-red-500 @enderror">
                @error('quantity')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="unit_price" class="block text-sm font-medium text-slate-700">{{ __('app.unit_price') }} ({{ __('app.currency') }})</label>
                <input type="number" name="unit_price" id="unit_price" value="{{ old('unit_price', $purchase->unit_price) }}" step="0.01" min="0" required class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 shadow-sm focus:border-amber-500 focus:ring-1 focus:ring-amber-500">
                @error('unit_price')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
        </div>
        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label for="supplier" class="block text-sm font-medium text-slate-700">{{ __('app.supplier') }}</label>
                <input type="text" name="supplier" id="supplier" value="{{ old('supplier', $purchase->supplier) }}" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 shadow-sm focus:border-amber-500 focus:ring-1 focus:ring-amber-500">
                @error('supplier')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="invoice_number" class="block text-sm font-medium text-slate-700">{{ __('app.invoice_number') }}</label>
                <input type="text" name="invoice_number" id="invoice_number" value="{{ old('invoice_number', $purchase->invoice_number) }}" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 shadow-sm focus:border-amber-500 focus:ring-1 focus:ring-amber-500">
                @error('invoice_number')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
        </div>
        <div>
            <label for="notes" class="block text-sm font-medium text-slate-700">{{ __('app.notes') }}</label>
            <textarea name="notes" id="notes" rows="2" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 shadow-sm focus:border-amber-500 focus:ring-1 focus:ring-amber-500">{{ old('notes', $purchase->notes) }}</textarea>
        </div>
        <div class="flex gap-3 pt-2">
            <button type="submit" class="rounded-lg bg-amber-500 px-4 py-2 text-sm font-medium text-slate-900 shadow hover:bg-amber-400">{{ __('app.save') }}</button>
            <a href="{{ route('purchases.index') }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">{{ __('app.cancel') }}</a>
        </div>
    </form>
@endsection
