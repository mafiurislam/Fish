<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\StoreSetting;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class AdminPaymentController extends Controller
{
    public function index(Request $request)
    {
        // 1. Payment Settings
        $settings = StoreSetting::all()->pluck('value', 'key');

        // 2. Metrics
        $totalPaid = Order::where('payment_status', 'paid')->sum('total_amount');
        $codPending = Order::where('payment_method', 'cod')->where('payment_status', 'pending')->sum('total_amount');
        $onlinePaid = Order::whereIn('payment_method', ['online', 'upi', 'razorpay'])->where('payment_status', 'paid')->sum('total_amount');
        $refundedAmount = Order::where('payment_status', 'refunded')->sum('total_amount');

        $counts = [
            'all' => Order::count(),
            'paid' => Order::where('payment_status', 'paid')->count(),
            'pending' => Order::where('payment_status', 'pending')->count(),
            'failed' => Order::where('payment_status', 'failed')->count(),
            'refunded' => Order::where('payment_status', 'refunded')->count(),
        ];

        // 3. Transactions Query
        $query = Order::latest();

        if ($status = $request->input('payment_status')) {
            $query->where('payment_status', $status);
        }

        if ($method = $request->input('payment_method')) {
            $query->where('payment_method', $method);
        }

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                  ->orWhere('payment_transaction_id', 'like', "%{$search}%")
                  ->orWhere('customer_name', 'like', "%{$search}%")
                  ->orWhere('customer_phone', 'like', "%{$search}%");
            });
        }

        if ($date = $request->input('date')) {
            $query->whereDate('created_at', $date);
        }

        $transactions = $query->paginate(15)->withQueryString();

        return view('admin.payments.index', compact(
            'settings',
            'totalPaid',
            'codPending',
            'onlinePaid',
            'refundedAmount',
            'counts',
            'transactions'
        ));
    }

    public function updateSettings(Request $request)
    {
        $validated = $request->validate([
            'upi_id' => 'nullable|string|max:100',
            'upi_payee_name' => 'nullable|string|max:100',
            'razorpay_key_id' => 'nullable|string|max:150',
            'razorpay_key_secret' => 'nullable|string|max:150',
            'razorpay_webhook_secret' => 'nullable|string|max:150',
        ]);

        foreach ($validated as $key => $val) {
            StoreSetting::set($key, $val, 'payment');
        }

        StoreSetting::set('enable_cod', $request->boolean('enable_cod') ? '1' : '0', 'payment');
        StoreSetting::set('enable_online_payment', $request->boolean('enable_online_payment') ? '1' : '0', 'payment');
        StoreSetting::set('enable_upi', $request->boolean('enable_upi') ? '1' : '0', 'payment');

        ActivityLog::record('payment_settings_updated', null, 'Payment gateways and method settings updated');

        return back()->with('success', 'Payment gateways and method configurations saved.');
    }

    public function updateStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'payment_status' => 'required|in:pending,paid,failed,refunded',
            'payment_transaction_id' => 'nullable|string|max:100',
        ]);

        $oldStatus = $order->payment_status;
        $order->payment_status = $validated['payment_status'];

        if (!empty($validated['payment_transaction_id'])) {
            $order->payment_transaction_id = $validated['payment_transaction_id'];
        }

        $order->save();

        ActivityLog::record('payment_status_updated', $order, "Payment status for Order #{$order->order_number} changed from {$oldStatus} to {$order->payment_status}");

        return back()->with('success', "Payment status for order #{$order->order_number} updated to {$order->payment_status}.");
    }
}
