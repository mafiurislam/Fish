<?php

namespace App\Support;

use App\Models\StoreSetting;

class UpiConfig
{
    public const DEFAULT_UPI_ID = '8101606592@axl';
    public const DEFAULT_PAYEE_NAME = 'NILKUMAR DAS';
    public const DEFAULT_STATIC_QR = '/images/upi-scanner.png';

    public static function upiId(): string
    {
        try {
            $configured = trim((string) StoreSetting::get('upi_id', ''));
        } catch (\Throwable $e) {
            $configured = '';
        }

        return $configured !== '' ? $configured : self::DEFAULT_UPI_ID;
    }

    public static function payeeName(): string
    {
        try {
            $configured = trim((string) StoreSetting::get('upi_payee_name', ''));
        } catch (\Throwable $e) {
            $configured = '';
        }

        return $configured !== '' ? $configured : self::DEFAULT_PAYEE_NAME;
    }

    public static function staticQrUrl(): string
    {
        return self::DEFAULT_STATIC_QR;
    }

    public static function buildUri(float $amount, string $note = 'NKD Aquatic Fish Order', string $scheme = 'upi://pay'): string
    {
        $cleanAmount = number_format(max(0.01, $amount), 2, '.', '');
        $params = [
            'pa' => self::upiId(),
            'pn' => self::payeeName(),
            'am' => $cleanAmount,
            'cu' => 'INR',
            'tn' => mb_substr(trim($note) ?: 'NKD Aquatic Fish Order', 0, 80),
        ];

        return $scheme . '?' . str_replace('%40', '@', http_build_query($params, '', '&', PHP_QUERY_RFC3986));
    }

    public static function frontendConfig(): array
    {
        try {
            $storeName = StoreSetting::get('store_name', 'N.K.D Aquatic Fish');
            $whatsapp = StoreSetting::get('store_whatsapp', StoreSetting::get('store_phone', '8101606592'));
        } catch (\Throwable $e) {
            $storeName = 'N.K.D Aquatic Fish';
            $whatsapp = '8101606592';
        }

        $razorpayEnabled = UpiPaymentVerifier::isRazorpayLiveEnabled();
        $razorpayKeyId = $razorpayEnabled ? trim((string) StoreSetting::get('razorpay_key_id', '')) : null;

        return [
            'upi_id' => self::upiId(),
            'payee_name' => self::payeeName(),
            'static_qr_url' => self::staticQrUrl(),
            'store_name' => $storeName,
            'whatsapp' => preg_replace('/[^0-9]/', '', (string) $whatsapp) ?: '8101606592',
            'strict_verification' => true,
            'razorpay_enabled' => $razorpayEnabled,
            'razorpay_key_id' => $razorpayKeyId,
        ];
    }
}
