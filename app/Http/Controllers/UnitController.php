<?php

namespace App\Http\Controllers;

use App\Models\Unit;
use Illuminate\Http\Request;

class UnitController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        $units = Unit::withCount('products')
            ->when($search, function ($query) use ($search) {
                $query->where('unit_name', 'like', '%' . $search . '%');
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('units.index', compact('units', 'search'));
    }

    public function create()
    {
        return view('units.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'unit_name' => 'required|string|max:255|unique:units,unit_name',
'short_name' => 'required|string|max:50|unique:units,short_name',
        ]);

        Unit::create($validated);

        return redirect()
            ->route('units.index')
            ->with('success', 'Unit added successfully!');
    }

    public function edit(Unit $unit)
    {
        return view('units.edit', compact('unit'));
    }

    public function update(Request $request, Unit $unit)
    {
        $validated = $request->validate([
            'unit_name' => 'required|string|max:255|unique:units,unit_name,' . $unit->id,
'short_name' => 'required|string|max:50|unique:units,short_name,' . $unit->id,
        ]);

        $unit->update($validated);

        return redirect()
            ->route('units.index')
            ->with('success', 'Unit updated successfully!');
    }

    public function destroy(Unit $unit)
    {
        if ($unit->products()->exists()) {
            return redirect()
                ->route('units.index')
                ->with('error', 'This unit is assigned to products. Change those products to another unit before deleting it.');
        }

        $unit->delete();

        return redirect()
            ->route('units.index')
            ->with('success', 'Unit deleted successfully!');
    }

    public function quickStore(Request $request)
{
    $validated = $request->validate([
        'unit_name' => 'required|string|max:255|unique:units,unit_name',
        'short_name' => 'required|string|max:50|unique:units,short_name',
    ]);

    $unit = Unit::create($validated);

    return response()->json([
        'success' => true,
        'id' => $unit->id,
        'name' => $unit->unit_name,
        'message' => 'Unit added successfully!'
    ]);
}
}