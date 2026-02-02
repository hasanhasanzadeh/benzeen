@extends('layouts.app')

@section('title', __('app.add') . ' ' . __('app.purchases'))
@section('heading', __('app.add') . ' ' . __('app.purchases'))

@section('content')
    <form method="POST" action="{{ route('purchases.store') }}" class="max-w-xl space-y-4" id="purchase-form">
        @csrf
        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label for="tank_id" class="block text-sm font-medium text-slate-700">{{ __('app.tank') }}</label>
                <select name="tank_id" id="tank_id" required class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 shadow-sm focus:border-amber-500 focus:ring-1 focus:ring-amber-500 @error('tank_id') border-red-500 @enderror">
                    <option value="">— {{ __('app.select_choose') }} —</option>
                    @foreach($tanks as $t)
                        <option value="{{ $t->id }}" {{ old('tank_id') == $t->id ? 'selected' : '' }}>{{ $t->name }} ({{ $t->fuel_type }})</option>
                    @endforeach
                </select>
                @error('tank_id')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="purchase_date" class="block text-sm font-medium text-slate-700">{{ __('app.date') }}</label>
                <input type="date" name="purchase_date" id="purchase_date" value="{{ old('purchase_date', date('Y-m-d')) }}" required class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 shadow-sm focus:border-amber-500 focus:ring-1 focus:ring-amber-500">
                @error('purchase_date')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
        </div>
        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label for="quantity" class="block text-sm font-medium text-slate-700">{{ __('app.quantity') }}</label>
                <input type="number" name="quantity" id="quantity" value="{{ old('quantity') }}" step="0.01" min="0.01" required class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 shadow-sm focus:border-amber-500 focus:ring-1 focus:ring-amber-500 @error('quantity') border-red-500 @enderror">
                @error('quantity')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="unit_price" class="block text-sm font-medium text-slate-700">{{ __('app.unit_price') }} ({{ __('app.currency') }})</label>
                <input type="number" name="unit_price" id="unit_price" value="{{ old('unit_price') }}" step="0.01" min="0" required class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 shadow-sm focus:border-amber-500 focus:ring-1 focus:ring-amber-500 @error('unit_price') border-red-500 @enderror">
                @error('unit_price')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
        </div>
        <div>
            <label for="total_amount" class="block text-sm font-medium text-slate-700">{{ __('app.total') }} ({{ __('app.currency') }})</label>
            <input type="text" id="total_display" readonly class="mt-1 w-full rounded-lg border border-slate-200 bg-slate-50 px-3 py-2 text-slate-600">
        </div>
        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label for="supplier" class="block text-sm font-medium text-slate-700">{{ __('app.supplier') }}</label>
                <input type="text" name="supplier" id="supplier" value="{{ old('supplier') }}" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 shadow-sm focus:border-amber-500 focus:ring-1 focus:ring-amber-500">
                @error('supplier')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="invoice_number" class="block text-sm font-medium text-slate-700">{{ __('app.invoice_number') }}</label>
                <input type="text" name="invoice_number" id="invoice_number" value="{{ old('invoice_number') }}" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 shadow-sm focus:border-amber-500 focus:ring-1 focus:ring-amber-500">
                @error('invoice_number')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
        </div>
        <div>
            <label for="notes" class="block text-sm font-medium text-slate-700">{{ __('app.notes') }}</label>
            <textarea name="notes" id="notes" rows="2" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 shadow-sm focus:border-amber-500 focus:ring-1 focus:ring-amber-500">{{ old('notes') }}</textarea>
            @error('notes')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>
        <div class="flex gap-3 pt-2">
            <button type="submit" class="rounded-lg bg-amber-500 px-4 py-2 text-sm font-medium text-slate-900 shadow hover:bg-amber-400">{{ __('app.save') }}</button>
            <a href="{{ route('purchases.index') }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">{{ __('app.cancel') }}</a>
        </div>
    </form>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var q = document.getElementById('quantity'), p = document.getElementById('unit_price'), d = document.getElementById('total_display');
            function update() {
                var qv = parseFloat(q.value) || 0, pv = parseFloat(p.value) || 0;
                d.value = (qv * pv).toLocaleString('en-US', {maximumFractionDigits: 0}) + ' د.ع';
            }
            q.addEventListener('input', update);
            p.addEventListener('input', update);
            update();
        });
    </script>
@endsection
