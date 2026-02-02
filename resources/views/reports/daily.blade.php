@extends('layouts.app')

@section('title', __('app.daily_report'))
@section('heading', __('app.daily_report'))

@section('content')
    <form method="GET" class="mb-6 flex flex-wrap items-center gap-3">
        <label for="date" class="text-sm font-medium text-slate-700">{{ __('app.date') }}</label>
        <input type="date" name="date" id="date" value="{{ $date }}" class="rounded-lg border border-slate-300 px-3 py-2 shadow-sm focus:border-amber-500 focus:ring-1 focus:ring-amber-500">
        <button type="submit" class="rounded-lg bg-amber-500 px-4 py-2 text-sm font-medium text-slate-900 shadow hover:bg-amber-400">{{ __('app.search') }}</button>
    </form>

    <div class="mb-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
            <p class="text-sm text-slate-500">{{ __('app.total_sales') }}</p>
            <p class="mt-1 text-xl font-bold text-slate-800">{{ number_format($salesTotal, 0) }} {{ __('app.currency') }}</p>
            <p class="text-xs text-slate-400">{{ number_format($salesQty, 1) }} {{ __('app.liter') }}</p>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
            <p class="text-sm text-slate-500">{{ __('app.cash_sales') }}</p>
            <p class="mt-1 text-xl font-bold text-emerald-600">{{ number_format($cashSales, 0) }} {{ __('app.currency') }}</p>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
            <p class="text-sm text-slate-500">{{ __('app.credit_sales') }}</p>
            <p class="mt-1 text-xl font-bold text-amber-600">{{ number_format($creditAmount, 0) }} {{ __('app.currency') }}</p>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
            <p class="text-sm text-slate-500">{{ __('app.total_purchases') }}</p>
            <p class="mt-1 text-xl font-bold text-slate-800">{{ number_format($purchasesTotal, 0) }} {{ __('app.currency') }}</p>
            <p class="text-xs text-slate-400">{{ number_format($purchasesQty, 1) }} {{ __('app.liter') }}</p>
        </div>
    </div>

    <div class="grid gap-6 lg:grid-cols-2">
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <h3 class="text-base font-semibold text-slate-800 mb-4">{{ __('app.sales_of_date', ['date' => $day->format('Y-m-d')]) }}</h3>
            @if($sales->count() > 0)
                <table class="min-w-full text-sm">
                    <thead>
                        <tr class="border-b border-slate-200 text-slate-500">
                            <th class="pb-2 text-right">{{ __('app.tank') }}</th>
                            <th class="pb-2 text-right">{{ __('app.quantity') }}</th>
                            <th class="pb-2 text-right">{{ __('app.total') }}</th>
                            <th class="pb-2 text-right">جۆر</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($sales as $sale)
                            <tr class="border-b border-slate-100">
                                <td class="py-2">{{ $sale->tank->name }}</td>
                                <td class="py-2">{{ number_format($sale->quantity, 1) }}</td>
                                <td class="py-2">{{ number_format($sale->total_amount, 0) }}</td>
                                <td class="py-2">{{ $sale->is_credit ? __('app.is_credit') : __('app.cash') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <p class="text-slate-500 text-sm">{{ __('app.no_sales_this_day') }}</p>
            @endif
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <h3 class="text-base font-semibold text-slate-800 mb-4">{{ __('app.purchases_of_date', ['date' => $day->format('Y-m-d')]) }}</h3>
            @if($purchases->count() > 0)
                <table class="min-w-full text-sm">
                    <thead>
                        <tr class="border-b border-slate-200 text-slate-500">
                            <th class="pb-2 text-right">{{ __('app.tank') }}</th>
                            <th class="pb-2 text-right">{{ __('app.quantity') }}</th>
                            <th class="pb-2 text-right">{{ __('app.total') }}</th>
                            <th class="pb-2 text-right">{{ __('app.supplier') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($purchases as $purchase)
                            <tr class="border-b border-slate-100">
                                <td class="py-2">{{ $purchase->tank->name }}</td>
                                <td class="py-2">{{ number_format($purchase->quantity, 1) }}</td>
                                <td class="py-2">{{ number_format($purchase->total_amount, 0) }}</td>
                                <td class="py-2">{{ $purchase->supplier ?? '—' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <p class="text-slate-500 text-sm">{{ __('app.no_purchases_this_day') }}</p>
            @endif
        </div>
    </div>
    <div class="mt-4">
        <a href="{{ route('reports.index') }}" class="text-amber-600 hover:underline text-sm">{{ __('app.back_to_reports') }}</a>
    </div>
@endsection
