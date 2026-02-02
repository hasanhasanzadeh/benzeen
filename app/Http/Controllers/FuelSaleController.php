<?php

namespace App\Http\Controllers;

use App\Models\FuelSale;
use App\Models\Tank;
use Illuminate\Http\Request;

class FuelSaleController extends Controller
{
    public function index(Request $request)
    {
        $query = FuelSale::with(['tank', 'user'])->latest('sale_date')->latest('id');

        if ($request->filled('tank_id')) {
            $query->where('tank_id', $request->tank_id);
        }
        if ($request->filled('is_credit')) {
            $query->where('is_credit', $request->boolean('is_credit'));
        }
        if ($request->filled('from')) {
            $query->whereDate('sale_date', '>=', $request->from);
        }
        if ($request->filled('to')) {
            $query->whereDate('sale_date', '<=', $request->to);
        }

        $sales = $query->paginate(20)->withQueryString();
        $tanks = Tank::where('is_active', true)->orderBy('name')->get();

        return view('sales.index', compact('sales', 'tanks'));
    }

    public function create()
    {
        $tanks = Tank::where('is_active', true)->orderBy('name')->get();
        return view('sales.create', compact('tanks'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'tank_id' => ['required', 'exists:tanks,id'],
            'quantity' => ['required', 'numeric', 'min:0.01'],
            'unit_price' => ['required', 'numeric', 'min:0'],
            'is_credit' => ['boolean'],
            'customer_name' => ['nullable', 'required_if:is_credit,1', 'string', 'max:255'],
            'customer_phone' => ['nullable', 'string', 'max:50'],
            'sale_date' => ['required', 'date'],
            'notes' => ['nullable', 'string'],
        ]);
        $data['total_amount'] = round($data['quantity'] * $data['unit_price'], 2);
        $data['is_credit'] = $request->boolean('is_credit');
        $data['user_id'] = auth()->id();

        $tank = Tank::findOrFail($data['tank_id']);
        if ((float) $tank->current_quantity < (float) $data['quantity']) {
            return back()->withInput()->withErrors(['quantity' => 'بڕی ئێستای مخزەن پێویستە نەبێت.']);
        }

        FuelSale::create($data);
        $tank->decrement('current_quantity', $data['quantity']);

        return redirect()->route('sales.index')->with('success', true);
    }

    public function edit(FuelSale $sale)
    {
        $tanks = Tank::where('is_active', true)->orderBy('name')->get();
        return view('sales.edit', compact('sale', 'tanks'));
    }

    public function update(Request $request, FuelSale $sale)
    {
        $data = $request->validate([
            'tank_id' => ['required', 'exists:tanks,id'],
            'quantity' => ['required', 'numeric', 'min:0.01'],
            'unit_price' => ['required', 'numeric', 'min:0'],
            'is_credit' => ['boolean'],
            'customer_name' => ['nullable', 'string', 'max:255'],
            'customer_phone' => ['nullable', 'string', 'max:50'],
            'sale_date' => ['required', 'date'],
            'notes' => ['nullable', 'string'],
        ]);
        $data['total_amount'] = round($data['quantity'] * $data['unit_price'], 2);
        $data['is_credit'] = $request->boolean('is_credit');

        $oldQty = (float) $sale->quantity;
        $newQty = (float) $data['quantity'];
        $tank = $sale->tank;

        if ($sale->tank_id == $data['tank_id']) {
            $diff = $newQty - $oldQty;
            if ($diff > 0 && (float) $tank->current_quantity < $diff) {
                return back()->withInput()->withErrors(['quantity' => 'بڕی ئێستای مخزەن پێویستە نەبێت.']);
            }
            $tank->increment('current_quantity', $oldQty);
            $tank->decrement('current_quantity', $newQty);
        } else {
            $newTank = Tank::findOrFail($data['tank_id']);
            if ((float) $newTank->current_quantity < $newQty) {
                return back()->withInput()->withErrors(['quantity' => 'بڕی ئێستای مخزەنی نوێ پێویستە نەبێت.']);
            }
            $tank->increment('current_quantity', $oldQty);
            $newTank->decrement('current_quantity', $newQty);
        }

        $sale->update($data);
        return redirect()->route('sales.index')->with('success', true);
    }

    public function destroy(FuelSale $sale)
    {
        $sale->tank->increment('current_quantity', $sale->quantity);
        $sale->creditPayments()->delete();
        $sale->delete();
        return redirect()->route('sales.index')->with('success', true);
    }
}
