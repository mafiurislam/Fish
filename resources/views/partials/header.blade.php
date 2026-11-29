<header class="sticky top-0 z-30 bg-white/95 backdrop-blur-md border-b border-slate-200/80 shadow-xs max-w-full overflow-hidden"
        x-data="{ mobileSearchOpen: false }">
    @php
        $hdrLogo = \App\Models\StoreSetting::get('store_logo', '/images/nkd-logo.jpg');
        $hdrName = \App\Models\StoreSetting::get('store_name', 'N.K.D Aquatic Fish');
        $hdrTagline = \App\Models\StoreSetting::get('store_tagline', 'Live Ornamental Fish • Alipurduar');
        $hdrPhone = \App\Models\StoreSetting::get('store_phone', '8101606592');
        $hdrWhatsapp = \App\Models\StoreSetting::get('store_whatsapp', '8101606592');
        $cleanHdrWhatsapp = preg_replace('/[^0-9]/', '', $hdrWhatsapp);
        if (strlen($cleanHdrWhatsapp) === 10) $cleanHdrWhatsapp = '91' . $cleanHdrWhatsapp;
        $navCategories = \App\Models\Category::where('is_active', true)->orderBy('sort_order')->take(8)->get();
    @endphp

    <!-- Main Header Bar -->
    <div class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8 py-2.5 sm:py-3.5">
        <div class="flex items-center justify-between gap-2 sm:gap-4">
            
            <!-- Left: Mobile Hamburger Toggle + Brand Logo & Title -->
            <div class="flex items-center gap-2 sm:gap-4 min-w-0 flex-shrink-1">
                <!-- Hamburger Button (Mobile / Tablet) -->
                <button type="button"
                        @click="mobileDrawerOpen = true"
                        aria-label="Open Navigation Menu"
                        class="lg:hidden p-1.5 sm:p-2 -ml-1 text-slate-700 hover:text-emerald-700 hover:bg-slate-100 rounded-xl transition cursor-pointer flex-shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>

                <!-- Brand Logo & Name -->
                <a href="{{ route('home') }}" class="flex items-center gap-2 sm:gap-3 group min-w-0">
                    <img src="{{ $hdrLogo }}" 
                         alt="{{ $hdrName }}" 
                         class="w-9 h-9 sm:w-11 sm:h-11 rounded-full object-cover shadow-sm shadow-emerald-500/20 group-hover:scale-105 transition-transform duration-200 border-2 border-emerald-500 flex-shrink-0">
                    <div class="min-w-0">
                        <div class="flex items-center gap-1.5 min-w-0">
                            <span class="font-extrabold text-base sm:text-xl lg:text-2xl tracking-tight text-slate-900 font-heading truncate">{{ $hdrName }}</span>
                            <span class="inline-block w-2 h-2 rounded-full bg-emerald-500 animate-pulse flex-shrink-0"></span>
                        </div>
                        <span class="hidden sm:block text-[10px] uppercase tracking-wider font-semibold text-slate-500 truncate">{{ $hdrTagline }}</span>
                    </div>
                </a>
            </div>

            <!-- Center: Live Search Bar (Desktop / Large Screens Only) -->
            <div class="hidden lg:block flex-1 max-w-xl mx-4 relative" @click.away="searchResults = []">
                <form action="{{ route('products.index') }}" method="GET" class="relative">
                    <div class="relative flex items-center">
                        <input type="text"
                               name="q"
                               x-model="searchQuery"
                               @input.debounce.300ms="performSearch()"
                               placeholder="Search Betta fish, Goldfish, Guppies, Angelfish, Discus, Koi..."
                               class="w-full bg-slate-100/90 hover:bg-slate-100 focus:bg-white text-slate-900 placeholder:text-slate-400 pl-10 pr-24 py-2.5 rounded-full border border-slate-200 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 text-sm transition outline-hidden"
                               autocomplete="off">
                        <div class="absolute left-3.5 text-slate-400 pointer-events-none">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        </div>
                        <button type="submit" class="absolute right-1.5 bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-1.5 rounded-full text-xs font-semibold shadow-sm transition cursor-pointer">
                            Search
                        </button>
                    </div>
                </form>

                <!-- Search Suggestions Autocomplete Dropdown (Desktop) -->
                <div x-show="searchResults.length > 0"
                     x-cloak
                     class="absolute left-0 right-0 top-full mt-2 bg-white rounded-2xl shadow-xl border border-slate-200/80 overflow-hidden z-50 divide-y divide-slate-100 max-h-96 overflow-y-auto">
                    <div class="px-4 py-2 bg-slate-50 text-[11px] font-bold text-slate-400 uppercase tracking-wider flex justify-between items-center">
                        <span>Matching Products</span>
                        <span x-text="searchResults.length + ' items'"></span>
                    </div>
                    <template x-for="item in searchResults" :key="'desk-' + item.id">
                        <a :href="item.url" class="flex items-center gap-3 p-3 hover:bg-emerald-50/50 transition">
                            <img :src="item.image" :alt="item.name" onerror="this.onerror=null;this.src='/images/placeholders/grocery-default.svg';" class="w-12 h-12 rounded-lg object-contain bg-white border border-slate-100 p-1 flex-shrink-0">
                            <div class="flex-1 min-w-0">
                                <h4 class="text-sm font-semibold text-slate-800 truncate" x-text="item.name"></h4>
                                <div class="flex items-center gap-2 mt-0.5">
                                    <span class="text-xs text-emerald-600 font-bold" x-text="'₹' + item.price"></span>
                                    <span class="text-[11px] text-slate-400" x-text="'per ' + item.unit"></span>
                                    <span x-show="item.category" class="text-[10px] bg-slate-100 text-slate-600 px-1.5 py-0.5 rounded" x-text="item.category"></span>
                                </div>
                            </div>
                            <span class="text-xs text-emerald-600 font-medium">View &rarr;</span>
                        </a>
                    </template>
                </div>
            </div>

            <!-- Right: Action Items (WhatsApp Chat, Login / Account, Basket) -->
            <div class="flex items-center gap-1.5 sm:gap-2.5 flex-shrink-0">
                
                <!-- Quick WhatsApp Chat Icon (Always visible on mobile & desktop) -->
                <a href="https://wa.me/{{ $cleanHdrWhatsapp }}?text=Hello%20NKD%20Aquatic%20Fish,%20I%20want%20to%20order%20live%20fish"
                   target="_blank"
                   rel="noopener noreferrer"
                   title="WhatsApp Order & Support"
                   class="flex items-center gap-1 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200/80 p-2 sm:px-3 sm:py-2 rounded-xl text-xs font-bold transition">
                    <svg class="w-4 h-4 fill-emerald-600 flex-shrink-0" viewBox="0 0 24 24">
                        <path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.312.045-.694.076-2.001-.468-1.579-.655-2.61-2.264-2.688-2.37-.078-.105-.646-.86-.646-1.637 0-.777.407-1.16.551-1.319.144-.159.314-.199.42-.199.106 0 .211.002.302.007.098.005.231-.037.36.273.134.321.46 1.119.5 1.2.04.081.067.177.013.284-.053.107-.08.174-.159.267-.079.093-.166.208-.237.28-.08.081-.163.17-.07.33.093.16.413.682.887 1.104.611.544 1.127.712 1.287.792.16.08.254.067.348-.041.094-.108.402-.468.509-.628.107-.16.213-.134.359-.08.146.054.929.438 1.089.518.16.08.267.12.306.186.039.066.039.384-.105.789z"/>
                    </svg>
                    <span class="hidden sm:inline">হোয়াটসঅ্যাপ</span>
                </a>

                <!-- Customer Account Dropdown or Quick Login -->
                @auth
                    <div class="relative" x-data="{ open: false }" @click.away="open = false">
                        <button @click="open = !open" 
                                type="button"
                                class="flex items-center gap-1.5 text-slate-700 hover:text-emerald-700 p-1.5 sm:p-2 rounded-xl hover:bg-slate-100 transition cursor-pointer">
                            <div class="w-8 h-8 rounded-full bg-emerald-100 text-emerald-800 font-bold text-xs flex items-center justify-center border border-emerald-300">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </div>
                            <div class="hidden xl:block text-left text-xs">
                                <div class="font-bold text-slate-800 truncate max-w-[90px]">{{ auth()->user()->name }}</div>
                                <div class="text-[10px] text-slate-500">My Account</div>
                            </div>
                            <svg class="w-3 h-3 text-slate-400 hidden xl:block" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </button>
                        
                        <div x-show="open" 
                             x-cloak 
                             class="absolute right-0 mt-2 w-52 bg-white rounded-2xl shadow-xl border border-slate-200 py-1.5 z-50 divide-y divide-slate-100">
                            <div class="px-4 py-2.5">
                                <div class="text-xs text-slate-500">Signed in as</div>
                                <div class="text-sm font-bold text-slate-800 truncate">{{ auth()->user()->name }}</div>
                                <div class="text-[11px] text-slate-400 truncate">{{ auth()->user()->email }}</div>
                            </div>
                            <div class="py-1">
                                <a href="{{ route('account.dashboard') }}" class="flex items-center gap-2 px-4 py-2 text-xs text-slate-700 hover:bg-emerald-50 hover:text-emerald-700">
                                    <span>📊</span> Dashboard
                                </a>
                                <a href="{{ route('account.orders') }}" class="flex items-center gap-2 px-4 py-2 text-xs text-slate-700 hover:bg-emerald-50 hover:text-emerald-700">
                                    <span>📦</span> My Orders & Tracking
                                </a>
                                <a href="{{ route('account.addresses') }}" class="flex items-center gap-2 px-4 py-2 text-xs text-slate-700 hover:bg-emerald-50 hover:text-emerald-700">
                                    <span>📍</span> Saved Addresses
                                </a>
                                <a href="{{ route('account.wishlist') }}" class="flex items-center gap-2 px-4 py-2 text-xs text-slate-700 hover:bg-emerald-50 hover:text-emerald-700">
                                    <span>❤️</span> Wishlist
                                </a>
                                @if(auth()->user()->isStaff())
                                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2 px-4 py-2 text-xs font-bold text-emerald-800 bg-emerald-50 hover:bg-emerald-100">
                                        <span>🛡️</span> Store Admin Panel
                                    </a>
                                @endif
                            </div>
                            <div class="py-1">
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="w-full text-left flex items-center gap-2 px-4 py-2 text-xs text-rose-600 hover:bg-rose-50 cursor-pointer">
                                        <span>🚪</span> Logout
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @else
                    <button type="button" 
                            onclick="openQuickLoginModal()" 
                            class="flex items-center gap-1 text-slate-700 hover:text-emerald-700 px-2 sm:px-3 py-2 rounded-xl hover:bg-slate-100 transition text-xs font-semibold cursor-pointer">
                        <svg class="w-5 h-5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        <span class="hidden sm:inline">লগইন</span>
                    </button>
                @endauth

                <!-- Shopping Basket Trigger Button -->
                <button type="button"
                        @click="cartDrawerOpen = true"
                        class="flex items-center gap-1.5 sm:gap-2 bg-emerald-600 hover:bg-emerald-700 text-white px-2.5 sm:px-3.5 py-2 sm:py-2.5 rounded-xl sm:rounded-2xl shadow-sm hover:shadow-md transition cursor-pointer">
                    <div class="relative">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                        <span x-show="cartCount > 0"
                              x-text="cartCount"
                              class="absolute -top-2 -right-2 bg-amber-400 text-slate-950 font-black text-[9px] w-4 h-4 rounded-full flex items-center justify-center ring-2 ring-emerald-600 animate-pulse">
                        </span>
                    </div>
                    <div class="hidden md:block text-left text-xs leading-tight">
                        <div class="font-extrabold" x-text="'₹' + cartSubtotal">₹0.00</div>
                    </div>
                </button>
            </div>

        </div>
    </div>

    <!-- Mobile Dedicated Full-Width Search Bar (Visible on mobile/tablet below top bar) -->
    <div class="block lg:hidden px-3 sm:px-6 pb-2.5 pt-0 relative" @click.away="searchResults = []">
        <form action="{{ route('products.index') }}" method="GET" class="relative w-full">
            <div class="relative flex items-center">
                <input type="text"
                       name="q"
                       x-model="searchQuery"
                       @input.debounce.300ms="performSearch()"
                       placeholder="মাছ খুঁজুন (Betta, Goldfish, Guppy, Discus...)"
                       class="w-full bg-slate-100 hover:bg-slate-100/90 focus:bg-white text-slate-900 placeholder:text-slate-400 pl-9 pr-20 py-2 rounded-full border border-slate-200 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 text-xs sm:text-sm transition outline-hidden"
                       autocomplete="off">
                <div class="absolute left-3 text-slate-400 pointer-events-none">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>
                <button type="submit" class="absolute right-1 bg-emerald-600 hover:bg-emerald-700 text-white px-3 py-1 rounded-full text-xs font-bold shadow-xs transition cursor-pointer">
                    খুঁজুন
                </button>
            </div>
        </form>

        <!-- Search Suggestions Autocomplete Dropdown (Mobile) -->
        <div x-show="searchResults.length > 0"
             x-cloak
             class="absolute left-3 right-3 top-full mt-1 bg-white rounded-2xl shadow-2xl border border-slate-200 overflow-hidden z-50 divide-y divide-slate-100 max-h-80 overflow-y-auto">
            <div class="px-4 py-2 bg-slate-50 text-[11px] font-bold text-slate-400 uppercase tracking-wider flex justify-between items-center">
                <span>সার্চ ফলাফল</span>
                <span x-text="searchResults.length + ' টি প্রোডাক্ট'"></span>
            </div>
            <template x-for="item in searchResults" :key="'mob-' + item.id">
                <a :href="item.url" class="flex items-center gap-3 p-3 hover:bg-emerald-50/50 transition">
                    <img :src="item.image" :alt="item.name" onerror="this.onerror=null;this.src='/images/placeholders/grocery-default.svg';" class="w-10 h-10 rounded-lg object-contain bg-white border border-slate-100 p-1 flex-shrink-0">
                    <div class="flex-1 min-w-0">
                        <h4 class="text-xs font-semibold text-slate-800 truncate" x-text="item.name"></h4>
                        <div class="flex items-center gap-2 mt-0.5">
                            <span class="text-xs text-emerald-600 font-bold" x-text="'₹' + item.price"></span>
                            <span class="text-[10px] text-slate-400" x-text="'per ' + item.unit"></span>
                            <span x-show="item.category" class="text-[9px] bg-slate-100 text-slate-600 px-1 rounded" x-text="item.category"></span>
                        </div>
                    </div>
                    <span class="text-xs text-emerald-600 font-medium">&rarr;</span>
                </a>
            </template>
        </div>
    </div>

    <!-- Secondary Category Navigation Bar (Horizontal Scrollable Chips) -->
    <div class="bg-white border-t border-slate-100 overflow-x-auto no-scrollbar scrollbar-none py-1.5 px-3 sm:px-6 lg:px-8">
        <div class="flex items-center space-x-2 sm:space-x-4 text-xs font-semibold whitespace-nowrap text-slate-600">
            <a href="{{ route('products.index') }}" 
               class="px-3 py-1 rounded-full transition flex items-center gap-1 {{ request()->routeIs('products.index') && !request()->filled('category') ? 'bg-emerald-600 text-white font-bold shadow-xs' : 'bg-slate-100 hover:bg-slate-200 text-slate-700' }}">
                <span>🐟</span> All Species
            </a>
            @if(isset($navCategories) && $navCategories->count() > 0)
                @foreach($navCategories as $cat)
                    <a href="{{ route('categories.show', $cat->slug) }}" 
                       class="px-3 py-1 rounded-full transition flex items-center gap-1 {{ request()->is('categories/' . $cat->slug . '*') ? 'bg-emerald-600 text-white font-bold shadow-xs' : 'bg-slate-100 hover:bg-slate-200 text-slate-700' }}">
                        <span>🐠</span> {{ $cat->name }}
                    </a>
                @endforeach
            @else
                <a href="{{ route('categories.show', 'betta-fish') }}" class="px-3 py-1 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-700">🐠 Betta Fish</a>
                <a href="{{ route('categories.show', 'goldfish') }}" class="px-3 py-1 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-700">🐡 Goldfish</a>
                <a href="{{ route('categories.show', 'guppy-fish') }}" class="px-3 py-1 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-700">🐠 Guppies</a>
                <a href="{{ route('categories.show', 'angelfish') }}" class="px-3 py-1 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-700">🐟 Angelfish</a>
            @endif
            <a href="{{ route('products.offers') }}" class="px-3 py-1 rounded-full bg-rose-50 text-rose-700 border border-rose-200/80 hover:bg-rose-100 font-bold transition flex items-center gap-1">
                <span class="text-xs">🔥</span> Hot Deals
            </a>
        </div>
    </div>

    <!-- Mobile Slide-over Navigation Drawer -->
    <div x-show="mobileDrawerOpen" 
         x-cloak 
         class="fixed inset-0 z-50 overflow-hidden lg:hidden"
         role="dialog" 
         aria-modal="true">
        
        <!-- Backdrop Overlay with Fade Animation -->
        <div x-show="mobileDrawerOpen"
             x-transition:enter="ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             @click="mobileDrawerOpen = false"
             class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity"></div>

        <div class="fixed inset-y-0 left-0 max-w-full flex">
            <!-- Slide-over Drawer Panel -->
            <div x-show="mobileDrawerOpen"
                 x-transition:enter="transform transition ease-in-out duration-300"
                 x-transition:enter-start="-translate-x-full"
                 x-transition:enter-end="translate-x-0"
                 x-transition:leave="transform transition ease-in-out duration-200"
                 x-transition:leave-start="translate-x-0"
                 x-transition:leave-end="-translate-x-full"
                 class="w-80 max-w-[85vw] bg-white h-full shadow-2xl flex flex-col justify-between overflow-y-auto">
                
                <div>
                    <!-- Drawer Header -->
                    <div class="p-4 bg-gradient-to-r from-emerald-800 to-teal-900 text-white flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <img src="{{ $hdrLogo }}" alt="{{ $hdrName }}" class="w-10 h-10 rounded-full border-2 border-emerald-400 object-cover shadow-sm">
                            <div class="min-w-0">
                                <h3 class="font-extrabold text-base tracking-tight font-heading truncate">{{ $hdrName }}</h3>
                                <p class="text-[10px] text-emerald-200 truncate">100% Live Arrival Guarantee</p>
                            </div>
                        </div>
                        <button type="button" 
                                @click="mobileDrawerOpen = false"
                                aria-label="Close menu"
                                class="w-8 h-8 rounded-full bg-white/20 hover:bg-white/30 text-white flex items-center justify-center text-lg leading-none transition cursor-pointer">
                            &times;
                        </button>
                    </div>

                    <!-- Quick Support Call & WhatsApp Action Buttons in Drawer -->
                    <div class="grid grid-cols-2 gap-2 p-3 bg-emerald-50/70 border-b border-emerald-100">
                        <a href="tel:{{ $hdrPhone }}" class="flex items-center justify-center gap-1.5 bg-white text-emerald-800 font-bold text-xs py-2 px-3 rounded-xl border border-emerald-200 shadow-2xs">
                            <span>📞</span> <span>Call Now</span>
                        </a>
                        <a href="https://wa.me/{{ $cleanHdrWhatsapp }}?text=Hello%20NKD%20Aquatic%20Fish" target="_blank" class="flex items-center justify-center gap-1.5 bg-[#25D366] text-white font-bold text-xs py-2 px-3 rounded-xl shadow-2xs">
                            <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24"><path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.312.045-.694.076-2.001-.468-1.579-.655-2.61-2.264-2.688-2.37-.078-.105-.646-.86-.646-1.637 0-.777.407-1.16.551-1.319.144-.159.314-.199.42-.199.106 0 .211.002.302.007.098.005.231-.037.36.273.134.321.46 1.119.5 1.2.04.081.067.177.013.284-.053.107-.08.174-.159.267-.079.093-.166.208-.237.28-.08.081-.163.17-.07.33.093.16.413.682.887 1.104.611.544 1.127.712 1.287.792.16.08.254.067.348-.041.094-.108.402-.468.509-.628.107-.16.213-.134.359-.08.146.054.929.438 1.089.518.16.08.267.12.306.186.039.066.039.384-.105.789z"/></svg>
                            <span>হোয়াটসঅ্যাপ</span>
                        </a>
                    </div>

                    <!-- Navigation Links Section -->
                    <div class="p-3 space-y-1">
                        <div class="px-3 py-1.5 text-[10px] font-extrabold text-slate-400 uppercase tracking-wider">
                            প্রধান মেনু
                        </div>

                        <a href="{{ route('home') }}" 
                           @click="mobileDrawerOpen = false"
                           class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs font-bold transition {{ request()->routeIs('home') ? 'bg-emerald-50 text-emerald-700' : 'text-slate-700 hover:bg-slate-50' }}">
                            <span class="text-base">🏠</span>
                            <span>হোমপেজ (Home)</span>
                        </a>

                        <a href="{{ route('products.index') }}" 
                           @click="mobileDrawerOpen = false"
                           class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs font-bold transition {{ request()->routeIs('products.index') && !request()->filled('category') ? 'bg-emerald-50 text-emerald-700' : 'text-slate-700 hover:bg-slate-50' }}">
                            <span class="text-base">🐟</span>
                            <span>সমস্ত লাইভ মাছ (All Species)</span>
                        </a>

                        <a href="{{ route('products.offers') }}" 
                           @click="mobileDrawerOpen = false"
                           class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs font-bold text-rose-700 hover:bg-rose-50 transition">
                            <span class="text-base">🔥</span>
                            <span>আজকের হট ডিল ও অফার</span>
                            <span class="ml-auto bg-rose-100 text-rose-700 text-[10px] px-2 py-0.5 rounded-full font-black">HOT</span>
                        </a>

                        <button type="button"
                                @click="mobileDrawerOpen = false; cartDrawerOpen = true;"
                                class="w-full flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs font-bold text-slate-700 hover:bg-slate-50 transition text-left cursor-pointer">
                            <span class="text-base">🛍️</span>
                            <span>আমার শপিং বাস্কেট</span>
                            <span x-show="cartCount > 0" x-text="cartCount + ' items'" class="ml-auto bg-amber-400 text-slate-900 font-extrabold text-[10px] px-2 py-0.5 rounded-full"></span>
                        </button>

                        <!-- Dynamic Fish Categories Sub-list -->
                        <div class="pt-2">
                            <div class="px-3 py-1.5 text-[10px] font-extrabold text-slate-400 uppercase tracking-wider flex items-center justify-between">
                                <span>মাছের ক্যাটাগরি</span>
                                <a href="{{ route('products.index') }}" class="text-emerald-600 hover:underline text-[10px]">সব দেখুন</a>
                            </div>

                            <div class="space-y-0.5">
                                @if(isset($navCategories) && $navCategories->count() > 0)
                                    @foreach($navCategories as $nc)
                                        <a href="{{ route('categories.show', $nc->slug) }}" 
                                           @click="mobileDrawerOpen = false"
                                           class="flex items-center justify-between px-3 py-2 rounded-xl text-xs text-slate-700 hover:bg-emerald-50 hover:text-emerald-700 transition">
                                            <span class="flex items-center gap-2.5">
                                                <span>🐠</span>
                                                <span class="font-medium">{{ $nc->name }}</span>
                                            </span>
                                            <span class="text-[10px] text-slate-400 font-bold">&rarr;</span>
                                        </a>
                                    @endforeach
                                @else
                                    <a href="{{ route('categories.show', 'betta-fish') }}" @click="mobileDrawerOpen = false" class="flex items-center px-3 py-2 text-xs text-slate-700 hover:bg-slate-50">🐠 Show Betta Fish</a>
                                    <a href="{{ route('categories.show', 'goldfish') }}" @click="mobileDrawerOpen = false" class="flex items-center px-3 py-2 text-xs text-slate-700 hover:bg-slate-50">🐡 Fancy Goldfish</a>
                                    <a href="{{ route('categories.show', 'guppy-fish') }}" @click="mobileDrawerOpen = false" class="flex items-center px-3 py-2 text-xs text-slate-700 hover:bg-slate-50">🐠 Colorful Guppies</a>
                                    <a href="{{ route('categories.show', 'angelfish') }}" @click="mobileDrawerOpen = false" class="flex items-center px-3 py-2 text-xs text-slate-700 hover:bg-slate-50">🐟 Majestic Angelfish</a>
                                @endif
                            </div>
                        </div>

                        <!-- Customer Account & Order Tracking -->
                        <div class="pt-2 border-t border-slate-100 mt-2">
                            <div class="px-3 py-1.5 text-[10px] font-extrabold text-slate-400 uppercase tracking-wider">
                                একাউন্ট ও সার্ভিস
                            </div>

                            @auth
                                <a href="{{ route('account.dashboard') }}" 
                                   @click="mobileDrawerOpen = false"
                                   class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs font-bold text-slate-700 hover:bg-slate-50 transition">
                                    <span class="text-base">👤</span>
                                    <span>আমার ড্যাশবোর্ড ({{ auth()->user()->name }})</span>
                                </a>
                                <a href="{{ route('account.orders') }}" 
                                   @click="mobileDrawerOpen = false"
                                   class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs font-bold text-slate-700 hover:bg-slate-50 transition">
                                    <span class="text-base">📦</span>
                                    <span>আমার অর্ডার ও ট্র্যাকিং</span>
                                </a>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="w-full flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs font-bold text-rose-600 hover:bg-rose-50 transition text-left cursor-pointer">
                                        <span class="text-base">🚪</span>
                                        <span>লগআউট (Logout)</span>
                                    </button>
                                </form>
                            @else
                                <button type="button" 
                                        onclick="openQuickLoginModal();" 
                                        @click="mobileDrawerOpen = false;"
                                        class="w-full flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs font-bold text-emerald-700 bg-emerald-50 hover:bg-emerald-100 transition text-left cursor-pointer">
                                    <span class="text-base">🔐</span>
                                    <span>কাস্টমার লগইন (নাম ও ফোন)</span>
                                </button>
                            @endauth

                            <a href="{{ route('page.shipping') }}" 
                               @click="mobileDrawerOpen = false"
                               class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs font-bold text-slate-700 hover:bg-slate-50 transition">
                                <span class="text-base">✈️</span>
                                <span>লাইভ অ্যারাইভাল গ্যারান্টি ও ডেলিভারি</span>
                            </a>

                            <a href="{{ route('page.contact') }}" 
                               @click="mobileDrawerOpen = false"
                               class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs font-bold text-slate-700 hover:bg-slate-50 transition">
                                <span class="text-base">💬</span>
                                <span>সাপোর্ট ও যোগাযোগ</span>
                            </a>

                            <!-- Admin Panel Link -->
                            <a href="{{ route('admin.login') }}" 
                               @click="mobileDrawerOpen = false"
                               class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs font-bold text-amber-800 bg-amber-50 hover:bg-amber-100 transition">
                                <span class="text-base">🛡️</span>
                                <span>স্টোর অ্যাডমিন ড্যাশবোর্ড</span>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Drawer Footer -->
                <div class="p-4 bg-slate-50 border-t border-slate-200/80 text-[11px] text-slate-500 space-y-1">
                    <p class="font-bold text-slate-800">{{ $hdrName }}</p>
                    <p>📍 Alipurduar, West Bengal - 736207</p>
                    <p>📞 হেল্পলাইন: {{ $hdrPhone }}</p>
                </div>

            </div>
        </div>
    </div>
</header>
