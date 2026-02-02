@extends('layouts.app')

@section('title', __('app.monthly_report'))
@section('heading', __('app.monthly_report'))

@section('content')
    <form method="GET" class="mb-6 flex flex-wrap items-center gap-3">
        <label for="year" class="text-sm font-medium text-slate-700">{{ __('app.year') }}</label>
        <select name="year" id="year" class="rounded-lg border border-slate-300 px-3 py-2 shadow-sm focus:border-amber-500 focus:ring-1 focus:ring-amber-500">
            @for($y = now()->year; $y >= now()->year - 5; $y--)
                <option value="{{ $y }}" {{ (int) request('year', now()->year) === $y ? 'selected' : '' }}>{{ $y }}</option>
            @endfor
        </select>
        <label for="month" class="text-sm font-medium text-slate-700">{{ __('app.month') }}</label>
        <select name="month" id="month" class="rounded-lg border border-slate-300 px-3 py-2 shadow-sm focus:border-amber-500 focus:ring-1 focus:ring-amber-500">
            @for($m = 1; $m <= 12; $m++)
                <option value="{{ $m }}" {{ (int) request('month', now()->month) === $m ? 'selected' : '' }}>{{ $m }} — {{ \Carbon\Carbon::createFromDate(null, $m, 1)->translatedFormat('F') }}</option>
            @endfor
        </select>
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

    <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
        <h3 class="text-base font-semibold text-slate-800 mb-4">{{ __('app.summary') }} — {{ $start->translatedFormat('F Y') }}</h3>
        <p class="text-sm text-slate-600">{{ __('app.sales_count') }}: {{ $sales->count() }} | {{ __('app.purchases_count') }}: {{ $purchases->count() }}</p>
        <p class="mt-2 text-sm text-slate-600">{{ __('app.direct_profit') }}: <strong>{{ number_format($cashSales - $purchasesTotal, 0) }} {{ __('app.currency') }}</strong></p>
    </div>

    <div class="mt-6 rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
        <h3 class="text-base font-semibold text-slate-800 mb-4">{{ __('app.sales_by_day') }}</h3>
        @if($byDay->count() > 0)
            <table class="min-w-full text-sm">
                <thead>
                    <tr class="border-b border-slate-200 text-slate-500">
                        <th class="pb-2 text-right">{{ __('app.day') }}</th>
                        <th class="pb-2 text-right">{{ __('app.sales_count') }}</th>
                        <th class="pb-2 text-right">{{ __('app.total_sales_currency') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($byDay as $date => $daySales)
                        <tr class="border-b border-slate-100">
                            <td class="py-2">{{ $date }}</td>
                            <td class="py-2">{{ $daySales->count() }}</td>
                            <td class="py-2 font-medium">{{ number_format($daySales->sum('total_amount'), 0) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p class="text-slate-500 text-sm">{{ __('app.no_sales_this_month') }}</p>
        @endif
    </div>

    <div class="mt-4">
        <a href="{{ route('reports.index') }}" class="text-amber-600 hover:underline text-sm">{{ __('app.back_to_reports') }}</a>
    </div>
@endsection
