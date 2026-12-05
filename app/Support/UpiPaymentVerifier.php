<?php

namespace App\Support;

use App\Models\Order;

class UpiPaymentVerifier
{
    /**
     * Validate a 12-digit Indian UPI UTR / Transaction Reference Number.
     * Returns ['valid' => bool, 'utr' => string, 'message' => string].
     */
    public static function validateUtr(?string $rawUtr, bool $checkDuplicate = true): array
    {
        $utr = preg_replace('/\s+/', '', trim((string) $rawUtr));

        if ($utr === '') {
            return [
                'valid' => false,
                'utr' => '',
                'message' => 'Please enter your 12-digit UPI UTR / Transaction Reference Number after completing payment.',
            ];
        }

        if (!preg_match('/^\d{12}$/', $utr)) {
            return [
                'valid' => false,
                'utr' => $utr,
                'message' => 'Invalid UTR number. Every real PhonePe / Google Pay / Paytm UPI payment has an exact 12-digit numeric UTR / UPI Ref ID.',
            ];
        }

        // Reject all-same-digit or trivial fake patterns (e.g., 000000000000, 111111111111)
        if (preg_match('/^(\d)\1{11}$/', $utr)) {
            return [
                'valid' => false,
                'utr' => $utr,
                'message' => 'Please enter a genuine 12-digit UTR number from your PhonePe / GPay / Paytm payment receipt.',
            ];
        }

        // Reject trivial ascending/descending/repeating fake sequences
        $blockedSequences = [
            '123456789012',
            '012345678901',
            '987654321098',
            '123456123456',
            '123412341234',
            '000000000001',
            '111111111112',
        ];
        if (in_array($utr, $blockedSequences, true)) {
            return [
                'valid' => false,
                'utr' => $utr,
                'message' => 'This looks like a test/dummy number. Please complete the real UPI payment and enter the genuine 12-digit UTR.',
            ];
        }

        // Real bank UTRs have at least 4 distinct digits
        $uniqueDigits = count(array_unique(str_split($utr)));
        if ($uniqueDigits < 4) {
            return [
                'valid' => false,
                'utr' => $utr,
                'message' => 'Invalid UTR format. Please enter the exact 12-digit UTR shown on your PhonePe / Google Pay / Paytm success screen.',
            ];
        }

        // Server-side anti-reuse check: same UTR can NEVER be used for two orders
        if ($checkDuplicate && Order::where('payment_transaction_id', $utr)->exists()) {
            return [
                'valid' => false,
                'utr' => $utr,
                'message' => 'This 12-digit UTR has already been used for an earlier order. Please complete a fresh UPI payment.',
            ];
        }

        return [
            'valid' => true,
            'utr' => $utr,
            'message' => 'Valid unique 12-digit UTR verified.',
        ];
    }

    /**
     * Check whether live (non-mock) Razorpay credentials are configured in Store Settings.
     */
    public static function isRazorpayLiveEnabled(): bool
    {
        try {
            $enabled = (string) \App\Models\StoreSetting::get('enable_online_payment', '0') === '1';
            $keyId = trim((string) \App\Models\StoreSetting::get('razorpay_key_id', ''));
            $keySecret = trim((string) \App\Models\StoreSetting::get('razorpay_key_secret', ''));
        } catch (\Throwable $e) {
            return false;
        }

        if (!$enabled || $keyId === '' || $keySecret === '') {
            return false;
        }

        // Ignore seeded mock placeholder keys
        if (stripos($keyId, 'mock') !== false || stripos($keySecret, 'mock') !== false) {
            return false;
        }

        return str_starts_with($keyId, 'rzp_live_') || str_starts_with($keyId, 'rzp_test_');
    }

    /**
     * Verify Razorpay HMAC-SHA256 payment signature.
     */
    public static function verifyRazorpaySignature(string $razorpayOrderId, string $razorpayPaymentId, string $signature): bool
    {
        $keySecret = trim((string) \App\Models\StoreSetting::get('razorpay_key_secret', ''));
        if ($keySecret === '' || $razorpayOrderId === '' || $razorpayPaymentId === '' || $signature === '') {
            return false;
        }

        $expected = hash_hmac('sha256', $razorpayOrderId . '|' . $razorpayPaymentId, $keySecret);
        return hash_equals($expected, $signature);
    }
}
