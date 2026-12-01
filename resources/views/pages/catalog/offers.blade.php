@extends('layouts.app')

@section('title', "Today's Aquatic Fish Deals, Offers & Coupons — NKD Aquatic Fish (N.K.D Aquatic Fish)")
@section('meta_description', "Grab exclusive discounts and promo codes on live aquarium fish, show bettas, fancy goldfish, discus & aqua fish at NKD Aquatic Fish (N.K.D Aquatic Fish), Alipurduar.")
@section('meta_keywords', "Aquatic Fish Offers, Aquarium Fish Discounts, NKD Aquatic Fish Deals, N.K.D Aquatic Fish Coupons, Buy Cheap Live Fish India")
@section('canonical_url', route('products.offers'))

@push('structured_data')
    <script type="application/ld+json">{!! \App\Support\SeoHelper::encodeJsonLd(\App\Support\SeoHelper::breadcrumbSchema([
        ['name' => 'Home', 'url' => route('home')],
        ['name' => "Today's Deals & Offers", 'url' => route('products.offers')],
    ])) !!}</script>
    <script type="application/ld+json">{!! \App\Support\SeoHelper::encodeJsonLd(\App\Support\SeoHelper::itemListSchema("Today's Aquatic Fish Offers - NKD Aquatic Fish", $products, route('products.offers'))) !!}</script>
@endpush

@section('content')
<div class="max-w-7xl mx-auto px-2 sm:px-6 lg:px-8 py-6 space-y-6">

    <!-- Offers Banner -->
    <div class="rounded-3xl bg-gradient-to-r from-rose-600 via-pink-600 to-amber-600 p-8 text-white relative overflow-hidden shadow-lg flex items-center justify-between">
        <div class="relative z-10 max-w-xl space-y-2">
            <span class="inline-block bg-white/20 text-white text-xs font-bold uppercase tracking-wider px-3 py-0.5 rounded-full">
                🔥 Exclusive Aquatic Deals
            </span>
            <h1 class="text-3xl sm:text-4xl font-extrabold font-heading">Today's Deals & Fish Discounts</h1>
            <p class="text-xs sm:text-sm text-pink-100">
                Save big on show bettas, fancy goldfish, discus, and rare exotic species. Apply promo coupons at checkout for instant savings!
            </p>
        </div>
        <div class="hidden sm:block text-8xl opacity-80 select-none">
            🎁
        </div>
    </div>

    <!-- Active Promo Codes Grid -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="bg-white rounded-2xl border-2 border-dashed border-emerald-300 p-4 flex items-center justify-between">
            <div>
                <span class="text-[10px] uppercase font-bold text-slate-400">Coupon Code</span>
                <div class="text-base font-black text-emerald-700 tracking-wider">AQUA50</div>
                <div class="text-xs text-slate-500">Flat ₹50 OFF on orders &gt; ₹499</div>
            </div>
            <button type="button" onclick="navigator.clipboard.writeText('AQUA50'); alert('Copied AQUA50');" class="bg-emerald-50 hover:bg-emerald-100 text-emerald-800 text-xs font-bold px-3 py-1.5 rounded-lg border border-emerald-200 transition">
                Copy
            </button>
        </div>

        <div class="bg-white rounded-2xl border-2 border-dashed border-rose-300 p-4 flex items-center justify-between">
            <div>
                <span class="text-[10px] uppercase font-bold text-slate-400">Coupon Code</span>
                <div class="text-base font-black text-rose-700 tracking-wider">WELCOME100</div>
                <div class="text-xs text-slate-500">Flat ₹100 OFF on First Order &gt; ₹999</div>
            </div>
            <button type="button" onclick="navigator.clipboard.writeText('WELCOME100'); alert('Copied WELCOME100');" class="bg-rose-50 hover:bg-rose-100 text-rose-800 text-xs font-bold px-3 py-1.5 rounded-lg border border-rose-200 transition">
                Copy
            </button>
        </div>

        <div class="bg-white rounded-2xl border-2 border-dashed border-amber-300 p-4 flex items-center justify-between">
            <div>
                <span class="text-[10px] uppercase font-bold text-slate-400">Coupon Code</span>
                <div class="text-base font-black text-amber-700 tracking-wider">BETTA20</div>
                <div class="text-xs text-slate-500">20% OFF on Betta Orders &gt; ₹599</div>
            </div>
            <button type="button" onclick="navigator.clipboard.writeText('BETTA20'); alert('Copied BETTA20');" class="bg-amber-50 hover:bg-amber-100 text-amber-800 text-xs font-bold px-3 py-1.5 rounded-lg border border-amber-200 transition">
                Copy
            </button>
        </div>
    </div>

    <!-- Discounted Products -->
    <div class="grid grid-cols-2 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-2 sm:gap-4 lg:gap-6">
        @foreach($products as $product)
            @include('partials.product-card', ['product' => $product])
        @endforeach
    </div>

    <div class="mt-8">
        {{ $products->links() }}
    </div>

</div>
@endsection
