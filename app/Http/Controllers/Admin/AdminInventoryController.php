<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\InventoryLog;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class AdminInventoryController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('category', 'variants')->where('manage_stock', true);

        if ($search = $request->input('search')) {
            $query->search($search);
        }

        if ($request->input('filter') === 'low') {
            $query->whereColumn('stock_quantity', '<=', 'low_stock_threshold')->where('stock_quantity', '>', 0);
        } elseif ($request->input('filter') === 'out') {
            $query->where('stock_quantity', '<=', 0);
        }

        $products = $query->orderBy('stock_quantity', 'asc')->paginate(15)->withQueryString();

        $recentLogs = InventoryLog::with('product', 'user', 'variant')->latest()->take(10)->get();

        return view('admin.inventory.index', compact('products', 'recentLogs'));
    }

    public function adjust(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'variant_id' => 'nullable|exists:product_variants,id',
            'type' => 'required|string|in:inward,adjustment,spoilage',
            'quantity' => 'required|numeric|min:0.01',
            'reason' => 'required|string|max:255',
            'batch_number' => 'nullable|string|max:50',
            'expiry_date' => 'nullable|date',
        ]);

        $product = Product::findOrFail($validated['product_id']);
        $variant = !empty($validated['variant_id']) ? ProductVariant::find($validated['variant_id']) : null;

        $qtyChange = (float) $validated['quantity'];
        if ($validated['type'] === 'spoilage') {
            $qtyChange = -$qtyChange;
        }

        // Apply change to product
        $product->stock_quantity = max(0, $product->stock_quantity + $qtyChange);
        $product->in_stock = ($product->stock_quantity > 0);
        if (!empty($validated['batch_number'])) {
            $product->batch_number = $validated['batch_number'];
        }
        if (!empty($validated['expiry_date'])) {
            $product->expiry_date = $validated['expiry_date'];
        }
        $product->save();

        if ($variant) {
            $variant->stock_quantity = max(0, $variant->stock_quantity + $qtyChange);
            $variant->save();
        }

        InventoryLog::create([
            'product_id' => $product->id,
            'variant_id' => $variant?->id,
            'user_id' => auth()->id(),
            'type' => $validated['type'],
            'quantity_change' => $qtyChange,
            'stock_after' => $product->stock_quantity,
            'reference_type' => 'manual',
            'reason' => $validated['reason'],
        ]);

        ActivityLog::record('inventory_adjusted', $product, "Adjusted stock for {$product->name} by {$qtyChange} ({$validated['type']})");

        return back()->with('success', "Inventory updated for {$product->name}. New balance: {$product->stock_quantity} {$product->base_unit}.");
    }

    public function logs(Request $request)
    {
        $query = InventoryLog::with('product', 'user', 'variant')->latest();

        if ($type = $request->input('type')) {
            $query->where('type', $type);
        }

        $logs = $query->paginate(20)->withQueryString();

        return view('admin.inventory.logs', compact('logs'));
    }
}
