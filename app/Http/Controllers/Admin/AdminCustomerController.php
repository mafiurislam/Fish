<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class AdminCustomerController extends Controller
{
    public function index(Request $request)
    {
        $query = User::where('role', 'customer')
            ->withCount('orders')
            ->withSum(['orders as total_spent' => fn($q) => $q->where('order_status', '!=', 'cancelled')], 'total_amount')
            ->with('addresses')
            ->latest();

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        $customers = $query->paginate(15)->withQueryString();

        return view('admin.customers.index', compact('customers'));
    }

    public function show(User $customer)
    {
        if ($customer->role !== 'customer') {
            abort(404);
        }

        $customer->load(['addresses', 'orders.items', 'wishlistProducts']);
        return view('admin.customers.show', compact('customer'));
    }

    public function toggleActive(User $customer)
    {
        $customer->is_active = !$customer->is_active;
        $customer->save();

        ActivityLog::record('customer_status_toggle', $customer, "Customer {$customer->name} status toggled to " . ($customer->is_active ? 'Active' : 'Inactive'));

        return back()->with('success', "Customer status updated.");
    }
}
