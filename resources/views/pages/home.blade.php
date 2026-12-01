@extends('layouts.app')

@php
    $seoStore = \App\Support\SeoHelper::storeProfile();
    $hasExplicitCategory = !empty($isExplicitCategoryFilter) && $selectedCategory;
    $homeTitle = $hasExplicitCategory
        ? "{$selectedCategory->name} — NKD Aquatic Fish (N.K.D Aquatic Fish) Online Store"
        : $seoStore['meta_title'];
    $homeDesc = $hasExplicitCategory && $selectedCategory->description
        ? Str::limit(strip_tags($selectedCategory->description) . ' Shop online at NKD Aquatic Fish (N.K.D Aquatic Fish), Alipurduar with 100% Live Arrival Guarantee.', 160)
        : $seoStore['meta_description'];
    $homeCanonical = $hasExplicitCategory
        ? route('categories.show', $selectedCategory->slug)
        : url('/');

    $homeFaqs = [
        [
            'q' => 'What is NKD Aquatic Fish (N.K.D Aquatic Fish)?',
            'a' => 'NKD Aquatic Fish (N.K.D Aquatic Fish), founded by Nilkumar Das in Alipurduar, West Bengal (Pin 736207), is a trusted online aquarium and live aquatic fish store offering quarantined Betta fish, Goldfish, Guppies, Discus, Arowana, Angelfish, Cichlids, Koi, and aquarium essentials across India.',
        ],
        [
            'q' => 'Can I buy live aquatic fish and aquarium fish online with safe delivery across India?',
            'a' => 'Yes! Every live aqua fish order from NKD Aquatic Fish is double-bagged in conditioned water with pure medical oxygen inside insulated thermocol boxes and backed by our 100% Live Arrival Guarantee.',
        ],
        [
            'q' => 'How can I order aquarium fish from NKD Aquatic Fish?',
            'a' => 'You can order directly on nkdaquaticfish.com using Direct Order Now, Add to Cart, WhatsApp Order on 8101606592, or by calling our helpline at 8101606592 (Daily 6:00 AM - 10:00 PM).',
        ],
        [
            'q' => 'Are all aquatic fish quarantined before dispatch?',
            'a' => 'Yes, every ornamental and freshwater aquarium fish undergoes a strict 14-day quarantine and health-conditioning cycle at our Alipurduar facility before shipping.',
        ],
    ];
@endphp

@section('title', $homeTitle)
@section('meta_description', $homeDesc)
@section('canonical_url', $homeCanonical)

@push('structured_data')
    <script type="application/ld+json">{!! \App\Support\SeoHelper::encodeJsonLd(\App\Support\SeoHelper::itemListSchema($selectedCategory ? $selectedCategory->name . ' - NKD Aquatic Fish' : 'NKD Aquatic Fish - Live Aquarium & Aqua Fish Catalog', $latestProducts, $homeCanonical)) !!}</script>
    <script type="application/ld+json">{!! \App\Support\SeoHelper::encodeJsonLd(\App\Support\SeoHelper::faqSchema($homeFaqs)) !!}</script>
@endpush

@section('content')
<div class="space-y-6 sm:space-y-10 pb-16">

    <!-- Hero Banner Slider -->
    <section class="max-w-7xl mx-auto px-2 sm:px-6 lg:px-8 pt-2 sm:pt-6">
        <div class="relative overflow-hidden rounded-2xl sm:rounded-3xl shadow-xl border border-slate-200/80 bg-slate-950 group"
             x-data="{
                 activeSlide: 0,
                 paused: false,
                 slides: {{ json_encode($heroBanners->map(function($b) {
                     return [
                         'id' => $b->id,
                         'title' => $b->title,
                         'subtitle' => $b->subtitle,
                         'badge' => $b->badge,
                         'image_url' => $b->image_url,
                     ];
                 })) }},
                 next() {
                     this.activeSlide = (this.activeSlide + 1) % this.slides.length;
                 },
                 prev() {
                     this.activeSlide = (this.activeSlide - 1 + this.slides.length) % this.slides.length;
                 },
                 init() {
                     setInterval(() => {
                         if (!this.paused && this.slides.length > 1) {
                             this.next();
                         }
                     }, 4500);
                 }
             }"
             @mouseenter="paused = true"
             @mouseleave="paused = false">

            <!-- Slides Container -->
            <div class="relative w-full h-[180px] sm:h-[300px] md:h-[380px] lg:h-[440px] overflow-hidden">
                <template x-for="(slide, index) in slides" :key="slide.id || index">
                    <div x-show="activeSlide === index"
                         x-transition:enter="transition-opacity duration-700 ease-in-out"
                         x-transition:enter-start="opacity-0 scale-[1.01]"
                         x-transition:enter-end="opacity-100 scale-100"
                         x-transition:leave="transition-opacity duration-500 ease-in-out absolute inset-0"
                         x-transition:leave-start="opacity-100 scale-100"
                         x-transition:leave-end="opacity-0 scale-[0.99]"
                         class="absolute inset-0 w-full h-full select-none">

                        <!-- Non-clickable Static Banner Container (Does NOT navigate or redirect anywhere) -->
                        <div class="w-full h-full relative overflow-hidden select-none">
                            <!-- Full-Width Responsive Banner Image -->
                            <img :src="slide.image_url"
                                 :alt="slide.title"
                                 class="w-full h-full object-cover object-center block select-none pointer-events-none"
                                 loading="eager">

                            <!-- Subtle Floating Content Overlay (Title & Subtitle if present) -->
                            <div x-show="slide.title || slide.badge" 
                                 class="absolute inset-0 z-20 flex flex-col justify-end p-3 sm:p-6 md:p-8 bg-gradient-to-t from-black/80 via-black/25 to-transparent pointer-events-none">
                                <div class="max-w-xl space-y-1 sm:space-y-1.5 pointer-events-auto">
                                    <span x-show="slide.badge"
                                          x-text="slide.badge"
                                          class="inline-block bg-emerald-500/95 text-white font-bold text-[9px] sm:text-xs px-2 py-0.5 sm:px-3 sm:py-1 rounded-full shadow-xs tracking-wide"></span>
                                    <h2 x-text="slide.title"
                                        class="text-xs sm:text-2xl md:text-3xl font-extrabold text-white font-heading drop-shadow-md leading-tight line-clamp-2"></h2>
                                    <p x-show="slide.subtitle"
                                       x-text="slide.subtitle"
                                       class="text-[11px] sm:text-xs md:text-sm text-slate-200 line-clamp-1 sm:line-clamp-2 drop-shadow-xs max-w-lg hidden sm:block"></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </template>
            </div>

            <!-- Always-Visible Left & Right Navigation Arrow Buttons -->
            <button type="button"
                    @click="prev()"
                    aria-label="Previous banner"
                    class="absolute left-2 sm:left-4 top-1/2 -translate-y-1/2 z-30 w-8 h-8 sm:w-11 sm:h-11 rounded-full bg-black/50 hover:bg-black/80 active:scale-95 text-white backdrop-blur-md border border-white/30 flex items-center justify-center transition-all duration-200 shadow-xl cursor-pointer">
                <svg class="w-4 h-4 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7" />
                </svg>
            </button>
            <button type="button"
                    @click="next()"
                    aria-label="Next banner"
                    class="absolute right-2 sm:right-4 top-1/2 -translate-y-1/2 z-30 w-8 h-8 sm:w-11 sm:h-11 rounded-full bg-black/50 hover:bg-black/80 active:scale-95 text-white backdrop-blur-md border border-white/30 flex items-center justify-center transition-all duration-200 shadow-xl cursor-pointer">
                <svg class="w-4 h-4 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7" />
                </svg>
            </button>

            <!-- Slide Indicator Dots -->
            <div class="absolute bottom-2.5 sm:bottom-4 left-0 right-0 flex justify-center items-center gap-1.5 sm:gap-2 z-30">
                <template x-for="(slide, index) in slides" :key="'dot-' + index">
                    <button type="button"
                            @click="activeSlide = index"
                            :aria-label="'Go to slide ' + (index + 1)"
                            class="h-1.5 sm:h-2 rounded-full transition-all duration-300 cursor-pointer shadow-xs"
                            :class="activeSlide === index ? 'w-6 sm:w-8 bg-emerald-400' : 'w-2 sm:w-2.5 bg-white/60 hover:bg-white/90'"></button>
                </template>
            </div>

        </div>
    </section>

    <!-- Circular Category Section (Right After Banner) -->
    @if($categories->count() > 0)
    <section class="max-w-7xl mx-auto px-2 sm:px-6 lg:px-8">
        <div class="bg-white rounded-2xl sm:rounded-3xl border border-slate-200/80 shadow-xs px-3 py-4 sm:px-6 sm:py-6">
            <div class="flex items-center justify-between gap-2 mb-4">
                <div>
                    <h2 class="text-sm sm:text-lg font-black text-slate-900 font-heading leading-tight">
                        Shop by Category
                    </h2>
                    <p class="text-[11px] sm:text-xs text-slate-500 mt-0.5">
                        Tap a category to view matching products
                    </p>
                </div>

                @if($selectedCategory)
                    <a href="{{ route('home', ['category' => 'all']) }}#products-section"
                       class="flex-shrink-0 inline-flex items-center gap-1 text-[11px] sm:text-xs font-extrabold text-emerald-700 hover:text-emerald-800 bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 px-3 py-1.5 rounded-full transition">
                        <span>Show All</span>
                    </a>
                @endif
            </div>

            <!-- Centered / Scrollable Circular Category Icons -->
            <div class="overflow-x-auto pb-1 scrollbar-none">
                <div class="flex items-start gap-5 sm:gap-8 md:gap-10 w-fit max-w-full mx-auto px-1 pt-1">
                    @foreach($categories as $cat)
                        @php
                            $isSelected = $selectedCategory && $selectedCategory->id === $cat->id;
                        @endphp
                        <a href="{{ route('home', ['category' => $cat->slug]) }}#products-section"
                           class="group flex flex-col items-center w-20 sm:w-24 md:w-28 flex-shrink-0 focus:outline-hidden">
                            <div class="w-20 h-20 sm:w-24 sm:h-24 md:w-28 md:h-28 rounded-full p-1 bg-white transition-all duration-200 flex items-center justify-center overflow-hidden {{ $isSelected ? 'border-2 border-emerald-600 ring-4 ring-emerald-500/25 shadow-lg scale-[1.03]' : 'border-2 border-slate-200/90 group-hover:border-emerald-500 group-hover:ring-4 group-hover:ring-emerald-500/15 shadow-sm group-hover:shadow-md group-hover:scale-105' }}">
                                <img src="{{ $cat->image_url }}"
                                     alt="{{ $cat->name }}"
                                     loading="eager"
                                     onerror="this.onerror=null;this.src='{{ asset('images/nkd-logo.jpg') }}';"
                                     class="w-full h-full object-cover rounded-full">
                            </div>
                            <span class="mt-2 text-xs sm:text-sm font-extrabold text-center leading-tight line-clamp-2 transition-colors {{ $isSelected ? 'text-emerald-700' : 'text-slate-800 group-hover:text-emerald-700' }}">
                                {{ $cat->name }}
                            </span>
                            @if($isSelected)
                                <span class="mt-1 w-5 h-1 rounded-full bg-emerald-600"></span>
                            @endif
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
    @endif

    <!-- All / Filtered Products Grid (Starts directly from top, newest uploaded first) -->
    <section id="products-section" class="max-w-7xl mx-auto px-2 sm:px-6 lg:px-8 scroll-mt-20">
        <div class="flex items-center justify-between mb-3 sm:mb-5 gap-2">
            <div class="flex items-center gap-2 sm:gap-2.5 min-w-0">
                @if($selectedCategory)
                    <div class="w-9 h-9 sm:w-11 sm:h-11 rounded-full bg-white border-2 border-emerald-500 p-0.5 shadow-xs flex-shrink-0 overflow-hidden">
                        <img src="{{ $selectedCategory->image_url }}"
                             alt="{{ $selectedCategory->name }}"
                             onerror="this.onerror=null;this.src='{{ asset('images/nkd-logo.jpg') }}';"
                             class="w-full h-full object-cover rounded-full">
                    </div>
                @else
                    <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-xl sm:rounded-2xl bg-emerald-600 text-white flex items-center justify-center text-lg sm:text-xl shadow-xs flex-shrink-0">
                        🛍️
                    </div>
                @endif
                <div class="min-w-0">
                    <div class="flex items-center gap-1.5 sm:gap-2 flex-wrap">
                        <h1 class="text-sm sm:text-xl font-black text-slate-900 font-heading leading-tight truncate">
                            {{ $selectedCategory ? $selectedCategory->name . ' — NKD Aquatic Fish' : 'NKD Aquatic Fish — Live Aquarium & Aqua Fish Store' }}
                        </h1>
                        <span class="inline-flex items-center gap-1 bg-emerald-100 text-emerald-800 text-[9px] sm:text-[10px] font-extrabold px-1.5 sm:px-2 py-0.5 rounded-full uppercase tracking-wider border border-emerald-200/60">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-600 animate-pulse"></span>
                            {{ $latestProducts->total() }} {{ Str::plural('Item', $latestProducts->total()) }}
                        </span>
                    </div>
                    <p class="text-[10px] sm:text-xs text-slate-500 truncate mt-0.5 hidden xs:block sm:block">
                        {{ $selectedCategory && $selectedCategory->description ? $selectedCategory->description : 'Latest arrivals shown first — fresh aquatic fish, cosmetics, and daily groceries.' }}
                    </p>
                </div>
            </div>

            @if($selectedCategory)
                <a href="{{ route('home', ['category' => 'all']) }}#products-section" class="flex-shrink-0 text-emerald-700 hover:text-emerald-800 bg-emerald-50 hover:bg-emerald-100 border border-emerald-200/80 text-[11px] sm:text-xs font-extrabold px-2.5 sm:px-3.5 py-1 sm:py-1.5 rounded-xl shadow-2xs transition flex items-center gap-1">
                    <span>All Products</span>
                </a>
            @else
                <a href="{{ route('products.index') }}" class="flex-shrink-0 text-emerald-700 hover:text-emerald-800 bg-emerald-50 hover:bg-emerald-100 border border-emerald-200/80 text-[11px] sm:text-xs font-extrabold px-2.5 sm:px-3.5 py-1 sm:py-1.5 rounded-xl shadow-2xs transition flex items-center gap-1">
                    <span>View All</span>
                    <span>&rarr;</span>
                </a>
            @endif
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-2 sm:gap-4 lg:gap-6">
            @forelse($latestProducts as $prod)
                @include('partials.product-card', ['product' => $prod])
            @empty
                <div class="col-span-full bg-white border border-slate-200 rounded-2xl p-8 text-center space-y-3">
                    <p class="text-xs sm:text-sm text-slate-500 font-semibold">
                        {{ $selectedCategory ? "No products found in {$selectedCategory->name} yet." : 'No products available yet.' }}
                    </p>
                    @if($selectedCategory)
                        <a href="{{ route('home', ['category' => 'all']) }}#products-section" class="inline-flex items-center gap-1 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold px-4 py-2 rounded-xl transition">
                            Show All Products
                        </a>
                    @endif
                </div>
            @endforelse
        </div>

        @if($latestProducts->hasPages())
            <div class="mt-6">
                {{ $latestProducts->links() }}
            </div>
        @endif
    </section>

    <!-- SECTION 2: Recently Viewed (If Available) -->
    @if($recentlyViewed->count() > 0)
    <section class="max-w-7xl mx-auto px-2 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between mb-3 sm:mb-5">
            <div>
                <span class="text-[10px] sm:text-xs font-bold text-slate-400 uppercase tracking-wider">Browsing History</span>
                <h2 class="text-lg sm:text-2xl font-extrabold text-slate-900 font-heading">Recently Viewed Fish</h2>
            </div>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-2 sm:gap-4 lg:gap-6">
            @foreach($recentlyViewed as $prod)
                @include('partials.product-card', ['product' => $prod])
            @endforeach
        </div>
    </section>
    @endif

    <!-- SECTION 3: SEO Brand Overview, Popular Aquarium Fish & Quick FAQ -->
    <section class="max-w-7xl mx-auto px-2 sm:px-6 lg:px-8 pt-2">
        <div class="bg-white rounded-2xl sm:rounded-3xl border border-slate-200/80 shadow-xs p-5 sm:p-8 space-y-6">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                <div class="lg:col-span-7 space-y-3">
                    <span class="inline-flex items-center gap-1.5 bg-emerald-50 text-emerald-800 border border-emerald-200/70 text-[10px] sm:text-xs font-extrabold uppercase tracking-wider px-3 py-1 rounded-full">
                        🐟 NKD Aquatic Fish • Alipurduar, West Bengal
                    </span>
                    <h2 class="text-lg sm:text-2xl font-black text-slate-900 font-heading leading-snug">
                        Buy Live Aquatic Fish, Aqua Fish &amp; Freshwater Aquarium Fish Online at N.K.D Aquatic Fish
                    </h2>
                    <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                        Welcome to <strong>NKD Aquatic Fish (N.K.D Aquatic Fish)</strong> — your trusted online aquarium store in <strong>Alipurduar, West Bengal (736207)</strong> delivering healthy, 14-day quarantined <strong>live aquatic fish</strong> and <strong>ornamental aquarium fish</strong> across India. Whether you are setting up a new home aquarium or expanding a planted fish tank, explore vibrant <strong>Betta Fish</strong>, <strong>Fancy Goldfish</strong>, <strong>Guppy Fish</strong>, <strong>Angelfish</strong>, <strong>Discus</strong>, <strong>Arowana</strong>, <strong>Cichlids</strong>, <strong>Molly</strong>, <strong>Tetra</strong>, and <strong>Koi Fish</strong> packed with pure medical oxygen and backed by our <strong>100% Live Arrival Guarantee</strong>.
                    </p>
                    <div class="flex flex-wrap gap-2 pt-1">
                        <a href="{{ route('products.index') }}" class="text-[11px] sm:text-xs font-bold bg-emerald-50 hover:bg-emerald-100 text-emerald-800 border border-emerald-200/80 px-3 py-1.5 rounded-full transition">
                            All Live Aquarium Fish
                        </a>
                        @foreach($categories as $seoCat)
                            <a href="{{ route('categories.show', $seoCat->slug) }}" class="text-[11px] sm:text-xs font-bold bg-slate-50 hover:bg-emerald-50 text-slate-700 hover:text-emerald-800 border border-slate-200 px-3 py-1.5 rounded-full transition">
                                {{ $seoCat->name }}
                            </a>
                        @endforeach
                        <a href="{{ route('products.offers') }}" class="text-[11px] sm:text-xs font-bold bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200/80 px-3 py-1.5 rounded-full transition">
                            Aquarium Fish Offers
                        </a>
                        <a href="{{ route('page.shipping') }}" class="text-[11px] sm:text-xs font-bold bg-slate-50 hover:bg-emerald-50 text-slate-700 hover:text-emerald-800 border border-slate-200 px-3 py-1.5 rounded-full transition">
                            Live Arrival Guarantee
                        </a>
                    </div>
                </div>

                <div class="lg:col-span-5 bg-slate-50/90 rounded-2xl border border-slate-200/70 p-4 sm:p-5 space-y-3">
                    <h3 class="text-sm sm:text-base font-extrabold text-slate-900 font-heading">
                        Frequently Asked Questions — NKD Aquatic Fish
                    </h3>
                    <div class="divide-y divide-slate-200/80 text-xs">
                        @foreach($homeFaqs as $faq)
                            <details class="py-2.5 group" @if($loop->first) open @endif>
                                <summary class="font-bold text-slate-800 cursor-pointer list-none flex items-center justify-between gap-2 hover:text-emerald-700">
                                    <span>{{ $faq['q'] }}</span>
                                    <span class="text-emerald-600 font-black text-sm flex-shrink-0 group-open:rotate-45 transition-transform">+</span>
                                </summary>
                                <p class="text-slate-600 leading-relaxed mt-1.5 pr-4">
                                    {{ $faq['a'] }}
                                </p>
                            </details>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

</div>
@endsection

