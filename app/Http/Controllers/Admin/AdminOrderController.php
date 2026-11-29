<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderStatusHistory;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class AdminOrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with(['items.product.category', 'user'])->latest();

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                  ->orWhere('customer_name', 'like', "%{$search}%")
                  ->orWhere('customer_phone', 'like', "%{$search}%")
                  ->orWhere('pincode', 'like', "%{$search}%");
            });
        }

        if ($status = $request->input('status')) {
            $query->where('order_status', $status);
        }

        if ($pStatus = $request->input('payment_status')) {
            $query->where('payment_status', $pStatus);
        }

        if ($date = $request->input('date')) {
            $query->whereDate('delivery_date', $date);
        }

        $orders = $query->paginate(15)->withQueryString();

        $statusCounts = [
            'all' => Order::count(),
            'pending' => Order::where('order_status', 'pending')->count(),
            'confirmed' => Order::where('order_status', 'confirmed')->count(),
            'processing' => Order::where('order_status', 'processing')->count(),
            'packed' => Order::where('order_status', 'packed')->count(),
            'out_for_delivery' => Order::where('order_status', 'out_for_delivery')->count(),
            'delivered' => Order::where('order_status', 'delivered')->count(),
            'cancelled' => Order::where('order_status', 'cancelled')->count(),
        ];

        return view('admin.orders.index', compact('orders', 'statusCounts'));
    }

    public function show(Order $order)
    {
        $order->load(['items.product', 'statusHistories.changedByUser', 'user']);
        $allowedTransitions = Order::allowedTransitions()[$order->order_status] ?? [];

        return view('admin.orders.show', compact('order', 'allowedTransitions'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'order_status' => 'required|string',
            'comment' => 'nullable|string|max:500',
        ]);

        $newStatus = $validated['order_status'];

        if (!$order->canTransitionTo($newStatus)) {
            return back()->with('error', "Cannot transition order from '{$order->order_status}' to '{$newStatus}'.");
        }

        $order->transitionTo($newStatus, $validated['comment'] ?? "Status updated to {$newStatus} by admin", auth()->id());

        // If cancelled by admin, restock products
        if ($newStatus === 'cancelled') {
            foreach ($order->items as $item) {
                if ($item->product && $item->product->manage_stock) {
                    $qty = $item->weight_kg ? ($item->weight_kg * $item->quantity) : $item->quantity;
                    $item->product->increment('stock_quantity', $qty);
                    if ($item->variant_id) {
                        $item->variant?->increment('stock_quantity', $item->quantity);
                    }
                }
            }
        }

        ActivityLog::record('order_status_updated', $order, "Order #{$order->order_number} status updated to {$newStatus}");

        return back()->with('success', "Order #{$order->order_number} updated to " . ucfirst(str_replace('_', ' ', $newStatus)));
    }

    public function updatePaymentStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'payment_status' => 'required|string|in:pending,paid,failed,refunded',
            'transaction_id' => 'nullable|string|max:100',
        ]);

        $order->payment_status = $validated['payment_status'];
        if (!empty($validated['transaction_id'])) {
            $order->payment_transaction_id = $validated['transaction_id'];
        }
        $order->save();

        $order->statusHistories()->create([
            'status' => $order->order_status,
            'comment' => "Payment status updated to " . strtoupper($validated['payment_status']) . " by admin.",
            'changed_by_user_id' => auth()->id(),
        ]);

        ActivityLog::record('payment_status_updated', $order, "Order #{$order->order_number} payment status set to {$order->payment_status}");

        return back()->with('success', "Payment status updated to " . strtoupper($order->payment_status));
    }

    public function invoice(Order $order)
    {
        $order->load(['items', 'user']);
        return view('admin.orders.invoice', compact('order'));
    }

    public function packingSlip(Order $order)
    {
        $order->load(['items']);
        return view('admin.orders.packing-slip', compact('order'));
    }
}
