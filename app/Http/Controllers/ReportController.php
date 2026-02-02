<?php

namespace App\Http\Controllers;

use App\Models\CreditPayment;
use App\Models\FuelPurchase;
use App\Models\FuelSale;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index()
    {
        return view('reports.index');
    }

    public function daily(Request $request)
    {
        $date = $request->get('date', now()->format('Y-m-d'));
        $day = Carbon::parse($date);

        $sales = FuelSale::with('tank')
            ->whereDate('sale_date', $day)
            ->orderBy('sale_date')
            ->get();
        $purchases = FuelPurchase::with('tank')
            ->whereDate('purchase_date', $day)
            ->orderBy('purchase_date')
            ->get();

        $salesTotal = $sales->sum('total_amount');
        $salesQty = $sales->sum('quantity');
        $purchasesTotal = $purchases->sum('total_amount');
        $purchasesQty = $purchases->sum('quantity');
        $creditSales = $sales->where('is_credit', true);
        $creditAmount = $creditSales->sum('total_amount');
        $cashSales = $salesTotal - $creditAmount;

        return view('reports.daily', compact(
            'date',
            'day',
            'sales',
            'purchases',
            'salesTotal',
            'salesQty',
            'purchasesTotal',
            'purchasesQty',
            'creditAmount',
            'cashSales'
        ));
    }

    public function monthly(Request $request)
    {
        $year = (int) $request->get('year', now()->year);
        $month = (int) $request->get('month', now()->month);
        $start = Carbon::createFromDate($year, $month, 1)->startOfMonth();
        $end = $start->copy()->endOfMonth();

        $sales = FuelSale::with('tank')
            ->whereBetween('sale_date', [$start, $end])
            ->orderBy('sale_date')
            ->get();
        $purchases = FuelPurchase::with('tank')
            ->whereBetween('purchase_date', [$start, $end])
            ->orderBy('purchase_date')
            ->get();

        $salesTotal = $sales->sum('total_amount');
        $salesQty = $sales->sum('quantity');
        $purchasesTotal = $purchases->sum('total_amount');
        $purchasesQty = $purchases->sum('quantity');
        $creditSales = $sales->where('is_credit', true);
        $creditAmount = $creditSales->sum('total_amount');
        $cashSales = $salesTotal - $creditAmount;

        $byDay = $sales->groupBy(fn ($s) => $s->sale_date->format('Y-m-d'));

        return view('reports.monthly', compact(
            'year',
            'month',
            'start',
            'end',
            'sales',
            'purchases',
            'salesTotal',
            'salesQty',
            'purchasesTotal',
            'purchasesQty',
            'creditAmount',
            'cashSales',
            'byDay'
        ));
    }
}
