@php
    $upiCfg = \App\Support\UpiConfig::frontendConfig();
@endphp

<!-- Direct Order Checkout Modal (2-Step Payment-First UPI Flow) -->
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
            <div class="flex items-center gap-2.5 mb-3 pb-3 border-b border-slate-100 pr-8">
                <span class="text-xl">⚡</span>
                <div>
                    <h3 id="modal-title" class="text-base sm:text-lg font-extrabold text-slate-900 font-heading">Direct Order &amp; UPI Payment</h3>
                    <p id="do_header_subtitle" class="text-xs text-slate-500">Complete online UPI payment to confirm your order</p>
                </div>
            </div>

            <!-- 2-Step Indicator -->
            <div class="nkd-step-bar">
                <div id="do_step_pill_1" class="nkd-step-pill is-active">
                    <span class="nkd-step-num">1</span>
                    <span>Delivery Details</span>
                </div>
                <div id="do_step_pill_2" class="nkd-step-pill">
                    <span class="nkd-step-num">2</span>
                    <span>Scan &amp; Pay UPI</span>
                </div>
            </div>

            <!-- Error Banner -->
            <div id="directOrderError" class="hidden mb-3 p-3 bg-rose-50 border border-rose-200 text-rose-700 text-xs rounded-xl flex items-center gap-2">
                <span class="text-rose-500 font-bold">⚠️</span>
                <span id="directOrderErrorText"></span>
            </div>

            <!-- Direct Order Form -->
            <form id="directOrderForm" onsubmit="submitDirectOrder(event)" enctype="multipart/form-data">
                @csrf
                <input type="hidden" id="do_product_id" name="product_id" value="">
                <input type="hidden" id="do_variant_id" name="variant_id" value="">
                <input type="hidden" id="do_quantity" name="quantity" value="1">
                <input type="hidden" id="do_payment_app" name="payment_app" value="upi_qr">

                <!-- ========================================================= -->
                <!-- STEP 1: PRODUCT SUMMARY & DELIVERY DETAILS                -->
                <!-- ========================================================= -->
                <div id="do_step_1" class="space-y-4">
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

                    <!-- Price Breakdown & Online Payment Notice -->
                    <div class="bg-slate-50 border border-slate-200 rounded-2xl p-3 text-xs space-y-1.5">
                        <div class="flex items-center justify-between text-slate-600">
                            <span>Product Price Subtotal:</span>
                            <span id="do_subtotal_calc" class="font-bold text-slate-800">₹0.00</span>
                        </div>
                        <div class="flex items-center justify-between text-slate-600">
                            <span>Packing &amp; Delivery:</span>
                            <span class="font-bold text-emerald-700">Free / Live Arrival</span>
                        </div>
                        <div class="pt-1.5 border-t border-slate-200 flex items-center justify-between font-extrabold text-sm text-slate-900">
                            <span>Total Payable (UPI):</span>
                            <span id="do_total_calc" class="text-emerald-700 text-base">₹0.00</span>
                        </div>
                        <div class="pt-1 text-[11px] text-purple-800 flex items-center gap-1.5 font-semibold">
                            <span>📱</span>
                            <span>Online UPI Only — PhonePe, Google Pay (GPay), Paytm &amp; BHIM</span>
                        </div>
                    </div>

                    <!-- Step 1 CTA: Go to UPI Scanner -->
                    <button type="button"
                            id="do_proceed_pay_btn"
                            onclick="proceedToDirectOrderPayment()"
                            class="nkd-proceed-pay-btn">
                        <span>Proceed to Pay <span id="do_proceed_amount">₹0.00</span> (UPI / QR)</span>
                        <span>&rarr;</span>
                    </button>
                </div>

                <!-- ========================================================= -->
                <!-- STEP 2: DYNAMIC UPI QR SCANNER & APP LAUNCHER             -->
                <!-- ========================================================= -->
                <div id="do_step_2" class="hidden space-y-3">
                    <!-- Top Back & Mini Summary Row -->
                    <div class="flex items-center justify-between gap-2">
                        <button type="button" onclick="backToDirectOrderDetails()" class="nkd-back-btn">
                            &larr; Edit Details
                        </button>
                        <div class="text-right text-[11px] text-slate-600 truncate">
                            <span id="do_pay_product_summary" class="font-bold text-slate-800">Product × 1</span>
                        </div>
                    </div>

                    <!-- PhonePe-Branded Dynamic QR Scanner Card -->
                    <div class="nkd-qr-card" id="do_upi_panel">
                        <div class="nkd-phonepe-brand">
                            <span class="nkd-phonepe-icon">पे</span>
                            <span class="nkd-phonepe-wordmark">PhonePe</span>
                        </div>
                        <div class="nkd-accepted-badge">ACCEPTED HERE</div>
                        <div class="nkd-scan-subtitle">Scan &amp; Pay Using PhonePe, Google Pay, Paytm or Any UPI App</div>

                        <!-- Exact Product Price Auto-Locked in QR -->
                        <div class="nkd-amount-lock-pill">
                            <span>Auto-Filled Amount:</span>
                            <strong id="do_qr_amount_badge">₹0.00</strong>
                        </div>

                        <!-- Live Dynamic QR Canvas -->
                        <div class="nkd-qr-canvas-wrap">
                            <canvas id="do_qr_canvas" width="360" height="360" aria-label="Dynamic UPI Payment QR Code"></canvas>
                        </div>

                        <!-- Payee Name & Copyable UPI ID -->
                        <div class="nkd-payee-name">{{ $upiCfg['payee_name'] }}</div>
                        <div class="nkd-upi-id-row">
                            <span>UPI ID:</span>
                            <span class="nkd-upi-id-text">{{ $upiCfg['upi_id'] }}</span>
                            <button type="button" onclick="window.NkdUpiPay && window.NkdUpiPay.copyUpiId(this)" class="nkd-copy-btn">
                                Copy
                            </button>
                        </div>

                        <div class="nkd-accepted-logos">
                            <span class="nkd-mini-chip">PhonePe</span>
                            <span class="nkd-mini-chip">Google Pay</span>
                            <span class="nkd-mini-chip">Paytm</span>
                            <span class="nkd-mini-chip">BHIM UPI</span>
                            <span class="nkd-mini-chip">Amazon Pay</span>
                        </div>

                        <!-- Download Dynamic QR or View Official Static QR -->
                        <div class="nkd-qr-utility-row">
                            <button type="button" onclick="downloadDirectOrderQr()" class="nkd-qr-util-btn">
                                ⬇️ Save QR to Phone
                            </button>
                            <a href="{{ $upiCfg['static_qr_url'] }}" target="_blank" rel="noopener" class="nkd-qr-util-btn">
                                🖼️ View Official PhonePe QR
                            </a>
                        </div>

                        <!-- 1-Tap Pay With Installed UPI Apps -->
                        <div class="nkd-upi-apps-section">
                            <div class="nkd-upi-apps-label">Or Tap Your UPI App to Pay Directly</div>
                            <div class="nkd-upi-apps-grid">
                                <a href="#" data-upi-app="phonepe" class="nkd-upi-app-btn nkd-app-phonepe">
                                    <span class="nkd-app-dot" style="background:rgba(255,255,255,0.22);color:#fff;">पे</span>
                                    <span>PhonePe</span>
                                </a>
                                <a href="#" data-upi-app="gpay" class="nkd-upi-app-btn nkd-app-gpay">
                                    <span class="nkd-app-dot" style="background:#eff6ff;color:#1d4ed8;">G</span>
                                    <span>Google Pay</span>
                                </a>
                                <a href="#" data-upi-app="paytm" class="nkd-upi-app-btn nkd-app-paytm">
                                    <span class="nkd-app-dot" style="background:rgba(255,255,255,0.25);color:#fff;">P</span>
                                    <span>Paytm</span>
                                </a>
                                <a href="#" data-upi-app="upi" class="nkd-upi-app-btn nkd-app-bhim">
                                    <span class="nkd-app-dot" style="background:rgba(255,255,255,0.22);color:#fff;">₹</span>
                                    <span>Any UPI App</span>
                                </a>
                            </div>
                        </div>

                        <!-- Optional UTR & Payment Screenshot Proof -->
                        <div class="nkd-proof-box">
                            <div class="nkd-proof-title">
                                <span>📎 Payment Screenshot / UTR</span>
                                <span class="nkd-optional-tag">Optional</span>
                            </div>
                            <div class="space-y-2 text-xs">
                                <input type="text"
                                       id="do_utr"
                                       name="payment_transaction_id"
                                       maxlength="100"
                                       placeholder="Enter 12-digit UTR / UPI Ref No. (optional)"
                                       class="w-full bg-white border border-slate-200 rounded-xl px-3 py-2 text-xs font-mono text-slate-800 focus:border-emerald-500 outline-hidden">

                                <label class="block">
                                    <span class="block text-[11px] font-semibold text-slate-600 mb-1">Upload Payment Screenshot (optional):</span>
                                    <input type="file"
                                           id="do_screenshot"
                                           name="payment_screenshot"
                                           accept="image/*"
                                           onchange="previewDirectOrderScreenshot(this)"
                                           class="w-full text-[11px] text-slate-600 bg-white border border-slate-200 rounded-xl p-1.5 cursor-pointer">
                                </label>

                                <div id="do_screenshot_preview_wrap" class="nkd-screenshot-preview hidden">
                                    <img id="do_screenshot_preview_img" src="" alt="Payment Screenshot Preview">
                                    <div class="flex-1 min-w-0">
                                        <div id="do_screenshot_preview_name" class="text-[11px] font-bold text-slate-800 truncate"></div>
                                        <div class="text-[10px] text-emerald-700 font-semibold">✓ Ready to attach with order</div>
                                    </div>
                                    <button type="button" onclick="clearDirectOrderScreenshot()" class="text-xs font-bold text-rose-600 hover:text-rose-800 px-2 py-1 cursor-pointer">
                                        Remove
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Step 2 CTA: Confirm Paid & Submit Order -->
                    <button type="submit"
                            id="do_submit_btn"
                            class="nkd-paid-confirm-btn">
                        <span>✅ I Have Paid <span id="do_confirm_amount">₹0.00</span> — Confirm Order</span>
                    </button>

                    <p class="text-[11px] text-center text-slate-500">
                        After completing payment in PhonePe / GPay / Paytm, click the green button above to submit &amp; confirm your order.
                    </p>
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
                Your UPI payment &amp; order have been received. Our team will verify and dispatch your order shortly.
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
                    <span id="succ_payment_method" class="font-bold text-purple-700">UPI Online (PhonePe / GPay / Paytm)</span>
                </div>
                <div id="succ_utr_row" class="hidden flex justify-between">
                    <span class="text-slate-500">UTR / Ref:</span>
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
