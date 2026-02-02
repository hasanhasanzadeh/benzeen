@extends('layouts.app')

@section('title', __('app.tanks'))
@section('heading', __('app.tanks'))

@section('content')
    <div class="mb-4 flex flex-wrap items-center justify-between gap-4">
        <p class="text-sm text-slate-600">{{ __('app.tanks_management') }}</p>
        <a href="{{ route('tanks.create') }}" class="inline-flex items-center gap-2 rounded-lg bg-amber-500 px-4 py-2 text-sm font-medium text-slate-900 shadow hover:bg-amber-400">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
            {{ __('app.add') }} {{ __('app.tank') }}
        </a>
    </div>
    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
        <table class="min-w-full divide-y divide-slate-200">
            <thead class="bg-slate-50">
                <tr>
                    <th class="px-4 py-3 text-right text-xs font-medium uppercase text-slate-500">{{ __('app.name_label') }}</th>
                    <th class="px-4 py-3 text-right text-xs font-medium uppercase text-slate-500">{{ __('app.fuel_type') }}</th>
                    <th class="px-4 py-3 text-right text-xs font-medium uppercase text-slate-500">{{ __('app.capacity') }}</th>
                    <th class="px-4 py-3 text-right text-xs font-medium uppercase text-slate-500">{{ __('app.current_quantity') }}</th>
                    <th class="px-4 py-3 text-right text-xs font-medium uppercase text-slate-500">{{ __('app.level') }}</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200 bg-white">
                @forelse($tanks as $tank)
                    <tr class="hover:bg-slate-50">
                        <td class="px-4 py-3 text-sm font-medium text-slate-800">{{ $tank->name }}</td>
                        <td class="px-4 py-3 text-sm text-slate-600">{{ $tank->fuel_type }}</td>
                        <td class="px-4 py-3 text-sm text-slate-600">{{ number_format($tank->capacity, 1) }} ل</td>
                        <td class="px-4 py-3 text-sm text-slate-600">{{ number_format($tank->current_quantity, 1) }} ل</td>
                        <td class="px-4 py-3">
                            <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium {{ $tank->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-600' }}">
                                {{ $tank->is_active ? __('app.active') : __('app.inactive') }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-left">
                            <a href="{{ route('tanks.edit', $tank) }}" class="text-amber-600 hover:underline text-sm">{{ __('app.edit') }}</a>
                            @if(!$tank->fuelPurchases()->exists() && !$tank->fuelSales()->exists())
                                <form method="POST" action="{{ route('tanks.destroy', $tank) }}" class="inline-block mr-2" onsubmit="return confirm('{{ __('app.confirm_delete') }}');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:underline text-sm">{{ __('app.delete') }}</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-8 text-center text-slate-500">{{ __('app.no_tanks') }} <a href="{{ route('tanks.create') }}" class="text-amber-600 hover:underline">{{ __('app.add') }}</a></td></tr>
                @endforelse
            </tbody>
        </table>
        @if($tanks->hasPages())
            <div class="border-t border-slate-200 px-4 py-3">{{ $tanks->links() }}</div>
        @endif
    </div>
@endsection
