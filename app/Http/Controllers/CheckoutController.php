<?php

namespace App\Http\Controllers;

use App\Models\CustomerAddress;
use App\Models\DeliveryPincode;
use App\Models\DeliverySlot;
use App\Models\Order;
use App\Models\StoreSetting;
use App\Services\CartService;
use App\Services\CheckoutService;
use App\Support\PersistentStorage;
use App\Support\UpiConfig;
use App\Support\UpiPaymentVerifier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Exception;

class CheckoutController extends Controller
{
    protected CartService $cartService;
    protected CheckoutService $checkoutService;

    public function __construct(CartService $cartService, CheckoutService $checkoutService)
    {
        $this->cartService = $cartService;
        $this->checkoutService = $checkoutService;
    }

    public function index()
    {
        $cart = $this->cartService->getCart();
        if ($cart->items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your shopping basket is empty.');
        }

        $summary = $this->cartService->getSummary();
        if ($summary['subtotal'] < 100.00 || !$summary['is_min_order_met']) {
            return redirect()->route('cart.index')->with('error', 'Minimum purchase amount is ₹100. Please add more products to your cart to continue.');
        }

        $user = auth()->user();
        $savedAddresses = $user ? $user->addresses()->latest()->get() : collect();
        $defaultAddress = $user ? $user->defaultAddress : null;

        $deliverySlots = DeliverySlot::active()->get();
        $deliveryDates = [
            [
                'date' => now()->toDateString(),
                'label' => 'Today (' . now()->format('D, d M') . ')',
                'badge' => 'Express',
            ],
            [
                'date' => now()->addDay()->toDateString(),
                'label' => 'Tomorrow (' . now()->addDay()->format('D, d M') . ')',
                'badge' => 'Standard',
            ],
            [
                'date' => now()->addDays(2)->toDateString(),
                'label' => now()->addDays(2)->format('l, d M'),
                'badge' => null,
            ],
        ];

        // Determine default pincode
        $initialPincode = $defaultAddress ? $defaultAddress->pincode : '560001';
        $pincodeRecord = DeliveryPincode::where('pincode', $initialPincode)->where('is_active', true)->first();
        $deliveryCharge = $pincodeRecord ? $pincodeRecord->delivery_charge : 40.0;

        $summary = $this->cartService->getSummary($deliveryCharge);
        $upiConfig = UpiConfig::frontendConfig();

        return view('pages.checkout.index', compact(
            'cart',
            'summary',
            'savedAddresses',
            'defaultAddress',
            'deliverySlots',
            'deliveryDates',
            'initialPincode',
            'pincodeRecord',
            'upiConfig'
        ));
    }

    public function checkPincode(Request $request)
    {
        $pincode = trim($request->input('pincode', ''));
        $record = DeliveryPincode::where('pincode', $pincode)->where('is_active', true)->first();

        if ($record) {
            $summary = $this->cartService->getSummary($record->delivery_charge);
            return response()->json([
                'serviceable' => true,
                'pincode' => $record->pincode,
                'area_name' => $record->area_name,
                'city' => $record->city,
                'state' => $record->state,
                'delivery_charge' => (float) $record->delivery_charge,
                'estimated_hours' => $record->estimated_delivery_hours,
                'summary' => $summary,
                'message' => "Delivering to {$record->area_name}, {$record->city}!",
            ]);
        }

        return response()->json([
            'serviceable' => false,
            'message' => "Sorry, PIN code {$pincode} is outside our current express delivery zone.",
        ], 422);
    }

    public function process(Request $request)
    {
        $rules = [
            'customer_name' => 'required|string|max:100',
            'customer_email' => 'required|email|max:150',
            'customer_phone' => 'required|string|max:20',
            'recipient_name' => 'nullable|string|max:100',
            'delivery_phone' => 'nullable|string|max:20',
            'address_line1' => 'required|string|max:255',
            'address_line2' => 'nullable|string|max:255',
            'landmark' => 'nullable|string|max:150',
            'city' => 'required|string|max:100',
            'state' => 'required|string|max:100',
            'pincode' => 'required|string|max:10',
            'address_type' => 'nullable|string|in:home,work,other',
            'delivery_date' => 'required|date',
            'delivery_slot' => 'required|string|max:100',
            'delivery_notes' => 'nullable|string|max:500',
            'payment_method' => 'required|string|in:upi,cod,razorpay,online_simulated',
            'payment_confirmed' => 'required_if:payment_method,upi|accepted',
            'payment_app' => 'nullable|string|max:40',
            'payment_transaction_id' => 'required_if:payment_method,upi|nullable|string|max:100',
            'payment_screenshot' => 'required_if:payment_method,upi|nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'save_address' => 'nullable|boolean',
        ];

        $validated = $request->validate($rules, [
            'payment_confirmed.required_if' => 'Please complete your UPI payment before placing the order.',
            'payment_confirmed.accepted' => 'Please complete your UPI payment before placing the order.',
            'payment_transaction_id.required_if' => 'Please enter your valid 12-digit UPI UTR / Transaction Reference Number after completing payment.',
            'payment_screenshot.required_if' => 'Please upload your PhonePe / GPay / Paytm payment success screenshot to verify payment.',
        ]);

        // Strict verification & screenshot upload for UPI payments
        if ($validated['payment_method'] === 'upi') {
            $utrCheck = UpiPaymentVerifier::validateUtr($validated['payment_transaction_id'] ?? '', true);
            if (!$utrCheck['valid']) {
                return back()->withInput()->withErrors(['payment_transaction_id' => $utrCheck['message']]);
            }

            $screenshotUrl = null;
            if ($request->hasFile('payment_screenshot') && $request->file('payment_screenshot')->isValid()) {
                $file = $request->file('payment_screenshot');
                $ext = strtolower($file->getClientOriginalExtension() ?: 'png');
                $filename = 'pay_' . time() . '_' . Str::random(8) . '.' . $ext;
                $destDir = public_path('uploads/payments');
                if (!File::isDirectory($destDir)) {
                    File::makeDirectory($destDir, 0755, true);
                }
                $file->move($destDir, $filename);
                PersistentStorage::backupPaymentMedia($filename);
                $screenshotUrl = '/uploads/payments/' . $filename;
            }

            $validated['payment_transaction_id'] = $utrCheck['utr'];
            $validated['payment_payload'] = [
                'gateway' => 'upi_strict_verified',
                'upi_id' => UpiConfig::upiId(),
                'payee_name' => UpiConfig::payeeName(),
                'upi_app' => trim((string) ($validated['payment_app'] ?? 'upi')) ?: 'upi',
                'utr' => $utrCheck['utr'],
                'screenshot_url' => $screenshotUrl,
                'customer_confirmed_paid' => true,
                'confirmed_at' => now()->toIso8601String(),
            ];
        }

        // Optionally save address for logged-in user
        if (auth()->check() && $request->boolean('save_address')) {
            CustomerAddress::create([
                'user_id' => auth()->id(),
                'recipient_name' => $validated['recipient_name'] ?? $validated['customer_name'],
                'phone' => $validated['delivery_phone'] ?? $validated['customer_phone'],
                'address_line1' => $validated['address_line1'],
                'address_line2' => $validated['address_line2'] ?? null,
                'landmark' => $validated['landmark'] ?? null,
                'city' => $validated['city'],
                'state' => $validated['state'],
                'pincode' => $validated['pincode'],
                'address_type' => $validated['address_type'] ?? 'home',
                'is_default' => false,
            ]);
        }

        $summary = $this->cartService->getSummary();
        if ($summary['subtotal'] < 100.00 || !$summary['is_min_order_met']) {
            return back()->withInput()->with('error', 'Minimum purchase amount is ₹100. Please add more products to your cart to continue.');
        }

        try {
            $result = $this->checkoutService->placeOrder($validated, auth()->id());

            if (!$result['success']) {
                return back()->withInput()->with('error', $result['message']);
            }

            $order = $result['order'];

            return redirect()->route('checkout.success', $order->order_number)
                ->with('success', 'Your order has been confirmed successfully!');
        } catch (Exception $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function success(string $orderNumber)
    {
        $order = Order::with('items.product', 'statusHistories')->where('order_number', $orderNumber)->firstOrFail();

        // Security check: if customer is logged in, ensure customer owns this order (unless admin)
        if (auth()->check() && !auth()->user()->isStaff() && $order->user_id && $order->user_id !== auth()->id()) {
            abort(403, 'Unauthorized access to this order.');
        }

        return view('pages.checkout.success', compact('order'));
    }

    public function razorpayWebhook(Request $request)
    {
        $webhookSecret = StoreSetting::get('razorpay_webhook_secret', env('RAZORPAY_WEBHOOK_SECRET'));
        $signature = $request->header('X-Razorpay-Signature');
        $payload = $request->getContent();

        if ($webhookSecret && $signature) {
            $expectedSignature = hash_hmac('sha256', $payload, $webhookSecret);
            if (!hash_equals($expectedSignature, $signature)) {
                return response()->json(['error' => 'Invalid signature'], 400);
            }
        }

        $event = $request->input('event');
        $paymentData = $request->input('payload.payment.entity');

        if ($event === 'payment.captured' && $paymentData) {
            $notes = $paymentData['notes'] ?? [];
            $orderNumber = $notes['order_number'] ?? null;
            if ($orderNumber) {
                $order = Order::where('order_number', $orderNumber)->first();
                if ($order && $order->payment_status !== 'paid') {
                    $order->payment_status = 'paid';
                    $order->payment_transaction_id = $paymentData['id'] ?? null;
                    $order->payment_payload = $paymentData;
                    $order->save();
                    $order->statusHistories()->create([
                        'status' => $order->order_status,
                        'comment' => 'Payment verified & captured via Razorpay webhook. Txn: ' . ($paymentData['id'] ?? ''),
                    ]);
                }
            }
        }

        return response()->json(['status' => 'handled']);
    }
}
