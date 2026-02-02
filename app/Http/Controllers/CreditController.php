<?php

namespace App\Http\Controllers;

use App\Models\CreditPayment;
use App\Models\FuelSale;
use Illuminate\Http\Request;

class CreditController extends Controller
{
    public function index(Request $request)
    {
        $query = FuelSale::with(['tank', 'user', 'creditPayments'])
            ->where('is_credit', true)
            ->latest('sale_date');

        if ($request->filled('customer')) {
            $query->where('customer_name', 'like', '%' . $request->customer . '%');
        }

        $credits = $query->paginate(15)->withQueryString();

        $totalDebt = FuelSale::where('is_credit', true)->sum('total_amount');
        $totalPaid = CreditPayment::sum('amount');
        $totalRemaining = $totalDebt - $totalPaid;

        return view('credits.index', compact('credits', 'totalDebt', 'totalPaid', 'totalRemaining'));
    }

    public function show(FuelSale $credit)
    {
        if (! $credit->is_credit) {
            return redirect()->route('credits.index');
        }
        $credit->load(['tank', 'user', 'creditPayments.user']);
        return view('credits.show', compact('credit'));
    }

    public function storePayment(Request $request, FuelSale $credit)
    {
        if (! $credit->is_credit) {
            return redirect()->route('credits.index');
        }

        $remaining = $credit->remaining_amount;
        $data = $request->validate([
            'amount' => ['required', 'numeric', 'min:0.01', 'max:' . (string) $remaining],
            'payment_date' => ['required', 'date'],
            'payment_method' => ['nullable', 'string', 'max:50'],
            'notes' => ['nullable', 'string'],
        ]);
        $data['fuel_sale_id'] = $credit->id;
        $data['user_id'] = auth()->id();

        CreditPayment::create($data);
        return redirect()->route('credits.show', $credit)->with('success', true);
    }
}
