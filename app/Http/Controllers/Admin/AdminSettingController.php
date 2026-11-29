<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StoreSetting;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class AdminSettingController extends Controller
{
    public function index()
    {
        $settings = StoreSetting::all()->pluck('value', 'key');
        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $keys = [
            // General & Identity
            'store_name' => 'general',
            'store_tagline' => 'general',
            'store_phone' => 'general',
            'store_whatsapp' => 'general',
            'store_email' => 'general',
            'store_address' => 'general',
            'currency_symbol' => 'general',
            'currency_code' => 'general',
            // Social Media
            'social_facebook' => 'social',
            'social_instagram' => 'social',
            'social_youtube' => 'social',
            'social_twitter' => 'social',
            // Delivery & Order
            'min_order_amount' => 'delivery',
            'free_delivery_threshold' => 'delivery',
            'default_delivery_fee' => 'delivery',
            // GST & Tax
            'tax_percentage' => 'tax',
            'gst_number' => 'tax',
            // Payment
            'enable_cod' => 'payment',
            'enable_online_payment' => 'payment',
            'razorpay_key_id' => 'payment',
            'razorpay_key_secret' => 'payment',
            'razorpay_webhook_secret' => 'payment',
            // SEO
            'meta_title' => 'seo',
            'meta_description' => 'seo',
            'meta_keywords' => 'seo',
        ];

        foreach ($keys as $key => $group) {
            if ($request->has($key)) {
                $val = $request->input($key);
                StoreSetting::set($key, $val, $group);
            }
        }

        // Handle Logo Upload
        if ($request->hasFile('store_logo')) {
            $logoPath = $request->file('store_logo')->store('branding', 'public');
            StoreSetting::set('store_logo', '/storage/' . $logoPath, 'branding');
        }

        // Handle Favicon Upload
        if ($request->hasFile('store_favicon')) {
            $faviconPath = $request->file('store_favicon')->store('branding', 'public');
            StoreSetting::set('store_favicon', '/storage/' . $faviconPath, 'branding');
        }

        // Handle booleans that might not be sent when unchecked
        StoreSetting::set('enable_cod', $request->boolean('enable_cod') ? '1' : '0', 'payment');
        StoreSetting::set('enable_online_payment', $request->boolean('enable_online_payment') ? '1' : '0', 'payment');

        ActivityLog::record('settings_updated', null, 'Website settings and store configurations updated by admin');

        return back()->with('success', 'Website settings updated successfully.');
    }
}
