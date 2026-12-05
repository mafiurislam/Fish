<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\StoreSetting;
use App\Support\UpiPaymentVerifier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class PaymentVerificationController extends Controller
{
    /**
     * Live server-side UTR verification endpoint (checks format, rejects dummy patterns & duplicates).
     */
    public function verifyUtr(Request $request)
    {
        $result = UpiPaymentVerifier::validateUtr($request->input('utr'), true);

        return response()->json([
            'valid' => $result['valid'],
            'utr' => $result['utr'],
            'message' => $result['message'],
        ], $result['valid'] ? 200 : 422);
    }

    /**
     * Create a genuine bank-verified Razorpay order (auto-used when live Razorpay keys are configured in Admin).
     */
    public function createRazorpayOrder(Request $request)
    {
        if (!UpiPaymentVerifier::isRazorpayLiveEnabled()) {
            return response()->json([
                'success' => false,
                'message' => 'Live Razorpay gateway is not configured. Using Strict Direct UPI Verification.',
            ], 422);
        }

        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'variant_id' => 'nullable|exists:product_variants,id',
            'quantity' => 'nullable|integer|min:1',
        ]);

        $product = Product::findOrFail($validated['product_id']);
        $variant = !empty($validated['variant_id']) ? ProductVariant::find($validated['variant_id']) : null;
        $minOrder = (int) max(1, $product->min_order_quantity ?? 1);
        $maxOrder = (int) max($minOrder, $product->max_order_quantity ?? 20);
        $qty = max($minOrder, min($maxOrder, (int) ($validated['quantity'] ?? $minOrder)));

        $unitPrice = $variant ? (float) $variant->price : (float) $product->base_price;
        $amountInr = round($unitPrice * $qty, 2);
        $amountPaise = (int) round($amountInr * 100);

        $keyId = trim((string) StoreSetting::get('razorpay_key_id', ''));
        $keySecret = trim((string) StoreSetting::get('razorpay_key_secret', ''));

        try {
            $response = Http::withBasicAuth($keyId, $keySecret)
                ->timeout(15)
                ->post('https://api.razorpay.com/v1/orders', [
                    'amount' => $amountPaise,
                    'currency' => 'INR',
                    'receipt' => 'NKD-' . time() . '-' . $product->id,
                    'payment_capture' => 1,
                    'notes' => [
                        'product_id' => (string) $product->id,
                        'product_name' => $product->name,
                        'quantity' => (string) $qty,
                    ],
                ]);

            if (!$response->successful()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Could not initialize Razorpay payment order. Please try again.',
                ], 502);
            }

            $data = $response->json();

            return response()->json([
                'success' => true,
                'razorpay_order_id' => $data['id'] ?? null,
                'amount_paise' => $amountPaise,
                'amount_inr' => $amountInr,
                'key_id' => $keyId,
                'product_name' => $product->name,
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Payment gateway connection failed. Please try again.',
            ], 502);
        }
    }
}
