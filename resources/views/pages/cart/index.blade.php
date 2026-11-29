@extends('layouts.app')

@section('title', 'Shopping Basket - N.K.D Aquatic Fish')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    <div class="flex items-center gap-2 mb-6">
        <span class="text-2xl">🛒</span>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 font-heading">My Shopping Basket</h1>
        <span class="bg-emerald-100 text-emerald-800 text-xs font-bold px-2.5 py-0.5 rounded-full">
            {{ $summary['items_count'] }} items
        </span>
    </div>

    @if($summary['items_count'] > 0)
        <!-- Free Delivery Progress Meter -->
        <div class="bg-emerald-50/80 border border-emerald-200/80 rounded-2xl p-4 mb-8">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs font-semibold text-emerald-900 mb-2">
                @if($summary['free_delivery_remaining'] > 0)
                    <span>Add <span class="font-extrabold text-emerald-700">₹{{ number_format($summary['free_delivery_remaining'], 2) }}</span> more of fresh grocery to unlock <strong>FREE 2-Hour Express Delivery</strong>!</span>
                @else
                    <span class="flex items-center gap-1.5 text-emerald-700 font-bold">
                        <span>🎉</span> Congratulations! You have unlocked FREE Express Delivery on this order.
                    </span>
                @endif
                <span class="text-emerald-700 font-bold">{{ $summary['free_delivery_progress'] }}% Completed</span>
            </div>
            <div class="w-full bg-emerald-200/60 rounded-full h-2.5 overflow-hidden">
                <div class="bg-emerald-600 h-2.5 rounded-full transition-all duration-300" style="width: {{ $summary['free_delivery_progress'] }}%"></div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            
            <!-- Items List Table -->
            <div class="lg:col-span-8 bg-white rounded-3xl border border-slate-200/80 overflow-hidden shadow-xs">
                <div class="divide-y divide-slate-100">
                    @foreach($summary['items'] as $item)
                        <div class="p-4 sm:p-6 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                            
                            <!-- Thumbnail & Title -->
                            <div class="flex items-center gap-4 flex-1 min-w-0">
                                <img src="{{ $item->product->main_image_url }}"
                                     alt="{{ $item->product->name }}"
                                     onerror="this.onerror=null;this.src='{{ asset('images/placeholders/grocery-default.svg') }}';"
                                     class="w-16 h-16 sm:w-20 sm:h-20 rounded-2xl object-contain bg-white border border-slate-100 p-2 flex-shrink-0">
                                
                                <div class="min-w-0">
                                    <span class="text-[11px] text-slate-400 font-medium">{{ $item->product->category->name ?? 'Grocery' }}</span>
                                    <h3 class="text-sm sm:text-base font-bold text-slate-800 truncate font-heading">
                                        <a href="{{ route('products.show', $item->product->slug) }}" class="hover:text-emerald-600 transition">
                                            {{ $item->product->name }}
                                        </a>
                                    </h3>
                                    
                                    <div class="text-xs text-slate-500 mt-0.5">
                                        @if($item->variant)
                                            <span class="font-semibold text-slate-700">{{ $item->variant->name }}</span>
                                        @elseif($item->weight_kg)
                                            <span class="font-semibold text-slate-700">{{ $item->weight_kg >= 1 ? $item->weight_kg . ' kg' : ($item->weight_kg * 1000) . ' g' }}</span>
                                        @else
                                            <span>Unit: {{ $item->product->base_unit }}</span>
                                        @endif
                                        <span class="text-slate-300">•</span>
                                        <span class="font-bold text-slate-700">₹{{ number_format($item->unit_price, 2) }}</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Quantity Selector & Subtotal -->
                            <div class="flex items-center justify-between w-full sm:w-auto sm:justify-end gap-6">
                                
                                <!-- GreenKart Quantity Selector -->
                                <form action="{{ route('cart.update', $item->id) }}" method="POST" class="inline-flex items-center border border-slate-200 rounded-xl bg-slate-50 p-1">
                                    @csrf
                                    <button type="submit" name="quantity" value="{{ $item->quantity - 1 }}" class="w-8 h-8 flex items-center justify-center text-slate-600 hover:bg-slate-200 rounded-lg text-sm font-bold transition">
                                        -
                                    </button>
                                    <span class="w-8 text-center font-bold text-xs text-slate-900">{{ $item->quantity }}</span>
                                    <button type="submit" name="quantity" value="{{ $item->quantity + 1 }}" class="w-8 h-8 flex items-center justify-center text-slate-600 hover:bg-slate-200 rounded-lg text-sm font-bold transition">
                                        +
                                    </button>
                                </form>

                                <!-- Total Price -->
                                <div class="text-right min-w-[70px]">
                                    <div class="text-sm sm:text-base font-extrabold text-slate-900">
                                        ₹{{ number_format($item->subtotal, 2) }}
                                    </div>
                                </div>

                                <!-- Remove Item Button -->
                                <form action="{{ route('cart.remove', $item->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="text-slate-400 hover:text-rose-600 p-1.5 rounded-lg hover:bg-rose-50 transition" title="Remove Item">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </form>

                            </div>

                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Summary Card & Coupon Box -->
            <div class="lg:col-span-4 space-y-6">
                
                <!-- Promo Coupon Box -->
                <div class="bg-white rounded-3xl border border-slate-200/80 p-5 shadow-xs">
                    <h3 class="text-xs font-bold text-slate-800 uppercase tracking-wider mb-3">Apply Coupon Code</h3>
                    @if($summary['coupon_code'])
                        <div class="flex items-center justify-between bg-emerald-50 border border-emerald-200 p-3 rounded-2xl text-xs">
                            <div>
                                <div class="font-extrabold text-emerald-800 flex items-center gap-1.5">
                                    <span>🏷️</span>
                                    <span>{{ $summary['coupon_code'] }}</span>
                                </div>
                                <div class="text-[11px] text-emerald-700">Coupon applied! You saved ₹{{ number_format($summary['discount_amount'], 2) }}</div>
                            </div>
                            <form action="{{ route('cart.coupon.remove') }}" method="POST">
                                @csrf
                                <button type="submit" class="text-rose-600 hover:text-rose-800 text-xs font-bold">Remove</button>
                            </form>
                        </div>
                    @else
                        <form action="{{ route('cart.coupon.apply') }}" method="POST" class="flex gap-2">
                            @csrf
                            <input type="text"
                                   name="code"
                                   placeholder="Try FRESH50 or WELCOME100"
                                   required
                                   class="flex-1 bg-slate-50 border border-slate-200 text-xs uppercase px-3 py-2.5 rounded-xl focus:bg-white focus:ring-2 focus:ring-emerald-500 outline-hidden font-semibold">
                            <button type="submit" class="bg-slate-800 hover:bg-slate-900 text-white font-bold text-xs px-4 py-2.5 rounded-xl transition">
                                Apply
                            </button>
                        </form>
                    @endif
                </div>

                <!-- Order Summary Breakdown -->
                <div class="bg-white rounded-3xl border border-slate-200/80 p-6 shadow-xs space-y-4">
                    <h3 class="text-base font-extrabold text-slate-900 font-heading">Order Summary</h3>
                    
                    <div class="space-y-2.5 text-xs text-slate-600">
                        <div class="flex justify-between">
                            <span>Basket Subtotal</span>
                            <span class="font-bold text-slate-800">₹{{ number_format($summary['subtotal'], 2) }}</span>
                        </div>

                        @if($summary['discount_amount'] > 0)
                            <div class="flex justify-between text-emerald-600 font-bold">
                                <span>Coupon Discount</span>
                                <span>-₹{{ number_format($summary['discount_amount'], 2) }}</span>
                            </div>
                        @endif

                        <div class="flex justify-between">
                            <span>Estimated Delivery Fee</span>
                            <span class="{{ $summary['delivery_fee'] == 0 ? 'text-emerald-600 font-bold' : 'font-bold text-slate-800' }}">
                                {{ $summary['delivery_fee'] == 0 ? 'FREE' : '₹' . number_format($summary['delivery_fee'], 2) }}
                            </span>
                        </div>

                        <div class="flex justify-between">
                            <span>Estimated GST (5%)</span>
                            <span class="font-bold text-slate-800">₹{{ number_format($summary['tax_amount'], 2) }}</span>
                        </div>

                        <div class="pt-3 border-t border-slate-200 flex justify-between items-baseline text-base font-bold text-slate-900">
                            <span>Final Total</span>
                            <span class="text-2xl font-black text-emerald-700">₹{{ number_format($summary['total_amount'], 2) }}</span>
                        </div>
                    </div>

                    @if(!$summary['is_min_order_met'] || $summary['subtotal'] < 100)
                        <div class="bg-amber-50 border border-amber-200 text-amber-900 text-xs p-3 rounded-2xl flex items-start gap-2 font-medium">
                            <span class="text-base leading-none">⚠️</span>
                            <span>Minimum purchase amount is ₹100. Please add more products to your cart to continue.</span>
                        </div>
                    @endif

                    <div class="pt-2">
                        <a href="{{ route('checkout.index') }}"
                           @if(!$summary['is_min_order_met'] || $summary['subtotal'] < 100)
                               onclick="event.preventDefault(); window.showNotificationToast('Minimum purchase amount is ₹100. Please add more products to your cart to continue.', 'warning');"
                           @endif
                           class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold text-sm py-3.5 px-6 rounded-2xl shadow-lg shadow-emerald-600/25 hover:shadow-emerald-600/35 transition flex items-center justify-center gap-2 cursor-pointer">
                            <span>Proceed to Checkout</span>
                            <span>&rarr;</span>
                        </a>
                    </div>

                    <div class="text-center">
                        <a href="{{ route('products.index') }}" class="text-xs font-bold text-emerald-600 hover:underline">
                            &larr; Continue Shopping
                        </a>
                    </div>
                </div>

            </div>

        </div>
    @else
        <!-- Empty Cart -->
        <div class="bg-white rounded-3xl border border-slate-200 p-12 text-center max-w-lg mx-auto shadow-xs">
            <div class="w-24 h-24 bg-emerald-50 rounded-full flex items-center justify-center text-5xl mx-auto mb-4">
                🛒
            </div>
            <h2 class="text-xl font-extrabold text-slate-900 font-heading">Your shopping basket is empty</h2>
            <p class="text-xs text-slate-500 max-w-sm mx-auto mt-2 leading-relaxed">
                Add farm fresh vegetables, seasonal fruits, dairy, and grocery staples to unlock fast 2-hour doorstep delivery.
            </p>
            <a href="{{ route('home') }}" class="mt-6 inline-block bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold px-6 py-3 rounded-2xl shadow-md shadow-emerald-600/20 transition">
                Start Shopping Now
            </a>
        </div>
    @endif

</div>
@endsection
