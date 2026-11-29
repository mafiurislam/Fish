<?php

namespace App\Http\Controllers;

use App\Services\CartService;
use Illuminate\Http\Request;

class CartController extends Controller
{
    protected CartService $cartService;

    public function __construct(CartService $cartService)
    {
        $this->cartService = $cartService;
    }

    public function index()
    {
        $summary = $this->cartService->getSummary();
        return view('pages.cart.index', compact('summary'));
    }

    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'variant_id' => 'nullable|exists:product_variants,id',
            'weight_kg' => 'nullable|numeric|min:0.05|max:50',
            'quantity' => 'nullable|numeric|min:0.25|max:100',
        ]);

        $productId = (int) $request->input('product_id');
        $variantId = $request->input('variant_id') ? (int) $request->input('variant_id') : null;
        $weightKg = $request->input('weight_kg') ? (float) $request->input('weight_kg') : null;
        $quantity = (float) $request->input('quantity', 1);

        $result = $this->cartService->addItem($productId, $variantId, $weightKg, $quantity);

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json($result, $result['success'] ? 200 : 422);
        }

        if (!$result['success']) {
            return back()->with('error', $result['message']);
        }

        return back()->with('success', $result['message']);
    }

    public function update(Request $request, int $itemId)
    {
        $request->validate([
            'quantity' => 'required|numeric|min:0|max:100',
        ]);

        $result = $this->cartService->updateQuantity($itemId, (float) $request->input('quantity'));

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json($result, $result['success'] ? 200 : 422);
        }

        return back()->with($result['success'] ? 'success' : 'error', $result['message']);
    }

    public function remove(Request $request, int $itemId)
    {
        $result = $this->cartService->removeItem($itemId);

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json($result);
        }

        return back()->with('success', 'Item removed from basket.');
    }

    public function applyCoupon(Request $request)
    {
        $request->validate([
            'code' => 'required|string|max:50',
        ]);

        $result = $this->cartService->applyCoupon($request->input('code'));

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json($result, $result['success'] ? 200 : 422);
        }

        return back()->with($result['success'] ? 'success' : 'error', $result['message']);
    }

    public function removeCoupon(Request $request)
    {
        $result = $this->cartService->removeCoupon();

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json($result);
        }

        return back()->with('success', 'Coupon removed.');
    }

    public function apiSummary()
    {
        return response()->json($this->cartService->getSummary());
    }
}
