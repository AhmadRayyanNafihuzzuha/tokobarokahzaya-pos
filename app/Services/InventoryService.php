<?php

namespace App\Services;

use App\Models\Product;
use App\Models\StockMovement;
use App\Models\ProductUnit;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Exception;

class InventoryService
{
    /**
     * Record a stock movement and update product stock balance.
     *
     * @param  int  $productId
     * @param  string  $movementType  in, out, adjustment, opname, return_in, return_out
     * @param  string  $referenceType  sale, purchase_receipt, adjustment, opname
     * @param  int  $referenceId
     * @param  float  $quantity  in base units
     * @param  string  $direction  'in' or 'out'
     * @param  float|null  $unitCost
     * @param  string|null  $notes
     * @return StockMovement
     * @throws Exception
     */
    public function recordMovement(
        int $productId,
        string $movementType,
        string $referenceType,
        int $referenceId,
        float $quantity,
        string $direction,
        ?float $unitCost = null,
        ?string $notes = null
    ): StockMovement {
        $product = Product::findOrFail($productId);

        $currentStock = (float) $product->stock;
        $quantityIn = 0.0;
        $quantityOut = 0.0;

        if ($direction === 'in') {
            $quantityIn = $quantity;
        } else {
            $quantityOut = $quantity;
            // Validate stock tidak negatif
            if ($currentStock - $quantity < 0) {
                throw new Exception("Stok tidak mencukupi untuk produk {$product->name}. Stok tersedia: {$currentStock}, diminta: {$quantity}");
            }
        }

        $newBalance = $currentStock + $quantityIn - $quantityOut;

        return DB::transaction(function () use ($product, $movementType, $referenceType, $referenceId, $quantityIn, $quantityOut, $newBalance, $unitCost, $notes) {
            $movement = StockMovement::create([
                'product_id' => $product->id,
                'movement_type' => $movementType,
                'reference_type' => $referenceType,
                'reference_id' => $referenceId,
                'quantity_in' => $quantityIn,
                'quantity_out' => $quantityOut,
                'balance_after' => $newBalance,
                'unit_cost' => $unitCost,
                'notes' => $notes,
                'user_id' => Auth::id(),
            ]);

            // Update product stock
            $product->update(['stock' => $newBalance]);

            return $movement;
        });
    }

    /**
     * Deduct stock for a sale.
     *
     * @param  int  $productId
     * @param  float  $quantity  in base units
     * @param  int  $saleId
     * @param  float|null  $unitCost  HPP at time of sale
     * @param  string|null  $notes
     * @return StockMovement
     * @throws Exception
     */
    public function deductStock(int $productId, float $quantity, int $saleId, ?float $unitCost = null, ?string $notes = null): StockMovement
    {
        return $this->recordMovement(
            productId: $productId,
            movementType: 'out',
            referenceType: 'sale',
            referenceId: $saleId,
            quantity: $quantity,
            direction: 'out',
            unitCost: $unitCost,
            notes: $notes ?? 'Penjualan #' . $saleId
        );
    }

    /**
     * Receive stock from a purchase receipt.
     * Updates moving weighted average cost.
     *
     * @param  int  $productId
     * @param  float  $quantity  in base units
     * @param  int  $receiptId
     * @param  float  $unitCost
     * @param  string|null  $notes
     * @return StockMovement
     * @throws Exception
     */
    public function receiveStock(int $productId, float $quantity, int $receiptId, float $unitCost, ?string $notes = null): StockMovement
    {
        $product = Product::findOrFail($productId);
        $currentStock = (float) $product->stock;
        $currentCost = (float) $product->cost_price;

        // Moving Weighted Average calculation
        $newCost = $currentStock > 0
            ? (($currentStock * $currentCost) + ($quantity * $unitCost)) / ($currentStock + $quantity)
            : $unitCost;

        $movement = $this->recordMovement(
            productId: $productId,
            movementType: 'in',
            referenceType: 'purchase_receipt',
            referenceId: $receiptId,
            quantity: $quantity,
            direction: 'in',
            unitCost: $unitCost,
            notes: $notes ?? 'Penerimaan pembelian #' . $receiptId
        );

        // Update cost_price with moving weighted average
        $product->update(['cost_price' => round($newCost, 2)]);

        return $movement;
    }

    /**
     * Manual stock adjustment (owner only).
     *
     * @param  int  $productId
     * @param  float  $newQuantity  new stock balance in base units
     * @param  string|null  $notes
     * @return StockMovement
     * @throws Exception
     */
    public function adjustStock(int $productId, float $newQuantity, ?string $notes = null): StockMovement
    {
        $product = Product::findOrFail($productId);
        $currentStock = (float) $product->stock;
        $difference = $newQuantity - $currentStock;

        if ($difference > 0) {
            return $this->recordMovement(
                productId: $productId,
                movementType: 'adjustment',
                referenceType: 'adjustment',
                referenceId: 0,
                quantity: $difference,
                direction: 'in',
                notes: $notes ?? 'Penyesuaian stok (tambah)'
            );
        } elseif ($difference < 0) {
            return $this->recordMovement(
                productId: $productId,
                movementType: 'adjustment',
                referenceType: 'adjustment',
                referenceId: 0,
                quantity: abs($difference),
                direction: 'out',
                notes: $notes ?? 'Penyesuaian stok (kurang)'
            );
        }

        // No change
        throw new Exception('Tidak ada perubahan stok.');
    }

    /**
     * Stock opname reconciliation.
     * Creates adjustment movements based on physical count.
     *
     * @param  int  $opnameId
     * @param  array  $items  [product_id => physical_stock]
     * @return array
     * @throws Exception
     */
    public function reconcileOpname(int $opnameId, array $items): array
    {
        $movements = [];

        foreach ($items as $productId => $physicalStock) {
            $product = Product::findOrFail($productId);
            $currentStock = (float) $product->stock;
            $physicalStock = (float) $physicalStock;
            $difference = $physicalStock - $currentStock;

            if ($difference > 0) {
                $movements[] = $this->recordMovement(
                    productId: (int) $productId,
                    movementType: 'opname',
                    referenceType: 'opname',
                    referenceId: $opnameId,
                    quantity: $difference,
                    direction: 'in',
                    notes: "Stok opname #{$opnameId}: sistem {$currentStock}, fisik {$physicalStock}, selisih +{$difference}"
                );
            } elseif ($difference < 0) {
                $movements[] = $this->recordMovement(
                    productId: (int) $productId,
                    movementType: 'opname',
                    referenceType: 'opname',
                    referenceId: $opnameId,
                    quantity: abs($difference),
                    direction: 'out',
                    notes: "Stok opname #{$opnameId}: sistem {$currentStock}, fisik {$physicalStock}, selisih {$difference}"
                );
            }
        }

        return $movements;
    }

    /**
     * Get current stock for a product.
     */
    public function getCurrentStock(int $productId): float
    {
        $product = Product::findOrFail($productId);
        return (float) $product->stock;
    }

    /**
     * Get stock movement history for a product.
     */
    public function getMovementHistory(int $productId, int $limit = 50)
    {
        return StockMovement::where('product_id', $productId)
            ->with('user')
            ->latest()
            ->paginate($limit);
    }

    /**
     * Get all stock movements with filters.
     */
    public function getAllMovements(?string $search = null, ?string $movementType = null, ?string $fromDate = null, ?string $toDate = null)
    {
        $query = StockMovement::with(['product', 'user'])
            ->latest();

        if ($search) {
            $query->whereHas('product', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('sku', 'like', "%{$search}%");
            });
        }

        if ($movementType) {
            $query->where('movement_type', $movementType);
        }

        if ($fromDate) {
            $query->whereDate('created_at', '>=', $fromDate);
        }

        if ($toDate) {
            $query->whereDate('created_at', '<=', $toDate);
        }

        return $query->paginate(20);
    }
}
