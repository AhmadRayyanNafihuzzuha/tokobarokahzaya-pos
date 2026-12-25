<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockOpname;
use App\Services\InventoryService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StockOpnameController extends Controller
{
    protected $inventoryService;

    public function __construct(InventoryService $inventoryService)
    {
        $this->inventoryService = $inventoryService;
    }

    /**
     * Display a listing of stock opnames.
     */
    public function index()
    {
        $opnames = StockOpname::with('user')->latest()->paginate(20);

        return view('inventory.opname.index', compact('opnames'));
    }

    /**
     * Show the form for creating a new stock opname.
     */
    public function create()
    {
        $products = Product::where('is_active', true)->orderBy('name')->get();

        return view('inventory.opname.create', compact('products'));
    }

    /**
     * Store a new stock opname.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'opname_date' => ['required', 'date'],
            'notes' => ['nullable', 'string'],
            'items' => ['required', 'array'],
            'items.*.product_id' => ['required', 'exists:products,id'],
            'items.*.physical_stock' => ['required', 'numeric', 'min:0'],
        ]);

        try {
            return DB::transaction(function () use ($validated) {
                $opname = StockOpname::create([
                    'opname_number' => 'OPN-' . date('Ymd') . '-' . strtoupper(uniqid()),
                    'user_id' => auth()->id(),
                    'opname_date' => $validated['opname_date'],
                    'status' => 'completed',
                    'notes' => $validated['notes'] ?? null,
                ]);

                $items = [];
                foreach ($validated['items'] as $item) {
                    $product = Product::find($item['product_id']);
                    $systemStock = (float) $product->stock;
                    $physicalStock = (float) $item['physical_stock'];
                    $difference = $physicalStock - $systemStock;

                    \App\Models\StockOpnameItem::create([
                        'stock_opname_id' => $opname->id,
                        'product_id' => $item['product_id'],
                        'system_stock' => $systemStock,
                        'physical_stock' => $physicalStock,
                        'difference' => $difference,
                    ]);

                    // Reconcile stock via InventoryService
                    $this->inventoryService->reconcileOpname(
                        opnameId: $opname->id,
                        items: [$item['product_id'] => $physicalStock]
                    );

                    $items[] = [
                        'product' => $product->name,
                        'system' => $systemStock,
                        'physical' => $physicalStock,
                        'difference' => $difference,
                    ];
                }

                return redirect()->route('inventory.opname.show', $opname)
                    ->with('success', 'Stok opname berhasil disimpan dan stok telah dikonversi.');
            });
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()])->withInput();
        }
    }

    /**
     * Display a specific stock opname.
     */
    public function show(StockOpname $opname)
    {
        $opname->load('items.product', 'user');

        return view('inventory.opname.show', compact('opname'));
    }
}
