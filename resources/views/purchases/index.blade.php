@extends('layouts.app')

@section('title', __('app.purchases'))
@section('heading', __('app.purchases'))

@section('content')
    <div class="mb-4 flex flex-wrap items-center justify-between gap-4">
        <form method="GET" class="flex flex-wrap gap-2">
            <select name="tank_id" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
                <option value="">— {{ __('app.all_tanks') }} —</option>
                @foreach($tanks as $t)
                    <option value="{{ $t->id }}" {{ request('tank_id') == $t->id ? 'selected' : '' }}>{{ $t->name }}</option>
                @endforeach
            </select>
            <input type="date" name="from" value="{{ request('from') }}" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <input type="date" name="to" value="{{ request('to') }}" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <button type="submit" class="rounded-lg bg-slate-100 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-200">{{ __('app.search') }}</button>
        </form>
        <a href="{{ route('purchases.create') }}" class="inline-flex items-center gap-2 rounded-lg bg-amber-500 px-4 py-2 text-sm font-medium text-slate-900 shadow hover:bg-amber-400">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
            {{ __('app.add_purchase') }}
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
                    <th class="px-4 py-3 text-right text-xs font-medium uppercase text-slate-500">{{ __('app.supplier') }}</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200 bg-white">
                @forelse($purchases as $purchase)
                    <tr class="hover:bg-slate-50">
                        <td class="px-4 py-3 text-sm text-slate-800">{{ $purchase->purchase_date->format('Y-m-d') }}</td>
                        <td class="px-4 py-3 text-sm text-slate-600">{{ $purchase->tank->name }}</td>
                        <td class="px-4 py-3 text-sm text-slate-600">{{ number_format($purchase->quantity, 1) }}</td>
                        <td class="px-4 py-3 text-sm text-slate-600">{{ number_format($purchase->unit_price, 0) }}</td>
                        <td class="px-4 py-3 text-sm font-medium text-slate-800">{{ number_format($purchase->total_amount, 0) }} {{ __('app.currency') }}</td>
                        <td class="px-4 py-3 text-sm text-slate-600">{{ $purchase->supplier ?? '—' }}</td>
                        <td class="px-4 py-3 text-left">
                            <a href="{{ route('purchases.edit', $purchase) }}" class="text-amber-600 hover:underline text-sm">{{ __('app.edit') }}</a>
                            <form method="POST" action="{{ route('purchases.destroy', $purchase) }}" class="inline-block mr-2" onsubmit="return confirm('{{ __('app.confirm_delete') }}');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline text-sm">{{ __('app.delete') }}</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-4 py-8 text-center text-slate-500">هیچ کڕینێک نییە.</td></tr>
                @endforelse
            </tbody>
        </table>
        @if($purchases->hasPages())
            <div class="border-t border-slate-200 px-4 py-3">{{ $purchases->links() }}</div>
        @endif
    </div>
@endsection
