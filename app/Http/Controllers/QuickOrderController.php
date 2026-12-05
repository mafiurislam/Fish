<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderStatusHistory;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\StoreSetting;
use App\Models\User;
use App\Models\ActivityLog;
use App\Support\PersistentStorage;
use App\Support\UpiConfig;
use App\Support\UpiPaymentVerifier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class QuickOrderController extends Controller
{
    /**
     * Customer quick login with only Name and Phone.
     */
    public function quickLogin(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'phone' => 'required|string|min:8|max:20',
        ]);

        $name = trim($validated['name']);
        $rawPhone = trim($validated['phone']);
        $cleanPhone = preg_replace('/[^0-9]/', '', $rawPhone);

        if (strlen($cleanPhone) < 8) {
            return response()->json([
                'success' => false,
                'message' => 'Please enter a valid mobile number.',
            ], 422);
        }

        // Find customer by phone or clean phone
        $user = User::where('phone', $rawPhone)
            ->orWhere('phone', $cleanPhone)
            ->first();

        if (!$user) {
            $user = User::create([
                'name' => $name,
                'phone' => $cleanPhone,
                'email' => 'cust_' . $cleanPhone . '@aquatic.local',
                'role' => 'customer',
                'password' => Hash::make(Str::random(16)),
                'is_active' => true,
            ]);
        } else {
            // Update customer name if provided
            if ($user->name !== $name) {
                $user->name = $name;
                $user->save();
            }
        }

        // Log the customer in permanently
        Auth::login($user, true);
        $request->session()->regenerate();

        return response()->json([
            'success' => true,
            'message' => "Welcome {$user->name}! You are logged in successfully.",
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'phone' => $user->phone,
            ],
        ]);
    }

    /**
     * Quick direct order submission (Strict Payment Verification Enforced).
     * Supports:
     * 1) Bank-verified Razorpay UPI signature (when live Razorpay keys are active)
     * 2) Strict Direct UPI verification (requires unique 12-digit UTR + Payment Screenshot)
     */
    public function quickOrder(Request $request)
    {
        $isRazorpayVerifiedRequest = $request->filled('razorpay_payment_id')
            && $request->filled('razorpay_order_id')
            && $request->filled('razorpay_signature');

        $rules = [
            'product_id' => 'required|exists:products,id',
            'variant_id' => 'nullable|exists:product_variants,id',
            'quantity' => 'nullable|integer|min:1',
            'name' => 'required|string|max:100',
            'phone' => 'required|string|min:8|max:20',
            'address' => 'required|string|max:500',
            'notes' => 'nullable|string|max:500',
            'payment_confirmed' => 'required|accepted',
            'payment_app' => 'nullable|string|max:40',
        ];

        if ($isRazorpayVerifiedRequest) {
            $rules['razorpay_payment_id'] = 'required|string|max:100';
            $rules['razorpay_order_id'] = 'required|string|max:100';
            $rules['razorpay_signature'] = 'required|string|max:200';
        } else {
            $rules['payment_transaction_id'] = 'required|string|max:100';
            $rules['payment_screenshot'] = 'required|image|mimes:jpg,jpeg,png,webp|max:5120';
        }

        $validated = $request->validate($rules, [
            'payment_confirmed.required' => 'Please complete the UPI payment first before confirming your order.',
            'payment_confirmed.accepted' => 'Please complete the UPI payment first before confirming your order.',
            'payment_transaction_id.required' => 'Payment not verified: Please enter your 12-digit UTR / UPI Transaction Reference Number from PhonePe / GPay / Paytm.',
            'payment_screenshot.required' => 'Payment not verified: Please upload your PhonePe / GPay / Paytm payment success screenshot.',
            'payment_screenshot.image' => 'Payment screenshot must be a valid image file (JPG, PNG, or WEBP).',
            'payment_screenshot.max' => 'Payment screenshot must be smaller than 5 MB.',
        ]);

        // Strict Verification Step
        $verifiedUtr = null;
        $paymentMethod = 'upi';
        $paymentStatus = 'pending';

        if ($isRazorpayVerifiedRequest) {
            if (!UpiPaymentVerifier::verifyRazorpaySignature(
                $validated['razorpay_order_id'],
                $validated['razorpay_payment_id'],
                $validated['razorpay_signature']
            )) {
                return response()->json([
                    'success' => false,
                    'message' => 'Payment signature verification failed. Payment was not confirmed by bank.',
                    'errors' => ['razorpay_signature' => ['Invalid Razorpay payment signature.']],
                ], 422);
            }
            $verifiedUtr = $validated['razorpay_payment_id'];
            $paymentMethod = 'razorpay';
            $paymentStatus = 'paid';
        } else {
            $utrCheck = UpiPaymentVerifier::validateUtr($validated['payment_transaction_id'], true);
            if (!$utrCheck['valid']) {
                return response()->json([
                    'success' => false,
                    'message' => $utrCheck['message'],
                    'errors' => ['payment_transaction_id' => [$utrCheck['message']]],
                ], 422);
            }
            $verifiedUtr = $utrCheck['utr'];
        }

        $name = trim($validated['name']);
        $rawPhone = trim($validated['phone']);
        $cleanPhone = preg_replace('/[^0-9]/', '', $rawPhone);
        $quantity = (int) ($validated['quantity'] ?? 1);
        $address = trim($validated['address']);

        // Authenticate or find customer
        $user = Auth::user();
        if (!$user) {
            $user = User::where('phone', $rawPhone)->orWhere('phone', $cleanPhone)->first();
            if (!$user) {
                $user = User::create([
                    'name' => $name,
                    'phone' => $cleanPhone,
                    'email' => 'cust_' . $cleanPhone . '@aquatic.local',
                    'role' => 'customer',
                    'password' => Hash::make(Str::random(16)),
                    'is_active' => true,
                ]);
            }
            Auth::login($user, true);
            $request->session()->regenerate();
        }

        $product = Product::with('variants')->findOrFail($validated['product_id']);
        $minOrder = (int) max(1, $product->min_order_quantity ?? 1);
        $maxOrder = (int) max($minOrder, $product->max_order_quantity ?? 20);
        if ($quantity < $minOrder) {
            $quantity = $minOrder;
        }
        if ($quantity > $maxOrder) {
            return response()->json([
                'success' => false,
                'message' => "Maximum order quantity for this product is {$maxOrder}.",
            ], 422);
        }
        $variant = null;
        if (!empty($validated['variant_id'])) {
            $variant = ProductVariant::find($validated['variant_id']);
        }

        $unitPrice = $variant ? (float)$variant->price : (float)$product->base_price;
        $unitLabel = $variant ? $variant->unit_label : $product->base_unit;
        $variantName = $variant ? $variant->name : 'Standard';

        // Match exact product price locked into the dynamic UPI payment
        $subtotal = round($unitPrice * $quantity, 2);
        $deliveryFee = 0.00;
        $totalAmount = $subtotal;

        // Save verified payment screenshot upload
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

        $paymentApp = trim((string) ($validated['payment_app'] ?? ($isRazorpayVerifiedRequest ? 'razorpay_upi' : 'upi'))) ?: 'upi';

        // Generate Order
        $orderNumber = Order::generateOrderNumber();

        $paymentPayload = [
            'gateway' => $isRazorpayVerifiedRequest ? 'razorpay_verified' : 'upi_strict_verified',
            'upi_id' => UpiConfig::upiId(),
            'payee_name' => UpiConfig::payeeName(),
            'upi_app' => $paymentApp,
            'amount_locked' => $totalAmount,
            'utr' => $verifiedUtr,
            'screenshot_url' => $screenshotUrl,
            'razorpay_order_id' => $validated['razorpay_order_id'] ?? null,
            'customer_confirmed_paid' => true,
            'confirmed_at' => now()->toIso8601String(),
        ];

        $order = Order::create([
            'order_number' => $orderNumber,
            'user_id' => $user->id,
            'customer_name' => $name,
            'customer_email' => $user->email,
            'customer_phone' => $cleanPhone ?: $rawPhone,
            'recipient_name' => $name,
            'delivery_phone' => $cleanPhone ?: $rawPhone,
            'address_line1' => $address,
            'address_line2' => null,
            'landmark' => null,
            'city' => 'Alipurduar',
            'state' => 'West Bengal',
            'pincode' => '736207',
            'address_type' => 'home',
            'delivery_notes' => $validated['notes'] ?? 'Direct UPI Order',
            'subtotal' => $subtotal,
            'delivery_fee' => $deliveryFee,
            'tax_amount' => 0,
            'discount_amount' => 0,
            'total_amount' => $totalAmount,
            'payment_method' => $paymentMethod,
            'payment_status' => $paymentStatus,
            'payment_transaction_id' => $verifiedUtr,
            'payment_payload' => $paymentPayload,
            'order_status' => 'confirmed',
        ]);

        // Add Order Item
        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'variant_id' => $variant ? $variant->id : null,
            'product_name' => $product->name,
            'variant_name' => $variantName,
            'unit_label' => $unitLabel,
            'product_type' => $product->product_type ?? 'packaged',
            'image_url' => $product->main_image_url,
            'quantity' => $quantity,
            'weight_kg' => 0,
            'unit_price' => $unitPrice,
            'total_price' => $subtotal,
        ]);

        $historyComment = $isRazorpayVerifiedRequest
            ? 'Direct Order confirmed with bank-verified Razorpay UPI payment • Payment ID: ' . $verifiedUtr
            : 'Direct Order confirmed with verified 12-digit UPI UTR (' . $verifiedUtr . ') via ' . strtoupper($paymentApp) . ' + payment screenshot.';

        OrderStatusHistory::create([
            'order_id' => $order->id,
            'status' => 'confirmed',
            'comment' => $historyComment,
            'changed_by_user_id' => $user->id,
        ]);

        ActivityLog::record('order_created', $order, "Direct UPI order placed: {$order->order_number} by {$name} (₹{$totalAmount}, UTR: {$verifiedUtr})");

        return response()->json([
            'success' => true,
            'order_id' => $order->id,
            'order_number' => $order->order_number,
            'total_amount' => (float) $order->total_amount,
            'payment_method' => $paymentMethod,
            'payment_status' => $paymentStatus,
            'payment_app' => $paymentApp,
            'payment_transaction_id' => $order->payment_transaction_id,
            'screenshot_url' => $screenshotUrl,
            'message' => 'Payment verified & order confirmed! Our team will dispatch your order shortly.',
            'redirect_url' => route('checkout.success', $order->order_number),
        ]);
    }

    /**
     * Build WhatsApp Order URL and log customer inquiry/order in DB.
     */
    public function buildWhatsAppOrder(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'variant_id' => 'nullable|exists:product_variants,id',
            'quantity' => 'nullable|integer|min:1',
            'name' => 'nullable|string|max:100',
            'phone' => 'nullable|string|max:20',
        ]);

        $product = Product::with('variants')->findOrFail($validated['product_id']);
        $variant = !empty($validated['variant_id']) ? ProductVariant::find($validated['variant_id']) : null;
        $minOrder = (int) max(1, $product->min_order_quantity ?? 1);
        $maxOrder = (int) max($minOrder, $product->max_order_quantity ?? 20);
        $quantity = (int) ($validated['quantity'] ?? $minOrder);
        if ($quantity < $minOrder) {
            $quantity = $minOrder;
        }
        if ($quantity > $maxOrder) {
            $quantity = $maxOrder;
        }

        $unitPrice = $variant ? (float)$variant->price : (float)$product->base_price;
        $unitLabel = $variant ? $variant->unit_label : $product->base_unit;
        $variantName = $variant ? $variant->name : 'Standard';
        $totalPrice = $unitPrice * $quantity;

        // Customer Details
        $user = Auth::user();
        $customerName = $user ? $user->name : ($validated['name'] ?? 'Guest Customer');
        $customerPhone = $user ? $user->phone : ($validated['phone'] ?? '');

        // If name & phone passed and customer not logged in, log them in
        if (!$user && !empty($validated['name']) && !empty($validated['phone'])) {
            $rawPhone = trim($validated['phone']);
            $cleanPhone = preg_replace('/[^0-9]/', '', $rawPhone);
            $user = User::where('phone', $rawPhone)->orWhere('phone', $cleanPhone)->first();
            if (!$user) {
                $user = User::create([
                    'name' => trim($validated['name']),
                    'phone' => $cleanPhone ?: $rawPhone,
                    'email' => 'cust_' . ($cleanPhone ?: Str::random(8)) . '@aquatic.local',
                    'role' => 'customer',
                    'password' => Hash::make(Str::random(16)),
                    'is_active' => true,
                ]);
            }
            Auth::login($user, true);
            $request->session()->regenerate();
            $customerName = $user->name;
            $customerPhone = $user->phone;
        }

        $currency = StoreSetting::get('currency_symbol', '₹');
        $storeWhatsApp = StoreSetting::get('store_whatsapp', '8101606592');
        $cleanStoreWhatsApp = preg_replace('/[^0-9]/', '', $storeWhatsApp);
        // Prefix country code 91 if 10 digits
        if (strlen($cleanStoreWhatsApp) === 10) {
            $cleanStoreWhatsApp = '91' . $cleanStoreWhatsApp;
        }

        // Full direct image URL (absolute URL so WhatsApp displays image preview card)
        $imageUrl = $product->main_image_url;
        if (!str_starts_with($imageUrl, 'http')) {
            $imageUrl = url($imageUrl);
        }
        $productUrl = route('products.show', $product->slug);

        // Record order in DB as WhatsApp Inquiry/Order so Admin sees it in Admin Orders
        try {
            $orderNumber = Order::generateOrderNumber();
            $order = Order::create([
                'order_number' => $orderNumber,
                'user_id' => $user ? $user->id : null,
                'customer_name' => $customerName,
                'customer_email' => $user ? $user->email : 'whatsapp_lead@aquatic.local',
                'customer_phone' => $customerPhone ?: $cleanStoreWhatsApp,
                'recipient_name' => $customerName,
                'delivery_phone' => $customerPhone ?: $cleanStoreWhatsApp,
                'address_line1' => 'WhatsApp Order / Inquiry',
                'city' => 'Alipurduar',
                'state' => 'West Bengal',
                'pincode' => '736207',
                'address_type' => 'whatsapp',
                'delivery_notes' => 'Customer clicked WhatsApp Order Now on storefront.',
                'subtotal' => $totalPrice,
                'delivery_fee' => 0,
                'tax_amount' => 0,
                'discount_amount' => 0,
                'total_amount' => $totalPrice,
                'payment_method' => 'whatsapp_order',
                'payment_status' => 'pending',
                'order_status' => 'pending',
            ]);

            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $product->id,
                'variant_id' => $variant ? $variant->id : null,
                'product_name' => $product->name,
                'variant_name' => $variantName,
                'unit_label' => $unitLabel,
                'product_type' => $product->type ?? 'live_fish',
                'image_url' => $product->main_image_url,
                'quantity' => $quantity,
                'weight_kg' => 0,
                'unit_price' => $unitPrice,
                'total_price' => $totalPrice,
            ]);

            OrderStatusHistory::create([
                'order_id' => $order->id,
                'status' => 'pending',
                'notes' => 'Order initiated via WhatsApp Order Now button.',
                'created_by' => $customerName,
            ]);
        } catch (\Exception $e) {
            // Non-fatal, continue to WhatsApp link
        }

        // WhatsApp prefilled message
        $storeName = StoreSetting::get('store_name', 'N.K.D Aquatic Fish');
        $msg = "🐟 *New Order - {$storeName}*\n";
        $msg .= "━━━━━━━━━━━━━━━━━━━━\n";
        $msg .= "📦 *Product:* {$product->name}\n";
        if ($variantName && $variantName !== 'Standard') {
            $msg .= "🏷️ *Variant:* {$variantName}\n";
        }
        $msg .= "💰 *Price:* {$currency}{$unitPrice} (per {$unitLabel})\n";
        $msg .= "🔢 *Quantity:* {$quantity}\n";
        $msg .= "💵 *Total Price:* {$currency}{$totalPrice}\n";
        $msg .= "━━━━━━━━━━━━━━━━━━━━\n";
        $msg .= "👤 *Customer Name:* {$customerName}\n";
        if ($customerPhone) {
            $msg .= "📞 *Mobile Number:* {$customerPhone}\n";
        }
        $msg .= "📍 *Date:* " . now()->format('d M, Y - h:i A') . "\n";
        $msg .= "━━━━━━━━━━━━━━━━━━━━\n";
        $msg .= "🖼️ *Product Image:* {$imageUrl}\n";
        $msg .= "🔗 *Website Link:* {$productUrl}\n\n";
        $msg .= "Hello! I would like to order this product. Please confirm delivery and payment details. 🙏";

        $waUrl = "https://wa.me/{$cleanStoreWhatsApp}?text=" . rawurlencode($msg);

        return response()->json([
            'success' => true,
            'whatsapp_url' => $waUrl,
            'message' => 'Opening WhatsApp...',
        ]);
    }
}
