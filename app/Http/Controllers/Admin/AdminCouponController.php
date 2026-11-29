<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class AdminCouponController extends Controller
{
    public function index()
    {
        $coupons = Coupon::withCount('usages')->latest()->paginate(15);
        return view('admin.coupons.index', compact('coupons'));
    }

    public function create()
    {
        return view('admin.coupons.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:50|unique:coupons,code',
            'title' => 'required|string|max:150',
            'description' => 'nullable|string|max:500',
            'discount_type' => 'required|string|in:percentage,fixed',
            'discount_value' => 'required|numeric|min:0.01',
            'min_order_amount' => 'required|numeric|min:0',
            'max_discount_amount' => 'nullable|numeric|min:0',
            'is_first_order_only' => 'nullable|boolean',
            'usage_limit' => 'nullable|integer|min:1',
            'per_user_limit' => 'required|integer|min:1',
            'starts_at' => 'nullable|date',
            'expires_at' => 'nullable|date|after_or_equal:starts_at',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['code'] = strtoupper(trim($validated['code']));
        $validated['is_first_order_only'] = $request->boolean('is_first_order_only');
        $validated['is_active'] = $request->boolean('is_active', true);

        $coupon = Coupon::create($validated);
        ActivityLog::record('coupon_created', $coupon, "Created coupon: {$coupon->code}");

        return redirect()->route('admin.coupons.index')->with('success', "Coupon '{$coupon->code}' created.");
    }

    public function edit(Coupon $coupon)
    {
        return view('admin.coupons.edit', compact('coupon'));
    }

    public function update(Request $request, Coupon $coupon)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:50|unique:coupons,code,' . $coupon->id,
            'title' => 'required|string|max:150',
            'description' => 'nullable|string|max:500',
            'discount_type' => 'required|string|in:percentage,fixed',
            'discount_value' => 'required|numeric|min:0.01',
            'min_order_amount' => 'required|numeric|min:0',
            'max_discount_amount' => 'nullable|numeric|min:0',
            'is_first_order_only' => 'nullable|boolean',
            'usage_limit' => 'nullable|integer|min:1',
            'per_user_limit' => 'required|integer|min:1',
            'starts_at' => 'nullable|date',
            'expires_at' => 'nullable|date',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['code'] = strtoupper(trim($validated['code']));
        $validated['is_first_order_only'] = $request->boolean('is_first_order_only');
        $validated['is_active'] = $request->boolean('is_active');

        $coupon->update($validated);
        ActivityLog::record('coupon_updated', $coupon, "Updated coupon: {$coupon->code}");

        return redirect()->route('admin.coupons.index')->with('success', "Coupon '{$coupon->code}' updated.");
    }

    public function destroy(Coupon $coupon)
    {
        $code = $coupon->code;
        ActivityLog::record('coupon_deleted', null, "Deleted coupon: {$code}");
        $coupon->delete();

        return redirect()->route('admin.coupons.index')->with('success', "Coupon '{$code}' deleted.");
    }
}
