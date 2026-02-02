@extends('layouts.app')

@section('title', __('app.dashboard'))
@section('heading', __('app.dashboard'))

@section('content')
    <div class="space-y-6">
        {{-- Summary cards --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-sm font-medium text-slate-500">{{ __('app.today_sales') }}</p>
                <p class="mt-1 text-2xl font-bold text-slate-800">{{ number_format($todaySales, 0) }} {{ __('app.currency') }}</p>
                <p class="mt-0.5 text-xs text-slate-400">{{ number_format($todaySalesQty, 1) }} {{ __('app.liter') }}</p>
            </div>
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-sm font-medium text-slate-500">{{ __('app.today_purchases') }}</p>
                <p class="mt-1 text-2xl font-bold text-slate-800">{{ number_format($todayPurchases, 0) }} {{ __('app.currency') }}</p>
                <p class="mt-0.5 text-xs text-slate-400">{{ number_format($todayPurchasesQty, 1) }} {{ __('app.liter') }}</p>
            </div>
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-sm font-medium text-slate-500">{{ __('app.month_sales') }}</p>
                <p class="mt-1 text-2xl font-bold text-emerald-600">{{ number_format($monthSales, 0) }} {{ __('app.currency') }}</p>
                <p class="mt-0.5 text-xs text-slate-400">{{ number_format($monthSalesQty, 1) }} {{ __('app.liter') }}</p>
            </div>
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-sm font-medium text-slate-500">{{ __('app.credit_remaining') }}</p>
                <p class="mt-1 text-2xl font-bold text-amber-600">{{ number_format($totalCreditRemaining, 0) }} {{ __('app.currency') }}</p>
                <p class="mt-0.5 text-xs text-slate-400">{{ __('app.credit_total_paid', ['total' => number_format($totalCreditAmount, 0), 'paid' => number_format($totalCreditPaid, 0)]) }}</p>
            </div>
        </div>

        {{-- Tanks --}}
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <h2 class="text-base font-semibold text-slate-800 mb-4">{{ __('app.tanks') }} — {{ __('app.current_quantity') }}</h2>
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @forelse($tanks as $tank)
                    <div class="rounded-lg border border-slate-100 bg-slate-50/50 p-4 {{ $tank->is_low ? 'border-amber-200 bg-amber-50/50' : '' }}">
                        <div class="flex items-center justify-between">
                            <span class="font-medium text-slate-800">{{ $tank->name }}</span>
                            <span class="text-xs text-slate-500">{{ $tank->fuel_type }}</span>
                        </div>
                        <div class="mt-2 h-2 w-full overflow-hidden rounded-full bg-slate-200">
                            <div class="h-full rounded-full {{ $tank->fill_percentage < 20 ? 'bg-red-500' : ($tank->fill_percentage < 50 ? 'bg-amber-500' : 'bg-emerald-500') }}" style="width: {{ $tank->fill_percentage }}%"></div>
                        </div>
                        <p class="mt-1 text-sm text-slate-600">{{ number_format($tank->current_quantity, 1) }} / {{ number_format($tank->capacity, 1) }} {{ __('app.liter') }} ({{ $tank->fill_percentage }}%)</p>
                    </div>
                @empty
                    <p class="col-span-full text-sm text-slate-500">{{ __('app.no_tanks') }} <a href="{{ route('tanks.create') }}" class="text-amber-600 hover:underline">{{ __('app.add') }}</a></p>
                @endforelse
            </div>
        </div>

        <div class="grid gap-6 lg:grid-cols-2">
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <h2 class="text-base font-semibold text-slate-800 mb-4">{{ __('app.recent_sales') }}</h2>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b border-slate-200 text-slate-500">
                                <th class="pb-2 text-right">{{ __('app.date') }}</th>
                                <th class="pb-2 text-right">{{ __('app.tank') }}</th>
                                <th class="pb-2 text-right">{{ __('app.quantity') }}</th>
                                <th class="pb-2 text-right">{{ __('app.total') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentSales as $sale)
                                <tr class="border-b border-slate-100">
                                    <td class="py-2">{{ $sale->sale_date->format('Y-m-d') }}</td>
                                    <td class="py-2">{{ $sale->tank->name }}</td>
                                    <td class="py-2">{{ number_format($sale->quantity, 1) }}</td>
                                    <td class="py-2">{{ number_format($sale->total_amount, 0) }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="py-4 text-center text-slate-500">{{ __('app.no_sales') }}</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <a href="{{ route('sales.index') }}" class="mt-3 inline-block text-sm font-medium text-amber-600 hover:underline">{{ __('app.view_all') }}</a>
            </div>
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <h2 class="text-base font-semibold text-slate-800 mb-4">{{ __('app.recent_purchases') }}</h2>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b border-slate-200 text-slate-500">
                                <th class="pb-2 text-right">{{ __('app.date') }}</th>
                                <th class="pb-2 text-right">{{ __('app.tank') }}</th>
                                <th class="pb-2 text-right">{{ __('app.quantity') }}</th>
                                <th class="pb-2 text-right">{{ __('app.total') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentPurchases as $purchase)
                                <tr class="border-b border-slate-100">
                                    <td class="py-2">{{ $purchase->purchase_date->format('Y-m-d') }}</td>
                                    <td class="py-2">{{ $purchase->tank->name }}</td>
                                    <td class="py-2">{{ number_format($purchase->quantity, 1) }}</td>
                                    <td class="py-2">{{ number_format($purchase->total_amount, 0) }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="py-4 text-center text-slate-500">{{ __('app.no_purchases') }}</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <a href="{{ route('purchases.index') }}" class="mt-3 inline-block text-sm font-medium text-amber-600 hover:underline">{{ __('app.view_all') }}</a>
            </div>
        </div>
    </div>
@endsection
