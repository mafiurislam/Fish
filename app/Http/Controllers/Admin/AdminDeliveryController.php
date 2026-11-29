<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DeliveryPincode;
use App\Models\DeliverySlot;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class AdminDeliveryController extends Controller
{
    public function index()
    {
        $pincodes = DeliveryPincode::latest()->paginate(15);
        $slots = DeliverySlot::orderBy('sort_order')->get();

        return view('admin.delivery.index', compact('pincodes', 'slots'));
    }

    public function storePincode(Request $request)
    {
        $validated = $request->validate([
            'pincode' => 'required|string|max:10|unique:delivery_pincodes,pincode',
            'area_name' => 'required|string|max:150',
            'city' => 'required|string|max:100',
            'state' => 'required|string|max:100',
            'delivery_charge' => 'required|numeric|min:0',
            'min_order_amount' => 'required|numeric|min:0',
            'free_delivery_threshold' => 'required|numeric|min:0',
            'estimated_delivery_hours' => 'required|integer|min:1',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);
        $pin = DeliveryPincode::create($validated);

        ActivityLog::record('pincode_created', $pin, "Added delivery PIN code: {$pin->pincode} ({$pin->area_name})");

        return back()->with('success', "PIN code {$pin->pincode} added successfully.");
    }

    public function updatePincode(Request $request, DeliveryPincode $pincode)
    {
        $validated = $request->validate([
            'pincode' => 'required|string|max:10|unique:delivery_pincodes,pincode,' . $pincode->id,
            'area_name' => 'required|string|max:150',
            'city' => 'required|string|max:100',
            'state' => 'required|string|max:100',
            'delivery_charge' => 'required|numeric|min:0',
            'min_order_amount' => 'required|numeric|min:0',
            'free_delivery_threshold' => 'required|numeric|min:0',
            'estimated_delivery_hours' => 'required|integer|min:1',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active');
        $pincode->update($validated);

        ActivityLog::record('pincode_updated', $pincode, "Updated delivery PIN code: {$pincode->pincode}");

        return back()->with('success', "PIN code {$pincode->pincode} updated.");
    }

    public function destroyPincode(DeliveryPincode $pincode)
    {
        $code = $pincode->pincode;
        $pincode->delete();
        ActivityLog::record('pincode_deleted', null, "Deleted delivery PIN code: {$code}");

        return back()->with('success', "PIN code {$code} removed.");
    }

    public function storeSlot(Request $request)
    {
        $validated = $request->validate([
            'slot_name' => 'required|string|max:100',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'max_orders' => 'required|integer|min:1',
            'sort_order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);
        $slot = DeliverySlot::create($validated);

        ActivityLog::record('slot_created', $slot, "Added delivery slot: {$slot->slot_name}");

        return back()->with('success', "Delivery slot '{$slot->slot_name}' created.");
    }

    public function updateSlot(Request $request, DeliverySlot $slot)
    {
        $validated = $request->validate([
            'slot_name' => 'required|string|max:100',
            'start_time' => 'required',
            'end_time' => 'required',
            'max_orders' => 'required|integer|min:1',
            'sort_order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active');
        $slot->update($validated);

        ActivityLog::record('slot_updated', $slot, "Updated delivery slot: {$slot->slot_name}");

        return back()->with('success', "Delivery slot updated.");
    }

    public function destroySlot(DeliverySlot $slot)
    {
        $slot->delete();
        return back()->with('success', "Delivery slot removed.");
    }
}
