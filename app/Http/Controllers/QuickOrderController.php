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
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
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
                'message' => 'দয়া করে একটি সঠিক মোবাইল নম্বর লিখুন।',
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
            'message' => "স্বাগতম {$user->name}! আপনি সফলভাবে লগইন করেছেন।",
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'phone' => $user->phone,
            ],
        ]);
    }

    /**
     * Quick direct order submission.
     */
    public function quickOrder(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'variant_id' => 'nullable|exists:product_variants,id',
            'quantity' => 'nullable|integer|min:1',
            'name' => 'required|string|max:100',
            'phone' => 'required|string|min:8|max:20',
            'address' => 'required|string|max:500',
            'notes' => 'nullable|string|max:500',
        ]);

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
                'message' => "এই প্রোডাক্টটি সর্বোচ্চ {$maxOrder} টি পর্যন্ত অর্ডার করা যাবে।",
            ], 422);
        }
        $variant = null;
        if (!empty($validated['variant_id'])) {
            $variant = ProductVariant::find($validated['variant_id']);
        }

        $unitPrice = $variant ? (float)$variant->price : (float)$product->base_price;
        $unitLabel = $variant ? $variant->unit_label : $product->base_unit;
        $variantName = $variant ? $variant->name : 'Standard';

        $subtotal = $unitPrice * $quantity;
        $deliveryFee = (float) StoreSetting::get('default_delivery_fee', 0);
        $freeThreshold = (float) StoreSetting::get('free_delivery_threshold', 799);
        if ($freeThreshold > 0 && $subtotal >= $freeThreshold) {
            $deliveryFee = 0;
        }
        $totalAmount = $subtotal + $deliveryFee;

        // Generate Order
        $orderNumber = Order::generateOrderNumber();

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
            'delivery_notes' => $validated['notes'] ?? 'Direct Quick Order',
            'subtotal' => $subtotal,
            'delivery_fee' => $deliveryFee,
            'tax_amount' => 0,
            'discount_amount' => 0,
            'total_amount' => $totalAmount,
            'payment_method' => 'cod',
            'payment_status' => 'pending',
            'order_status' => 'pending',
        ]);

        // Add Order Item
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
            'total_price' => $subtotal,
        ]);

        OrderStatusHistory::create([
            'order_id' => $order->id,
            'status' => 'pending',
            'notes' => 'Direct Order received via storefront quick order form.',
            'created_by' => $user->name,
        ]);

        ActivityLog::record('order_created', $order->id, "Direct quick order placed: {$order->order_number} by {$name}");

        return response()->json([
            'success' => true,
            'order_id' => $order->id,
            'order_number' => $order->order_number,
            'total_amount' => $order->total_amount,
            'message' => 'আপনার অর্ডারটি সফলভাবে গ্রহণ করা হয়েছে! আমাদের টিম খুব শীঘ্রই আপনার সাথে যোগাযোগ করবে।',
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
        $msg = "🐟 *নতুন অর্ডার - {$storeName}*\n";
        $msg .= "━━━━━━━━━━━━━━━━━━━━\n";
        $msg .= "📦 *প্রোডাক্ট:* {$product->name}\n";
        if ($variantName && $variantName !== 'Standard') {
            $msg .= "🏷️ *ভ্যারিয়েন্ট:* {$variantName}\n";
        }
        $msg .= "💰 *মূল্য:* {$currency}{$unitPrice} (প্রতি {$unitLabel})\n";
        $msg .= "🔢 *পরিমাণ:* {$quantity}\n";
        $msg .= "💵 *মোট দাম:* {$currency}{$totalPrice}\n";
        $msg .= "━━━━━━━━━━━━━━━━━━━━\n";
        $msg .= "👤 *কাস্টমার নাম:* {$customerName}\n";
        if ($customerPhone) {
            $msg .= "📞 *মোবাইল নম্বর:* {$customerPhone}\n";
        }
        $msg .= "📍 *তারিখ:* " . now()->format('d M, Y - h:i A') . "\n";
        $msg .= "━━━━━━━━━━━━━━━━━━━━\n";
        $msg .= "🖼️ *প্রোডাক্ট ছবি:* {$imageUrl}\n";
        $msg .= "🔗 *ওয়েবসাইট লিংক:* {$productUrl}\n\n";
        $msg .= "হ্যালো! আমি এই প্রোডাক্টটি অর্ডার করতে চাই। দয়া করে ডেলিভারি ও পেমেন্ট কনফার্ম করুন। 🙏";

        $waUrl = "https://wa.me/{$cleanStoreWhatsApp}?text=" . rawurlencode($msg);

        return response()->json([
            'success' => true,
            'whatsapp_url' => $waUrl,
            'message' => 'হোয়াটসঅ্যাপ খোলা হচ্ছে...',
        ]);
    }
}
