@extends('layouts.app')

@section('title', 'N.K.D Aquatic Fish - Premium Live Aquatic Fish Online Store')

@section('content')
<div class="space-y-6 sm:space-y-10 pb-16">

    <!-- Hero Banner Slider -->
    <section class="max-w-7xl mx-auto px-2 sm:px-6 lg:px-8 pt-2 sm:pt-6">
        <div class="relative overflow-hidden rounded-3xl shadow-xl border border-slate-200/80 bg-slate-950 group"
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
                         'button_text' => $b->button_text ?: 'Shop Now',
                         'button_link' => $b->button_link ?: '/products',
                         'bg_gradient' => $b->bg_gradient ?? 'from-emerald-800 to-teal-950',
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
                     }, 5000);
                 }
             }"
             @mouseenter="paused = true"
             @mouseleave="paused = false">

            <!-- Slides Container -->
            <div class="relative w-full h-[210px] sm:h-[300px] md:h-[380px] lg:h-[440px] overflow-hidden">
                <template x-for="(slide, index) in slides" :key="slide.id || index">
                    <div x-show="activeSlide === index"
                         x-transition:enter="transition-opacity duration-700 ease-in-out"
                         x-transition:enter-start="opacity-0 scale-[1.01]"
                         x-transition:enter-end="opacity-100 scale-100"
                         x-transition:leave="transition-opacity duration-500 ease-in-out absolute inset-0"
                         x-transition:leave-start="opacity-100 scale-100"
                         x-transition:leave-end="opacity-0 scale-[0.99]"
                         class="absolute inset-0 w-full h-full">

                        <a :href="slide.button_link" class="block w-full h-full relative overflow-hidden focus:outline-none">
                            <!-- Full-Width Responsive Banner Image -->
                            <img :src="slide.image_url"
                                 :alt="slide.title"
                                 class="w-full h-full object-cover object-center transition-transform duration-700 ease-out group-hover:scale-[1.01] block"
                                 style="width: 100% !important; min-width: 100%;"
                                 loading="eager">

                            <!-- Floating Content Overlay across mobile, tablet & desktop -->
                            <div class="absolute inset-0 z-20 flex flex-col justify-end p-4 sm:p-6 md:p-8 bg-gradient-to-t from-black/85 via-black/35 to-transparent pointer-events-none">
                                <div class="max-w-xl space-y-1 sm:space-y-2 pointer-events-auto">
                                    <span x-show="slide.badge"
                                          x-text="slide.badge"
                                          class="inline-block bg-emerald-500/95 text-white font-bold text-[10px] sm:text-xs px-2.5 py-0.5 sm:px-3 sm:py-1 rounded-full shadow-xs tracking-wide"></span>
                                    <h2 x-text="slide.title"
                                        class="text-sm sm:text-2xl md:text-3xl font-extrabold text-white font-heading drop-shadow-md leading-tight line-clamp-2"></h2>
                                    <p x-show="slide.subtitle"
                                       x-text="slide.subtitle"
                                       class="text-[11px] sm:text-xs md:text-sm text-slate-200 line-clamp-1 sm:line-clamp-2 drop-shadow-xs max-w-lg hidden sm:block"></p>
                                    <div class="pt-1 sm:pt-1.5">
                                        <span class="inline-flex items-center gap-1.5 bg-white text-slate-900 font-extrabold text-[10px] sm:text-xs px-3.5 py-1.5 sm:px-5 sm:py-2.5 rounded-full shadow-lg hover:bg-emerald-600 hover:text-white transition duration-200 border border-white/40">
                                            <span x-text="slide.button_text"></span>
                                            <span>&rarr;</span>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                </template>
            </div>

            <!-- Previous / Next Controls -->
            <button type="button"
                    @click="prev()"
                    aria-label="Previous banner"
                    class="absolute left-3 top-1/2 -translate-y-1/2 z-30 w-10 h-10 sm:w-12 sm:h-12 rounded-full bg-black/40 hover:bg-black/70 text-white backdrop-blur-md border border-white/20 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-all duration-300 hover:scale-110 shadow-lg cursor-pointer">
                <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7" />
                </svg>
            </button>
            <button type="button"
                    @click="next()"
                    aria-label="Next banner"
                    class="absolute right-3 top-1/2 -translate-y-1/2 z-30 w-10 h-10 sm:w-12 sm:h-12 rounded-full bg-black/40 hover:bg-black/70 text-white backdrop-blur-md border border-white/20 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-all duration-300 hover:scale-110 shadow-lg cursor-pointer">
                <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7" />
                </svg>
            </button>

            <!-- Slide Dots -->
            <div class="absolute bottom-3 sm:bottom-4 left-0 right-0 flex justify-center items-center gap-2 z-30">
                <template x-for="(slide, index) in slides" :key="'dot-' + index">
                    <button type="button"
                            @click="activeSlide = index"
                            :aria-label="'Go to slide ' + (index + 1)"
                            class="h-2 rounded-full transition-all duration-300 cursor-pointer shadow-xs"
                            :class="activeSlide === index ? 'w-8 bg-emerald-400' : 'w-2.5 bg-white/50 hover:bg-white/80'"></button>
                </template>
            </div>

        </div>
    </section>

    <!-- Category Circular Icons Grid (Round Circles with Name Underneath) -->
    <section class="max-w-7xl mx-auto px-2 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between mb-4 sm:mb-6">
            <div>
                <span class="text-[10px] sm:text-xs font-bold text-emerald-600 uppercase tracking-wider flex items-center gap-1">
                    <span>✨</span> <span>Explore Categories</span>
                </span>
                <h2 class="text-lg sm:text-2xl font-extrabold text-slate-900 font-heading">Shop By Category</h2>
            </div>
            <a href="{{ route('products.index') }}" class="text-emerald-700 hover:text-emerald-800 text-xs font-bold flex items-center gap-1 hover:underline bg-emerald-50 hover:bg-emerald-100 px-3 py-1.5 rounded-xl border border-emerald-200/60 transition">
                <span>View All Fish</span>
                <span>&rarr;</span>
            </a>
        </div>

        <div class="grid grid-cols-3 sm:grid-cols-4 md:grid-cols-6 lg:grid-cols-8 gap-3 sm:gap-6 justify-items-center">
            @foreach($categories as $category)
                <a href="{{ route('categories.show', $category->slug) }}"
                   class="group flex flex-col items-center text-center cursor-pointer transition-transform duration-200 hover:-translate-y-1 w-full max-w-[110px]">
                    
                    <!-- Round Circle Image Container -->
                    <div class="w-20 h-20 sm:w-24 sm:h-24 md:w-26 md:h-26 rounded-full border-2 border-emerald-500/40 group-hover:border-emerald-600 ring-4 ring-emerald-50 group-hover:ring-emerald-200/80 p-1 bg-white shadow-sm group-hover:shadow-xl transition-all duration-300 flex items-center justify-center overflow-hidden flex-shrink-0 relative">
                        <img src="{{ $category->image_url }}"
                             alt="{{ $category->name }}"
                             class="w-full h-full object-cover rounded-full group-hover:scale-110 transition-transform duration-500"
                             onerror="this.onerror=null; this.src='{{ asset('images/placeholders/grocery-default.svg') }}';">
                    </div>

                    <!-- Category Name Underneath Circle -->
                    <span class="text-xs sm:text-xs font-extrabold text-slate-800 mt-2 sm:mt-2.5 line-clamp-1 group-hover:text-emerald-700 transition font-heading text-center leading-tight">
                        {{ $category->name }}
                    </span>
                    
                    <!-- Products Count -->
                    <span class="text-[10px] text-slate-400 font-medium mt-0.5">
                        {{ $category->products_count }} items
                    </span>
                </a>
            @endforeach
        </div>
    </section>

    <!-- SECTION 1: Show Grade Betta Fish & Exotics -->
    <section class="max-w-7xl mx-auto px-2 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between mb-3 sm:mb-5">
            <div class="flex items-center gap-2 sm:gap-2.5 min-w-0">
                <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-xl sm:rounded-2xl bg-emerald-600 text-white flex items-center justify-center text-lg sm:text-xl shadow-xs flex-shrink-0">
                    🐠
                </div>
                <div class="min-w-0">
                    <div class="flex items-center gap-1.5 sm:gap-2 flex-wrap">
                        <h2 class="text-sm sm:text-xl font-black text-slate-900 font-heading leading-tight truncate">
                            Show Grade Betta Fish
                        </h2>
                        <span class="inline-flex items-center gap-1 bg-emerald-100 text-emerald-800 text-[9px] sm:text-[10px] font-extrabold px-1.5 sm:px-2 py-0.5 rounded-full uppercase tracking-wider border border-emerald-200/60">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-600 animate-pulse"></span>
                            100% Live Arrival Guaranteed
                        </span>
                    </div>
                    <p class="text-[10px] sm:text-xs text-slate-500 truncate mt-0.5 hidden xs:block sm:block">
                        Hand-selected show bettas, fully conditioned with vibrant finnage and health.
                    </p>
                </div>
            </div>
            <a href="{{ route('categories.show', 'betta-fish') }}" class="flex-shrink-0 text-emerald-700 hover:text-emerald-800 bg-emerald-50 hover:bg-emerald-100 border border-emerald-200/80 text-[11px] sm:text-xs font-extrabold px-2.5 sm:px-3.5 py-1 sm:py-1.5 rounded-xl shadow-2xs transition flex items-center gap-1">
                <span>View All</span>
                <span>&rarr;</span>
            </a>
        </div>

        <!-- Product Cards Grid -->
        <div class="grid grid-cols-2 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-2 sm:gap-4 lg:gap-6">
            @foreach($freshVegetables as $prod)
                @include('partials.product-card', ['product' => $prod])
            @endforeach
        </div>
    </section>

    <!-- SECTION 2: Today's Deals & Hot Offers -->
    @if($todaysOffers->count() > 0)
    <section class="max-w-7xl mx-auto px-2 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between mb-3 sm:mb-5">
            <div class="flex items-center gap-2 sm:gap-2.5 min-w-0">
                <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-xl sm:rounded-2xl bg-rose-500 text-white flex items-center justify-center text-lg sm:text-xl shadow-xs flex-shrink-0">
                    🔥
                </div>
                <div class="min-w-0">
                    <h2 class="text-sm sm:text-xl font-black text-slate-900 font-heading leading-tight truncate">Today's Deals & Savings</h2>
                    <p class="text-[10px] sm:text-xs text-slate-500 truncate hidden xs:block sm:block">Special discounts and flash deals for today only.</p>
                </div>
            </div>
            <a href="{{ route('products.offers') }}" class="flex-shrink-0 text-rose-700 hover:text-rose-800 bg-rose-50 hover:bg-rose-100 border border-rose-200/80 text-[11px] sm:text-xs font-extrabold px-2.5 sm:px-3.5 py-1 sm:py-1.5 rounded-xl shadow-2xs transition flex items-center gap-1">
                <span>View All</span>
                <span>&rarr;</span>
            </a>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-2 sm:gap-4 lg:gap-6">
            @foreach($todaysOffers as $prod)
                @include('partials.product-card', ['product' => $prod])
            @endforeach
        </div>
    </section>
    @endif

    <!-- Middle Promotional Banner -->
    <section class="max-w-7xl mx-auto px-2 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-3 sm:gap-6">
            
            <div class="rounded-2xl sm:rounded-3xl bg-gradient-to-tr from-amber-500 via-orange-600 to-amber-700 p-5 sm:p-8 text-white relative overflow-hidden shadow-lg flex flex-col justify-between min-h-[190px] sm:min-h-[220px]">
                <div class="relative z-10 max-w-sm space-y-2">
                    <span class="bg-white/20 text-amber-100 text-[10px] font-extrabold uppercase px-2.5 py-1 rounded-full backdrop-blur-xs">Japanese Pond Jewels</span>
                    <h3 class="text-2xl font-extrabold font-heading">Authentic Nishikigoi Koi Fish</h3>
                    <p class="text-xs text-amber-100">Living jewels for garden ponds and high-flow aquariums with certified vibrant patterns.</p>
                </div>
                <div class="relative z-10 pt-4">
                    <a href="{{ route('categories.show', 'koi-fish') }}" class="inline-block bg-white text-slate-900 font-bold text-xs px-5 py-2.5 rounded-xl shadow-md hover:bg-amber-50 transition">
                        Explore Koi Fish &rarr;
                    </a>
                </div>
                <div class="absolute -right-4 -bottom-4 w-36 h-36 rounded-2xl overflow-hidden shadow-2xl rotate-6 border-2 border-white/30 pointer-events-none">
                    <img src="{{ asset('images/products/kohaku-koi.jpg') }}" alt="Kohaku Koi Fish" class="w-full h-full object-cover">
                </div>
            </div>

            <div class="rounded-2xl sm:rounded-3xl bg-gradient-to-tr from-blue-600 via-indigo-700 to-slate-800 p-5 sm:p-8 text-white relative overflow-hidden shadow-lg flex flex-col justify-between min-h-[190px] sm:min-h-[220px]">
                <div class="relative z-10 max-w-sm space-y-2">
                    <span class="bg-white/20 text-blue-100 text-[10px] font-extrabold uppercase px-2.5 py-1 rounded-full backdrop-blur-xs">Apex Dragon Fish</span>
                    <h3 class="text-2xl font-extrabold font-heading">Prestige Asian Arowanas</h3>
                    <p class="text-xs text-blue-100">Majestic high-back, golden, and chili red arowana specimens with microchip certificates.</p>
                </div>
                <div class="relative z-10 pt-4">
                    <a href="{{ route('categories.show', 'arowana-fish') }}" class="inline-block bg-white text-slate-900 font-bold text-xs px-5 py-2.5 rounded-xl shadow-md hover:bg-blue-50 transition">
                        View Arowanas &rarr;
                    </a>
                </div>
                <div class="absolute -right-4 -bottom-4 w-36 h-36 rounded-2xl overflow-hidden shadow-2xl -rotate-6 border-2 border-white/30 pointer-events-none">
                    <img src="{{ asset('images/products/super-red-arowana.jpg') }}" alt="Super Red Arowana" class="w-full h-full object-cover">
                </div>
            </div>

        </div>
    </section>

    <!-- SECTION 3: Fresh Fruits -> Fancy Goldfish & Guppies -->
    <section class="max-w-7xl mx-auto px-2 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between mb-3 sm:mb-5">
            <div class="flex items-center gap-2 sm:gap-2.5 min-w-0">
                <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-xl sm:rounded-2xl bg-amber-500 text-white flex items-center justify-center text-lg sm:text-xl shadow-xs flex-shrink-0">
                    🐡
                </div>
                <div class="min-w-0">
                    <h2 class="text-sm sm:text-xl font-black text-slate-900 font-heading leading-tight truncate">Fancy Goldfish & Colorful Guppies</h2>
                    <p class="text-[10px] sm:text-xs text-slate-500 truncate hidden xs:block sm:block">Red Cap Orandas, Ranchu, Ryukin, and high-grade colorful fancy guppies.</p>
                </div>
            </div>
            <a href="{{ route('categories.show', 'goldfish') }}" class="flex-shrink-0 text-amber-700 hover:text-amber-800 bg-amber-50 hover:bg-amber-100 border border-amber-200/80 text-[11px] sm:text-xs font-extrabold px-2.5 sm:px-3.5 py-1 sm:py-1.5 rounded-xl shadow-2xs transition flex items-center gap-1">
                <span>View All</span>
                <span>&rarr;</span>
            </a>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-2 sm:gap-4 lg:gap-6">
            @foreach($freshFruits as $prod)
                @include('partials.product-card', ['product' => $prod])
            @endforeach
        </div>
    </section>

    <!-- SECTION 4: Schooling Tetras & Majestic Angelfish -->
    <section class="max-w-7xl mx-auto px-2 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between mb-3 sm:mb-5">
            <div class="flex items-center gap-2 sm:gap-2.5 min-w-0">
                <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-xl sm:rounded-2xl bg-indigo-600 text-white flex items-center justify-center text-lg sm:text-xl shadow-xs flex-shrink-0">
                    🌿
                </div>
                <div class="min-w-0">
                    <h2 class="text-sm sm:text-xl font-black text-slate-900 font-heading leading-tight truncate">Schooling Tetras & Majestic Angelfish</h2>
                    <p class="text-[10px] sm:text-xs text-slate-500 truncate hidden xs:block sm:block">Vibrant Neon Tetras, Cardinal Tetras, and graceful Veil Angelfish for planted aquariums.</p>
                </div>
            </div>
            <a href="{{ route('categories.show', 'tetra-fish') }}" class="flex-shrink-0 text-indigo-700 hover:text-indigo-800 bg-indigo-50 hover:bg-indigo-100 border border-indigo-200/80 text-[11px] sm:text-xs font-extrabold px-2.5 sm:px-3.5 py-1 sm:py-1.5 rounded-xl shadow-2xs transition flex items-center gap-1">
                <span>View All</span>
                <span>&rarr;</span>
            </a>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-2 sm:gap-4 lg:gap-6">
            @foreach($dailyEssentials as $prod)
                @include('partials.product-card', ['product' => $prod])
            @endforeach
        </div>
    </section>

    <!-- SECTION 5: Best Sellers -->
    <section class="max-w-7xl mx-auto px-2 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between mb-3 sm:mb-5">
            <div class="flex items-center gap-2 sm:gap-2.5 min-w-0">
                <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-xl sm:rounded-2xl bg-emerald-700 text-white flex items-center justify-center text-lg sm:text-xl shadow-xs flex-shrink-0">
                    ⭐
                </div>
                <div class="min-w-0">
                    <h2 class="text-sm sm:text-xl font-black text-slate-900 font-heading leading-tight truncate">Most Popular Aquarium Fish</h2>
                    <p class="text-[10px] sm:text-xs text-slate-500 truncate hidden xs:block sm:block">Customer favorites loved by hobbyists across India.</p>
                </div>
            </div>
            <a href="{{ route('products.index') }}" class="flex-shrink-0 text-emerald-700 hover:text-emerald-800 bg-emerald-50 hover:bg-emerald-100 border border-emerald-200/80 text-[11px] sm:text-xs font-extrabold px-2.5 sm:px-3.5 py-1 sm:py-1.5 rounded-xl shadow-2xs transition flex items-center gap-1">
                <span>View All</span>
                <span>&rarr;</span>
            </a>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-2 sm:gap-4 lg:gap-6">
            @foreach($bestSellers as $prod)
                @include('partials.product-card', ['product' => $prod])
            @endforeach
        </div>
    </section>

    <!-- SECTION 6: Recently Viewed (If Available) -->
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

</div>
@endsection

