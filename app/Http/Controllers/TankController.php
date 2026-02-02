<?php

namespace App\Http\Controllers;

use App\Models\Tank;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TankController extends Controller
{
    public function index()
    {
        $tanks = Tank::orderBy('name')->paginate(15);
        return view('tanks.index', compact('tanks'));
    }

    public function create()
    {
        return view('tanks.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'fuel_type' => ['required', 'string', 'max:100'],
            'capacity' => ['required', 'numeric', 'min:0'],
            'current_quantity' => ['nullable', 'numeric', 'min:0'],
            'min_threshold' => ['nullable', 'numeric', 'min:0'],
            'is_active' => ['boolean'],
        ]);
        $data['current_quantity'] = $data['current_quantity'] ?? 0;
        $data['is_active'] = $request->boolean('is_active', true);
        Tank::create($data);
        return redirect()->route('tanks.index')->with('success', true);
    }

    public function edit(Tank $tank)
    {
        return view('tanks.edit', compact('tank'));
    }

    public function update(Request $request, Tank $tank)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'fuel_type' => ['required', 'string', 'max:100'],
            'capacity' => ['required', 'numeric', 'min:0'],
            'current_quantity' => ['required', 'numeric', 'min:0'],
            'min_threshold' => ['nullable', 'numeric', 'min:0'],
            'is_active' => ['boolean'],
        ]);
        $data['is_active'] = $request->boolean('is_active', true);
        $tank->update($data);
        return redirect()->route('tanks.index')->with('success', true);
    }

    public function destroy(Tank $tank)
    {
        if ($tank->fuelPurchases()->exists() || $tank->fuelSales()->exists()) {
            return back()->with('error', __('app.tank_has_transactions'));
        }
        $tank->delete();
        return redirect()->route('tanks.index')->with('success', true);
    }
}
