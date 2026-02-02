@extends('layouts.app')

@section('title', __('app.sales'))
@section('heading', __('app.sales'))

@section('content')
    <div class="mb-4 flex flex-wrap items-center justify-between gap-4">
        <form method="GET" class="flex flex-wrap gap-2">
            <select name="tank_id" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
                <option value="">— {{ __('app.all_tanks') }} —</option>
                @foreach($tanks as $t)
                    <option value="{{ $t->id }}" {{ request('tank_id') == $t->id ? 'selected' : '' }}>{{ $t->name }}</option>
                @endforeach
            </select>
            <select name="is_credit" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
                <option value="">— {{ __('app.all') }} —</option>
                <option value="1" {{ request('is_credit') === '1' ? 'selected' : '' }}>نسیە</option>
                <option value="0" {{ request('is_credit') === '0' ? 'selected' : '' }}>کاش</option>
            </select>
            <input type="date" name="from" value="{{ request('from') }}" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <input type="date" name="to" value="{{ request('to') }}" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <button type="submit" class="rounded-lg bg-slate-100 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-200">{{ __('app.search') }}</button>
        </form>
        <a href="{{ route('sales.create') }}" class="inline-flex items-center gap-2 rounded-lg bg-amber-500 px-4 py-2 text-sm font-medium text-slate-900 shadow hover:bg-amber-400">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
            {{ __('app.add_sale') }}
        </a>
    </div>
    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
        <table class="min-w-full divide-y divide-slate-200">
            <thead class="bg-slate-50">
                <tr>
                    <th class="px-4 py-3 text-right text-xs font-medium uppercase text-slate-500">{{ __('app.date') }}</th>
                    <th class="px-4 py-3 text-right text-xs font-medium uppercase text-slate-500">{{ __('app.tank') }}</th>
                    <th class="px-4 py-3 text-right text-xs font-medium uppercase text-slate-500">{{ __('app.quantity') }}</th>
                    <th class="px-4 py-3 text-right text-xs font-medium uppercase text-slate-500">{{ __('app.unit_price') }}</th>
                    <th class="px-4 py-3 text-right text-xs font-medium uppercase text-slate-500">{{ __('app.total') }}</th>
                    <th class="px-4 py-3 text-right text-xs font-medium uppercase text-slate-500">{{ __('app.customer_name') }}</th>
                    <th class="px-4 py-3 text-right text-xs font-medium uppercase text-slate-500">{{ __('app.type') }}</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200 bg-white">
                @forelse($sales as $sale)
                    <tr class="hover:bg-slate-50">
                        <td class="px-4 py-3 text-sm text-slate-800">{{ $sale->sale_date->format('Y-m-d') }}</td>
                        <td class="px-4 py-3 text-sm text-slate-600">{{ $sale->tank->name }}</td>
                        <td class="px-4 py-3 text-sm text-slate-600">{{ number_format($sale->quantity, 1) }}</td>
                        <td class="px-4 py-3 text-sm text-slate-600">{{ number_format($sale->unit_price, 0) }}</td>
                        <td class="px-4 py-3 text-sm font-medium text-slate-800">{{ number_format($sale->total_amount, 0) }} {{ __('app.currency') }}</td>
                        <td class="px-4 py-3 text-sm text-slate-600">{{ $sale->customer_name ?? '—' }}</td>
                        <td class="px-4 py-3">
                            @if($sale->is_credit)
                                <span class="inline-flex items-center rounded-full bg-amber-100 px-2.5 py-0.5 text-xs font-medium text-amber-800">{{ __('app.is_credit') }}</span>
                            @else
                                <span class="inline-flex items-center rounded-full bg-emerald-100 px-2.5 py-0.5 text-xs font-medium text-emerald-800">{{ __('app.cash') }}</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-left">
                            <a href="{{ route('sales.edit', $sale) }}" class="text-amber-600 hover:underline text-sm">{{ __('app.edit') }}</a>
                            @if($sale->is_credit)
                                <a href="{{ route('credits.show', $sale) }}" class="text-amber-600 hover:underline text-sm mr-2">{{ __('app.is_credit') }}</a>
                            @endif
                            <form method="POST" action="{{ route('sales.destroy', $sale) }}" class="inline-block mr-2" onsubmit="return confirm('{{ __('app.confirm_delete') }}');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline text-sm">{{ __('app.delete') }}</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="px-4 py-8 text-center text-slate-500">{{ __('app.no_sales') }}</td></tr>
                @endforelse
            </tbody>
        </table>
        @if($sales->hasPages())
            <div class="border-t border-slate-200 px-4 py-3">{{ $sales->links() }}</div>
        @endif
    </div>
@endsection
