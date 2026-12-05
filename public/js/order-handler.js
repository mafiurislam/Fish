/**
 * N.K.D Aquatic Fish — Strict Payment-Verified Quick Order System
 *
 * Prevents unpaid orders when a customer clicks "Proceed to Pay" and hits Back without paying:
 * 1) If Live Razorpay keys are configured in Admin -> Payments, launches bank-verified Razorpay UPI
 *    and ONLY submits order upon cryptographic HMAC-SHA256 signature verification.
 * 2) In Direct UPI mode (8101606592@axl):
 *    - Clicking "Proceed to Pay" directly launches PhonePe / GPay / Paytm with exact product price.
 *    - NEVER shows "Payment Done" when the user clicks Back immediately from the UPI app chooser!
 *    - Tracks real app-switch duration via visibilitychange; returning < 5s flags "Payment Not Completed".
 *    - Only unlocks "Payment Done — Submit Order" after BOTH:
 *      (a) Live server-verified unique 12-digit numeric UTR (/customer/verify-upi-utr), AND
 *      (b) Valid Payment Success Screenshot attached.
 */

(function () {
    window.pendingOrderAction = null;

    window.isCustomerAuthenticated = function () {
        return Boolean(window.isCustomerLoggedIn && window.currentUser && window.currentUser.name);
    };

    window.openQuickLoginModal = function (callbackAction) {
        if (callbackAction) {
            window.pendingOrderAction = callbackAction;
        }
        const modal = document.getElementById('quickLoginModal');
        if (modal) {
            modal.classList.remove('hidden');
            const nameInput = document.getElementById('ql_name');
            if (nameInput) setTimeout(() => nameInput.focus(), 100);
        }
    };

    window.closeQuickLoginModal = function () {
        const modal = document.getElementById('quickLoginModal');
        if (modal) modal.classList.add('hidden');
        const err = document.getElementById('quickLoginError');
        if (err) err.classList.add('hidden');
    };

    window.submitQuickLogin = function (event) {
        event.preventDefault();
        const btn = document.getElementById('ql_submit_btn');
        const errBox = document.getElementById('quickLoginError');
        const errText = document.getElementById('quickLoginErrorText');

        const name = document.getElementById('ql_name').value.trim();
        const phone = document.getElementById('ql_phone').value.trim();

        if (!name || !phone) {
            errText.textContent = 'Please enter both your name and mobile number.';
            errBox.classList.remove('hidden');
            return;
        }

        btn.disabled = true;
        btn.innerHTML = '<span>Logging in...</span>';

        const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

        fetch('/customer/quick-login', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': token || ''
            },
            body: JSON.stringify({ name: name, phone: phone })
        })
        .then(res => res.json())
        .then(data => {
            btn.disabled = false;
            btn.innerHTML = '<span>Login &amp; Continue</span> <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>';

            if (data.success) {
                window.isCustomerLoggedIn = true;
                window.currentUser = data.user;
                localStorage.setItem('nkd_customer', JSON.stringify(data.user));
                window.closeQuickLoginModal();

                if (window.showToast) {
                    window.showToast(data.message, 'success');
                }

                if (window.pendingOrderAction && typeof window.pendingOrderAction === 'function') {
                    const action = window.pendingOrderAction;
                    window.pendingOrderAction = null;
                    action();
                } else {
                    location.reload();
                }
            } else {
                errText.textContent = data.message || 'Login failed. Please try again.';
                errBox.classList.remove('hidden');
            }
        })
        .catch(() => {
            btn.disabled = false;
            btn.innerHTML = '<span>Login &amp; Continue</span>';
            errText.textContent = 'Server connection error. Please try again.';
            errBox.classList.remove('hidden');
        });
    };

    window.triggerWhatsAppOrder = function (productId, variantId = null, qty = 1) {
        const orderTask = function () {
            const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
            const payload = {
                product_id: productId,
                variant_id: variantId,
                quantity: qty,
                name: window.currentUser ? window.currentUser.name : '',
                phone: window.currentUser ? window.currentUser.phone : ''
            };

            fetch('/customer/whatsapp-order', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': token || ''
                },
                body: JSON.stringify(payload)
            })
            .then(r => r.json())
            .then(data => {
                if (data.success && data.whatsapp_url) {
                    window.open(data.whatsapp_url, '_blank');
                    if (window.showToast) {
                        window.showToast('WhatsApp opened. Please send the message to confirm your order.', 'success');
                    }
                } else {
                    alert(data.message || 'Could not generate WhatsApp order link.');
                }
            })
            .catch(() => {
                alert('Failed to connect to WhatsApp. Please try again.');
            });
        };

        if (!window.isCustomerAuthenticated()) {
            window.openQuickLoginModal(orderTask);
        } else {
            orderTask();
        }
    };

    // =========================================================================
    // STRICT DIRECT ORDER PAYMENT STATE
    // =========================================================================
    window.doUnitPrice = 0;
    window.doMinQty = 1;
    window.doMaxQty = 20;
    window.doProductTitle = '';
    window.doSelectedUpiApp = 'upi';

    // Real App-Switch & Verification Tracking
    window.doWaitingForUpiReturn = false;
    window.doLeftBrowserAt = 0;
    window.doLeftBrowserDetected = false;
    window.doChooserCancelTimer = null;
    window.doUtrVerified = false;
    window.doVerifiedUtrValue = '';
    window.doScreenshotValid = false;
    window.doUtrCheckTimer = null;

    const MIN_UPI_PAYMENT_SECONDS = 5; // Real PhonePe/GPay PIN entry takes >= 5 seconds

    function getDirectOrderTotal() {
        const qty = parseInt(document.getElementById('do_quantity')?.value || '1', 10);
        return Math.round(Number(window.doUnitPrice) * Number(qty) * 100) / 100;
    }

    function refreshDirectOrderPriceDisplays() {
        const total = getDirectOrderTotal();
        const formatted = '₹' + total.toFixed(2);
        const setTxt = (id, txt) => {
            const el = document.getElementById(id);
            if (el) el.textContent = txt;
        };

        setTxt('do_subtotal_calc', formatted);
        setTxt('do_total_calc', formatted);
        setTxt('do_proceed_amount', formatted);
        setTxt('do_launched_amount', formatted);
        updateSubmitLockState();

        const qrWrap = document.getElementById('do_desktop_qr_wrap');
        if (qrWrap && !qrWrap.classList.contains('hidden')) {
            renderDesktopFallbackQr();
        }
    }

    function updateSubmitLockState() {
        const btn = document.getElementById('do_submit_btn');
        const label = document.getElementById('do_submit_btn_label');
        if (!btn) return;

        const totalFormatted = '₹' + getDirectOrderTotal().toFixed(2);
        const ready = Boolean(window.doUtrVerified && window.doScreenshotValid);

        btn.disabled = !ready;
        if (ready) {
            btn.classList.add('nkd-pulse-ready');
            if (label) label.textContent = `✅ Payment Verified (${totalFormatted}) — Submit Order`;
        } else {
            btn.classList.remove('nkd-pulse-ready');
            if (!window.doUtrVerified && !window.doScreenshotValid) {
                if (label) label.textContent = '🔒 Enter 12-Digit UTR & Upload Screenshot to Unlock';
            } else if (!window.doUtrVerified) {
                if (label) label.textContent = '🔒 Enter Valid 12-Digit UTR Number to Unlock';
            } else {
                if (label) label.textContent = '🔒 Upload Payment Success Screenshot to Unlock';
            }
        }
    }

    function renderDesktopFallbackQr() {
        if (!window.NkdUpiPay) return;
        const canvas = document.getElementById('do_qr_canvas');
        if (!canvas) return;
        const qty = parseInt(document.getElementById('do_quantity')?.value || '1', 10);
        const note = `${window.doProductTitle || 'NKD Fish'} x${qty}`;
        window.NkdUpiPay.renderQrToCanvas(canvas, getDirectOrderTotal(), note);
    }

    function showNotPaidWarning(msg) {
        const warn = document.getElementById('do_not_paid_warning');
        const warnText = document.getElementById('do_not_paid_warning_text');
        if (warnText && msg) warnText.textContent = msg;
        if (warn) warn.classList.remove('hidden');
    }

    function hideNotPaidWarning() {
        const warn = document.getElementById('do_not_paid_warning');
        if (warn) warn.classList.add('hidden');
    }

    window.openDirectOrderVerificationPanel = function () {
        hideNotPaidWarning();
        const launchArea = document.getElementById('do_pay_launch_area');
        const verifyPanel = document.getElementById('do_verify_panel');
        if (launchArea) launchArea.classList.add('hidden');
        if (verifyPanel) verifyPanel.classList.remove('hidden');
        refreshDirectOrderPriceDisplays();
        updateSubmitLockState();
    };

    window.selectDirectOrderUpiApp = function (appKey) {
        window.doSelectedUpiApp = appKey || 'upi';
        const hiddenInput = document.getElementById('do_payment_app');
        if (hiddenInput) hiddenInput.value = window.doSelectedUpiApp;

        const selector = document.getElementById('do_app_selector');
        if (selector) {
            selector.querySelectorAll('[data-select-app]').forEach((btn) => {
                btn.classList.toggle('is-active', btn.getAttribute('data-select-app') === window.doSelectedUpiApp);
            });
        }
    };

    window.adjustDirectOrderQty = function (delta) {
        const qtyInput = document.getElementById('do_quantity');
        if (!qtyInput) return;
        let current = parseInt(qtyInput.value || '1', 10);
        let next = current + delta;
        if (next < window.doMinQty) {
            if (window.showNotificationToast) {
                window.showNotificationToast('Minimum order quantity is ' + window.doMinQty + '.', 'warning');
            }
            next = window.doMinQty;
        }
        if (next > window.doMaxQty) {
            if (window.showNotificationToast) {
                window.showNotificationToast('Maximum order quantity is ' + window.doMaxQty + '.', 'warning');
            }
            next = window.doMaxQty;
        }
        qtyInput.value = next;
        document.getElementById('do_display_qty').textContent = next;
        refreshDirectOrderPriceDisplays();
    };

    window.triggerDirectOrder = function (productId, variantId = null, qty = 1, productTitle = '', price = 0, imageUrl = '', variantName = 'Standard', minQty = 1, maxQty = 20) {
        const directTask = function () {
            const modal = document.getElementById('directOrderModal');
            if (!modal) return;

            window.doUnitPrice = Number(price) || 0;
            window.doMinQty = Math.max(1, parseInt(minQty || 1, 10));
            window.doMaxQty = Math.max(window.doMinQty, parseInt(maxQty || 20, 10));
            window.doProductTitle = productTitle || 'Product';

            // Reset ALL payment verification flags
            window.doWaitingForUpiReturn = false;
            window.doLeftBrowserAt = 0;
            window.doLeftBrowserDetected = false;
            if (window.doChooserCancelTimer) {
                clearTimeout(window.doChooserCancelTimer);
                window.doChooserCancelTimer = null;
            }
            window.doUtrVerified = false;
            window.doVerifiedUtrValue = '';
            window.doScreenshotValid = false;

            let safeQty = Math.max(window.doMinQty, Math.min(window.doMaxQty, parseInt(qty || window.doMinQty, 10)));

            document.getElementById('do_product_id').value = productId;
            document.getElementById('do_variant_id').value = variantId || '';
            document.getElementById('do_quantity').value = safeQty;
            window.selectDirectOrderUpiApp('upi');

            document.getElementById('do_product_title').textContent = productTitle;
            document.getElementById('do_product_price').textContent = '₹' + Number(price).toFixed(2);
            document.getElementById('do_variant_label').textContent = variantName;
            document.getElementById('do_display_qty').textContent = safeQty;

            const hintEl = document.getElementById('do_limit_hint');
            if (hintEl) hintEl.textContent = `(Min: ${window.doMinQty}, Max: ${window.doMaxQty})`;

            if (imageUrl) {
                document.getElementById('do_product_image').src = imageUrl;
            }

            if (window.currentUser) {
                document.getElementById('do_name').value = window.currentUser.name || '';
                document.getElementById('do_phone').value = window.currentUser.phone || '';
            }

            // Reset modal UI: ONLY "Proceed to Pay" is visible — NO "Payment Done" button!
            const launchArea = document.getElementById('do_pay_launch_area');
            const verifyPanel = document.getElementById('do_verify_panel');
            const qrWrap = document.getElementById('do_desktop_qr_wrap');
            const errBox = document.getElementById('directOrderError');
            const utrStatus = document.getElementById('do_utr_status');

            if (launchArea) launchArea.classList.remove('hidden');
            if (verifyPanel) verifyPanel.classList.add('hidden');
            if (qrWrap) qrWrap.classList.add('hidden');
            if (errBox) errBox.classList.add('hidden');
            hideNotPaidWarning();

            const utrEl = document.getElementById('do_utr');
            if (utrEl) utrEl.value = '';
            if (utrStatus) {
                utrStatus.className = 'text-[11px] font-semibold text-slate-500';
                utrStatus.textContent = 'Check PhonePe → History → Transfer Details → 12-digit UTR';
            }
            window.clearDirectOrderScreenshot();

            refreshDirectOrderPriceDisplays();
            modal.classList.remove('hidden');
        };

        if (!window.isCustomerAuthenticated()) {
            window.openQuickLoginModal(directTask);
        } else {
            directTask();
        }
    };

    /**
     * Launch Payment:
     * - If live Razorpay keys are active, launches 100% bank-verified Razorpay UPI checkout.
     * - Otherwise launches native PhonePe / GPay / Paytm deep link and tracks real app switch
     *   (NEVER shows "Payment Done" if user hits Back immediately without paying!).
     */
    window.launchDirectUpiPayment = function (isRetry = false) {
        const errBox = document.getElementById('directOrderError');
        const errText = document.getElementById('directOrderErrorText');
        const name = document.getElementById('do_name')?.value.trim() || '';
        const phone = document.getElementById('do_phone')?.value.trim() || '';
        const address = document.getElementById('do_address')?.value.trim() || '';

        if (!name || !phone || !address) {
            errText.textContent = 'Please fill in your name, phone number, and delivery address first.';
            errBox.classList.remove('hidden');
            return;
        }

        if (phone.replace(/[^0-9]/g, '').length < 8) {
            errText.textContent = 'Please enter a valid mobile number (at least 8 digits).';
            errBox.classList.remove('hidden');
            return;
        }

        if (errBox) errBox.classList.add('hidden');
        hideNotPaidWarning();

        // MODE A: 100% Bank-Verified Razorpay UPI (auto-enabled when live keys are saved in Admin -> Payments)
        if (window.NKD_UPI_CONFIG && window.NKD_UPI_CONFIG.razorpay_enabled && typeof window.Razorpay === 'function') {
            launchRazorpayBankVerifiedCheckout(name, phone, address);
            return;
        }

        // MODE B: Direct UPI Deep Link + Real App-Switch Detection + Strict UTR/Screenshot Lock
        const total = getDirectOrderTotal();
        const qty = parseInt(document.getElementById('do_quantity')?.value || '1', 10);
        const note = `${window.doProductTitle || 'NKD Fish'} x${qty}`;

        // Start tracking whether user genuinely enters PhonePe / GPay / Paytm
        window.doWaitingForUpiReturn = true;
        window.doLeftBrowserDetected = false;
        window.doLeftBrowserAt = 0;

        if (window.doChooserCancelTimer) {
            clearTimeout(window.doChooserCancelTimer);
        }

        // Synchronously open PhonePe / GPay / Paytm with exact product price pre-filled
        if (window.NkdUpiPay) {
            window.NkdUpiPay.launchDirectUpiApp(total, note, window.doSelectedUpiApp || 'upi');
        }

        // If user hits Back on Android's "Open with" chooser without selecting any UPI app,
        // the browser stays visible (never transitions to hidden). Detect this after 2.5s and warn!
        const isMobile = /Android|iPhone|iPad|iPod/i.test(navigator.userAgent || '');
        window.doChooserCancelTimer = setTimeout(function () {
            if (window.doWaitingForUpiReturn && !window.doLeftBrowserDetected && document.visibilityState === 'visible') {
                window.doWaitingForUpiReturn = false;
                if (!isRetry) {
                    if (isMobile) {
                        showNotPaidWarning(
                            `No UPI app payment was started for ₹${total.toFixed(2)}. Please tap "Proceed to Pay", select PhonePe / GPay / Paytm, and complete payment.`
                        );
                    } else {
                        // Desktop browser has no installed mobile UPI app — offer QR + strict UTR/Screenshot verification
                        showNotPaidWarning(
                            `You are on a computer without a mobile UPI app. Scan the QR from your phone or pay ₹${total.toFixed(2)} to ${(window.NKD_UPI_CONFIG?.upi_id || '8101606592@axl')}, then verify your 12-digit UTR & screenshot.`
                        );
                    }
                }
            }
        }, 2500);
    };

    // Detect real switch into PhonePe / GPay / Paytm and return back to browser
    document.addEventListener('visibilitychange', function () {
        if (!window.doWaitingForUpiReturn) return;

        if (document.visibilityState === 'hidden') {
            // Browser actually went into background (user selected PhonePe / GPay / Paytm!)
            window.doLeftBrowserDetected = true;
            window.doLeftBrowserAt = Date.now();
            if (window.doChooserCancelTimer) {
                clearTimeout(window.doChooserCancelTimer);
                window.doChooserCancelTimer = null;
            }
        } else if (document.visibilityState === 'visible' && window.doLeftBrowserDetected) {
            window.doWaitingForUpiReturn = false;
            const elapsedSec = (Date.now() - window.doLeftBrowserAt) / 1000;
            const total = getDirectOrderTotal();

            if (elapsedSec < MIN_UPI_PAYMENT_SECONDS) {
                // User returned immediately (hit Back / cancelled before paying!) -> DO NOT unlock!
                showNotPaidWarning(
                    `You returned in ${Math.max(1, Math.round(elapsedSec))}s before completing the ₹${total.toFixed(2)} payment. Please pay in PhonePe / GPay / Paytm first — order submission stays locked.`
                );
                if (window.showNotificationToast) {
                    window.showNotificationToast('Payment not completed! Please finish payment in PhonePe / GPay / Paytm first.', 'warning');
                }
            } else {
                // User genuinely spent time in the UPI app -> open Strict Verification Panel (UTR + Screenshot required!)
                window.openDirectOrderVerificationPanel();
                if (window.showNotificationToast) {
                    window.showNotificationToast('Enter your 12-digit UTR & upload Payment Screenshot to verify & confirm your order.', 'info');
                }
            }
        }
    });

    /**
     * Live server-side verification of 12-digit UTR (rejects fake numbers & already-used UTRs!)
     */
    window.onDirectOrderUtrInput = function (inputEl) {
        const digitsOnly = String(inputEl.value || '').replace(/[^0-9]/g, '').slice(0, 12);
        if (inputEl.value !== digitsOnly) {
            inputEl.value = digitsOnly;
        }

        window.doUtrVerified = false;
        window.doVerifiedUtrValue = '';
        updateSubmitLockState();

        const statusEl = document.getElementById('do_utr_status');
        if (window.doUtrCheckTimer) clearTimeout(window.doUtrCheckTimer);

        if (digitsOnly.length < 12) {
            if (statusEl) {
                statusEl.className = 'text-[11px] font-semibold text-slate-500';
                statusEl.textContent = digitsOnly.length === 0
                    ? 'Check PhonePe → History → Transfer Details → 12-digit UTR'
                    : `Enter all 12 digits (${digitsOnly.length}/12 entered)`;
            }
            return;
        }

        if (statusEl) {
            statusEl.className = 'text-[11px] font-bold text-purple-700';
            statusEl.textContent = '⏳ Verifying 12-digit UTR on server...';
        }

        window.doUtrCheckTimer = setTimeout(function () {
            const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
            fetch('/customer/verify-upi-utr', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': token || ''
                },
                body: JSON.stringify({ utr: digitsOnly })
            })
            .then(r => r.json().then(data => ({ ok: r.ok, data })))
            .then(({ ok, data }) => {
                if (ok && data.valid) {
                    window.doUtrVerified = true;
                    window.doVerifiedUtrValue = data.utr;
                    if (statusEl) {
                        statusEl.className = 'text-[11px] font-bold text-emerald-700';
                        statusEl.textContent = '✓ ' + (data.message || 'Valid unique 12-digit UTR verified.');
                    }
                } else {
                    window.doUtrVerified = false;
                    window.doVerifiedUtrValue = '';
                    if (statusEl) {
                        statusEl.className = 'text-[11px] font-bold text-rose-600';
                        statusEl.textContent = '✗ ' + (data.message || 'Invalid or already used UTR number.');
                    }
                }
                updateSubmitLockState();
            })
            .catch(() => {
                window.doUtrVerified = false;
                if (statusEl) {
                    statusEl.className = 'text-[11px] font-bold text-rose-600';
                    statusEl.textContent = '✗ Could not verify UTR. Please check internet connection.';
                }
                updateSubmitLockState();
            });
        }, 250);
    };

    window.toggleDesktopQrFallback = function () {
        const qrWrap = document.getElementById('do_desktop_qr_wrap');
        if (!qrWrap) return;
        const willShow = qrWrap.classList.contains('hidden');
        qrWrap.classList.toggle('hidden');
        if (willShow) {
            renderDesktopFallbackQr();
        }
    };

    window.previewDirectOrderScreenshot = function (inputEl) {
        const wrap = document.getElementById('do_screenshot_preview_wrap');
        const img = document.getElementById('do_screenshot_preview_img');
        const nameEl = document.getElementById('do_screenshot_preview_name');
        const errBox = document.getElementById('directOrderError');
        const errText = document.getElementById('directOrderErrorText');

        const file = inputEl && inputEl.files && inputEl.files[0];
        if (!file) {
            window.doScreenshotValid = false;
            if (wrap) wrap.classList.add('hidden');
            updateSubmitLockState();
            return;
        }

        if (!file.type || !file.type.startsWith('image/')) {
            window.doScreenshotValid = false;
            inputEl.value = '';
            if (errText && errBox) {
                errText.textContent = 'Please upload a valid image screenshot (JPG, PNG, or WEBP).';
                errBox.classList.remove('hidden');
            }
            updateSubmitLockState();
            return;
        }

        if (file.size > 5 * 1024 * 1024) {
            window.doScreenshotValid = false;
            inputEl.value = '';
            if (errText && errBox) {
                errText.textContent = 'Screenshot image must be smaller than 5 MB.';
                errBox.classList.remove('hidden');
            }
            updateSubmitLockState();
            return;
        }

        if (errBox) errBox.classList.add('hidden');
        window.doScreenshotValid = true;
        updateSubmitLockState();

        if (wrap && img) {
            const reader = new FileReader();
            reader.onload = function (e) {
                img.src = e.target.result;
                if (nameEl) nameEl.textContent = file.name;
                wrap.classList.remove('hidden');
            };
            reader.readAsDataURL(file);
        }
    };

    window.clearDirectOrderScreenshot = function () {
        const fileEl = document.getElementById('do_screenshot');
        const wrap = document.getElementById('do_screenshot_preview_wrap');
        const img = document.getElementById('do_screenshot_preview_img');
        if (fileEl) fileEl.value = '';
        if (img) img.src = '';
        if (wrap) wrap.classList.add('hidden');
        window.doScreenshotValid = false;
        updateSubmitLockState();
    };

    window.closeDirectOrderModal = function () {
        window.doWaitingForUpiReturn = false;
        if (window.doChooserCancelTimer) {
            clearTimeout(window.doChooserCancelTimer);
            window.doChooserCancelTimer = null;
        }
        const modal = document.getElementById('directOrderModal');
        if (modal) modal.classList.add('hidden');
        const err = document.getElementById('directOrderError');
        if (err) err.classList.add('hidden');
    };

    /**
     * Razorpay 100% Bank-Verified Checkout Flow (auto-activated when live keys exist in Admin -> Payments)
     */
    function launchRazorpayBankVerifiedCheckout(name, phone, address) {
        const btn = document.getElementById('do_proceed_pay_btn');
        const errBox = document.getElementById('directOrderError');
        const errText = document.getElementById('directOrderErrorText');
        const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

        const productId = document.getElementById('do_product_id').value;
        const variantId = document.getElementById('do_variant_id').value;
        const quantity = document.getElementById('do_quantity').value;

        if (btn) btn.disabled = true;

        fetch('/payment/razorpay/create-order', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': token || ''
            },
            body: JSON.stringify({
                product_id: productId,
                variant_id: variantId || null,
                quantity: quantity
            })
        })
        .then(r => r.json())
        .then(data => {
            if (btn) btn.disabled = false;
            if (!data.success || !data.razorpay_order_id) {
                errText.textContent = data.message || 'Could not start online payment.';
                errBox.classList.remove('hidden');
                return;
            }

            const rzp = new window.Razorpay({
                key: data.key_id,
                amount: data.amount_paise,
                currency: 'INR',
                name: (window.NKD_UPI_CONFIG && window.NKD_UPI_CONFIG.store_name) || 'N.K.D Aquatic Fish',
                description: `${window.doProductTitle} × ${quantity}`,
                order_id: data.razorpay_order_id,
                prefill: { name: name, contact: phone },
                theme: { color: '#5f259f' },
                modal: {
                    ondismiss: function () {
                        showNotPaidWarning('Payment was cancelled before completion. No order was placed.');
                    }
                },
                handler: function (response) {
                    // Cryptographic bank-verified signature received -> submit order immediately!
                    submitOrderPayload({
                        razorpay_payment_id: response.razorpay_payment_id,
                        razorpay_order_id: response.razorpay_order_id,
                        razorpay_signature: response.razorpay_signature
                    });
                }
            });
            rzp.open();
        })
        .catch(() => {
            if (btn) btn.disabled = false;
            errText.textContent = 'Could not connect to payment gateway. Please try again.';
            errBox.classList.remove('hidden');
        });
    }

    function submitOrderPayload(razorpayProof = null) {
        const btn = document.getElementById('do_submit_btn');
        const errBox = document.getElementById('directOrderError');
        const errText = document.getElementById('directOrderErrorText');

        const productId = document.getElementById('do_product_id').value;
        const variantId = document.getElementById('do_variant_id').value;
        const quantity = document.getElementById('do_quantity').value;
        const name = document.getElementById('do_name').value.trim();
        const phone = document.getElementById('do_phone').value.trim();
        const address = document.getElementById('do_address').value.trim();
        const notes = document.getElementById('do_notes')?.value.trim() || '';
        const paymentApp = document.getElementById('do_payment_app')?.value || 'upi';
        const utr = document.getElementById('do_utr')?.value.trim() || '';
        const screenshotFile = document.getElementById('do_screenshot')?.files?.[0] || null;

        if (btn) {
            btn.disabled = true;
            btn.classList.remove('nkd-pulse-ready');
            btn.innerHTML = '<span>⏳ Verifying Payment &amp; Confirming Order...</span>';
        }

        const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

        const formData = new FormData();
        formData.append('product_id', productId);
        if (variantId) formData.append('variant_id', variantId);
        formData.append('quantity', quantity);
        formData.append('name', name);
        formData.append('phone', phone);
        formData.append('address', address);
        if (notes) formData.append('notes', notes);
        formData.append('payment_confirmed', '1');
        formData.append('payment_app', razorpayProof ? 'razorpay_upi' : paymentApp);

        if (razorpayProof) {
            formData.append('razorpay_payment_id', razorpayProof.razorpay_payment_id);
            formData.append('razorpay_order_id', razorpayProof.razorpay_order_id);
            formData.append('razorpay_signature', razorpayProof.razorpay_signature);
        } else {
            formData.append('payment_transaction_id', utr);
            if (screenshotFile) formData.append('payment_screenshot', screenshotFile);
        }

        fetch('/customer/quick-order', {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': token || ''
            },
            body: formData
        })
        .then(r => r.json().then(data => ({ ok: r.ok, data })))
        .then(({ ok, data }) => {
            if (btn) {
                btn.innerHTML = '<span id="do_submit_btn_label"></span>';
                updateSubmitLockState();
            }

            if (ok && data.success) {
                window.closeDirectOrderModal();

                const succModal = document.getElementById('orderSuccessModal');
                if (succModal) {
                    document.getElementById('succ_order_no').textContent = data.order_number;
                    document.getElementById('succ_order_amount').textContent = '₹' + Number(data.total_amount).toFixed(2);

                    const appLabels = {
                        phonepe: 'UPI Online (PhonePe)',
                        gpay: 'UPI Online (Google Pay)',
                        paytm: 'UPI Online (Paytm)',
                        razorpay_upi: 'UPI Online (Bank Verified)',
                        upi: 'UPI Online (Verified)'
                    };
                    const pmEl = document.getElementById('succ_payment_method');
                    if (pmEl) pmEl.textContent = appLabels[data.payment_app] || 'UPI Online (Verified)';

                    const utrRow = document.getElementById('succ_utr_row');
                    const utrEl = document.getElementById('succ_order_utr');
                    if (utrRow && utrEl && data.payment_transaction_id) {
                        utrEl.textContent = data.payment_transaction_id;
                        utrRow.classList.remove('hidden');
                    }

                    const ssRow = document.getElementById('succ_screenshot_row');
                    const ssImg = document.getElementById('succ_screenshot_img');
                    if (ssRow && ssImg) {
                        if (data.screenshot_url) {
                            ssImg.src = data.screenshot_url;
                            ssRow.classList.remove('hidden');
                        } else {
                            ssRow.classList.add('hidden');
                        }
                    }

                    const waBtn = document.getElementById('succ_whatsapp_btn');
                    if (waBtn) {
                        const storeWa = (window.NKD_UPI_CONFIG && window.NKD_UPI_CONFIG.whatsapp) || '8101606592';
                        const cleanWa = storeWa.length === 10 ? '91' + storeWa : storeWa;
                        let waText = `🐟 *Verified UPI Paid Order*\nOrder Number: ${data.order_number}\nProduct: ${window.doProductTitle} (Qty: ${quantity})\nAmount Paid: ₹${Number(data.total_amount).toFixed(2)}\nUTR / Ref: ${data.payment_transaction_id || '-'}\nCustomer: ${name}\nPhone: ${phone}\nAddress: ${address}\n\nPayment verified! Please confirm dispatch.`;
                        waBtn.href = `https://wa.me/${cleanWa}?text=${encodeURIComponent(waText)}`;
                    }

                    succModal.classList.remove('hidden');
                } else if (data.redirect_url) {
                    window.location.href = data.redirect_url;
                }
            } else {
                const firstErr = data?.errors ? Object.values(data.errors)[0]?.[0] : null;
                errText.textContent = firstErr || data.message || 'Payment verification failed. Please complete payment first.';
                errBox.classList.remove('hidden');
            }
        })
        .catch(() => {
            if (btn) {
                btn.innerHTML = '<span id="do_submit_btn_label"></span>';
                updateSubmitLockState();
            }
            errText.textContent = 'Server connection error. Please try again.';
            errBox.classList.remove('hidden');
        });
    }

    /**
     * Submit Direct Order Form — STRICTLY BLOCKED unless both UTR & Screenshot are verified!
     */
    window.submitDirectOrder = function (event) {
        event.preventDefault();

        const verifyPanel = document.getElementById('do_verify_panel');
        if (!verifyPanel || verifyPanel.classList.contains('hidden')) {
            window.launchDirectUpiPayment();
            return;
        }

        if (!window.doUtrVerified || !window.doScreenshotValid) {
            const errBox = document.getElementById('directOrderError');
            const errText = document.getElementById('directOrderErrorText');
            errText.textContent = 'Payment not verified! Please enter your valid 12-digit UTR number and upload your PhonePe / GPay / Paytm payment success screenshot first.';
            errBox.classList.remove('hidden');
            return;
        }

        submitOrderPayload(null);
    };

    window.closeOrderSuccessModal = function () {
        const modal = document.getElementById('orderSuccessModal');
        if (modal) modal.classList.add('hidden');
    };

})();
