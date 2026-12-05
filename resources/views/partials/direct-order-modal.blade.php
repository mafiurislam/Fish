@php
    $upiCfg = \App\Support\UpiConfig::frontendConfig();
@endphp

<!-- Direct Order Checkout Modal (Strict Payment Verification — Cannot Submit Without Real Payment) -->
<div id="directOrderModal"
     class="fixed inset-0 z-50 overflow-y-auto hidden"
     aria-labelledby="modal-title"
     role="dialog"
     aria-modal="true">

    <!-- Backdrop with blur -->
    <div class="fixed inset-0 bg-slate-900/70 backdrop-blur-xs transition-opacity" onclick="closeDirectOrderModal()"></div>

    <div class="flex min-h-full items-center justify-center p-3 text-center sm:p-4">
        <div class="relative transform overflow-hidden rounded-3xl bg-white text-left shadow-2xl transition-all sm:my-6 w-full max-w-lg border border-slate-100 p-4 sm:p-6">

            <!-- Close Button -->
            <button type="button"
                    onclick="closeDirectOrderModal()"
                    aria-label="Close modal"
                    class="absolute top-4 right-4 text-slate-400 hover:text-slate-600 w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 flex items-center justify-center transition text-lg leading-none cursor-pointer z-10">
                &times;
            </button>

            <!-- Header -->
            <div class="flex items-center gap-2.5 mb-4 pb-3 border-b border-slate-100 pr-8">
                <span class="text-xl">⚡</span>
                <div>
                    <h3 id="modal-title" class="text-base sm:text-lg font-extrabold text-slate-900 font-heading">Direct Order &amp; Verified UPI Payment</h3>
                    <p id="do_header_subtitle" class="text-xs text-slate-500">Complete payment in PhonePe / GPay / Paytm first to unlock order submission</p>
                </div>
            </div>

            <!-- Error Banner -->
            <div id="directOrderError" class="hidden mb-3 p-3 bg-rose-50 border border-rose-200 text-rose-700 text-xs rounded-xl flex items-center gap-2">
                <span class="text-rose-500 font-bold">⚠️</span>
                <span id="directOrderErrorText"></span>
            </div>

            <!-- Payment Cancelled / Returned Without Paying Warning Banner -->
            <div id="do_not_paid_warning" class="hidden mb-3 p-3 bg-amber-50 border border-amber-300 text-amber-950 text-xs rounded-xl space-y-1.5">
                <div class="flex items-start gap-2">
                    <span class="text-base leading-none">🚫</span>
                    <div>
                        <div class="font-extrabold">Payment Not Completed!</div>
                        <div id="do_not_paid_warning_text" class="text-[11px] text-amber-900 mt-0.5">
                            You returned without finishing payment in your UPI app. Order submission stays locked until payment is completed and verified.
                        </div>
                    </div>
                </div>
                <div class="text-right">
                    <button type="button" onclick="openDirectOrderVerificationPanel()" class="text-[11px] font-bold text-purple-800 hover:underline cursor-pointer">
                        Already paid from another phone? Enter 12-digit UTR &amp; Screenshot &rarr;
                    </button>
                </div>
            </div>

            <!-- Single-Screen Direct Order Form -->
            <form id="directOrderForm" onsubmit="submitDirectOrder(event)" enctype="multipart/form-data" class="space-y-3.5">
                @csrf
                <input type="hidden" id="do_product_id" name="product_id" value="">
                <input type="hidden" id="do_variant_id" name="variant_id" value="">
                <input type="hidden" id="do_quantity" name="quantity" value="1">
                <input type="hidden" id="do_payment_app" name="payment_app" value="upi">

                <!-- Product Summary Card -->
                <div class="bg-slate-50 rounded-2xl p-3.5 border border-slate-200/80 flex items-center gap-3.5">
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
                            <span class="text-[11px] text-slate-500">Quantity:</span>
                            <div class="inline-flex items-center border border-slate-300 rounded-lg bg-white overflow-hidden">
                                <button type="button" onclick="adjustDirectOrderQty(-1)" class="w-6 h-6 flex items-center justify-center text-slate-700 hover:bg-slate-100 font-bold text-xs cursor-pointer">-</button>
                                <span id="do_display_qty" class="w-8 text-center font-bold text-xs text-slate-900">1</span>
                                <button type="button" onclick="adjustDirectOrderQty(1)" class="w-6 h-6 flex items-center justify-center text-slate-700 hover:bg-slate-100 font-bold text-xs cursor-pointer">+</button>
                            </div>
                            <span id="do_limit_hint" class="text-[10px] text-emerald-700 font-semibold"></span>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                    <!-- Customer Name -->
                    <div>
                        <label for="do_name" class="block font-bold text-slate-700 uppercase tracking-wider mb-1">
                            Your Name <span class="text-rose-500">*</span>
                        </label>
                        <input type="text"
                               id="do_name"
                               name="name"
                               required
                               placeholder="Customer Name"
                               class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2 text-xs text-slate-900 focus:bg-white focus:border-emerald-500 outline-hidden">
                    </div>

                    <!-- Customer Phone -->
                    <div>
                        <label for="do_phone" class="block font-bold text-slate-700 uppercase tracking-wider mb-1">
                            Phone Number <span class="text-rose-500">*</span>
                        </label>
                        <input type="tel"
                               id="do_phone"
                               name="phone"
                               required
                               placeholder="Mobile Number"
                               class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2 text-xs text-slate-900 font-mono focus:bg-white focus:border-emerald-500 outline-hidden">
                    </div>
                </div>

                <!-- Delivery Address -->
                <div class="text-xs">
                    <label for="do_address" class="block font-bold text-slate-700 uppercase tracking-wider mb-1">
                        Delivery Address <span class="text-rose-500">*</span>
                    </label>
                    <textarea id="do_address"
                              name="address"
                              required
                              rows="2"
                              placeholder="House/Village, Post Office, Police Station, PIN code, etc."
                              class="w-full bg-slate-50 border border-slate-200 rounded-xl p-3 text-xs text-slate-900 focus:bg-white focus:border-emerald-500 outline-hidden"></textarea>
                </div>

                <!-- Delivery Note (Optional) -->
                <div class="text-xs">
                    <label for="do_notes" class="block font-bold text-slate-600 mb-1">
                        Special Instructions / Note (Optional)
                    </label>
                    <input type="text"
                           id="do_notes"
                           name="notes"
                           placeholder="e.g. Deliver after 5 PM"
                           class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2 text-xs text-slate-800 focus:bg-white outline-hidden">
                </div>

                <!-- Price Breakdown & Quick App Preference -->
                <div class="bg-slate-50 border border-slate-200 rounded-2xl p-3 text-xs space-y-2">
                    <div class="flex items-center justify-between text-slate-600">
                        <span>Product Price Subtotal:</span>
                        <span id="do_subtotal_calc" class="font-bold text-slate-800">₹0.00</span>
                    </div>
                    <div class="flex items-center justify-between text-slate-600">
                        <span>Packing &amp; Delivery:</span>
                        <span class="font-bold text-emerald-700">Free / Live Arrival</span>
                    </div>
                    <div class="pt-1.5 border-t border-slate-200 flex items-center justify-between font-extrabold text-sm text-slate-900">
                        <span>Total Payable (Auto-Filled in UPI):</span>
                        <span id="do_total_calc" class="text-emerald-700 text-base">₹0.00</span>
                    </div>

                    @if(!$upiCfg['razorpay_enabled'])
                    <!-- Compact Instant App Selector Pills (No separate QR screen) -->
                    <div class="pt-1.5 border-t border-slate-200/80">
                        <div class="flex items-center justify-between text-[11px] font-bold text-slate-600 mb-1.5">
                            <span>Pay Directly With:</span>
                            <span class="font-mono text-[10px] text-purple-800">{{ $upiCfg['upi_id'] }}</span>
                        </div>
                        <div class="nkd-quick-app-pills" id="do_app_selector">
                            <button type="button" data-select-app="upi" onclick="selectDirectOrderUpiApp('upi')" class="nkd-app-pill is-active">
                                ⚡ Auto / All UPI
                            </button>
                            <button type="button" data-select-app="phonepe" onclick="selectDirectOrderUpiApp('phonepe')" class="nkd-app-pill">
                                पे PhonePe
                            </button>
                            <button type="button" data-select-app="gpay" onclick="selectDirectOrderUpiApp('gpay')" class="nkd-app-pill">
                                G Google Pay
                            </button>
                            <button type="button" data-select-app="paytm" onclick="selectDirectOrderUpiApp('paytm')" class="nkd-app-pill">
                                P Paytm
                            </button>
                        </div>
                    </div>
                    @endif
                </div>

                <!-- PRIMARY ACTION 1: Direct Instant Launch to Customer's UPI App (Stays visible if customer cancels/hits Back!) -->
                <div id="do_pay_launch_area" class="space-y-2">
                    <button type="button"
                            id="do_proceed_pay_btn"
                            onclick="launchDirectUpiPayment()"
                            class="nkd-proceed-pay-btn">
                        <span>⚡ Proceed to Pay <span id="do_proceed_amount">₹0.00</span></span>
                        <span>&rarr;</span>
                    </button>
                    <p class="text-[11px] text-center text-slate-500">
                        🔒 Payment is mandatory. Opens PhonePe, Google Pay, or Paytm directly with exact price pre-filled.
                    </p>
                </div>

                <!-- PRIMARY ACTION 2: Strict Payment Verification Panel (ONLY opens after customer genuinely switches to UPI app & returns!) -->
                <div id="do_verify_panel" class="hidden space-y-3">
                    <div class="nkd-inline-pay-status space-y-2.5">
                        <div class="flex items-start justify-between gap-2">
                            <div class="text-xs">
                                <div class="font-extrabold text-purple-950">
                                    🔒 Verify Your <span id="do_launched_amount" class="text-purple-800">₹0.00</span> UPI Payment
                                </div>
                                <div class="text-[11px] text-slate-600 mt-0.5">
                                    Enter the <strong>12-digit UTR / UPI Ref No.</strong> &amp; upload your <strong>Payment Screenshot</strong> from PhonePe / GPay / Paytm to unlock Order Confirmation.
                                </div>
                            </div>
                        </div>

                        <div class="flex flex-wrap items-center gap-2">
                            <button type="button" onclick="launchDirectUpiPayment(true)" class="nkd-qr-util-btn">
                                🔄 Pay Again in UPI App
                            </button>
                            <button type="button" onclick="window.NkdUpiPay && window.NkdUpiPay.copyUpiId(this)" class="nkd-qr-util-btn">
                                📋 Copy {{ $upiCfg['upi_id'] }}
                            </button>
                            <button type="button" onclick="toggleDesktopQrFallback()" class="nkd-qr-util-btn">
                                💻 Paying on PC? QR
                            </button>
                        </div>

                        <!-- Optional Desktop-Only Inline QR Fallback (Hidden by default) -->
                        <div id="do_desktop_qr_wrap" class="hidden pt-2 border-t border-purple-200/70 text-center">
                            <div class="nkd-qr-canvas-wrap" style="padding:6px;margin-bottom:4px;">
                                <canvas id="do_qr_canvas" width="360" height="360" style="width:156px;height:156px;" aria-label="Desktop Fallback UPI QR"></canvas>
                            </div>
                            <div class="text-[11px] font-bold text-slate-700">{{ $upiCfg['payee_name'] }} • {{ $upiCfg['upi_id'] }}</div>
                        </div>

                        <!-- Mandatory Verification Field 1: 12-Digit Unique UTR -->
                        <div class="pt-1 text-xs space-y-1">
                            <label for="do_utr" class="block font-bold text-slate-800">
                                1. 12-Digit UTR / UPI Ref Number <span class="text-rose-600">*</span>
                            </label>
                            <input type="text"
                                   id="do_utr"
                                   name="payment_transaction_id"
                                   inputmode="numeric"
                                   maxlength="12"
                                   oninput="onDirectOrderUtrInput(this)"
                                   placeholder="Enter exact 12-digit UTR (e.g. 421598761234)"
                                   class="w-full bg-white border-2 border-slate-200 rounded-xl px-3 py-2 text-xs font-mono font-bold tracking-wider text-slate-900 focus:border-purple-600 outline-hidden">
                            <div id="do_utr_status" class="text-[11px] font-semibold text-slate-500">
                                Check PhonePe → History → Transfer Details → 12-digit UTR
                            </div>
                        </div>

                        <!-- Mandatory Verification Field 2: Payment Success Screenshot -->
                        <div class="text-xs space-y-1">
                            <label for="do_screenshot" class="block font-bold text-slate-800">
                                2. Upload Payment Success Screenshot <span class="text-rose-600">*</span>
                            </label>
                            <input type="file"
                                   id="do_screenshot"
                                   name="payment_screenshot"
                                   accept="image/*"
                                   onchange="previewDirectOrderScreenshot(this)"
                                   class="w-full text-[11px] text-slate-700 bg-white border-2 border-slate-200 rounded-xl p-1.5 cursor-pointer">
                            <div id="do_screenshot_preview_wrap" class="nkd-screenshot-preview hidden">
                                <img id="do_screenshot_preview_img" src="" alt="Payment Screenshot Preview">
                                <div class="flex-1 min-w-0">
                                    <div id="do_screenshot_preview_name" class="text-[11px] font-bold text-slate-800 truncate"></div>
                                    <div class="text-[10px] text-emerald-700 font-bold">✓ Screenshot verified &amp; attached</div>
                                </div>
                                <button type="button" onclick="clearDirectOrderScreenshot()" class="text-xs font-bold text-rose-600 px-2 py-1 cursor-pointer">Remove</button>
                            </div>
                        </div>
                    </div>

                    <!-- LOCKED UNTIL BOTH UTR & SCREENSHOT ARE VERIFIED! -->
                    <button type="submit"
                            id="do_submit_btn"
                            disabled
                            class="nkd-paid-confirm-btn">
                        <span id="do_submit_btn_label">🔒 Complete Payment Verification to Unlock Submit</span>
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>

<!-- Order Success Modal -->
<div id="orderSuccessModal"
     class="fixed inset-0 z-50 overflow-y-auto hidden"
     aria-labelledby="success-modal-title"
     role="dialog"
     aria-modal="true">

    <div class="fixed inset-0 bg-slate-900/70 backdrop-blur-xs transition-opacity" onclick="closeOrderSuccessModal()"></div>

    <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
        <div class="relative transform overflow-hidden rounded-3xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-md border border-slate-100 p-6 sm:p-8 text-center">

            <div class="w-16 h-16 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center mx-auto text-3xl mb-3 shadow-lg shadow-emerald-500/10">
                ✅
            </div>

            <h3 id="success-modal-title" class="text-xl font-extrabold text-slate-900 font-heading">Order Confirmed Successfully!</h3>
            <p class="text-xs text-slate-500 mt-1">
                Your verified UPI payment &amp; order have been received. Our team will dispatch your order shortly.
            </p>

            <div class="my-5 p-4 bg-slate-50 rounded-2xl border border-slate-200/80 text-left text-xs space-y-1.5">
                <div class="flex justify-between">
                    <span class="text-slate-500">Order Number:</span>
                    <span id="succ_order_no" class="font-mono font-bold text-slate-900 select-all">-</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-500">Amount Paid:</span>
                    <span id="succ_order_amount" class="font-bold text-emerald-700">-</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-500">Payment Method:</span>
                    <span id="succ_payment_method" class="font-bold text-purple-700">UPI Online (Verified)</span>
                </div>
                <div id="succ_utr_row" class="hidden flex justify-between">
                    <span class="text-slate-500">Verified UTR / Ref:</span>
                    <span id="succ_order_utr" class="font-mono font-bold text-slate-800">-</span>
                </div>
                <div id="succ_screenshot_row" class="hidden pt-2 border-t border-slate-200 mt-2">
                    <span class="text-[11px] font-bold text-slate-600 block mb-1">Attached Payment Screenshot:</span>
                    <img id="succ_screenshot_img" src="" alt="Payment Proof" class="w-full max-h-36 object-contain rounded-xl border border-slate-200 bg-white">
                </div>
            </div>

            <div class="space-y-2">
                <a id="succ_whatsapp_btn"
                   href="#"
                   target="_blank"
                   class="w-full bg-[#25D366] hover:bg-[#20bd5a] text-white font-extrabold text-xs py-3 px-4 rounded-xl shadow-md transition flex items-center justify-center gap-2">
                    <span>💬 Send Order &amp; Payment Confirmation on WhatsApp</span>
                </a>

                <button type="button"
                        onclick="closeOrderSuccessModal()"
                        class="w-full bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs py-2.5 px-4 rounded-xl transition cursor-pointer">
                    Continue Shopping
                </button>
            </div>

        </div>
    </div>
</div>
