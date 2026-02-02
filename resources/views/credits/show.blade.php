@extends('layouts.app')

@section('title', __('app.credits') . ' — ' . ($credit->customer_name ?? __('app.is_credit')))
@section('heading', __('app.credits') . ' — ' . ($credit->customer_name ?? $credit->id))

@section('content')
    <div class="max-w-3xl space-y-6">
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <h2 class="text-base font-semibold text-slate-800 mb-4">{{ __('app.sale_details') }}</h2>
            <dl class="grid gap-3 sm:grid-cols-2">
                <div><dt class="text-sm text-slate-500">{{ __('app.date') }}</dt><dd class="font-medium text-slate-800">{{ $credit->sale_date->format('Y-m-d') }}</dd></div>
                <div><dt class="text-sm text-slate-500">{{ __('app.customer_name') }}</dt><dd class="font-medium text-slate-800">{{ $credit->customer_name ?? '—' }}</dd></div>
                <div><dt class="text-sm text-slate-500">{{ __('app.customer_phone') }}</dt><dd class="font-medium text-slate-800">{{ $credit->customer_phone ?? '—' }}</dd></div>
                <div><dt class="text-sm text-slate-500">{{ __('app.tank') }}</dt><dd class="font-medium text-slate-800">{{ $credit->tank->name }}</dd></div>
                <div><dt class="text-sm text-slate-500">{{ __('app.quantity') }}</dt><dd class="font-medium text-slate-800">{{ number_format($credit->quantity, 1) }} ل</dd></div>
                <div><dt class="text-sm text-slate-500">{{ __('app.total') }}</dt><dd class="font-medium text-slate-800">{{ number_format($credit->total_amount, 0) }} {{ __('app.currency') }}</dd></div>
                <div><dt class="text-sm text-slate-500">{{ __('app.paid') }}</dt><dd class="font-medium text-emerald-600">{{ number_format($credit->paid_amount, 0) }} {{ __('app.currency') }}</dd></div>
                <div><dt class="text-sm text-slate-500">{{ __('app.remaining') }}</dt><dd class="font-bold text-amber-600">{{ number_format($credit->remaining_amount, 0) }} {{ __('app.currency') }}</dd></div>
            </dl>
        </div>

        @if($credit->remaining_amount > 0)
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <h2 class="text-base font-semibold text-slate-800 mb-4">{{ __('app.record_payment') }}</h2>
                <form method="POST" action="{{ route('credits.payments.store', $credit) }}" class="space-y-4">
                    @csrf
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="amount" class="block text-sm font-medium text-slate-700">{{ __('app.amount_currency') }}</label>
                            <input type="number" name="amount" id="amount" step="0.01" min="0.01" max="{{ $credit->remaining_amount }}" required class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 shadow-sm focus:border-amber-500 focus:ring-1 focus:ring-amber-500 @error('amount') border-red-500 @enderror" placeholder="{{ number_format($credit->remaining_amount, 0) }}">
                            @error('amount')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="payment_date" class="block text-sm font-medium text-slate-700">{{ __('app.date') }}</label>
                            <input type="date" name="payment_date" id="payment_date" value="{{ date('Y-m-d') }}" required class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 shadow-sm focus:border-amber-500 focus:ring-1 focus:ring-amber-500">
                            @error('payment_date')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                        </div>
                    </div>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="payment_method" class="block text-sm font-medium text-slate-700">{{ __('app.payment_method') }}</label>
                            <input type="text" name="payment_method" id="payment_method" value="{{ old('payment_method') }}" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 shadow-sm focus:border-amber-500 focus:ring-1 focus:ring-amber-500" placeholder="کاش / بانک / ...">
                        </div>
                        <div>
                            <label for="notes" class="block text-sm font-medium text-slate-700">{{ __('app.notes') }}</label>
                            <input type="text" name="notes" id="notes" value="{{ old('notes') }}" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 shadow-sm focus:border-amber-500 focus:ring-1 focus:ring-amber-500">
                        </div>
                    </div>
                    <div class="flex gap-3">
                        <button type="submit" class="rounded-lg bg-amber-500 px-4 py-2 text-sm font-medium text-slate-900 shadow hover:bg-amber-400">{{ __('app.save') }}</button>
                    </div>
                </form>
            </div>
        @endif

        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <h2 class="text-base font-semibold text-slate-800 mb-4">{{ __('app.payment_history') }}</h2>
            @if($credit->creditPayments->count() > 0)
                <table class="min-w-full text-sm">
                    <thead>
                        <tr class="border-b border-slate-200 text-slate-500">
                            <th class="pb-2 text-right">{{ __('app.date') }}</th>
                            <th class="pb-2 text-right">بڕ</th>
                            <th class="pb-2 text-right">{{ __('app.method') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($credit->creditPayments as $pay)
                            <tr class="border-b border-slate-100">
                                <td class="py-2">{{ $pay->payment_date->format('Y-m-d') }}</td>
                                <td class="py-2 font-medium">{{ number_format($pay->amount, 0) }} {{ __('app.currency') }}</td>
                                <td class="py-2">{{ $pay->payment_method ?? '—' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <p class="text-slate-500 text-sm">{{ __('app.no_payments_yet') }}</p>
            @endif
        </div>

        <div class="flex gap-3">
            <a href="{{ route('credits.index') }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">{{ __('app.cancel') }}</a>
        </div>
    </div>
@endsection
