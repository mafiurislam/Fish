@extends('layouts.admin')

@section('title', 'Website & Store Settings')
@section('admin_title', 'Website Settings')

@section('content')
<div class="max-w-4xl space-y-6">

    <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h3 class="font-extrabold text-base text-slate-900 font-heading">Store Configuration & Website Settings</h3>
            <p class="text-xs text-slate-500 mt-0.5">Manage identity, logos, contacts, social media channels, delivery charges, tax, and currency settings.</p>
        </div>
        <a href="{{ route('admin.credentials.index') }}" class="inline-flex items-center gap-1.5 self-start sm:self-center px-3.5 py-2 rounded-xl bg-amber-50 hover:bg-amber-100 border border-amber-200 text-amber-900 text-xs font-extrabold transition whitespace-nowrap">
            <span>🔐</span>
            <span>Change Admin Login ID &amp; Password</span>
        </a>
    </div>

    <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf

        <!-- 1. General Store Identity & Branding -->
        <div class="bg-white border border-slate-200/80 rounded-2xl p-6 shadow-xs space-y-4">
            <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wider flex items-center gap-2 border-b border-slate-100 pb-3">
                <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                <span>Store Identity & Branding</span>
            </h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs">
                <div>
                    <label class="block font-bold text-slate-700 mb-1.5">Website Name *</label>
                    <input type="text" name="store_name" value="{{ $settings['store_name'] ?? 'N.K.D Aquatic Fish' }}" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs text-slate-900 focus:outline-hidden focus:ring-2 focus:ring-emerald-500/20">
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1.5">Tagline / Slogan</label>
                    <input type="text" name="store_tagline" value="{{ $settings['store_tagline'] ?? 'Live Ornamental Fish & Aquarium Store' }}" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs text-slate-800 focus:outline-hidden">
                </div>

                <!-- Logo Upload & Live Preview -->
                <div x-data="{ logoPreview: '{{ $settings['store_logo'] ?? '/images/nkd-logo.jpg' }}' }">
                    <label class="block font-bold text-slate-800 mb-1.5">Website Logo (Direct Image Upload)</label>
                    <div class="flex items-center gap-3">
                        <img :src="logoPreview" alt="Logo" class="w-12 h-12 rounded-xl object-cover border border-emerald-500 shadow-2xs flex-shrink-0 bg-white p-0.5">
                        <input type="file" 
                               name="store_logo" 
                               accept="image/*" 
                               @change="const f = $event.target.files[0]; if (f) logoPreview = URL.createObjectURL(f)"
                               class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-1.5 text-xs text-slate-600 file:mr-2 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:text-[11px] file:font-semibold file:bg-emerald-600 file:text-white cursor-pointer">
                    </div>
                    <p class="text-[10px] text-slate-500 mt-1">Select a logo image file directly from your device.</p>
                </div>

                <!-- Favicon Upload & Live Preview -->
                <div x-data="{ favPreview: '{{ $settings['store_favicon'] ?? '/images/nkd-logo.jpg' }}' }">
                    <label class="block font-bold text-slate-800 mb-1.5">Website Favicon (Direct Upload)</label>
                    <div class="flex items-center gap-3">
                        <img :src="favPreview" alt="Favicon" class="w-8 h-8 rounded-lg object-cover border border-slate-300 shadow-2xs flex-shrink-0 bg-white p-0.5">
                        <input type="file" 
                               name="store_favicon" 
                               accept="image/*" 
                               @change="const f = $event.target.files[0]; if (f) favPreview = URL.createObjectURL(f)"
                               class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-1.5 text-xs text-slate-600 file:mr-2 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:text-[11px] file:font-semibold file:bg-slate-700 file:text-white cursor-pointer">
                    </div>
                    <p class="text-[10px] text-slate-500 mt-1">Select a favicon image file to display in the browser tab.</p>
                </div>
            </div>
        </div>

        <!-- 2. Contact Details & Business Address -->
        <div class="bg-white border border-slate-200/80 rounded-2xl p-6 shadow-xs space-y-4">
            <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wider flex items-center gap-2 border-b border-slate-100 pb-3">
                <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                <span>Contact Details & Address</span>
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-xs">
                <div>
                    <label class="block font-bold text-slate-700 mb-1.5">Contact Number *</label>
                    <input type="text" name="store_phone" value="{{ $settings['store_phone'] ?? '8101606592' }}" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs text-slate-900 font-mono focus:outline-hidden">
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1.5">WhatsApp Number *</label>
                    <input type="text" name="store_whatsapp" value="{{ $settings['store_whatsapp'] ?? '8101606592' }}" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs text-slate-900 font-mono focus:outline-hidden">
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1.5">Email Address *</label>
                    <input type="email" name="store_email" value="{{ $settings['store_email'] ?? 'nilkumardas90@gmail.com' }}" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs text-slate-900 focus:outline-hidden">
                </div>

                <div class="md:col-span-3">
                    <label class="block font-bold text-slate-700 mb-1.5">Business Address *</label>
                    <input type="text" name="store_address" value="{{ $settings['store_address'] ?? 'Alipurduar, West Bengal - Pin 736207' }}" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs text-slate-900 focus:outline-hidden">
                </div>
            </div>
        </div>

        <!-- 3. Social Media Links -->
        <div class="bg-white border border-slate-200/80 rounded-2xl p-6 shadow-xs space-y-4">
            <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wider flex items-center gap-2 border-b border-slate-100 pb-3">
                <svg class="w-4 h-4 text-pink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/></svg>
                <span>Social Media Links</span>
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs">
                <div>
                    <label class="block font-bold text-slate-700 mb-1.5">Facebook Page URL</label>
                    <input type="url" name="social_facebook" value="{{ $settings['social_facebook'] ?? 'https://facebook.com/nkdaquaticfish' }}" placeholder="https://facebook.com/yourpage" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs text-slate-800 focus:outline-hidden">
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1.5">Instagram Profile URL</label>
                    <input type="url" name="social_instagram" value="{{ $settings['social_instagram'] ?? 'https://instagram.com/nkdaquaticfish' }}" placeholder="https://instagram.com/yourprofile" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs text-slate-800 focus:outline-hidden">
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1.5">YouTube Channel URL</label>
                    <input type="url" name="social_youtube" value="{{ $settings['social_youtube'] ?? 'https://youtube.com/@nkdaquaticfish' }}" placeholder="https://youtube.com/@channel" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs text-slate-800 focus:outline-hidden">
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1.5">Twitter / X Profile URL</label>
                    <input type="url" name="social_twitter" value="{{ $settings['social_twitter'] ?? 'https://x.com/nkdaquaticfish' }}" placeholder="https://x.com/yourhandle" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs text-slate-800 focus:outline-hidden">
                </div>
            </div>
        </div>

        <!-- 4. Shipping Charges & Delivery Rules -->
        <div class="bg-white border border-slate-200/80 rounded-2xl p-6 shadow-xs space-y-4">
            <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wider flex items-center gap-2 border-b border-slate-100 pb-3">
                <svg class="w-4 h-4 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span>Shipping Charges & Rules</span>
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-xs">
                <div>
                    <label class="block font-bold text-slate-700 mb-1.5">Standard Shipping Charge (₹)</label>
                    <input type="number" step="0.01" min="0" name="default_delivery_fee" value="{{ $settings['default_delivery_fee'] ?? '40' }}" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs text-slate-900 font-mono font-bold focus:outline-hidden">
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1.5">Free Shipping Above (₹)</label>
                    <input type="number" step="0.01" min="0" name="free_delivery_threshold" value="{{ $settings['free_delivery_threshold'] ?? '499' }}" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs text-slate-900 font-mono font-bold focus:outline-hidden">
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1.5">Minimum Order Amount (₹)</label>
                    <input type="number" step="0.01" min="0" name="min_order_amount" value="{{ $settings['min_order_amount'] ?? '199' }}" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs text-slate-900 font-mono font-bold focus:outline-hidden">
                </div>
            </div>
        </div>

        <!-- 5. GST / Tax & Currency Settings (INR) -->
        <div class="bg-white border border-slate-200/80 rounded-2xl p-6 shadow-xs space-y-4">
            <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wider flex items-center gap-2 border-b border-slate-100 pb-3">
                <svg class="w-4 h-4 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                <span>GST, Tax & Currency Settings</span>
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 text-xs">
                <div>
                    <label class="block font-bold text-slate-700 mb-1.5">Tax / GST Percentage (%)</label>
                    <input type="number" step="0.01" min="0" name="tax_percentage" value="{{ $settings['tax_percentage'] ?? '0' }}" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs text-slate-900 font-mono focus:outline-hidden">
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1.5">GSTIN / Tax ID (Optional)</label>
                    <input type="text" name="gst_number" value="{{ $settings['gst_number'] ?? '19ABCDE1234F1Z5' }}" placeholder="19ABCDE1234F1Z5" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs text-slate-900 font-mono focus:outline-hidden">
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1.5">Currency Code</label>
                    <input type="text" name="currency_code" value="{{ $settings['currency_code'] ?? 'INR' }}" readonly class="w-full bg-slate-100 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs text-slate-600 font-mono font-bold cursor-not-allowed">
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1.5">Currency Symbol</label>
                    <input type="text" name="currency_symbol" value="{{ $settings['currency_symbol'] ?? '₹' }}" readonly class="w-full bg-slate-100 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs text-slate-600 font-mono font-bold cursor-not-allowed">
                </div>
            </div>
        </div>

        <!-- 6. SEO, Google Search Console & Google Business Profile -->
        <div class="bg-white border border-slate-200/80 rounded-2xl p-6 shadow-xs space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 pb-3">
                <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wider flex items-center gap-2">
                    <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <span>SEO, Google Search Console &amp; Google Business Profile</span>
                </h3>
                <div class="flex items-center gap-2 text-[11px] font-bold">
                    <a href="{{ route('page.sitemap') }}" target="_blank" class="px-2.5 py-1 rounded-lg bg-emerald-50 text-emerald-700 border border-emerald-200 hover:bg-emerald-100 transition">XML Sitemap &rarr;</a>
                    <a href="{{ route('page.robots') }}" target="_blank" class="px-2.5 py-1 rounded-lg bg-slate-100 text-slate-700 border border-slate-200 hover:bg-slate-200 transition">robots.txt &rarr;</a>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs">
                <div class="md:col-span-2">
                    <label class="block font-bold text-slate-700 mb-1.5">Homepage SEO Meta Title</label>
                    <input type="text" name="meta_title" value="{{ $settings['meta_title'] ?? \App\Support\SeoHelper::DEFAULT_TITLE }}" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs text-slate-900 focus:outline-hidden">
                </div>

                <div class="md:col-span-2">
                    <label class="block font-bold text-slate-700 mb-1.5">Homepage Meta Description</label>
                    <textarea name="meta_description" rows="2" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs text-slate-900 focus:outline-hidden">{{ $settings['meta_description'] ?? \App\Support\SeoHelper::DEFAULT_DESCRIPTION }}</textarea>
                </div>

                <div class="md:col-span-2">
                    <label class="block font-bold text-slate-700 mb-1.5">Target SEO Keywords (Comma Separated)</label>
                    <textarea name="meta_keywords" rows="2" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs text-slate-900 focus:outline-hidden">{{ $settings['meta_keywords'] ?? \App\Support\SeoHelper::DEFAULT_KEYWORDS }}</textarea>
                </div>

                <div class="md:col-span-2">
                    <label class="block font-bold text-slate-700 mb-1.5">Google Business Profile / Google Maps URL</label>
                    <input type="url" name="google_business_profile_url" value="{{ $settings['google_business_profile_url'] ?? '' }}" placeholder="https://maps.app.goo.gl/... or https://g.page/..." class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs text-slate-900 focus:outline-hidden">
                    <p class="text-[10px] text-slate-500 mt-1">Paste your Google Business Profile share link to connect it directly to LocalBusiness Schema &amp; Footer.</p>
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1.5">Google Search Console Verification Code</label>
                    <input type="text" name="google_site_verification" value="{{ $settings['google_site_verification'] ?? '' }}" placeholder="Paste content value from HTML meta tag" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs text-slate-900 font-mono focus:outline-hidden">
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1.5">Google Analytics 4 Measurement ID (Optional)</label>
                    <input type="text" name="google_analytics_id" value="{{ $settings['google_analytics_id'] ?? '' }}" placeholder="G-XXXXXXXXXX" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs text-slate-900 font-mono focus:outline-hidden">
                </div>

                <div class="md:col-span-2">
                    <label class="block font-bold text-slate-700 mb-1.5">Bing Webmaster Verification Code (Optional)</label>
                    <input type="text" name="bing_site_verification" value="{{ $settings['bing_site_verification'] ?? '' }}" placeholder="Paste msvalidate.01 content value" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs text-slate-900 font-mono focus:outline-hidden">
                </div>
            </div>
        </div>

        <div class="flex items-center justify-end gap-3 pt-2">
            <button type="submit" class="px-8 py-3 bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold rounded-xl shadow-xs transition text-xs">
                Save All Website Settings
            </button>
        </div>
    </form>

</div>
@endsection
