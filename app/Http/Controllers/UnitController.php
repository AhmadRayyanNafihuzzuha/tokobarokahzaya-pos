<?php

namespace App\Http\Controllers;

use App\Models\Unit;
use Illuminate\Http\Request;

class UnitController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Unit::query();

        if ($request->has('search') && $request->search != '') {
            $query->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('symbol', 'like', '%' . $request->search . '%');
        }

        $units = $query->latest()->paginate(10)->withQueryString();

        return view('units.index', compact('units'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('units.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:50', 'unique:units'],
            'symbol' => ['required', 'string', 'max:10', 'unique:units'],
        ]);

        Unit::create($validated);

        return redirect()->route('master.units.index')
            ->with('success', 'Satuan berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Unit $unit)
    {
        return view('units.edit', compact('unit'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Unit $unit)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:50', 'unique:units,name,' . $unit->id],
            'symbol' => ['required', 'string', 'max:10', 'unique:units,symbol,' . $unit->id],
        ]);

        $unit->update($validated);

        return redirect()->route('master.units.index')
            ->with('success', 'Satuan berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Unit $unit)
    {
        // Check if unit has products or product_units
        if ($unit->products()->exists() || $unit->productUnits()->exists()) {
            return redirect()->route('master.units.index')
                ->with('error', 'Satuan tidak dapat dihapus karena masih digunakan.');
        }

        $unit->delete();

        return redirect()->route('master.units.index')
            ->with('success', 'Satuan berhasil dihapus.');
    }
}
