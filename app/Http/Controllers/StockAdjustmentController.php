<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\InventoryService;
use Illuminate\Http\Request;

class StockAdjustmentController extends Controller
{
    protected $inventoryService;

    public function __construct(InventoryService $inventoryService)
    {
        $this->inventoryService = $inventoryService;
    }

    /**
     * Show stock adjustment form.
     */
    public function create()
    {
        $products = Product::where('is_active', true)->orderBy('name')->get();

        return view('inventory.adjustment.create', compact('products'));
    }

    /**
     * Store stock adjustment.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'new_stock' => ['required', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string'],
        ]);

        try {
            $this->inventoryService->adjustStock(
                productId: (int) $validated['product_id'],
                newQuantity: (float) $validated['new_stock'],
                notes: $validated['notes'] ?? null
            );

            return redirect()->route('inventory.adjustment.create')
                ->with('success', 'Penyesuaian stok berhasil dicatat.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()])->withInput();
        }
    }
}
