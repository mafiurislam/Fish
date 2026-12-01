@extends('layouts.app')

@section('title', 'N.K.D Aquatic Fish - Premium Live Aquatic Fish Online Store')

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

    <!-- All Products Grid (Starts directly from top, newest uploaded first) -->
    <section class="max-w-7xl mx-auto px-2 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between mb-3 sm:mb-5">
            <div class="flex items-center gap-2 sm:gap-2.5 min-w-0">
                <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-xl sm:rounded-2xl bg-emerald-600 text-white flex items-center justify-center text-lg sm:text-xl shadow-xs flex-shrink-0">
                    🐟
                </div>
                <div class="min-w-0">
                    <div class="flex items-center gap-1.5 sm:gap-2 flex-wrap">
                        <h2 class="text-sm sm:text-xl font-black text-slate-900 font-heading leading-tight truncate">
                            All Live Aquatic Fish
                        </h2>
                        <span class="inline-flex items-center gap-1 bg-emerald-100 text-emerald-800 text-[9px] sm:text-[10px] font-extrabold px-1.5 sm:px-2 py-0.5 rounded-full uppercase tracking-wider border border-emerald-200/60">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-600 animate-pulse"></span>
                            100% Live Arrival Guaranteed
                        </span>
                    </div>
                    <p class="text-[10px] sm:text-xs text-slate-500 truncate mt-0.5 hidden xs:block sm:block">
                        Latest arrivals shown first — healthy, conditioned live aquarium fish.
                    </p>
                </div>
            </div>
            <a href="{{ route('products.index') }}" class="flex-shrink-0 text-emerald-700 hover:text-emerald-800 bg-emerald-50 hover:bg-emerald-100 border border-emerald-200/80 text-[11px] sm:text-xs font-extrabold px-2.5 sm:px-3.5 py-1 sm:py-1.5 rounded-xl shadow-2xs transition flex items-center gap-1">
                <span>View All</span>
                <span>&rarr;</span>
            </a>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-2 sm:gap-4 lg:gap-6">
            @forelse($latestProducts as $prod)
                @include('partials.product-card', ['product' => $prod])
            @empty
                <div class="col-span-full bg-white border border-slate-200 rounded-2xl p-8 text-center text-xs text-slate-400">
                    No products available yet.
                </div>
            @endforelse
        </div>

        @if($latestProducts->hasPages())
            <div class="mt-6">
                {{ $latestProducts->links() }}
            </div>
        @endif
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
                    <h2 class="text-sm sm:text-xl font-black text-slate-900 font-heading leading-tight truncate">Today's Deals &amp; Savings</h2>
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

    <!-- SECTION 3: Recently Viewed (If Available) -->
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

