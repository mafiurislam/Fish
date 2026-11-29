@props(['product'])

@php
    $defaultVariant = $product->variants->firstWhere('is_default', true) ?? $product->variants->first();
    $initialPrice = $defaultVariant ? (float)$defaultVariant->price : (float)$product->base_price;
    $initialCompare = $defaultVariant && $defaultVariant->compare_price ? (float)$defaultVariant->compare_price : (float)$product->compare_price;
    $initialVariantId = $defaultVariant ? $defaultVariant->id : 'null';
    $initialUnitLabel = $defaultVariant ? $defaultVariant->unit_label : $product->base_unit;
    $hasVariants = $product->variants->count() > 1;
@endphp

<div class="bg-white rounded-2xl shadow-xs hover:shadow-lg hover:-translate-y-0.5 transition-all duration-300 p-2 sm:p-3.5 flex flex-col justify-between group relative overflow-hidden max-w-full"
     x-data="{
         quantity: 1,
         selectedVariantId: {{ $initialVariantId }},
         selectedWeightKg: {{ $defaultVariant && $product->is_loose_weight ? $defaultVariant->unit_multiplier : 'null' }},
         currentPrice: {{ $initialPrice }},
         comparePrice: {{ $initialCompare ? $initialCompare : 'null' }},
         unitLabel: '{{ $initialUnitLabel }}',
         variants: {{ json_encode($product->variants->map(function($v) {
             return [
                 'id' => $v->id,
                 'name' => $v->name,
                 'unit_label' => $v->unit_label,
                 'price' => (float)$v->price,
                 'compare_price' => $v->compare_price ? (float)$v->compare_price : null,
                 'unit_multiplier' => (float)$v->unit_multiplier,
             ];
         })) }},
         switchVariant(vId) {
             const v = this.variants.find(item => item.id == vId);
             if (v) {
                 this.selectedVariantId = v.id;
                 this.currentPrice = v.price;
                 this.comparePrice = v.compare_price;
                 this.unitLabel = v.unit_label;
                 this.selectedWeightKg = v.unit_multiplier;
             }
         }
     }">

    <!-- Top Badges & Wishlist Button -->
    <div class="flex items-start justify-between relative z-10 gap-1">
        <div class="flex flex-col gap-1 min-w-0">
            @if($product->discount_percentage)
                <span class="inline-block bg-rose-50 text-rose-700 border border-rose-200/90 font-black text-[9px] uppercase tracking-wider px-1.5 py-0.5 rounded-md shadow-2xs w-max">
                    {{ $product->discount_percentage }}% OFF
                </span>
            @endif

            @if($product->is_todays_offer)
                <span class="inline-block bg-amber-50 text-amber-800 border border-amber-200 font-extrabold text-[9px] px-1.5 py-0.5 rounded-md shadow-2xs w-max">
                    Deal
                </span>
            @elseif($product->is_best_seller)
                <span class="inline-block bg-emerald-50 text-emerald-800 border border-emerald-200 font-extrabold text-[9px] px-1.5 py-0.5 rounded-md shadow-2xs w-max">
                    Best Seller
                </span>
            @endif
        </div>

        <button type="button"
                onclick="toggleWishlistAjax({{ $product->id }}, this)"
                aria-label="Add to wishlist"
                class="w-7 h-7 sm:w-8 sm:h-8 rounded-full bg-slate-50/80 hover:bg-rose-50 border border-slate-200/70 flex items-center justify-center text-slate-400 hover:text-rose-500 transition shadow-2xs flex-shrink-0">
            <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
            </svg>
        </button>
    </div>

    <!-- Product Image -->
    <a href="{{ route('products.show', $product->slug) }}" class="block my-1.5 overflow-hidden rounded-xl bg-slate-50/70 p-2 aspect-square flex items-center justify-center transition">
        <img src="{{ $product->main_image_url }}"
             alt="{{ $product->name }}"
             loading="lazy"
             onerror="this.onerror=null;this.src='{{ asset('images/placeholders/grocery-default.svg') }}';"
             class="w-full h-full object-contain group-hover:scale-105 transition-transform duration-300">
    </a>

    <!-- Product Details -->
    <div class="flex-1 flex flex-col justify-between">
        <div>
            <!-- Category & Freshness Tag -->
            <div class="flex items-center justify-between text-[10px] text-slate-400 font-medium mb-0.5 gap-1">
                <span class="truncate">{{ $product->category?->name ?? 'Fresh' }}</span>
                @if($product->freshness_info)
                    <span class="text-emerald-700 text-[9px] font-bold bg-emerald-50 px-1.5 py-0.2 rounded flex-shrink-0">✨ Fresh</span>
                @endif
            </div>

            <!-- Product Title -->
            <a href="{{ route('products.show', $product->slug) }}" class="block text-xs sm:text-sm font-bold text-slate-800 hover:text-emerald-700 transition line-clamp-2 leading-tight font-heading min-h-[2rem]">
                {{ $product->name }}
            </a>
        </div>

        <div>
            <!-- Variant Selector / Loose Weight Options -->
            @if($hasVariants)
                <div class="mt-1.5 relative">
                    <select @change="switchVariant($event.target.value)"
                            style="-webkit-appearance: none !important; -moz-appearance: none !important; appearance: none !important; background-image: none !important;"
                            class="w-full bg-slate-50 hover:bg-slate-100 border border-slate-200/90 text-[11px] font-bold text-slate-800 rounded-lg py-1 px-2 pr-6 focus:ring-1 focus:ring-emerald-500 focus:bg-white outline-hidden cursor-pointer truncate appearance-none transition">
                        <template x-for="v in variants" :key="v.id">
                            <option :value="v.id" :selected="v.id == selectedVariantId" x-text="v.name + ' - ₹' + v.price"></option>
                        </template>
                    </select>
                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-2 text-black" aria-hidden="true">
                        <svg class="w-3 h-3 text-black" fill="none" stroke="#000000" stroke-width="2.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </div>
                </div>
            @else
                <div class="mt-1.5 flex items-center">
                    <span class="inline-flex items-center px-2 py-0.5 rounded-md bg-slate-100 text-slate-700 text-[11px] font-bold" x-text="unitLabel"></span>
                </div>
            @endif
        </div>
    </div>

    <!-- Price Display Row -->
    <div class="mt-2.5 pt-1.5 flex items-center justify-between gap-1 border-t border-slate-100">
        <div class="flex flex-col min-w-0">
            <div class="flex items-baseline gap-1">
                <span class="text-sm sm:text-base font-black text-slate-900 leading-tight" x-text="'₹' + currentPrice.toFixed(0)"></span>
                <span class="text-[10px] text-slate-400 line-through leading-tight font-medium" x-show="comparePrice && comparePrice > currentPrice" x-text="'₹' + (comparePrice ? comparePrice.toFixed(0) : '')"></span>
            </div>
            <span class="text-[9px] font-bold text-emerald-600 block mt-0.5 leading-none truncate" x-show="comparePrice && comparePrice > currentPrice">
                Save ₹<span x-text="(comparePrice - currentPrice).toFixed(0)"></span>
            </span>
        </div>

        <!-- Optional Quick Add to Cart icon -->
        <button type="button"
                @click="addToCartAjax({{ $product->id }}, selectedVariantId, selectedWeightKg, 1, $el)"
                title="কার্টে যোগ করুন"
                class="w-7 h-7 sm:w-8 sm:h-8 rounded-lg bg-slate-100 hover:bg-emerald-50 text-slate-600 hover:text-emerald-700 flex items-center justify-center transition border border-slate-200/70 shadow-2xs flex-shrink-0 cursor-pointer">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
        </button>
    </div>

    <!-- Two Dedicated Order Buttons: WhatsApp Order Now & Direct Order Now -->
    <div class="mt-2 pt-1 flex flex-col sm:flex-row gap-1.5 w-full">
        <!-- 1. WhatsApp Order Now Button -->
        <button type="button"
                @click="triggerWhatsAppOrder({{ $product->id }}, selectedVariantId, 1)"
                title="হোয়াটসঅ্যাপে অর্ডার করুন"
                class="flex-1 bg-[#25D366] hover:bg-[#20bd5a] active:scale-95 text-white font-extrabold text-[11px] py-1.5 px-2 rounded-xl shadow-xs hover:shadow-md transition-all duration-150 flex items-center justify-center gap-1 cursor-pointer">
            <svg class="w-3.5 h-3.5 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24">
                <path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.312.045-.694.076-2.001-.468-1.579-.655-2.61-2.264-2.688-2.37-.078-.105-.646-.86-.646-1.637 0-.777.407-1.16.551-1.319.144-.159.314-.199.42-.199.106 0 .211.002.302.007.098.005.231-.037.36.273.134.321.46 1.119.5 1.2.04.081.067.177.013.284-.053.107-.08.174-.159.267-.079.093-.166.208-.237.28-.08.081-.163.17-.07.33.093.16.413.682.887 1.104.611.544 1.127.712 1.287.792.16.08.254.067.348-.041.094-.108.402-.468.509-.628.107-.16.213-.134.359-.08.146.054.929.438 1.089.518.16.08.267.12.306.186.039.066.039.384-.105.789z"/>
            </svg>
            <span class="truncate">হোয়াটসঅ্যাপ</span>
        </button>

        <!-- 2. Direct Order Now Button -->
        <button type="button"
                @click="triggerDirectOrder({{ $product->id }}, selectedVariantId, 1, {{ json_encode($product->name) }}, currentPrice, {{ json_encode($product->main_image_url) }}, unitLabel)"
                title="সরাসরি অর্ডার করুন"
                class="flex-1 bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-700 hover:to-teal-700 active:scale-95 text-white font-extrabold text-[11px] py-1.5 px-2 rounded-xl shadow-xs hover:shadow-md transition-all duration-150 flex items-center justify-center gap-1 cursor-pointer">
            <svg class="w-3.5 h-3.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z"/>
            </svg>
            <span class="truncate">অর্ডার নাও</span>
        </button>
    </div>

</div>
