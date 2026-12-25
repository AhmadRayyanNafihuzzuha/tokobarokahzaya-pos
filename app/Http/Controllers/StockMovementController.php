<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\InventoryService;
use Illuminate\Http\Request;

class StockMovementController extends Controller
{
    protected $inventoryService;

    public function __construct(InventoryService $inventoryService)
    {
        $this->inventoryService = $inventoryService;
    }

    /**
     * Display stock movement history.
     */
    public function index(Request $request)
    {
        $movements = $this->inventoryService->getAllMovements(
            search: $request->search,
            movementType: $request->movement_type,
            fromDate: $request->from_date,
            toDate: $request->to_date
        );

        return view('inventory.movements.index', compact('movements'));
    }

    /**
     * Display stock movement history for a specific product.
     */
    public function product(Product $product)
    {
        $movements = $this->inventoryService->getMovementHistory($product->id);

        return view('inventory.movements.product', compact('product', 'movements'));
    }
}
