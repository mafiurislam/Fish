<header class="sticky top-0 z-30 bg-white/95 backdrop-blur-md border-b border-slate-200/80 shadow-xs">
    @php
        $hdrLogo = \App\Models\StoreSetting::get('store_logo', '/images/nkd-logo.jpg');
        $hdrName = \App\Models\StoreSetting::get('store_name', 'N.K.D Aquatic Fish');
        $hdrTagline = \App\Models\StoreSetting::get('store_tagline', 'Live Ornamental Fish • Alipurduar');
        $navCategories = \App\Models\Category::where('is_active', true)->orderBy('sort_order')->take(8)->get();
    @endphp
    <!-- Main Header Bar -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3.5">
        <div class="flex items-center justify-between gap-4">
            
            <!-- Logo & Brand -->
            <div class="flex items-center gap-6">
                <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                    <img src="{{ $hdrLogo }}" alt="{{ $hdrName }}" class="w-12 h-12 rounded-full object-cover shadow-md shadow-emerald-500/20 group-hover:scale-105 transition-transform duration-200 border-2 border-emerald-500 flex-shrink-0">
                    <div>
                        <div class="flex items-center gap-1.5">
                            <span class="font-extrabold text-xl sm:text-2xl tracking-tight text-slate-900 font-heading">{{ $hdrName }}</span>
                            <span class="inline-block w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                        </div>
                        <span class="hidden sm:block text-[10px] uppercase tracking-wider font-semibold text-slate-500">{{ $hdrTagline }}</span>
                    </div>
                </a>

            </div>

            <!-- Live Search Bar with Suggestions -->
            <div class="flex-1 max-w-xl relative" @click.away="searchResults = []">
                <form action="{{ route('products.index') }}" method="GET" class="relative">
                    <div class="relative flex items-center">
                        <input type="text"
                               name="q"
                               x-model="searchQuery"
                               @input.debounce.300ms="performSearch()"
                               placeholder="Search Betta fish, Goldfish, Guppies, Angelfish, Discus, Koi..."
                               class="w-full bg-slate-100/80 hover:bg-slate-100 focus:bg-white text-slate-900 placeholder:text-slate-400 pl-10 pr-24 py-2.5 rounded-full border border-slate-200 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 text-sm transition outline-hidden"
                               autocomplete="off">
                        <div class="absolute left-3.5 text-slate-400 pointer-events-none">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        </div>
                        <button type="submit" class="absolute right-1.5 bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-1.5 rounded-full text-xs font-semibold shadow-sm transition">
                            Search
                        </button>
                    </div>
                </form>

                <!-- Search Suggestions Autocomplete Dropdown -->
                <div x-show="searchResults.length > 0"
                     x-cloak
                     class="absolute left-0 right-0 top-full mt-2 bg-white rounded-2xl shadow-xl border border-slate-200/80 overflow-hidden z-50 divide-y divide-slate-100 max-h-96 overflow-y-auto">
                    <div class="px-4 py-2 bg-slate-50 text-[11px] font-bold text-slate-400 uppercase tracking-wider flex justify-between items-center">
                        <span>Matching Products</span>
                        <span x-text="searchResults.length + ' items'"></span>
                    </div>
                    <template x-for="item in searchResults" :key="item.id">
                        <a :href="item.url" class="flex items-center gap-3 p-3 hover:bg-emerald-50/50 transition">
                            <img :src="item.image" :alt="item.name" onerror="this.onerror=null;this.src='/images/placeholders/grocery-default.svg';" class="w-12 h-12 rounded-lg object-contain bg-white border border-slate-100 p-1">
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

            <!-- Header Action Items: Account, Wishlist, Basket -->
            <div class="flex items-center space-x-2 sm:space-x-3">
                
                <!-- Customer Account Dropdown -->
                @auth
                    <div class="relative" x-data="{ open: false }" @click.away="open = false">
                        <button @click="open = !open" class="flex items-center gap-2 text-slate-700 hover:text-emerald-700 p-2 rounded-xl hover:bg-slate-100 transition">
                            <div class="w-8 h-8 rounded-full bg-emerald-100 text-emerald-800 font-bold text-xs flex items-center justify-center border border-emerald-300">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </div>
                            <div class="hidden xl:block text-left text-xs">
                                <div class="font-bold text-slate-800 truncate max-w-[100px]">{{ auth()->user()->name }}</div>
                                <div class="text-[10px] text-slate-500">My Account</div>
                            </div>
                            <svg class="w-3 h-3 text-slate-400 hidden xl:block" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </button>
                        
                        <div x-show="open" x-cloak class="absolute right-0 mt-2 w-52 bg-white rounded-2xl shadow-xl border border-slate-200 py-1.5 z-50 divide-y divide-slate-100">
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
                                    <button type="submit" class="w-full text-left flex items-center gap-2 px-4 py-2 text-xs text-rose-600 hover:bg-rose-50">
                                        <span>🚪</span> Logout
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @else
                    <button type="button" 
                            onclick="openQuickLoginModal()" 
                            class="flex items-center gap-1.5 text-slate-700 hover:text-emerald-700 px-3 py-2 rounded-xl hover:bg-slate-100 transition text-xs font-semibold cursor-pointer">
                        <svg class="w-5 h-5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        <span class="hidden sm:inline">লগইন</span>
                    </button>
                @endauth

                <!-- Wishlist Icon -->
                @auth
                    <a href="{{ route('account.wishlist') }}" class="hidden sm:flex items-center justify-center w-10 h-10 rounded-xl text-slate-600 hover:text-rose-600 hover:bg-rose-50 border border-slate-200/80 transition relative" title="Wishlist">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                    </a>
                @endauth

                <!-- Shopping Basket Trigger Button -->
                <button type="button"
                        @click="cartDrawerOpen = true"
                        class="flex items-center gap-2.5 bg-emerald-600 hover:bg-emerald-700 text-white px-3 sm:px-4 py-2 sm:py-2.5 rounded-2xl shadow-md shadow-emerald-600/20 hover:shadow-lg hover:shadow-emerald-600/30 transition-all duration-200 group">
                    <div class="relative">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                        <span x-show="cartCount > 0"
                              x-text="cartCount"
                              class="absolute -top-2 -right-2 bg-amber-400 text-slate-950 font-black text-[10px] w-4 h-4 rounded-full flex items-center justify-center ring-2 ring-emerald-600 animate-bounce">
                        </span>
                    </div>
                    <div class="hidden sm:block text-left text-xs leading-tight">
                        <div class="font-extrabold" x-text="'₹' + cartSubtotal">₹0.00</div>
                        <div class="text-[10px] text-emerald-100">My Basket</div>
                    </div>
                </button>
            </div>

        </div>
    </div>

    <!-- Secondary Category Navigation Bar (Dynamic from Database) -->
    <div class="bg-white border-t border-slate-100 overflow-x-auto scrollbar-none py-2 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto flex items-center space-x-6 text-xs font-semibold whitespace-nowrap text-slate-600">
            <a href="{{ route('products.index') }}" class="hover:text-emerald-600 transition {{ request()->routeIs('products.index') && !request()->filled('category') ? 'text-emerald-600 border-b-2 border-emerald-600 pb-0.5' : '' }}">
                All Fish & Species
            </a>
            @if(isset($navCategories) && $navCategories->count() > 0)
                @foreach($navCategories as $cat)
                    <a href="{{ route('categories.show', $cat->slug) }}" class="hover:text-emerald-600 transition flex items-center gap-1 {{ request()->is('categories/' . $cat->slug . '*') ? 'text-emerald-600 font-bold border-b-2 border-emerald-600 pb-0.5' : '' }}">
                        <span>🐠</span> {{ $cat->name }}
                    </a>
                @endforeach
            @else
                <a href="{{ route('categories.show', 'betta-fish') }}" class="hover:text-emerald-600 transition flex items-center gap-1 {{ request()->is('categories/betta-fish*') ? 'text-emerald-600 font-bold' : '' }}">
                    <span>🐠</span> Betta Fish
                </a>
                <a href="{{ route('categories.show', 'goldfish') }}" class="hover:text-emerald-600 transition flex items-center gap-1 {{ request()->is('categories/goldfish*') ? 'text-emerald-600 font-bold' : '' }}">
                    <span>🐡</span> Goldfish
                </a>
                <a href="{{ route('categories.show', 'guppy-fish') }}" class="hover:text-emerald-600 transition flex items-center gap-1 {{ request()->is('categories/guppy-fish*') ? 'text-emerald-600 font-bold' : '' }}">
                    <span>🐠</span> Guppies
                </a>
                <a href="{{ route('categories.show', 'angelfish') }}" class="hover:text-emerald-600 transition flex items-center gap-1 {{ request()->is('categories/angelfish*') ? 'text-emerald-600 font-bold' : '' }}">
                    <span>🐟</span> Angelfish
                </a>
                <a href="{{ route('categories.show', 'discus-fish') }}" class="hover:text-emerald-600 transition flex items-center gap-1 {{ request()->is('categories/discus-fish*') ? 'text-emerald-600 font-bold' : '' }}">
                    <span>🐠</span> Discus Fish
                </a>
            @endif
            <a href="{{ route('products.offers') }}" class="text-rose-600 hover:text-rose-700 transition flex items-center gap-1 font-bold ml-auto">
                <span class="bg-rose-100 text-rose-700 text-[10px] px-1.5 py-0.5 rounded-full">HOT</span>
                Today's Deals
            </a>
        </div>
    </div>
</header>
