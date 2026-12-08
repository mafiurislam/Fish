@extends('layouts.app')

@php
    $defaultVariant = $product->variants->firstWhere('is_default', true) ?? $product->variants->first();
    $initialPrice = $defaultVariant ? (float)$defaultVariant->price : (float)$product->base_price;
    $initialCompare = $defaultVariant && $defaultVariant->compare_price ? (float)$defaultVariant->compare_price : (float)$product->compare_price;
    $initialVariantId = $defaultVariant ? $defaultVariant->id : 'null';
    $initialUnitLabel = $defaultVariant ? $defaultVariant->unit_label : $product->base_unit;

    $minQty = (int) max(1, $product->min_order_quantity ?? 1);
    $maxQty = (int) max($minQty, $product->max_order_quantity ?? 20);
    if ($product->manage_stock && $product->stock_quantity > 0) {
        $maxQty = (int) max($minQty, min($maxQty, (int)$product->stock_quantity));
    }

    $primaryMedia = $product->images->firstWhere('is_primary', true) ?? $product->images->first();
    $initialMediaUrl = $primaryMedia ? $primaryMedia->url : $product->main_image_url;
    $initialMediaType = ($primaryMedia && $primaryMedia->is_video) ? 'video' : 'image';

    $firstPhoto = $product->images->firstWhere('is_video', false);
    $seoProductImage = \App\Support\SeoHelper::absoluteUrl(
        $firstPhoto ? $firstPhoto->url : ($initialMediaType === 'image' ? $initialMediaUrl : '/images/nkd-og-banner.jpg')
    );
    $seoCatName = $product->category?->name ?? 'Aquatic Fish';
    $seoProductTitle = $product->meta_title ?: "{$product->name} — Buy Online at ₹" . number_format($initialPrice, 0) . " | NKD Aquatic Fish";
    $seoProductDesc = $product->meta_description ?: Str::limit(
        trim(strip_tags((string) ($product->short_description ?: $product->description ?: "Buy {$product->name} ({$seoCatName}) online at NKD Aquatic Fish (N.K.D Aquatic Fish), Alipurduar. Safe pure-oxygen delivery across India with 100% Live Arrival Guarantee."))),
        160
    );
    $seoProductKeywords = $product->meta_keywords ?: "{$product->name}, Buy {$product->name} Online, {$seoCatName}, NKD Aquatic Fish, N.K.D Aquatic Fish, Aquatic Fish, Aqua Fish, Aquarium Fish, Alipurduar";
    $productBreadcrumbs = [
        ['name' => 'Home', 'url' => route('home')],
        ['name' => $seoCatName, 'url' => $product->category ? route('categories.show', $product->category->slug) : route('products.index')],
        ['name' => $product->name, 'url' => route('products.show', $product->slug)],
    ];

    $storePhone = \App\Models\StoreSetting::get('store_phone', '8101606592');
    $cleanStorePhone = preg_replace('/[^0-9+]/', '', $storePhone);
@endphp

@section('title', $seoProductTitle)
@section('meta_description', $seoProductDesc)
@section('meta_keywords', $seoProductKeywords)
@section('canonical_url', route('products.show', $product->slug))
@section('og_type', 'product')
@section('og_image', $seoProductImage)
@section('og_image_alt', "{$product->name} - NKD Aquatic Fish")

@push('og_extra')
    <meta property="product:price:amount" content="{{ number_format($initialPrice, 2, '.', '') }}">
    <meta property="product:price:currency" content="INR">
    <meta property="product:availability" content="{{ ($product->in_stock && $product->stock_quantity > 0) ? 'in stock' : 'out of stock' }}">
    <meta property="product:brand" content="{{ $product->brand ?: 'N.K.D Aquatic Fish' }}">
@endpush

@push('structured_data')
    <script type="application/ld+json">{!! \App\Support\SeoHelper::encodeJsonLd(\App\Support\SeoHelper::productSchema($product)) !!}</script>
    <script type="application/ld+json">{!! \App\Support\SeoHelper::encodeJsonLd(\App\Support\SeoHelper::breadcrumbSchema($productBreadcrumbs)) !!}</script>
@endpush

@section('content')
<div class="max-w-7xl mx-auto px-2 sm:px-6 lg:px-8 py-6 space-y-10"
     x-data="{
         minQty: {{ $minQty }},
         maxQty: {{ $maxQty }},
         quantity: {{ $minQty }},
         basePrice: {{ (float)$product->base_price }},
         isLoose: {{ $product->is_loose_weight ? 'true' : 'false' }},
         selectedVariantId: {{ $initialVariantId }},
         selectedWeightKg: {{ $defaultVariant && $product->is_loose_weight ? (float)$defaultVariant->unit_multiplier : 1.0 }},
         currentPrice: {{ $initialPrice }},
         comparePrice: {{ $initialCompare ? $initialCompare : 'null' }},
         unitLabel: '{{ $initialUnitLabel }}',
         activeMediaUrl: '{{ $initialMediaUrl }}',
         activeMediaType: '{{ $initialMediaType }}',
         variants: {{ json_encode($product->variants->map(function($v) {
             return [
                 'id' => $v->id,
                 'name' => $v->name,
                 'unit_label' => $v->unit_label,
                 'price' => (float)$v->price,
                 'compare_price' => $v->compare_price ? (float)$v->compare_price : null,
                 'unit_multiplier' => (float)$v->unit_multiplier,
                 'stock_quantity' => (float)$v->stock_quantity,
             ];
         })) }},
         selectMedia(url, type) {
             this.activeMediaUrl = url;
             this.activeMediaType = type;
         },
         decrementQty() {
             if (this.quantity > this.minQty) {
                 this.quantity--;
             } else if (window.showNotificationToast) {
                 window.showNotificationToast('Minimum order quantity for this product is ' + this.minQty + '.', 'warning');
             }
         },
         incrementQty() {
             if (this.quantity < this.maxQty) {
                 this.quantity++;
             } else if (window.showNotificationToast) {
                 window.showNotificationToast('Maximum order quantity for this product is ' + this.maxQty + '.', 'warning');
             }
         },
         selectVariant(v) {
             this.selectedVariantId = v.id;
             this.currentPrice = v.price;
             this.comparePrice = v.compare_price;
             this.unitLabel = v.unit_label;
             this.selectedWeightKg = v.unit_multiplier;
         },
         selectWeight(weightKg, label) {
             this.selectedVariantId = null;
             this.selectedWeightKg = weightKg;
             this.currentPrice = Math.round(this.basePrice * weightKg * 100) / 100;
             this.comparePrice = {{ $product->compare_price ? 'Math.round(' . (float)$product->compare_price . ' * weightKg * 100) / 100' : 'null' }};
             this.unitLabel = label;
         }
     }">

    <!-- Breadcrumb -->
    <nav aria-label="Breadcrumb" class="flex text-xs text-slate-400 gap-2 items-center px-1 flex-wrap">
        <a href="{{ route('home') }}" class="hover:text-emerald-600 transition">Home</a>
        <span>/</span>
        @if($product->category)
            <a href="{{ route('categories.show', $product->category->slug) }}" class="hover:text-emerald-600 transition">{{ $product->category->name }}</a>
        @else
            <a href="{{ route('products.index') }}" class="hover:text-emerald-600 transition">All Fish</a>
        @endif
        <span>/</span>
        <span class="text-slate-800 font-semibold truncate">{{ $product->name }}</span>
    </nav>

    <!-- Product Details Section -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 bg-white rounded-3xl border border-slate-200/80 p-4 sm:p-8 lg:p-10 shadow-xs">
        
        <!-- Gallery Column (Main Thumbnail Image/Video + Small Gallery Thumbnails Underneath) -->
        <div class="lg:col-span-5 space-y-4">
            <div class="rounded-3xl border border-slate-200/80 bg-slate-50/50 p-3 sm:p-5 flex items-center justify-center aspect-square overflow-hidden shadow-xs relative">
                <template x-if="activeMediaType === 'video'">
                    <video :key="activeMediaUrl"
                           :src="activeMediaUrl"
                           controls
                           autoplay
                           muted
                           loop
                           playsinline
                           class="w-full h-full object-contain max-h-[380px] rounded-2xl bg-slate-950">
                    </video>
                </template>
                <template x-if="activeMediaType !== 'video'">
                    <img :src="activeMediaUrl"
                         alt="{{ $product->name }}"
                         onerror="this.onerror=null;this.src='{{ asset('images/placeholders/grocery-default.svg') }}';"
                         class="w-full h-full object-contain max-h-[380px] hover:scale-105 transition-transform duration-300">
                </template>
            </div>

            <!-- Small Gallery Thumbnails (Images & Videos) underneath main thumbnail -->
            @if($product->images->count() > 0)
                <div class="flex items-center gap-2.5 overflow-x-auto pb-2 pt-1">
                    @foreach($product->images as $img)
                        @php $mType = $img->is_video ? 'video' : 'image'; @endphp
                        <button type="button"
                                @click="selectMedia('{{ $img->url }}', '{{ $mType }}')"
                                class="w-16 h-16 sm:w-20 sm:h-20 rounded-2xl border-2 p-1 bg-white overflow-hidden transition flex-shrink-0 relative cursor-pointer"
                                :class="activeMediaUrl === '{{ $img->url }}' ? 'border-emerald-600 ring-2 ring-emerald-500/20 shadow-sm' : 'border-slate-200 hover:border-slate-300'">
                            @if($img->is_video)
                                <video src="{{ $img->url }}" class="w-full h-full object-cover rounded-xl" muted playsinline></video>
                                <span class="absolute inset-0 flex items-center justify-center bg-slate-900/45 text-white text-xs font-black rounded-xl">
                                    ▶
                                </span>
                            @else
                                <img src="{{ $img->url }}" alt="{{ $img->alt_text }}" onerror="this.onerror=null;this.src='{{ asset('images/placeholders/grocery-default.svg') }}';" class="w-full h-full object-contain rounded-xl">
                            @endif
                        </button>
                    @endforeach
                </div>
            @endif

            <!-- Trust Highlights -->
            <div class="grid grid-cols-3 gap-2 pt-2 text-center text-[11px] text-slate-600">
                <div class="bg-emerald-50/70 border border-emerald-100/80 rounded-2xl p-2.5">
                    <span class="text-base block mb-0.5">🐠</span>
                    <span class="font-bold text-emerald-900">Quarantined</span>
                </div>
                <div class="bg-emerald-50/70 border border-emerald-100/80 rounded-2xl p-2.5">
                    <span class="text-base block mb-0.5">📦</span>
                    <span class="font-bold text-emerald-900">Pure Oxygen</span>
                </div>
                <div class="bg-emerald-50/70 border border-emerald-100/80 rounded-2xl p-2.5">
                    <span class="text-base block mb-0.5">✈️</span>
                    <span class="font-bold text-emerald-900">Live Arrival</span>
                </div>
            </div>
        </div>

        <!-- Product Purchase Information Column -->
        <div class="lg:col-span-7 space-y-5">
            <div>
                <!-- Brand & In-Stock Status -->
                <div class="flex items-center justify-between gap-2">
                    <span class="text-xs font-bold text-emerald-700 bg-emerald-50 px-2.5 py-1 rounded-full uppercase tracking-wider">
                        {{ $product->brand ?? 'N.K.D Aquatic Fish' }}
                    </span>
                    <div class="flex items-center gap-1.5 text-xs">
                        @if($product->in_stock && $product->stock_quantity > 0)
                            <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                            <span class="text-emerald-700 font-bold">In Stock ({{ (float)$product->stock_quantity }} pcs)</span>
                        @else
                            <span class="w-2 h-2 rounded-full bg-rose-500"></span>
                            <span class="text-rose-600 font-bold">Out of Stock</span>
                        @endif
                    </div>
                </div>

                <h1 class="text-2xl sm:text-4xl font-extrabold text-slate-900 mt-2 font-heading">
                    {{ $product->name }}
                </h1>
                
                @if($product->short_description)
                    <p class="text-sm text-slate-600 mt-3 leading-relaxed">
                        {{ $product->short_description }}
                    </p>
                @endif
            </div>

            <!-- Price Block -->
            <div class="p-4 bg-slate-50/80 rounded-2xl border border-slate-200/60 space-y-2">
                <div class="flex items-baseline gap-3">
                    <span class="text-3xl font-extrabold text-slate-900" x-text="'₹' + currentPrice.toFixed(2)"></span>
                    <span class="text-base text-slate-400 line-through" x-show="comparePrice && comparePrice > currentPrice" x-text="'₹' + (comparePrice ? comparePrice.toFixed(2) : '')"></span>
                    <span class="text-xs text-slate-500 font-medium" x-text="'per ' + unitLabel"></span>
                    
                    <template x-if="comparePrice && comparePrice > currentPrice">
                        <span class="ml-auto bg-rose-100 text-rose-700 text-xs font-bold px-2.5 py-1 rounded-full"
                              x-text="Math.round(((comparePrice - currentPrice) / comparePrice) * 100) + '% OFF'"></span>
                    </template>
                </div>

                @if($product->formatted_per_piece_price !== null)
                    <div class="pt-2 border-t border-slate-200/70 flex items-center gap-2">
                        <span class="inline-flex items-center bg-emerald-50 text-emerald-800 border border-emerald-200 text-xs sm:text-sm font-extrabold px-3 py-1 rounded-xl">
                            ₹{{ $product->formatted_per_piece_price }} per pieces
                        </span>
                    </div>
                @endif
            </div>

            <!-- Owner-Configured Min & Max Order Quantity Info Banner -->
            <div class="flex flex-wrap items-center justify-between gap-2 p-3 bg-emerald-50/70 border border-emerald-200/80 rounded-2xl text-xs">
                <div class="flex items-center gap-2 font-bold text-emerald-950">
                    <span>📦</span>
                    <span>Min Order: <strong class="text-emerald-700">{{ $minQty }} pcs</strong></span>
                    <span class="text-emerald-300">|</span>
                    <span>Max Order: <strong class="text-emerald-700">{{ $maxQty }} pcs</strong></span>
                </div>
                <span class="text-[11px] font-semibold text-emerald-700">Auto-set Quantity</span>
            </div>

            <!-- Quantity & Add to Cart Action (Locked to Owner's Min & Max Order Limits) -->
            <div class="pt-3 border-t border-slate-100 flex flex-wrap items-center gap-3 sm:gap-4">
                
                <!-- Dynamic Min/Max Quantity Counter -->
                <div class="inline-flex items-center border-2 border-slate-200 rounded-2xl bg-slate-50 p-1">
                    <button type="button"
                            @click="decrementQty()"
                            :class="quantity <= minQty ? 'opacity-40 cursor-not-allowed' : 'hover:bg-slate-200'"
                            class="w-10 h-10 flex items-center justify-center text-slate-700 rounded-xl text-base font-black transition">
                        -
                    </button>
                    <span class="w-12 text-center font-black text-sm text-slate-900" x-text="quantity"></span>
                    <button type="button"
                            @click="incrementQty()"
                            :class="quantity >= maxQty ? 'opacity-40 cursor-not-allowed' : 'hover:bg-slate-200'"
                            class="w-10 h-10 flex items-center justify-center text-slate-700 rounded-xl text-base font-black transition">
                        +
                    </button>
                </div>

                <!-- Add to Basket Button -->
                <button type="button"
                        @click="addToCartAjax({{ $product->id }}, selectedVariantId, selectedWeightKg, quantity, $el)"
                        class="flex-1 bg-slate-800 hover:bg-slate-900 text-white font-bold text-sm py-3.5 px-6 rounded-2xl shadow-md transition duration-150 flex items-center justify-center gap-2 cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                    <span>Add to Cart</span>
                    <span class="opacity-80">•</span>
                    <span x-text="'₹' + (currentPrice * quantity).toFixed(2)"></span>
                </button>

                <!-- Wishlist Toggle -->
                <button type="button"
                        onclick="toggleWishlistAjax({{ $product->id }}, this)"
                        class="p-3.5 rounded-2xl border border-slate-200 hover:bg-rose-50 hover:text-rose-500 text-slate-400 transition"
                        title="Add to wishlist">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                </button>

            </div>

            <!-- Two Dedicated Primary Order Action Buttons -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-1">
                <!-- 1. WhatsApp Order Now -->
                <button type="button"
                        @click="triggerWhatsAppOrder({{ $product->id }}, selectedVariantId, quantity)"
                        class="w-full bg-[#25D366] hover:bg-[#20bd5a] active:scale-[0.99] text-white font-black text-sm sm:text-base py-3.5 px-4 rounded-2xl shadow-lg shadow-[#25D366]/25 hover:shadow-[#25D366]/35 transition-all duration-150 flex items-center justify-center gap-2 cursor-pointer">
                    <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.312.045-.694.076-2.001-.468-1.579-.655-2.61-2.264-2.688-2.37-.078-.105-.646-.86-.646-1.637 0-.777.407-1.16.551-1.319.144-.159.314-.199.42-.199.106 0 .211.002.302.007.098.005.231-.037.36.273.134.321.46 1.119.5 1.2.04.081.067.177.013.284-.053.107-.08.174-.159.267-.079.093-.166.208-.237.28-.08.081-.163.17-.07.33.093.16.413.682.887 1.104.611.544 1.127.712 1.287.792.16.08.254.067.348-.041.094-.108.402-.468.509-.628.107-.16.213-.134.359-.08.146.054.929.438 1.089.518.16.08.267.12.306.186.039.066.039.384-.105.789z"/>
                    </svg>
                    <span>WhatsApp Order Now</span>
                </button>

                <!-- 2. Direct Order Now -->
                <button type="button"
                        @click="triggerDirectOrder({{ $product->id }}, selectedVariantId, quantity, {{ json_encode($product->name) }}, currentPrice, {{ json_encode($product->main_image_url) }}, unitLabel, minQty, maxQty)"
                        class="w-full bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-700 hover:to-teal-700 active:scale-[0.99] text-white font-black text-sm sm:text-base py-3.5 px-4 rounded-2xl shadow-lg shadow-emerald-600/30 hover:shadow-emerald-600/40 transition-all duration-150 flex items-center justify-center gap-2 cursor-pointer">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                    </svg>
                    <span>Direct Order Now</span>
                </button>
            </div>

            <!-- 3. Call Now Button (Direct Customer Service Call) -->
            <a href="tel:{{ $cleanStorePhone }}"
               title="Call Customer Service: {{ $storePhone }}"
               class="w-full bg-blue-600 hover:bg-blue-700 active:scale-[0.99] text-white font-black text-sm sm:text-base py-3.5 px-4 rounded-2xl shadow-lg shadow-blue-600/25 hover:shadow-blue-600/35 transition-all duration-150 flex items-center justify-center gap-2 cursor-pointer">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                </svg>
                <span>Call Now ({{ $storePhone }})</span>
            </a>

        </div>

    </div>

    <!-- Product Description & Reviews Tabs -->
    @if($product->description || $product->reviews->count() > 0)
        <div class="bg-white rounded-3xl border border-slate-200/80 p-6 sm:p-8" x-data="{ tab: 'description' }">
            <div class="flex border-b border-slate-200 gap-6 text-sm font-bold">
                <button type="button" @click="tab = 'description'" class="pb-3 border-b-2 transition" :class="tab === 'description' ? 'border-emerald-600 text-emerald-700' : 'border-transparent text-slate-500 hover:text-slate-700'">
                    Product Description
                </button>
                <button type="button" @click="tab = 'reviews'" class="pb-3 border-b-2 transition" :class="tab === 'reviews' ? 'border-emerald-600 text-emerald-700' : 'border-transparent text-slate-500 hover:text-slate-700'">
                    Customer Reviews ({{ $product->reviews->count() }})
                </button>
            </div>

            <div class="pt-6">
                <div x-show="tab === 'description'" class="prose max-w-none text-slate-600 text-sm leading-relaxed">
                    <p>{{ $product->description ?? $product->short_description ?? $product->name }}</p>
                </div>

                <div x-show="tab === 'reviews'" class="space-y-4">
                    @if($product->reviews->count() > 0)
                        <div class="divide-y divide-slate-100">
                            @foreach($product->reviews as $rev)
                                <div class="py-3 space-y-1">
                                    <div class="flex items-center justify-between">
                                        <span class="font-bold text-xs text-slate-800">{{ $rev->customer_name }}</span>
                                        <span class="text-amber-500 text-xs">{{ str_repeat('⭐', $rev->rating) }}</span>
                                    </div>
                                    <p class="text-xs text-slate-600">{{ $rev->review_text }}</p>
                                    <span class="text-[10px] text-slate-400">{{ $rev->created_at->diffForHumans() }}</span>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-xs text-slate-500">No reviews yet for this product.</p>
                    @endif
                </div>
            </div>
        </div>
    @endif

    <!-- Related Products in same Category -->
    @if($relatedProducts->count() > 0)
        <div>
            <div class="flex items-center justify-between mb-6 px-1">
                <h3 class="text-xl sm:text-2xl font-extrabold text-slate-900 font-heading">You May Also Like</h3>
                @if($product->category)
                    <a href="{{ route('categories.show', $product->category->slug) }}" class="text-emerald-600 hover:text-emerald-700 text-xs font-bold hover:underline">
                        View More &rarr;
                    </a>
                @endif
            </div>
            <div class="grid grid-cols-2 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-2 sm:gap-4 lg:gap-6">
                @foreach($relatedProducts as $rel)
                    @include('partials.product-card', ['product' => $rel])
                @endforeach
            </div>
        </div>
    @endif

</div>
@endsection
