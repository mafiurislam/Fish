<!-- Trust Badges Strip -->
<div class="bg-emerald-900 text-white border-t border-emerald-800/80 py-8 sm:py-10 mt-12 sm:mt-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
            <div class="flex items-center gap-3.5 bg-emerald-800/40 sm:bg-transparent p-3 sm:p-0 rounded-2xl border border-emerald-700/30 sm:border-0">
                <div class="w-11 h-11 sm:w-12 sm:h-12 rounded-2xl bg-emerald-800/60 border border-emerald-700/50 flex items-center justify-center text-xl sm:text-2xl flex-shrink-0">
                    📦
                </div>
                <div class="min-w-0">
                    <h4 class="font-bold text-sm text-white font-heading">Live Arrival Guarantee</h4>
                    <p class="text-xs text-emerald-200/80 mt-0.5">Pure oxygen packed & temperature regulated</p>
                </div>
            </div>

            <div class="flex items-center gap-3.5 bg-emerald-800/40 sm:bg-transparent p-3 sm:p-0 rounded-2xl border border-emerald-700/30 sm:border-0">
                <div class="w-11 h-11 sm:w-12 sm:h-12 rounded-2xl bg-emerald-800/60 border border-emerald-700/50 flex items-center justify-center text-xl sm:text-2xl flex-shrink-0">
                    🐠
                </div>
                <div class="min-w-0">
                    <h4 class="font-bold text-sm text-white font-heading">100% Farm Bred & Quarantined</h4>
                    <p class="text-xs text-emerald-200/80 mt-0.5">Acclimatized, healthy & disease-free fish</p>
                </div>
            </div>

            <div class="flex items-center gap-3.5 bg-emerald-800/40 sm:bg-transparent p-3 sm:p-0 rounded-2xl border border-emerald-700/30 sm:border-0">
                <div class="w-11 h-11 sm:w-12 sm:h-12 rounded-2xl bg-emerald-800/60 border border-emerald-700/50 flex items-center justify-center text-xl sm:text-2xl flex-shrink-0">
                    🔒
                </div>
                <div class="min-w-0">
                    <h4 class="font-bold text-sm text-white font-heading">Safe & Secure Payments</h4>
                    <p class="text-xs text-emerald-200/80 mt-0.5">UPI, Cards, NetBanking & Cash on Delivery</p>
                </div>
            </div>

            <div class="flex items-center gap-3.5 bg-emerald-800/40 sm:bg-transparent p-3 sm:p-0 rounded-2xl border border-emerald-700/30 sm:border-0">
                <div class="w-11 h-11 sm:w-12 sm:h-12 rounded-2xl bg-emerald-800/60 border border-emerald-700/50 flex items-center justify-center text-xl sm:text-2xl flex-shrink-0">
                    💬
                </div>
                <div class="min-w-0">
                    <h4 class="font-bold text-sm text-white font-heading">Specialist Fish Care Support</h4>
                    <p class="text-xs text-emerald-200/80 mt-0.5">Tank setup & water parameter advice</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Main Footer -->
@php
    $ftLogo = \App\Models\StoreSetting::get('store_logo', '/images/nkd-logo.jpg');
    $ftName = \App\Models\StoreSetting::get('store_name', 'N.K.D Aquatic Fish');
    $ftAddress = \App\Models\StoreSetting::get('store_address', 'Alipurduar, West Bengal - Pin 736207');
    $ftPhone = \App\Models\StoreSetting::get('store_phone', '8101606592');
    $ftWhatsapp = \App\Models\StoreSetting::get('store_whatsapp', '8101606592');
    $ftEmail = \App\Models\StoreSetting::get('store_email', 'nilkumardas90@gmail.com');
    $cleanFtWhatsapp = preg_replace('/[^0-9]/', '', $ftWhatsapp);
    if (strlen($cleanFtWhatsapp) === 10) $cleanFtWhatsapp = '91' . $cleanFtWhatsapp;
    $ftCategories = \App\Models\Category::where('is_active', true)->orderBy('sort_order')->take(6)->get();
@endphp
<footer class="bg-slate-900 text-slate-400 text-xs py-14">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-8 pb-12 border-b border-slate-800">
            
            <!-- Company Info & Brand -->
            <div class="lg:col-span-2 space-y-4">
                <div class="flex items-center gap-3">
                    <img src="{{ $ftLogo }}" alt="{{ $ftName }}" class="w-12 h-12 rounded-full object-cover shadow-md border-2 border-emerald-500 flex-shrink-0">
                    <div>
                        <span class="font-extrabold text-2xl tracking-tight text-white font-heading">{{ $ftName }}</span>
                        <div class="text-[10px] uppercase tracking-wider text-emerald-400 font-semibold">{{ $ftAddress }}</div>
                    </div>
                </div>
                <p class="text-xs text-slate-400 leading-relaxed max-w-sm">
                    {{ $ftName }} delivers healthy, certified quarantined ornamental fish, exotic species, and live aquarium treasures directly to your home with guaranteed 100% live arrival.
                </p>
                <div class="text-xs space-y-2 text-slate-300">
                    <p class="flex items-center gap-2"><span>📍</span> <span><strong>Location:</strong> {{ $ftAddress }}</span></p>
                    <p class="flex items-center gap-2"><span>📞</span> <span><strong>Contact Number:</strong> <a href="tel:{{ $ftPhone }}" class="hover:text-emerald-400 font-bold text-white transition">{{ $ftPhone }}</a></span></p>
                    <p class="flex items-center gap-2"><span>💬</span> <span><strong>WhatsApp Number:</strong> <a href="https://wa.me/{{ $cleanFtWhatsapp }}" target="_blank" class="hover:text-emerald-400 font-bold text-emerald-400 transition">{{ $ftWhatsapp }}</a></span></p>
                    <p class="flex items-center gap-2"><span>✉️</span> <span><strong>Email:</strong> <a href="mailto:{{ $ftEmail }}" class="hover:text-emerald-400 font-bold text-white transition">{{ $ftEmail }}</a></span></p>
                </div>
            </div>

            <!-- Aquatic Categories -->
            <div>
                <h5 class="text-white font-bold text-sm mb-4 font-heading">Aquatic Categories</h5>
                <ul class="space-y-2">
                    @if($ftCategories->count() > 0)
                        @foreach($ftCategories as $fc)
                            <li><a href="{{ route('categories.show', $fc->slug) }}" class="hover:text-emerald-400 transition">{{ $fc->name }}</a></li>
                        @endforeach
                    @else
                        <li><a href="{{ route('categories.show', 'betta-fish') }}" class="hover:text-emerald-400 transition">Show Betta Fish</a></li>
                        <li><a href="{{ route('categories.show', 'goldfish') }}" class="hover:text-emerald-400 transition">Fancy Goldfish</a></li>
                        <li><a href="{{ route('categories.show', 'guppy-fish') }}" class="hover:text-emerald-400 transition">Colorful Guppy Fish</a></li>
                        <li><a href="{{ route('categories.show', 'angelfish') }}" class="hover:text-emerald-400 transition">Majestic Angelfish</a></li>
                        <li><a href="{{ route('categories.show', 'discus-fish') }}" class="hover:text-emerald-400 transition">Premium Discus Fish</a></li>
                        <li><a href="{{ route('categories.show', 'cichlid-fish') }}" class="hover:text-emerald-400 transition">African & American Cichlids</a></li>
                    @endif
                </ul>
            </div>

            <!-- Customer Care -->
            <div>
                <h5 class="text-white font-bold text-sm mb-4 font-heading">Customer Care</h5>
                <ul class="space-y-2">
                    <li><a href="{{ route('account.orders') }}" class="hover:text-emerald-400 transition">Track Your Live Fish Order</a></li>
                    <li><a href="{{ route('page.shipping') }}" class="hover:text-emerald-400 transition">Live Fish Shipping & Packaging</a></li>
                    <li><a href="{{ route('page.shipping') }}#refunds" class="hover:text-emerald-400 transition">Live Arrival Guarantee & Policy</a></li>
                    <li><a href="{{ route('page.faq') }}" class="hover:text-emerald-400 transition">Frequently Asked Questions</a></li>
                    <li><a href="{{ route('page.contact') }}" class="hover:text-emerald-400 transition">Contact Aqua Support</a></li>
                    <li><a href="{{ route('products.offers') }}" class="hover:text-emerald-400 transition">Today's Deals & Coupons</a></li>
                </ul>
            </div>

            <!-- Legal & Policies -->
            <div>
                <h5 class="text-white font-bold text-sm mb-4 font-heading">Company & Policies</h5>
                <ul class="space-y-2">
                    <li><a href="{{ route('page.about') }}" class="hover:text-emerald-400 transition">About N.K.D Aquatic Fish</a></li>
                    <li><a href="{{ route('page.privacy') }}" class="hover:text-emerald-400 transition">Privacy Policy</a></li>
                    <li><a href="{{ route('page.terms') }}" class="hover:text-emerald-400 transition">Terms & Conditions</a></li>
                    <li><a href="{{ route('page.sitemap') }}" class="hover:text-emerald-400 transition">XML Sitemap</a></li>
                    @auth
                        @if(auth()->user()->isStaff())
                            <li class="pt-2"><a href="{{ route('admin.dashboard') }}" class="text-amber-400 font-bold hover:underline">Admin Dashboard &rarr;</a></li>
                        @endif
                    @endauth
                </ul>
            </div>

        </div>

        <!-- Bottom Copyright & Payment Modes -->
        <div class="pt-8 flex flex-col md:flex-row items-center justify-between gap-4 text-xs text-slate-500 text-center md:text-left">
            <p>&copy; {{ date('Y') }} N.K.D Aquatic Fish (Nilkumar Das). All rights reserved.</p>
            <div class="flex flex-col sm:flex-row items-center gap-2 sm:gap-3">
                <span class="text-[11px] font-semibold text-slate-400">Accepted Payment Modes:</span>
                <div class="flex items-center gap-1.5 flex-wrap justify-center">
                    <span class="px-2 py-0.5 bg-slate-800 border border-slate-700 text-slate-300 rounded font-semibold text-[10px]">UPI / GPay</span>
                    <span class="px-2 py-0.5 bg-slate-800 border border-slate-700 text-slate-300 rounded font-semibold text-[10px]">RuPay</span>
                    <span class="px-2 py-0.5 bg-slate-800 border border-slate-700 text-slate-300 rounded font-semibold text-[10px]">Visa / MC</span>
                    <span class="px-2 py-0.5 bg-slate-800 border border-slate-700 text-slate-300 rounded font-semibold text-[10px]">NetBanking</span>
                    <span class="px-2 py-0.5 bg-slate-800 border border-slate-700 text-emerald-400 font-semibold text-[10px]">Cash on Delivery</span>
                </div>
            </div>
        </div>
    </div>
</footer>

