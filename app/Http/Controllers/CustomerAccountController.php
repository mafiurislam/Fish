<?php

namespace App\Http\Controllers;

use App\Models\CustomerAddress;
use App\Models\Order;
use App\Models\Product;
use App\Models\Wishlist;
use App\Services\CartService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class CustomerAccountController extends Controller
{
    public function dashboard()
    {
        $user = auth()->user();
        $recentOrders = $user->orders()->take(5)->get();
        $addressesCount = $user->addresses()->count();
        $wishlistCount = $user->wishlists()->count();

        return view('pages.account.dashboard', compact('user', 'recentOrders', 'addressesCount', 'wishlistCount'));
    }

    public function profile()
    {
        $user = auth()->user();
        return view('pages.account.profile', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $user = auth()->user();
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'phone' => 'required|string|max:20|unique:users,phone,' . $user->id,
            'current_password' => 'nullable|required_with:new_password',
            'new_password' => ['nullable', Password::min(6), 'confirmed'],
        ]);

        $user->name = $validated['name'];
        $user->phone = $validated['phone'];

        if (!empty($validated['new_password'])) {
            if (!Hash::check($validated['current_password'], $user->password)) {
                return back()->withErrors(['current_password' => 'Current password does not match.']);
            }
            $user->password = Hash::make($validated['new_password']);
        }

        $user->save();

        return back()->with('success', 'Profile updated successfully.');
    }

    public function addresses()
    {
        $addresses = auth()->user()->addresses()->latest()->get();
        return view('pages.account.addresses', compact('addresses'));
    }

    public function storeAddress(Request $request)
    {
        $validated = $request->validate([
            'recipient_name' => 'required|string|max:100',
            'phone' => 'required|string|max:20',
            'address_line1' => 'required|string|max:255',
            'address_line2' => 'nullable|string|max:255',
            'landmark' => 'nullable|string|max:150',
            'city' => 'required|string|max:100',
            'state' => 'required|string|max:100',
            'pincode' => 'required|string|max:10',
            'address_type' => 'required|string|in:home,work,other',
            'is_default' => 'nullable|boolean',
        ]);

        $user = auth()->user();
        if ($request->boolean('is_default') || $user->addresses()->count() === 0) {
            $user->addresses()->update(['is_default' => false]);
            $validated['is_default'] = true;
        }

        $user->addresses()->create($validated);

        return back()->with('success', 'Address saved successfully.');
    }

    public function destroyAddress(CustomerAddress $address)
    {
        if ($address->user_id !== auth()->id()) {
            abort(403);
        }

        $address->delete();
        return back()->with('success', 'Address removed.');
    }

    public function setDefaultAddress(CustomerAddress $address)
    {
        if ($address->user_id !== auth()->id()) {
            abort(403);
        }

        auth()->user()->addresses()->update(['is_default' => false]);
        $address->update(['is_default' => true]);

        return back()->with('success', 'Default address updated.');
    }

    public function orders()
    {
        $orders = auth()->user()->orders()->paginate(10);
        return view('pages.account.orders', compact('orders'));
    }

    public function orderDetail(string $orderNumber)
    {
        $order = Order::with('items.product', 'statusHistories')
            ->where(function ($q) use ($orderNumber) {
                $q->where('order_number', $orderNumber)->orWhere('id', $orderNumber);
            })->firstOrFail();

        if ($order->user_id !== auth()->id() && !auth()->user()->isStaff()) {
            abort(403, 'Unauthorized access to this order.');
        }

        return view('pages.account.order-detail', compact('order'));
    }

    public function orderTracking(string $orderNumber)
    {
        $order = Order::with('items', 'statusHistories')
            ->where(function ($q) use ($orderNumber) {
                $q->where('order_number', $orderNumber)->orWhere('id', $orderNumber);
            })->firstOrFail();

        if ($order->user_id !== auth()->id() && !auth()->user()->isStaff()) {
            abort(403);
        }

        return view('pages.account.order-tracking', compact('order'));
    }

    public function orderInvoice(string $orderNumber)
    {
        $order = Order::with('items')
            ->where(function ($q) use ($orderNumber) {
                $q->where('order_number', $orderNumber)->orWhere('id', $orderNumber);
            })->firstOrFail();

        if ($order->user_id !== auth()->id() && !auth()->user()->isStaff()) {
            abort(403);
        }

        return view('pages.account.invoice', compact('order'));
    }

    public function cancelOrder(Request $request, string $orderNumber)
    {
        $order = Order::with('items.product')->where('order_number', $orderNumber)->firstOrFail();

        if ($order->user_id !== auth()->id() && !auth()->user()->isStaff()) {
            abort(403);
        }

        if (!$order->canBeCancelledByCustomer()) {
            return back()->with('error', "Order cannot be cancelled as it is already {$order->order_status}.");
        }

        $reason = $request->input('reason', 'Customer requested cancellation from account');

        $order->cancellation_reason = $reason;
        $order->transitionTo('cancelled', "Cancelled by customer: {$reason}", auth()->id());

        // Restock items
        foreach ($order->items as $item) {
            if ($item->product && $item->product->manage_stock) {
                $qty = $item->weight_kg ? ($item->weight_kg * $item->quantity) : $item->quantity;
                $item->product->increment('stock_quantity', $qty);
                if ($item->variant_id) {
                    $item->variant?->increment('stock_quantity', $item->quantity);
                }
            }
        }

        return back()->with('success', 'Order cancelled successfully.');
    }

    public function reorder(string $orderNumber, CartService $cartService)
    {
        $order = Order::with('items.product')->where('order_number', $orderNumber)->firstOrFail();

        if ($order->user_id !== auth()->id() && !auth()->user()->isStaff()) {
            abort(403);
        }

        $addedCount = 0;
        foreach ($order->items as $item) {
            if ($item->product_id) {
                $res = $cartService->addItem($item->product_id, $item->variant_id, $item->weight_kg, $item->quantity);
                if ($res['success']) {
                    $addedCount++;
                }
            }
        }

        return redirect()->route('cart.index')->with('success', "{$addedCount} items from previous order added to your basket.");
    }

    public function wishlist()
    {
        $wishlistProducts = auth()->user()->wishlistProducts()->with('primaryImage', 'variants')->paginate(12);
        return view('pages.account.wishlist', compact('wishlistProducts'));
    }

    public function toggleWishlist(Request $request)
    {
        $productId = (int) $request->input('product_id');
        $product = Product::findOrFail($productId);
        $user = auth()->user();

        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Please log in to save items to your wishlist.'], 401);
        }

        $existing = Wishlist::where('user_id', $user->id)->where('product_id', $productId)->first();
        if ($existing) {
            $existing->delete();
            $inWishlist = false;
            $msg = 'Removed from wishlist.';
        } else {
            Wishlist::create(['user_id' => $user->id, 'product_id' => $productId]);
            $inWishlist = true;
            $msg = 'Saved to wishlist!';
        }

        return response()->json([
            'success' => true,
            'in_wishlist' => $inWishlist,
            'message' => $msg,
            'count' => $user->wishlists()->count(),
        ]);
    }
}
