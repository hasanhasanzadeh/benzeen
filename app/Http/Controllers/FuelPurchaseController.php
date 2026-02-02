<?php

namespace App\Http\Controllers;

use App\Models\FuelPurchase;
use App\Models\Tank;
use Illuminate\Http\Request;

class FuelPurchaseController extends Controller
{
    public function index(Request $request)
    {
        $query = FuelPurchase::with(['tank', 'user'])->latest('purchase_date')->latest('id');

        if ($request->filled('tank_id')) {
            $query->where('tank_id', $request->tank_id);
        }
        if ($request->filled('from')) {
            $query->whereDate('purchase_date', '>=', $request->from);
        }
        if ($request->filled('to')) {
            $query->whereDate('purchase_date', '<=', $request->to);
        }

        $purchases = $query->paginate(20)->withQueryString();
        $tanks = Tank::where('is_active', true)->orderBy('name')->get();

        return view('purchases.index', compact('purchases', 'tanks'));
    }

    public function create()
    {
        $tanks = Tank::where('is_active', true)->orderBy('name')->get();
        return view('purchases.create', compact('tanks'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'tank_id' => ['required', 'exists:tanks,id'],
            'quantity' => ['required', 'numeric', 'min:0.01'],
            'unit_price' => ['required', 'numeric', 'min:0'],
            'supplier' => ['nullable', 'string', 'max:255'],
            'invoice_number' => ['nullable', 'string', 'max:100'],
            'purchase_date' => ['required', 'date'],
            'notes' => ['nullable', 'string'],
        ]);
        $data['total_amount'] = round($data['quantity'] * $data['unit_price'], 2);
        $data['user_id'] = auth()->id();

        $purchase = FuelPurchase::create($data);
        $tank = $purchase->tank;
        $tank->increment('current_quantity', $purchase->quantity);

        return redirect()->route('purchases.index')->with('success', true);
    }

    public function edit(FuelPurchase $purchase)
    {
        $tanks = Tank::where('is_active', true)->orderBy('name')->get();
        return view('purchases.edit', compact('purchase', 'tanks'));
    }

    public function update(Request $request, FuelPurchase $purchase)
    {
        $data = $request->validate([
            'tank_id' => ['required', 'exists:tanks,id'],
            'quantity' => ['required', 'numeric', 'min:0.01'],
            'unit_price' => ['required', 'numeric', 'min:0'],
            'supplier' => ['nullable', 'string', 'max:255'],
            'invoice_number' => ['nullable', 'string', 'max:100'],
            'purchase_date' => ['required', 'date'],
            'notes' => ['nullable', 'string'],
        ]);
        $data['total_amount'] = round($data['quantity'] * $data['unit_price'], 2);

        $oldQty = (float) $purchase->quantity;
        $newQty = (float) $data['quantity'];
        $oldTankId = $purchase->tank_id;
        $newTankId = (int) $request->tank_id;

        $purchase->update($data);

        if ($oldTankId === $newTankId) {
            $diff = $newQty - $oldQty;
            if ($diff != 0) {
                Tank::find($newTankId)->increment('current_quantity', $diff);
            }
        } else {
            Tank::find($oldTankId)->decrement('current_quantity', $oldQty);
            Tank::find($newTankId)->increment('current_quantity', $newQty);
        }

        return redirect()->route('purchases.index')->with('success', true);
    }

    public function destroy(FuelPurchase $purchase)
    {
        $purchase->tank->decrement('current_quantity', $purchase->quantity);
        $purchase->delete();
        return redirect()->route('purchases.index')->with('success', true);
    }
}
