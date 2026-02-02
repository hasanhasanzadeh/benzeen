@extends('layouts.app')

@section('title', __('app.credits'))
@section('heading', __('app.credits'))

@section('content')
    <div class="mb-6 grid gap-4 sm:grid-cols-3">
        <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
            <p class="text-sm text-slate-500">{{ __('app.total_credit') }}</p>
            <p class="mt-1 text-xl font-bold text-slate-800">{{ number_format($totalDebt, 0) }} {{ __('app.currency') }}</p>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
            <p class="text-sm text-slate-500">{{ __('app.paid') }}</p>
            <p class="mt-1 text-xl font-bold text-emerald-600">{{ number_format($totalPaid, 0) }} {{ __('app.currency') }}</p>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
            <p class="text-sm text-slate-500">{{ __('app.remaining') }}</p>
            <p class="mt-1 text-xl font-bold text-amber-600">{{ number_format($totalRemaining, 0) }} {{ __('app.currency') }}</p>
        </div>
    </div>
    <form method="GET" class="mb-4">
        <input type="text" name="customer" value="{{ request('customer') }}" placeholder="گەڕان بە ناوی کڕیار..." class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
        <button type="submit" class="rounded-lg bg-slate-100 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-200">{{ __('app.search') }}</button>
    </form>
    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
        <table class="min-w-full divide-y divide-slate-200">
            <thead class="bg-slate-50">
                <tr>
                    <th class="px-4 py-3 text-right text-xs font-medium uppercase text-slate-500">{{ __('app.date') }}</th>
                    <th class="px-4 py-3 text-right text-xs font-medium uppercase text-slate-500">{{ __('app.customer_name') }}</th>
                    <th class="px-4 py-3 text-right text-xs font-medium uppercase text-slate-500">{{ __('app.tank') }}</th>
                    <th class="px-4 py-3 text-right text-xs font-medium uppercase text-slate-500">{{ __('app.total') }}</th>
                    <th class="px-4 py-3 text-right text-xs font-medium uppercase text-slate-500">{{ __('app.paid') }}</th>
                    <th class="px-4 py-3 text-right text-xs font-medium uppercase text-slate-500">{{ __('app.remaining') }}</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200 bg-white">
                @forelse($credits as $credit)
                    <tr class="hover:bg-slate-50">
                        <td class="px-4 py-3 text-sm text-slate-800">{{ $credit->sale_date->format('Y-m-d') }}</td>
                        <td class="px-4 py-3 text-sm font-medium text-slate-800">{{ $credit->customer_name ?? '—' }}</td>
                        <td class="px-4 py-3 text-sm text-slate-600">{{ $credit->tank->name }}</td>
                        <td class="px-4 py-3 text-sm text-slate-800">{{ number_format($credit->total_amount, 0) }} {{ __('app.currency') }}</td>
                        <td class="px-4 py-3 text-sm text-emerald-600">{{ number_format($credit->paid_amount, 0) }} {{ __('app.currency') }}</td>
                        <td class="px-4 py-3 text-sm font-medium text-amber-600">{{ number_format($credit->remaining_amount, 0) }} {{ __('app.currency') }}</td>
                        <td class="px-4 py-3 text-left">
                            <a href="{{ route('credits.show', $credit) }}" class="text-amber-600 hover:underline text-sm">{{ __('app.details_payment') }}</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-4 py-8 text-center text-slate-500">{{ __('app.no_credits') }}</td></tr>
                @endforelse
            </tbody>
        </table>
        @if($credits->hasPages())
            <div class="border-t border-slate-200 px-4 py-3">{{ $credits->links() }}</div>
        @endif
    </div>
@endsection
