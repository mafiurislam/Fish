<!DOCTYPE html>
<html lang="en-IN" class="h-full bg-slate-50 text-slate-800 overflow-x-hidden max-w-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @include('partials.seo-head')

    <!-- Google Fonts: Plus Jakarta Sans & Outfit -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Styles & Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="/css/upi-payment.css?v=20261205c">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
        }
        h1, h2, h3, h4, .font-heading {
            font-family: 'Outfit', 'Plus Jakarta Sans', system-ui, sans-serif;
        }
        [x-cloak] { display: none !important; }
        
        /* Custom scrollbar for modern feel */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #f1f5f9;
        }
        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 4px;
        }
        /* Universal suppression of duplicate/native select arrows across all browsers */
        select.appearance-none,
        select {
            -webkit-appearance: none !important;
            -moz-appearance: none !important;
            appearance: none !important;
            background-image: none !important;
        }
        select::-ms-expand {
            display: none !important;
        }
    </style>
    @stack('styles')
</head>
<body class="flex flex-col min-h-screen bg-slate-50 selection:bg-emerald-500 selection:text-white pb-20 lg:pb-0 overflow-x-hidden max-w-full relative"
      x-data="{
          mobileDrawerOpen: false,
          cartDrawerOpen: false,
          pincodeModalOpen: false,
          currentPincode: '{{ session('user_pincode', '736207') }}',
          currentArea: '{{ session('user_area', 'Alipurduar, West Bengal') }}',
          cartCount: {{ \App\Models\Cart::current()->items_count }},
          cartSubtotal: {{ \App\Models\Cart::current()->subtotal }},
          searchQuery: '',
          searchResults: [],
          searchLoading: false,
          performSearch() {
              if (this.searchQuery.length < 2) {
                  this.searchResults = [];
                  return;
              }
              this.searchLoading = true;
              fetch('/api/search-suggestions?q=' + encodeURIComponent(this.searchQuery))
                  .then(r => r.json())
                  .then(data => {
                      this.searchResults = data.suggestions || [];
                      this.searchLoading = false;
                  })
                  .catch(() => { this.searchLoading = false; });
          }
      }">

    <!-- Top Announcement Bar -->
    @php
        $annPhone = \App\Models\StoreSetting::get('store_phone', '8101606592');
        $annWhatsapp = \App\Models\StoreSetting::get('store_whatsapp', '8101606592');
        $cleanAnnWhatsapp = preg_replace('/[^0-9]/', '', $annWhatsapp);
        if (strlen($cleanAnnWhatsapp) === 10) $cleanAnnWhatsapp = '91' . $cleanAnnWhatsapp;
    @endphp
    <div class="hidden sm:block bg-gradient-to-r from-emerald-800 via-emerald-700 to-teal-800 text-white text-xs sm:text-sm py-2 px-4 shadow-sm border-b border-emerald-600/30">
        <div class="max-w-7xl mx-auto flex items-center justify-between">
            <div class="flex items-center space-x-3 truncate">
                <span class="inline-flex items-center bg-emerald-500/30 px-2 py-0.5 rounded-full text-emerald-200 font-semibold text-[11px] tracking-wide uppercase">
                    ✈️ Live Arrival Guarantee
                </span>
                <span class="truncate font-medium text-emerald-50">
                    Free Insulated Oxygen Shipping on all orders above ₹999 | 100% Live Arrival Guarantee
                </span>
            </div>
            <div class="hidden md:flex items-center space-x-4 text-emerald-100 text-xs font-medium">
                <a href="tel:{{ $annPhone }}" class="hover:text-white transition flex items-center gap-1.5">
                    <span>📞</span> Call: <strong class="text-white font-bold">{{ $annPhone }}</strong>
                </a>
                <span class="text-emerald-500">•</span>
                <a href="https://wa.me/{{ $cleanAnnWhatsapp }}" target="_blank" class="hover:text-emerald-300 transition flex items-center gap-1.5 font-bold text-emerald-300">
                    <span>💬</span> WhatsApp: <strong class="text-white font-bold">{{ $annWhatsapp }}</strong>
                </a>
                <span class="text-emerald-500">•</span>
                <a href="{{ route('page.contact') }}" class="hover:text-white transition">Support</a>
                @auth
                    @if(auth()->user()->isStaff())
                        <span class="text-emerald-500">•</span>
                        <a href="{{ route('admin.dashboard') }}" class="text-amber-300 font-bold hover:underline flex items-center gap-1">
                            <span>🛡️</span> Admin Panel
                        </a>
                    @endif
                @endauth
            </div>
        </div>
    </div>

    <!-- Main Navigation Header -->
    @include('partials.header')

    <!-- Global Dynamic Notification Toast (Mobile & Desktop Responsive) -->
    <div x-data="{
             show: false,
             message: '',
             type: 'warning',
             timer: null,
             init() {
                 window.showNotificationToast = (msg, toastType = 'warning') => {
                     this.message = msg;
                     this.type = toastType;
                     this.show = true;
                     if (this.timer) clearTimeout(this.timer);
                     this.timer = setTimeout(() => { this.show = false; }, 6000);
                 };
                 window.showToast = window.showNotificationToast;
             }
         }"
         x-cloak
         x-show="show"
         x-transition:enter="transition ease-out duration-300 transform"
         x-transition:enter-start="-translate-y-8 opacity-0 scale-95"
         x-transition:enter-end="translate-y-0 opacity-100 scale-100"
         x-transition:leave="transition ease-in duration-200 transform"
         x-transition:leave-start="translate-y-0 opacity-100 scale-100"
         x-transition:leave-end="-translate-y-8 opacity-0 scale-95"
         class="fixed top-4 inset-x-3 sm:inset-x-auto sm:right-6 sm:max-w-md z-50 pointer-events-auto"
         role="alert">
        <div class="flex items-start gap-3 p-4 rounded-2xl shadow-2xl border text-xs sm:text-sm backdrop-blur-md transition-all duration-200"
             :class="{
                 'bg-amber-50/98 border-amber-300 text-amber-950 shadow-amber-900/15': type === 'warning',
                 'bg-rose-50/98 border-rose-300 text-rose-950 shadow-rose-900/15': type === 'error',
                 'bg-emerald-50/98 border-emerald-300 text-emerald-950 shadow-emerald-900/15': type === 'success',
                 'bg-slate-900/98 border-slate-700 text-white shadow-black/25': type === 'info'
             }">
            <div class="text-xl flex-shrink-0 mt-0.5" x-text="type === 'warning' ? '⚠️' : (type === 'error' ? '🚫' : (type === 'success' ? '✅' : 'ℹ️'))"></div>
            <div class="flex-1 font-bold leading-snug tracking-tight" x-text="message"></div>
            <button type="button" @click="show = false" class="text-slate-400 hover:text-slate-700 font-extrabold text-lg leading-none p-1 -mr-1 -mt-1 cursor-pointer transition">
                &times;
            </button>
        </div>
    </div>

    <!-- Flash Notifications -->
    @include('partials.flash-messages')

    <!-- Main Page Content -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- Slide-over Cart Drawer -->
    @include('partials.cart-drawer')

    <!-- PIN Code Checker Modal -->
    @include('partials.pincode-modal')

    <!-- Quick Login Modal & Direct Order Modal -->
    @include('partials.quick-login-modal')
    @include('partials.direct-order-modal')

    <!-- Global Footer -->
    @include('partials.footer')

    <!-- Mobile Bottom App Bar -->
    <nav class="lg:hidden fixed bottom-0 left-0 right-0 z-40 bg-white/95 backdrop-blur-md border-t border-slate-200/90 shadow-2xl py-1.5 px-3 pb-[calc(env(safe-area-inset-bottom,0px)+0.5rem)]">
        <div class="flex items-center justify-around max-w-lg mx-auto">
            <a href="{{ route('home') }}" class="flex flex-col items-center py-1 text-[11px] {{ request()->routeIs('home') ? 'text-emerald-600 font-extrabold' : 'text-slate-500 hover:text-slate-700' }}">
                <svg class="w-5 h-5 mb-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                <span>Home</span>
            </a>
            <a href="{{ route('products.index') }}" class="flex flex-col items-center py-1 text-[11px] {{ request()->routeIs('products.index') ? 'text-emerald-600 font-extrabold' : 'text-slate-500 hover:text-slate-700' }}">
                <span class="text-base leading-none mb-0.5">🐟</span>
                <span>All Fish</span>
            </a>
            <a href="{{ route('products.offers') }}" class="flex flex-col items-center py-1 text-[11px] {{ request()->routeIs('products.offers') ? 'text-rose-600 font-extrabold' : 'text-slate-500 hover:text-slate-700' }}">
                <span class="text-base leading-none mb-0.5">🔥</span>
                <span>Offers</span>
            </a>
            <button type="button" @click="cartDrawerOpen = true" class="flex flex-col items-center py-1 text-[11px] text-slate-700 relative cursor-pointer">
                <div class="relative">
                    <svg class="w-5 h-5 mb-0.5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                    <span x-show="cartCount > 0" x-text="cartCount" class="absolute -top-1 -right-2 bg-amber-400 text-slate-950 font-black text-[9px] w-4 h-4 rounded-full flex items-center justify-center ring-2 ring-white animate-pulse"></span>
                </div>
                <span>Basket</span>
            </button>
            <button type="button" @click="mobileDrawerOpen = true" class="flex flex-col items-center py-1 text-[11px] text-slate-600 hover:text-emerald-700 cursor-pointer">
                <svg class="w-5 h-5 mb-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                <span>Menu</span>
            </button>
        </div>
    </nav>

    <!-- Floating WhatsApp Button (Number: 8101606592) -->
    <aside class="fixed bottom-20 lg:bottom-6 right-4 sm:right-6 z-40 flex items-center group pointer-events-auto" aria-label="WhatsApp Support">
        <a href="https://wa.me/918101606592?text=Hello%20NKD%20Aquatic%20Fish,%20I%20am%20interested%20in%20your%20fish"
           target="_blank"
           rel="noopener noreferrer"
           class="relative flex items-center bg-[#25D366] hover:bg-[#20ba59] text-white p-3 sm:px-4 sm:py-3 rounded-full shadow-2xl hover:shadow-emerald-600/50 transition-all duration-300 hover:scale-105 group border-2 border-white/90"
           title="Chat with us on WhatsApp: 8101606592">
            <!-- Pulsing Ring -->
            <span class="absolute -inset-0.5 rounded-full bg-[#25D366] opacity-75 animate-ping group-hover:opacity-0 pointer-events-none"></span>
            
            <!-- WhatsApp SVG Icon -->
            <svg class="w-6 h-6 sm:w-7 sm:h-7 fill-current relative z-10 flex-shrink-0" viewBox="0 0 24 24">
                <path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.711 2.598 2.669-.699c.967.566 1.768.88 2.791.88 3.182 0 5.768-2.587 5.768-5.766.001-3.187-2.575-5.766-5.768-5.766zm9.969 5.766c0 5.514-4.486 10-10 10-1.823 0-3.529-.491-5.002-1.346l-5.998 1.571 1.602-5.851c-.966-1.536-1.602-3.327-1.602-4.374 0-5.514 4.486-10 10-10s10 4.486 10 10z"/>
            </svg>

            <!-- Expandable label with Number on larger screens -->
            <span class="relative z-10 hidden sm:flex flex-col ml-2.5 text-left leading-tight pr-1">
                <span class="text-[10px] font-bold uppercase tracking-wider text-emerald-950/80">WhatsApp Care</span>
                <span class="text-xs font-black text-white tracking-wide">8101606592</span>
            </span>
        </a>
    </aside>

    <!-- Global JS helpers for adding to cart & wishlist via AJAX with toasts -->
    <script>
        window.addToCartAjax = function(productId, variantId = null, weightKg = null, quantity = 1, buttonElement = null) {
            let originalContent = '';
            if (buttonElement) {
                originalContent = buttonElement.innerHTML;
                buttonElement.disabled = true;
                buttonElement.innerHTML = '<span class="inline-block animate-spin mr-1">⌛</span> Adding...';
            }

            fetch('/cart/add', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    product_id: productId,
                    variant_id: variantId,
                    weight_kg: weightKg,
                    quantity: quantity
                })
            })
            .then(res => res.json())
            .then(data => {
                if (buttonElement) {
                    buttonElement.disabled = false;
                    buttonElement.innerHTML = originalContent;
                }
                if (data.success) {
                    // Update Alpine state
                    if (window.Alpine) {
                        const rootEl = document.querySelector('[x-data]');
                        if (rootEl && rootEl._x_dataStack) {
                            const stack = rootEl._x_dataStack[0];
                            stack.cartCount = data.summary.items_count;
                            stack.cartSubtotal = data.summary.subtotal;
                            stack.cartDrawerOpen = true; // Slide open cart drawer for rich instant feedback
                        }
                    }
                    // Refresh cart drawer contents if drawer exists
                    if (window.refreshCartDrawer) {
                        window.refreshCartDrawer();
                    }
                } else {
                    if (window.showNotificationToast) {
                        window.showNotificationToast(data.message || 'Could not add product to cart.', 'warning');
                    } else {
                        alert(data.message || 'Could not add product to cart.');
                    }
                }
            })
            .catch(err => {
                if (buttonElement) {
                    buttonElement.disabled = false;
                    buttonElement.innerHTML = originalContent;
                }
                console.error(err);
            });
        };

        window.toggleWishlistAjax = function(productId, btnEl = null) {
            fetch('/api/wishlist/toggle', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ product_id: productId })
            })
            .then(res => {
                if (res.status === 401) {
                    window.location.href = '{{ route("login") }}';
                    return;
                }
                return res.json();
            })
            .then(data => {
                if (!data) return;
                if (btnEl) {
                    if (data.in_wishlist) {
                        btnEl.classList.add('text-rose-500', 'fill-rose-500');
                        btnEl.classList.remove('text-slate-400');
                    } else {
                        btnEl.classList.remove('text-rose-500', 'fill-rose-500');
                        btnEl.classList.add('text-slate-400');
                    }
                }
            });
        };
    </script>
    <script>
        window.isCustomerLoggedIn = {{ auth()->check() ? 'true' : 'false' }};
        window.currentUser = {
            id: {{ auth()->id() ?? 'null' }},
            name: {!! json_encode(auth()->user()?->name ?? '') !!},
            phone: {!! json_encode(auth()->user()?->phone ?? '') !!}
        };
        window.NKD_UPI_CONFIG = {!! json_encode(\App\Support\UpiConfig::frontendConfig()) !!};
    </script>
    @if(\App\Support\UpiPaymentVerifier::isRazorpayLiveEnabled())
        <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
    @endif
    <script src="/js/qrcode.min.js?v=20261205c"></script>
    <script src="/js/upi-qr.js?v=20261205c"></script>
    <script src="/js/order-handler.js?v=20261205c"></script>
    @stack('scripts')
</body>
</html>
