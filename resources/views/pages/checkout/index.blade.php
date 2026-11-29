@extends('layouts.app')

@section('title', 'Secure Checkout - N.K.D Aquatic Fish')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8"
     x-data="{
         selectedAddressId: {{ $defaultAddress ? $defaultAddress->id : 'null' }},
         isNewAddress: {{ $savedAddresses->isEmpty() ? 'true' : 'false' }},
         pincodeInput: '{{ $initialPincode }}',
         pincodeValid: true,
         pincodeMessage: '{{ $pincodeRecord ? 'Delivering to ' . $pincodeRecord->area_name : '' }}',
         paymentMethod: 'cod',
         fillSavedAddress(addr) {
             this.selectedAddressId = addr.id;
             this.isNewAddress = false;
             this.pincodeInput = addr.pincode;
             document.getElementById('recipient_name').value = addr.recipient_name;
             document.getElementById('delivery_phone').value = addr.phone;
             document.getElementById('address_line1').value = addr.address_line1;
             document.getElementById('address_line2').value = addr.address_line2 || '';
             document.getElementById('landmark').value = addr.landmark || '';
             document.getElementById('city').value = addr.city;
             document.getElementById('state').value = addr.state;
             document.getElementById('pincode').value = addr.pincode;
             this.validatePin(addr.pincode);
         },
         validatePin(pin) {
             fetch('/api/check-pincode?pincode=' + encodeURIComponent(pin))
                 .then(r => r.json().then(data => ({ ok: r.ok, body: data })))
                 .then(res => {
                     this.pincodeValid = res.ok;
                     this.pincodeMessage = res.body.message;
                 });
         }
     }">

    <!-- Page Title -->
    <div class="flex items-center gap-2 mb-8">
        <span class="text-2xl">🔒</span>
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 font-heading">Secure Checkout</h1>
            <p class="text-xs text-slate-500">Provide delivery address, pick preferred slot & select payment method.</p>
        </div>
    </div>

    <form action="{{ route('checkout.process') }}" method="POST">
        @csrf

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            
            <!-- Left Form Fields (8 Columns) -->
            <div class="lg:col-span-8 space-y-6">
                
                <!-- 1. Contact Information -->
                <div class="bg-white rounded-3xl border border-slate-200/80 p-6 shadow-xs space-y-4">
                    <div class="flex items-center gap-2 pb-3 border-b border-slate-100">
                        <span class="w-6 h-6 rounded-full bg-emerald-100 text-emerald-800 text-xs font-bold flex items-center justify-center">1</span>
                        <h2 class="text-base font-bold text-slate-900 font-heading">Customer Contact</h2>
                        @guest
                            <span class="ml-auto text-xs text-slate-500">
                                Already have an account? <a href="{{ route('login') }}" class="text-emerald-600 font-bold hover:underline">Log in</a>
                            </span>
                        @endguest
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-xs">
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Full Name *</label>
                            <input type="text"
                                   name="customer_name"
                                   value="{{ old('customer_name', auth()->user()?->name) }}"
                                   required
                                   placeholder="Rahul Sharma"
                                   class="w-full bg-slate-50 border border-slate-200 rounded-xl p-2.5 text-xs focus:bg-white focus:ring-2 focus:ring-emerald-500 outline-hidden font-medium">
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Email Address *</label>
                            <input type="email"
                                   name="customer_email"
                                   value="{{ old('customer_email', auth()->user()?->email) }}"
                                   required
                                   placeholder="rahul@example.com"
                                   class="w-full bg-slate-50 border border-slate-200 rounded-xl p-2.5 text-xs focus:bg-white focus:ring-2 focus:ring-emerald-500 outline-hidden font-medium">
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Mobile Phone *</label>
                            <input type="tel"
                                   name="customer_phone"
                                   value="{{ old('customer_phone', auth()->user()?->phone) }}"
                                   required
                                   placeholder="9876543210"
                                   class="w-full bg-slate-50 border border-slate-200 rounded-xl p-2.5 text-xs focus:bg-white focus:ring-2 focus:ring-emerald-500 outline-hidden font-medium">
                        </div>
                    </div>
                </div>

                <!-- 2. Delivery Address -->
                <div class="bg-white rounded-3xl border border-slate-200/80 p-6 shadow-xs space-y-4">
                    <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                        <div class="flex items-center gap-2">
                            <span class="w-6 h-6 rounded-full bg-emerald-100 text-emerald-800 text-xs font-bold flex items-center justify-center">2</span>
                            <h2 class="text-base font-bold text-slate-900 font-heading">Delivery Address</h2>
                        </div>
                        @if($savedAddresses->isNotEmpty())
                            <button type="button" @click="isNewAddress = !isNewAddress" class="text-xs text-emerald-600 font-bold hover:underline">
                                <span x-text="isNewAddress ? 'Select Saved Address' : '+ Add New Address'"></span>
                            </button>
                        @endif
                    </div>

                    <!-- Saved Address Selector Cards -->
                    @if($savedAddresses->isNotEmpty())
                        <div x-show="!isNewAddress" class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            @foreach($savedAddresses as $addr)
                                <div @click="fillSavedAddress({{ json_encode($addr) }})"
                                     class="p-4 rounded-2xl border-2 cursor-pointer transition text-xs"
                                     :class="selectedAddressId === {{ $addr->id }} ? 'border-emerald-600 bg-emerald-50/50' : 'border-slate-200 hover:border-slate-300'">
                                    <div class="flex items-center justify-between font-bold text-slate-800">
                                        <span>{{ $addr->recipient_name }}</span>
                                        <span class="uppercase text-[10px] bg-slate-100 px-2 py-0.5 rounded text-slate-600 font-semibold">{{ $addr->address_type }}</span>
                                    </div>
                                    <div class="text-slate-600 mt-1 leading-relaxed">{{ $addr->full_address }}</div>
                                    <div class="text-slate-500 mt-1 font-mono">Phone: {{ $addr->phone }}</div>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    <!-- Detailed Address Form Inputs -->
                    <div class="space-y-4 text-xs" :class="(!isNewAddress && {{ $savedAddresses->isNotEmpty() ? 'true' : 'false' }}) ? 'hidden' : ''">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block font-bold text-slate-700 mb-1">Recipient Name</label>
                                <input type="text"
                                       id="recipient_name"
                                       name="recipient_name"
                                       value="{{ old('recipient_name', $defaultAddress?->recipient_name ?? auth()->user()?->name) }}"
                                       placeholder="e.g. Rahul Sharma"
                                       class="w-full bg-slate-50 border border-slate-200 rounded-xl p-2.5 text-xs focus:bg-white focus:ring-2 focus:ring-emerald-500 outline-hidden font-medium">
                            </div>
                            <div>
                                <label class="block font-bold text-slate-700 mb-1">Delivery Contact Phone</label>
                                <input type="tel"
                                       id="delivery_phone"
                                       name="delivery_phone"
                                       value="{{ old('delivery_phone', $defaultAddress?->phone ?? auth()->user()?->phone) }}"
                                       placeholder="e.g. 9876543210"
                                       class="w-full bg-slate-50 border border-slate-200 rounded-xl p-2.5 text-xs focus:bg-white focus:ring-2 focus:ring-emerald-500 outline-hidden font-medium">
                            </div>
                        </div>

                        <div>
                            <label class="block font-bold text-slate-700 mb-1">House / Flat / Building / Street Address *</label>
                            <input type="text"
                                   id="address_line1"
                                   name="address_line1"
                                   value="{{ old('address_line1', $defaultAddress?->address_line1) }}"
                                   required
                                   placeholder="Flat 402, Green Palm Heights, 100ft Road"
                                   class="w-full bg-slate-50 border border-slate-200 rounded-xl p-2.5 text-xs focus:bg-white focus:ring-2 focus:ring-emerald-500 outline-hidden font-medium">
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block font-bold text-slate-700 mb-1">Area / Society / Colony</label>
                                <input type="text"
                                       id="address_line2"
                                       name="address_line2"
                                       value="{{ old('address_line2', $defaultAddress?->address_line2) }}"
                                       placeholder="Indiranagar 1st Stage"
                                       class="w-full bg-slate-50 border border-slate-200 rounded-xl p-2.5 text-xs focus:bg-white focus:ring-2 focus:ring-emerald-500 outline-hidden font-medium">
                            </div>
                            <div>
                                <label class="block font-bold text-slate-700 mb-1">Landmark</label>
                                <input type="text"
                                       id="landmark"
                                       name="landmark"
                                       value="{{ old('landmark', $defaultAddress?->landmark) }}"
                                       placeholder="Opposite Metro Pillar 84"
                                       class="w-full bg-slate-50 border border-slate-200 rounded-xl p-2.5 text-xs focus:bg-white focus:ring-2 focus:ring-emerald-500 outline-hidden font-medium">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            <div>
                                <label class="block font-bold text-slate-700 mb-1">PIN Code *</label>
                                <input type="text"
                                       id="pincode"
                                       name="pincode"
                                       x-model="pincodeInput"
                                       @input.debounce.400ms="validatePin($event.target.value)"
                                       maxlength="6"
                                       required
                                       placeholder="560001"
                                       class="w-full bg-slate-50 border border-slate-200 rounded-xl p-2.5 text-xs focus:bg-white focus:ring-2 focus:ring-emerald-500 outline-hidden font-bold tracking-wider">
                            </div>
                            <div>
                                <label class="block font-bold text-slate-700 mb-1">City *</label>
                                <input type="text"
                                       id="city"
                                       name="city"
                                       value="{{ old('city', $defaultAddress?->city ?? 'Bangalore') }}"
                                       required
                                       class="w-full bg-slate-50 border border-slate-200 rounded-xl p-2.5 text-xs focus:bg-white focus:ring-2 focus:ring-emerald-500 outline-hidden font-medium">
                            </div>
                            <div>
                                <label class="block font-bold text-slate-700 mb-1">State *</label>
                                <input type="text"
                                       id="state"
                                       name="state"
                                       value="{{ old('state', $defaultAddress?->state ?? 'Karnataka') }}"
                                       required
                                       class="w-full bg-slate-50 border border-slate-200 rounded-xl p-2.5 text-xs focus:bg-white focus:ring-2 focus:ring-emerald-500 outline-hidden font-medium">
                            </div>
                        </div>

                        <!-- PIN Serviceability Status -->
                        <div x-show="pincodeMessage" class="p-2.5 rounded-xl text-xs" :class="pincodeValid ? 'bg-emerald-50 text-emerald-800' : 'bg-rose-50 text-rose-800'">
                            <span x-text="pincodeValid ? '✅ ' : '⚠️ '"></span>
                            <span x-text="pincodeMessage"></span>
                        </div>

                        @auth
                            <label class="flex items-center gap-2 cursor-pointer pt-2">
                                <input type="checkbox" name="save_address" value="1" class="text-emerald-600 focus:ring-emerald-500 rounded border-slate-300">
                                <span class="text-slate-600">Save this address to my account for faster checkouts</span>
                            </label>
                        @endauth
                    </div>
                </div>

                <!-- 3. Delivery Date & Time Slot -->
                <div class="bg-white rounded-3xl border border-slate-200/80 p-6 shadow-xs space-y-4">
                    <div class="flex items-center gap-2 pb-3 border-b border-slate-100">
                        <span class="w-6 h-6 rounded-full bg-emerald-100 text-emerald-800 text-xs font-bold flex items-center justify-center">3</span>
                        <h2 class="text-base font-bold text-slate-900 font-heading">Choose Delivery Slot</h2>
                    </div>

                    <!-- Date Selection -->
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Delivery Date</label>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                            @foreach($deliveryDates as $idx => $d)
                                <label class="p-3.5 rounded-2xl border-2 cursor-pointer transition flex items-center justify-between text-xs has-checked:border-emerald-600 has-checked:bg-emerald-50/50">
                                    <div>
                                        <div class="font-bold text-slate-800">{{ $d['label'] }}</div>
                                        @if($d['badge'])
                                            <span class="text-[10px] text-emerald-700 font-bold bg-emerald-100 px-1.5 py-0.5 rounded">{{ $d['badge'] }}</span>
                                        @endif
                                    </div>
                                    <input type="radio" name="delivery_date" value="{{ $d['date'] }}" {{ $idx === 0 ? 'checked' : '' }} class="text-emerald-600">
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <!-- Time Slot Selection -->
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Preferred Delivery Time Window</label>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            @foreach($deliverySlots as $idx => $slot)
                                <label class="p-3.5 rounded-2xl border-2 cursor-pointer transition flex items-center justify-between text-xs has-checked:border-emerald-600 has-checked:bg-emerald-50/50">
                                    <div class="font-bold text-slate-800">{{ $slot->slot_name }}</div>
                                    <input type="radio" name="delivery_slot" value="{{ $slot->slot_name }}" {{ $idx === 0 ? 'checked' : '' }} class="text-emerald-600">
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <!-- Delivery Instructions -->
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Delivery Notes / Gate Code (Optional)</label>
                        <textarea name="delivery_notes" rows="2" placeholder="e.g. Please leave basket by the doorbell or call on arrival." class="w-full bg-slate-50 border border-slate-200 rounded-xl p-2.5 text-xs focus:bg-white focus:ring-2 focus:ring-emerald-500 outline-hidden"></textarea>
                    </div>
                </div>

                <!-- 4. Payment Method -->
                <div class="bg-white rounded-3xl border border-slate-200/80 p-6 shadow-xs space-y-4">
                    <div class="flex items-center gap-2 pb-3 border-b border-slate-100">
                        <span class="w-6 h-6 rounded-full bg-emerald-100 text-emerald-800 text-xs font-bold flex items-center justify-center">4</span>
                        <h2 class="text-base font-bold text-slate-900 font-heading">Payment Method</h2>
                    </div>

                    <div class="space-y-3 text-xs">
                        
                        <!-- Cash on Delivery -->
                        <label class="p-4 rounded-2xl border-2 flex items-start justify-between cursor-pointer transition has-checked:border-emerald-600 has-checked:bg-emerald-50/40">
                            <div class="flex items-start gap-3">
                                <span class="text-2xl">💵</span>
                                <div>
                                    <div class="font-bold text-slate-900 text-sm">Cash on Delivery (COD)</div>
                                    <div class="text-slate-500 mt-0.5">Pay conveniently by cash or UPI scanner upon delivery of your grocery basket.</div>
                                </div>
                            </div>
                            <input type="radio" name="payment_method" value="cod" checked @change="paymentMethod = 'cod'" class="text-emerald-600 mt-1">
                        </label>

                        <!-- Online Payment (UPI, Cards, NetBanking) -->
                        <label class="p-4 rounded-2xl border-2 flex items-start justify-between cursor-pointer transition has-checked:border-emerald-600 has-checked:bg-emerald-50/40">
                            <div class="flex items-start gap-3">
                                <span class="text-2xl">💳</span>
                                <div>
                                    <div class="flex items-center gap-2">
                                        <div class="font-bold text-slate-900 text-sm">Online Payment (UPI, Cards, NetBanking)</div>
                                        <span class="bg-emerald-100 text-emerald-800 text-[10px] font-bold px-2 py-0.5 rounded-full">Fast & Secure</span>
                                    </div>
                                    <div class="text-slate-500 mt-0.5">Supports Google Pay, PhonePe, Paytm, Credit/Debit Cards, and NetBanking.</div>
                                    <div x-show="paymentMethod === 'online_simulated'" class="mt-2 text-emerald-700 bg-emerald-100/60 p-2 rounded-lg font-medium">
                                        ℹ️ Sandbox mode: Payment will be automatically verified and confirmed on order placement.
                                    </div>
                                </div>
                            </div>
                            <input type="radio" name="payment_method" value="online_simulated" @change="paymentMethod = 'online_simulated'" class="text-emerald-600 mt-1">
                        </label>

                    </div>
                </div>

            </div>

            <!-- Right Sidebar: Order Summary Breakdown (4 Columns) -->
            <div class="lg:col-span-4 space-y-6">
                <div class="bg-white rounded-3xl border border-slate-200/80 p-6 shadow-xs space-y-4 sticky top-24">
                    <h3 class="text-base font-extrabold text-slate-900 font-heading pb-3 border-b border-slate-100">
                        Order Review ({{ $summary['items_count'] }} items)
                    </h3>

                    <!-- Mini Cart List -->
                    <div class="divide-y divide-slate-100 max-h-60 overflow-y-auto pr-1">
                        @foreach($cart->items as $item)
                            <div class="py-2.5 flex items-center justify-between text-xs">
                                <div class="flex items-center gap-2 min-w-0 pr-2">
                                    <img src="{{ $item->product->main_image_url }}" alt="{{ $item->product->name }}" onerror="this.onerror=null;this.src='{{ asset('images/placeholders/grocery-default.svg') }}';" class="w-10 h-10 rounded-lg object-contain bg-white border border-slate-100 p-1 flex-shrink-0">
                                    <div class="min-w-0">
                                        <div class="font-bold text-slate-800 truncate">{{ $item->product->name }}</div>
                                        <div class="text-[11px] text-slate-400">
                                            Qty: {{ $item->quantity }} x ₹{{ number_format($item->unit_price, 2) }}
                                        </div>
                                    </div>
                                </div>
                                <div class="font-extrabold text-slate-900">
                                    ₹{{ number_format($item->subtotal, 2) }}
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Financial Breakdown -->
                    <div class="space-y-2 text-xs text-slate-600 pt-3 border-t border-slate-200">
                        <div class="flex justify-between">
                            <span>Subtotal</span>
                            <span class="font-bold text-slate-800">₹{{ number_format($summary['subtotal'], 2) }}</span>
                        </div>

                        @if($summary['discount_amount'] > 0)
                            <div class="flex justify-between text-emerald-600 font-bold">
                                <span>Coupon ({{ $summary['coupon_code'] }})</span>
                                <span>-₹{{ number_format($summary['discount_amount'], 2) }}</span>
                            </div>
                        @endif

                        <div class="flex justify-between">
                            <span>Delivery Fee</span>
                            <span class="{{ $summary['delivery_fee'] == 0 ? 'text-emerald-600 font-bold' : 'font-bold text-slate-800' }}">
                                {{ $summary['delivery_fee'] == 0 ? 'FREE' : '₹' . number_format($summary['delivery_fee'], 2) }}
                            </span>
                        </div>

                        <div class="flex justify-between">
                            <span>Estimated Tax (5%)</span>
                            <span class="font-bold text-slate-800">₹{{ number_format($summary['tax_amount'], 2) }}</span>
                        </div>

                        <div class="pt-3 border-t border-slate-200 flex justify-between items-baseline text-base font-bold text-slate-900">
                            <span>Total Payable</span>
                            <span class="text-2xl font-black text-emerald-700">₹{{ number_format($summary['total_amount'], 2) }}</span>
                        </div>
                    </div>

                    @if(!$summary['is_min_order_met'] || $summary['subtotal'] < 100)
                        <div class="bg-amber-50 border border-amber-200 text-amber-900 text-xs p-3 rounded-2xl flex items-start gap-2 font-medium">
                            <span class="text-base leading-none">⚠️</span>
                            <span>Minimum purchase amount is ₹100. Please add more products to your cart to continue.</span>
                        </div>
                    @endif

                    <!-- Place Order Button -->
                    <div class="pt-2">
                        <button type="submit"
                                @if(!$summary['is_min_order_met'] || $summary['subtotal'] < 100)
                                    onclick="event.preventDefault(); window.showNotificationToast('Minimum purchase amount is ₹100. Please add more products to your cart to continue.', 'warning'); return false;"
                                @endif
                                :disabled="!pincodeValid"
                                class="w-full bg-emerald-600 hover:bg-emerald-700 active:scale-95 disabled:opacity-50 text-white font-extrabold text-sm py-4 px-6 rounded-2xl shadow-xl shadow-emerald-600/25 hover:shadow-emerald-600/35 transition flex items-center justify-center gap-2 cursor-pointer">
                            <span>Place Order & Confirm</span>
                            <span>&rarr;</span>
                        </button>
                    </div>

                    <div class="text-[11px] text-slate-400 text-center flex items-center justify-center gap-1.5 pt-1">
                        <span>🔒 256-Bit SSL Encrypted & Protected</span>
                    </div>
                </div>
            </div>

        </div>
    </form>

</div>
@endsection
