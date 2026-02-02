@extends('layouts.app')

@section('title', __('app.reports'))
@section('heading', __('app.reports'))

@section('content')
    <div class="grid gap-6 sm:grid-cols-2">
        <a href="{{ route('reports.daily') }}" class="block rounded-xl border border-slate-200 bg-white p-6 shadow-sm transition hover:border-amber-300 hover:shadow-md">
            <div class="flex items-center gap-4">
                <div class="flex h-12 w-12 items-center justify-center rounded-lg bg-amber-100 text-amber-600">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                </div>
                <div>
                    <h3 class="font-semibold text-slate-800">{{ __('app.daily_report') }}</h3>
                    <p class="mt-1 text-sm text-slate-500">{{ __('app.daily_report_desc') }}</p>
                </div>
            </div>
        </a>
        <a href="{{ route('reports.monthly') }}" class="block rounded-xl border border-slate-200 bg-white p-6 shadow-sm transition hover:border-amber-300 hover:shadow-md">
            <div class="flex items-center gap-4">
                <div class="flex h-12 w-12 items-center justify-center rounded-lg bg-amber-100 text-amber-600">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" /></svg>
                </div>
                <div>
                    <h3 class="font-semibold text-slate-800">{{ __('app.monthly_report') }}</h3>
                    <p class="mt-1 text-sm text-slate-500">{{ __('app.monthly_report_desc') }}</p>
                </div>
            </div>
        </a>
    </div>
@endsection
