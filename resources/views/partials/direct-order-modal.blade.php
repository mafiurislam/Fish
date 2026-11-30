<!-- Direct Order Checkout Modal -->
<div id="directOrderModal" 
     class="fixed inset-0 z-50 overflow-y-auto hidden" 
     aria-labelledby="modal-title" 
     role="dialog" 
     aria-modal="true">
    
    <!-- Backdrop with blur -->
    <div class="fixed inset-0 bg-slate-900/70 backdrop-blur-xs transition-opacity" onclick="closeDirectOrderModal()"></div>

    <div class="flex min-h-full items-center justify-center p-3 text-center sm:p-0">
        <div class="relative transform overflow-hidden rounded-3xl bg-white text-left shadow-2xl transition-all sm:my-8 w-full max-w-lg border border-slate-100 p-4 sm:p-7">
            
            <!-- Close Button -->
            <button type="button" 
                    onclick="closeDirectOrderModal()" 
                    class="absolute top-5 right-5 text-slate-400 hover:text-slate-600 w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 flex items-center justify-center transition text-lg leading-none cursor-pointer">
                &times;
            </button>

            <!-- Header -->
            <div class="flex items-center gap-2 mb-4 pb-3 border-b border-slate-100">
                <span class="text-xl">⚡</span>
                <div>
                    <h3 class="text-lg font-extrabold text-slate-900 font-heading">ডিরেক্ট অর্ডার কনফার্মেশন</h3>
                    <p class="text-xs text-slate-500">ক্যাশ অন ডেলিভারি (COD) সুবিধায় সরাসরি অর্ডার করুন</p>
                </div>
            </div>

            <!-- Error Banner -->
            <div id="directOrderError" class="hidden mb-4 p-3 bg-rose-50 border border-rose-200 text-rose-700 text-xs rounded-xl flex items-center gap-2">
                <span class="text-rose-500 font-bold">⚠️</span>
                <span id="directOrderErrorText"></span>
            </div>

            <!-- Product Summary Card -->
            <div class="bg-slate-50 rounded-2xl p-3.5 border border-slate-200/80 flex items-center gap-3.5 mb-5">
                <img id="do_product_image" 
                     src="/images/placeholders/grocery-default.svg" 
                     alt="Product" 
                     class="w-16 h-16 rounded-xl object-contain bg-white border border-slate-200 p-1 flex-shrink-0">
                <div class="flex-1 min-w-0">
                    <h4 id="do_product_title" class="text-sm font-bold text-slate-800 truncate">Product Name</h4>
                    <div class="flex items-center gap-2 text-xs mt-1">
                        <span id="do_product_price" class="font-black text-emerald-700 text-sm">₹0.00</span>
                        <span id="do_variant_label" class="text-slate-500 bg-white px-2 py-0.5 rounded-md border border-slate-200 text-[11px] font-medium">Standard</span>
                    </div>
                    <div class="flex items-center gap-2 mt-1.5">
                        <span class="text-[11px] text-slate-500">পরিমাণ:</span>
                        <div class="inline-flex items-center border border-slate-300 rounded-lg bg-white overflow-hidden">
                            <button type="button" onclick="adjustDirectOrderQty(-1)" class="w-6 h-6 flex items-center justify-center text-slate-700 hover:bg-slate-100 font-bold text-xs">-</button>
                            <span id="do_display_qty" class="w-8 text-center font-bold text-xs text-slate-900">1</span>
                            <button type="button" onclick="adjustDirectOrderQty(1)" class="w-6 h-6 flex items-center justify-center text-slate-700 hover:bg-slate-100 font-bold text-xs">+</button>
                        </div>
                        <span id="do_limit_hint" class="text-[10px] text-emerald-700 font-semibold"></span>
                    </div>
                </div>
            </div>

            <!-- Direct Order Form -->
            <form id="directOrderForm" onsubmit="submitDirectOrder(event)" class="space-y-4">
                @csrf
                <input type="hidden" id="do_product_id" name="product_id" value="">
                <input type="hidden" id="do_variant_id" name="variant_id" value="">
                <input type="hidden" id="do_quantity" name="quantity" value="1">

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                    <!-- Customer Name -->
                    <div>
                        <label for="do_name" class="block font-bold text-slate-700 uppercase tracking-wider mb-1">
                            আপনার নাম <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" 
                               id="do_name" 
                               name="name" 
                               required 
                               placeholder="কাস্টমারের নাম" 
                               class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2 text-xs text-slate-900 focus:bg-white focus:border-emerald-500 outline-hidden">
                    </div>

                    <!-- Customer Phone -->
                    <div>
                        <label for="do_phone" class="block font-bold text-slate-700 uppercase tracking-wider mb-1">
                            ফোন নম্বর <span class="text-rose-500">*</span>
                        </label>
                        <input type="tel" 
                               id="do_phone" 
                               name="phone" 
                               required 
                               placeholder="মোবাইল নম্বর" 
                               class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2 text-xs text-slate-900 font-mono focus:bg-white focus:border-emerald-500 outline-hidden">
                    </div>
                </div>

                <!-- Delivery Address -->
                <div class="text-xs">
                    <label for="do_address" class="block font-bold text-slate-700 uppercase tracking-wider mb-1">
                        ডেলিভারি ঠিকানা / সম্পূর্ণ অ্যাড্রেস <span class="text-rose-500">*</span>
                    </label>
                    <textarea id="do_address" 
                              name="address" 
                              required 
                              rows="2" 
                              placeholder="বাড়ি/গ্রাম, পোস্ট অফিস, থানা, পিনকোড ইত্যাদি বিস্তারিত লিখুন" 
                              class="w-full bg-slate-50 border border-slate-200 rounded-xl p-3 text-xs text-slate-900 focus:bg-white focus:border-emerald-500 outline-hidden"></textarea>
                </div>

                <!-- Delivery Note (Optional) -->
                <div class="text-xs">
                    <label for="do_notes" class="block font-bold text-slate-600 mb-1">
                        বিশেষ কোনো নির্দেশ বা নোট (ঐচ্ছিক)
                    </label>
                    <input type="text" 
                           id="do_notes" 
                           name="notes" 
                           placeholder="যেমন: বিকাল ৫টার পর ডেলিভারি করুন" 
                           class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2 text-xs text-slate-800 focus:bg-white outline-hidden">
                </div>

                <!-- Price Breakdown & Payment Mode -->
                <div class="bg-emerald-50/60 border border-emerald-200/70 rounded-2xl p-3 text-xs space-y-1.5">
                    <div class="flex items-center justify-between text-slate-600">
                        <span>আইটেম মোট:</span>
                        <span id="do_subtotal_calc" class="font-bold text-slate-800">₹0.00</span>
                    </div>
                    <div class="flex items-center justify-between text-slate-600">
                        <span>প্যাকিং ও ডেলিভারি:</span>
                        <span class="font-bold text-emerald-700">ফ্রি / লাইভ অ্যারাইভাল</span>
                    </div>
                    <div class="pt-1.5 border-t border-emerald-200/60 flex items-center justify-between font-extrabold text-sm text-slate-900">
                        <span>মোট পরিশোধযোগ্য:</span>
                        <span id="do_total_calc" class="text-emerald-700 text-base">₹0.00</span>
                    </div>
                    <div class="pt-1 text-[11px] text-emerald-800 flex items-center gap-1.5 font-semibold">
                        <span>💵</span>
                        <span>পেমেন্ট মাধ্যম: ক্যাশ অন ডেলিভারি (হাতে পেয়ে টাকা দিন)</span>
                    </div>
                </div>

                <!-- Confirm Order Button -->
                <button type="submit" 
                        id="do_submit_btn"
                        class="w-full bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-700 hover:to-teal-700 text-white font-extrabold text-sm py-3.5 px-4 rounded-xl shadow-lg shadow-emerald-600/30 hover:shadow-emerald-600/40 active:scale-[0.99] transition duration-150 flex items-center justify-center gap-2 cursor-pointer">
                    <span>অর্ডার কনফার্ম করুন (ক্যাশ অন ডেলিভারি)</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                </button>
            </form>

        </div>
    </div>
</div>

<!-- Order Success Modal -->
<div id="orderSuccessModal" 
     class="fixed inset-0 z-50 overflow-y-auto hidden" 
     aria-labelledby="modal-title" 
     role="dialog" 
     aria-modal="true">
    
    <div class="fixed inset-0 bg-slate-900/70 backdrop-blur-xs transition-opacity" onclick="closeOrderSuccessModal()"></div>

    <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
        <div class="relative transform overflow-hidden rounded-3xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-md border border-slate-100 p-6 sm:p-8 text-center">
            
            <div class="w-16 h-16 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center mx-auto text-3xl mb-3 shadow-lg shadow-emerald-500/10">
                ✅
            </div>

            <h3 class="text-xl font-extrabold text-slate-900 font-heading">অর্ডারটি সফল হয়েছে!</h3>
            <p class="text-xs text-slate-500 mt-1">
                আপনার অর্ডারটি সফলভাবে গ্রহণ করা হয়েছে। ডেলিভারির পূর্বে আমাদের টিম আপনার সাথে যোগাযোগ করবে।
            </p>

            <div class="my-5 p-4 bg-slate-50 rounded-2xl border border-slate-200/80 text-left text-xs space-y-1.5">
                <div class="flex justify-between">
                    <span class="text-slate-500">অর্ডার নম্বর:</span>
                    <span id="succ_order_no" class="font-mono font-bold text-slate-900 select-all">-</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-500">মোট টাকা:</span>
                    <span id="succ_order_amount" class="font-bold text-emerald-700">-</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-500">পেমেন্ট মেথড:</span>
                    <span class="font-bold text-slate-700">ক্যাশ অন ডেলিভারি (COD)</span>
                </div>
            </div>

            <div class="space-y-2">
                <a id="succ_whatsapp_btn" 
                   href="#" 
                   target="_blank" 
                   class="w-full bg-[#25D366] hover:bg-[#20bd5a] text-white font-extrabold text-xs py-3 px-4 rounded-xl shadow-md transition flex items-center justify-center gap-2">
                    <span>💬 হোয়াটসঅ্যাপে অর্ডার কনফার্মেশন দেখুন</span>
                </a>

                <button type="button" 
                        onclick="closeOrderSuccessModal()" 
                        class="w-full bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs py-2.5 px-4 rounded-xl transition">
                    কেনাকাটা চালিয়ে যান
                </button>
            </div>

        </div>
    </div>
</div>
