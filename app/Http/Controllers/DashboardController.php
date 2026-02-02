<?php

namespace App\Http\Controllers;

use App\Models\CreditPayment;
use App\Models\FuelPurchase;
use App\Models\FuelSale;
use App\Models\Tank;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $today = Carbon::today();
        $monthStart = Carbon::now()->startOfMonth();
        $monthEnd = Carbon::now()->endOfMonth();

        $tanks = Tank::where('is_active', true)->get();

        $todaySales = FuelSale::whereDate('sale_date', $today)->sum('total_amount');
        $todaySalesQty = FuelSale::whereDate('sale_date', $today)->sum('quantity');
        $todayPurchases = FuelPurchase::whereDate('purchase_date', $today)->sum('total_amount');
        $todayPurchasesQty = FuelPurchase::whereDate('purchase_date', $today)->sum('quantity');

        $monthSales = FuelSale::whereBetween('sale_date', [$monthStart, $monthEnd])->sum('total_amount');
        $monthSalesQty = FuelSale::whereBetween('sale_date', [$monthStart, $monthEnd])->sum('quantity');
        $monthPurchases = FuelPurchase::whereBetween('purchase_date', [$monthStart, $monthEnd])->sum('total_amount');
        $monthPurchasesQty = FuelPurchase::whereBetween('purchase_date', [$monthStart, $monthEnd])->sum('quantity');

        $totalCreditSales = FuelSale::where('is_credit', true)->get();
        $totalCreditAmount = $totalCreditSales->sum('total_amount');
        $totalCreditPaid = CreditPayment::sum('amount');
        $totalCreditRemaining = $totalCreditAmount - $totalCreditPaid;

        $recentSales = FuelSale::with('tank')->latest('sale_date')->latest('id')->take(8)->get();
        $recentPurchases = FuelPurchase::with('tank')->latest('purchase_date')->latest('id')->take(8)->get();

        return view('dashboard', compact(
            'tanks',
            'todaySales',
            'todaySalesQty',
            'todayPurchases',
            'todayPurchasesQty',
            'monthSales',
            'monthSalesQty',
            'monthPurchases',
            'monthPurchasesQty',
            'totalCreditAmount',
            'totalCreditPaid',
            'totalCreditRemaining',
            'recentSales',
            'recentPurchases'
        ));
    }
}
