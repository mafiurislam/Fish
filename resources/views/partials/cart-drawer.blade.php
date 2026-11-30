<!-- Slide-over Cart Drawer -->
<div x-show="cartDrawerOpen" 
     x-cloak
     class="relative z-50" 
     aria-labelledby="slide-over-title" 
     role="dialog" 
     aria-modal="true"
     x-data="{
         items: [],
         summary: {},
         couponCode: '',
         loading: false,
         loadCart() {
             this.loading = true;
             fetch('{{ route('api.cart.summary') }}')
                 .then(r => r.json())
                 .then(data => {
                     this.summary = data;
                     this.items = data.items || [];
                     this.loading = false;
                     // Sync root state
                     $data.cartCount = data.items_count;
                     $data.cartSubtotal = data.subtotal;
                 })
                 .catch(() => { this.loading = false; });
         },
         updateQty(itemId, newQty) {
             fetch('/cart/update/' + itemId, {
                 method: 'POST',
                 headers: {
                     'Content-Type': 'application/json',
                     'Accept': 'application/json',
                     'X-CSRF-TOKEN': document.querySelector('meta[name=\'csrf-token\']').getAttribute('content')
                 },
                 body: JSON.stringify({ quantity: newQty })
             })
             .then(r => r.json())
             .then(data => {
                 if (!data.success && data.message) {
                     if (window.showNotificationToast) {
                         window.showNotificationToast(data.message, 'warning');
                     } else {
                         alert(data.message);
                     }
                 }
                 this.loadCart();
             });
         },
         removeItem(itemId) {
             fetch('/cart/remove/' + itemId, {
                 method: 'POST',
                 headers: {
                     'Accept': 'application/json',
                     'X-CSRF-TOKEN': document.querySelector('meta[name=\'csrf-token\']').getAttribute('content')
                 }
             })
             .then(r => r.json())
             .then(data => {
                 this.loadCart();
             });
         },
         applyCoupon() {
             if (!this.couponCode) return;
             fetch('{{ route('cart.coupon.apply') }}', {
                 method: 'POST',
                 headers: {
                     'Content-Type': 'application/json',
                     'Accept': 'application/json',
                     'X-CSRF-TOKEN': document.querySelector('meta[name=\'csrf-token\']').getAttribute('content')
                 },
                 body: JSON.stringify({ code: this.couponCode })
             })
             .then(r => r.json())
             .then(data => {
                 if (data.success) {
                     this.couponCode = '';
                     this.loadCart();
                 } else {
                     alert(data.message);
                 }
             });
         },
         removeCoupon() {
             fetch('{{ route('cart.coupon.remove') }}', {
                 method: 'POST',
                 headers: {
                     'Accept': 'application/json',
                     'X-CSRF-TOKEN': document.querySelector('meta[name=\'csrf-token\']').getAttribute('content')
                 }
             })
             .then(() => this.loadCart());
         }
     }"
     x-init="$watch('cartDrawerOpen', value => { if (value) loadCart(); }); window.refreshCartDrawer = () => loadCart();">

    <!-- Backdrop -->
    <div x-show="cartDrawerOpen" 
         x-transition:enter="ease-in-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="ease-in-out duration-300"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         @click="cartDrawerOpen = false"
         class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity"></div>

    <div class="fixed inset-0 overflow-hidden pointer-events-none">
        <div class="absolute inset-0 overflow-hidden">
            <div class="pointer-events-none fixed inset-y-0 right-0 flex max-w-full pl-0 sm:pl-10">
                
                <div x-show="cartDrawerOpen"
                     x-transition:enter="transform transition ease-in-out duration-300"
                     x-transition:enter-start="translate-x-full"
                     x-transition:enter-end="translate-x-0"
                     x-transition:leave="transform transition ease-in-out duration-300"
                     x-transition:leave-start="translate-x-0"
                     x-transition:leave-end="translate-x-full"
                     class="pointer-events-auto w-screen max-w-md bg-white shadow-2xl flex flex-col">

                    <!-- Drawer Header -->
                    <div class="p-5 border-b border-slate-100 flex items-center justify-between bg-slate-50/70">
                        <div class="flex items-center gap-2">
                            <span class="text-xl">🛒</span>
                            <h2 class="text-lg font-bold text-slate-900 font-heading">My Shopping Basket</h2>
                            <span class="bg-emerald-100 text-emerald-800 text-xs font-bold px-2 py-0.5 rounded-full" x-text="items.length + ' items'"></span>
                        </div>
                        <button type="button" @click="cartDrawerOpen = false" class="text-slate-400 hover:text-slate-600 p-1.5 rounded-lg hover:bg-slate-200 transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>

                    <!-- Free Delivery Progress Bar -->
                    <div class="px-5 py-3 bg-emerald-50/60 border-b border-emerald-100 text-xs">
                        <template x-if="summary.free_delivery_remaining > 0">
                            <div>
                                <div class="flex justify-between font-semibold text-emerald-900 mb-1">
                                    <span>Add <span class="font-bold text-emerald-700" x-text="'₹' + summary.free_delivery_remaining"></span> more for FREE delivery!</span>
                                    <span x-text="summary.free_delivery_progress + '%'"></span>
                                </div>
                                <div class="w-full bg-emerald-200/60 rounded-full h-2 overflow-hidden">
                                    <div class="bg-emerald-600 h-2 rounded-full transition-all duration-300" :style="'width: ' + summary.free_delivery_progress + '%'"></div>
                                </div>
                            </div>
                        </template>
                        <template x-if="summary.free_delivery_remaining <= 0 && summary.subtotal > 0">
                            <div class="flex items-center gap-1.5 text-emerald-700 font-bold">
                                <span>🎉</span> You unlocked FREE Express Delivery!
                            </div>
                        </template>
                    </div>

                    <!-- Cart Item List -->
                    <div class="flex-1 overflow-y-auto p-5 divide-y divide-slate-100">
                        <template x-if="loading && items.length === 0">
                            <div class="flex flex-col items-center justify-center h-48 text-slate-400">
                                <span class="animate-spin text-3xl mb-2">⌛</span>
                                <p class="text-sm">Loading your fresh basket...</p>
                            </div>
                        </template>

                        <template x-if="!loading && items.length === 0">
                            <div class="flex flex-col items-center justify-center h-64 text-center">
                                <div class="w-20 h-20 bg-emerald-50 rounded-full flex items-center justify-center text-4xl mb-3">
                                    🛒
                                </div>
                                <h3 class="text-base font-bold text-slate-800">Your basket is empty</h3>
                                <p class="text-xs text-slate-500 max-w-xs mt-1">Stock up on farm-fresh vegetables, dairy, and daily essentials.</p>
                                <button type="button" @click="cartDrawerOpen = false" class="mt-4 bg-emerald-600 text-white text-xs font-semibold px-4 py-2 rounded-full hover:bg-emerald-700 transition">
                                    Start Shopping
                                </button>
                            </div>
                        </template>

                        <template x-for="item in items" :key="item.id">
                            <div class="py-3.5 flex gap-3 items-center">
                                <img :src="item.product && item.product.main_image_url ? item.product.main_image_url : '/images/placeholders/grocery-default.svg'"
                                     onerror="this.onerror=null;this.src='/images/placeholders/grocery-default.svg';"
                                     class="w-16 h-16 rounded-xl object-contain bg-white border border-slate-100 p-1 flex-shrink-0">
                                
                                <div class="flex-1 min-w-0">
                                    <h4 class="text-xs font-bold text-slate-800 truncate" x-text="item.product ? item.product.name : 'Product'"></h4>
                                    
                                    <div class="text-[11px] text-slate-500 mt-0.5">
                                        <span x-show="item.variant" x-text="item.variant ? item.variant.name : ''"></span>
                                        <span x-show="!item.variant && item.weight_kg" x-text="item.weight_kg >= 1 ? (item.weight_kg + ' kg') : ((item.weight_kg * 1000) + ' g')"></span>
                                        <span class="text-slate-300">•</span>
                                        <span class="font-bold text-slate-700" x-text="'₹' + item.unit_price"></span>
                                    </div>

                                    <!-- GreenKart Style Quantity Selector -->
                                    <div class="flex items-center justify-between mt-2">
                                        <div class="inline-flex items-center border border-slate-200 rounded-lg bg-slate-50 overflow-hidden">
                                            <button type="button" @click="updateQty(item.id, Number(item.quantity) - 1)" class="w-6 h-6 flex items-center justify-center text-slate-600 hover:bg-slate-200 text-xs font-bold transition">
                                                -
                                            </button>
                                            <span class="w-8 text-center text-xs font-bold text-slate-800" x-text="item.quantity"></span>
                                            <button type="button" @click="updateQty(item.id, Number(item.quantity) + 1)" class="w-6 h-6 flex items-center justify-center text-slate-600 hover:bg-slate-200 text-xs font-bold transition">
                                                +
                                            </button>
                                        </div>

                                        <div class="text-right">
                                            <div class="text-xs font-extrabold text-slate-900" x-text="'₹' + (item.unit_price * item.quantity).toFixed(2)"></div>
                                            <button type="button" @click="removeItem(item.id)" class="text-[10px] text-rose-500 hover:text-rose-700 hover:underline">
                                                Remove
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>

                    <!-- Drawer Footer / Summary & Checkout -->
                    <div x-show="items.length > 0" class="p-5 border-t border-slate-200 bg-slate-50/70 space-y-3.5">
                        
                        <!-- Coupon Code Field -->
                        <div>
                            <template x-if="!summary.coupon_code">
                                <div class="flex gap-2">
                                    <input type="text" 
                                           x-model="couponCode" 
                                           placeholder="Enter Promo Code (e.g. FRESH50)" 
                                           class="flex-1 bg-white border border-slate-200 text-xs uppercase px-3 py-2 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:outline-hidden">
                                    <button type="button" @click="applyCoupon()" class="bg-slate-800 hover:bg-slate-900 text-white text-xs font-semibold px-3 py-2 rounded-xl transition">
                                        Apply
                                    </button>
                                </div>
                            </template>
                            <template x-if="summary.coupon_code">
                                <div class="flex items-center justify-between bg-emerald-50 border border-emerald-200 px-3 py-2 rounded-xl text-xs">
                                    <div class="flex items-center gap-1.5 text-emerald-800 font-bold">
                                        <span>🏷️</span>
                                        <span x-text="summary.coupon_code"></span>
                                        <span class="text-[10px] bg-emerald-200 text-emerald-900 px-1 rounded" x-text="'-₹' + summary.discount_amount"></span>
                                    </div>
                                    <button type="button" @click="removeCoupon()" class="text-rose-600 hover:text-rose-800 text-[11px] font-medium">
                                        Remove
                                    </button>
                                </div>
                            </template>
                        </div>

                        <!-- Financial Breakdown -->
                        <div class="space-y-1.5 text-xs text-slate-600 pt-1 border-t border-slate-200/80">
                            <div class="flex justify-between">
                                <span>Subtotal</span>
                                <span class="font-semibold text-slate-800" x-text="'₹' + Number(summary.subtotal || 0).toFixed(2)"></span>
                            </div>
                            <div class="flex justify-between text-emerald-600" x-show="summary.discount_amount > 0">
                                <span>Coupon Discount</span>
                                <span class="font-semibold" x-text="'-₹' + Number(summary.discount_amount || 0).toFixed(2)"></span>
                            </div>
                            <div class="flex justify-between">
                                <span>Delivery Fee</span>
                                <span class="font-semibold" x-text="summary.delivery_fee == 0 ? 'FREE' : '₹' + Number(summary.delivery_fee).toFixed(2)" :class="summary.delivery_fee == 0 ? 'text-emerald-600 font-bold' : 'text-slate-800'"></span>
                            </div>
                            <div class="flex justify-between">
                                <span>Estimated Taxes (5%)</span>
                                <span class="font-semibold text-slate-800" x-text="'₹' + Number(summary.tax_amount || 0).toFixed(2)"></span>
                            </div>
                            <div class="flex justify-between text-sm font-bold text-slate-900 pt-2 border-t border-slate-200">
                                <span>Total to Pay</span>
                                <span class="text-base text-emerald-700 font-extrabold" x-text="'₹' + Number(summary.total_amount || 0).toFixed(2)"></span>
                            </div>
                        </div>

                        <!-- Minimum Order Warning if not met -->
                        <template x-if="!summary.is_min_order_met || Number(summary.subtotal || 0) < 100">
                            <div class="bg-amber-50 border border-amber-200 p-2.5 rounded-xl text-[11px] text-amber-900 font-semibold flex items-center gap-1.5">
                                <span>⚠️</span>
                                <span>Minimum purchase amount is ₹100. Please add more products to your cart to continue.</span>
                            </div>
                        </template>

                        <!-- Action Buttons -->
                        <div class="grid grid-cols-2 gap-2 pt-1">
                            <a href="{{ route('cart.index') }}" @click="cartDrawerOpen = false" class="text-center py-2.5 px-3 rounded-xl border border-slate-300 text-xs font-bold text-slate-700 hover:bg-slate-100 transition">
                                View Full Cart
                            </a>
                            <a href="{{ route('checkout.index') }}" 
                               @click="if (!summary.is_min_order_met || Number(summary.subtotal || 0) < 100) { $event.preventDefault(); window.showNotificationToast('Minimum purchase amount is ₹100. Please add more products to your cart to continue.', 'warning'); } else { cartDrawerOpen = false; }"
                               class="text-center py-2.5 px-3 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-md shadow-emerald-600/20 transition flex items-center justify-center gap-1 cursor-pointer">
                                <span>Checkout</span>
                                <span>&rarr;</span>
                            </a>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
