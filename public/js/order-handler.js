/**
 * N.K.D Aquatic Fish - Customer Quick Order, Login & Dynamic UPI Payment Flow
 */

(function () {
    // Current customer state
    window.pendingOrderAction = null;

    // Check if user is logged in
    window.isCustomerAuthenticated = function () {
        return Boolean(window.isCustomerLoggedIn && window.currentUser && window.currentUser.name);
    };

    // Open Quick Login Modal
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

    // Close Quick Login Modal
    window.closeQuickLoginModal = function () {
        const modal = document.getElementById('quickLoginModal');
        if (modal) modal.classList.add('hidden');
        const err = document.getElementById('quickLoginError');
        if (err) err.classList.add('hidden');
    };

    // Submit Quick Login Form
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

    /**
     * Trigger WhatsApp Order
     */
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

    /**
     * Direct Order Modal State (2-Step Payment-First Flow)
     */
    window.doUnitPrice = 0;
    window.doMinQty = 1;
    window.doMaxQty = 20;
    window.doProductTitle = '';
    window.doCurrentStep = 1;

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
        setTxt('do_qr_amount_badge', formatted);
        setTxt('do_confirm_amount', formatted);

        const qty = parseInt(document.getElementById('do_quantity')?.value || '1', 10);
        setTxt('do_pay_product_summary', `${window.doProductTitle} × ${qty}`);
    }

    function renderDirectOrderQr() {
        if (!window.NkdUpiPay) return;
        const total = getDirectOrderTotal();
        const qty = parseInt(document.getElementById('do_quantity')?.value || '1', 10);
        const note = `${window.doProductTitle || 'NKD Fish'} x${qty}`;

        const canvas = document.getElementById('do_qr_canvas');
        window.NkdUpiPay.renderQrToCanvas(canvas, total, note);

        const panel = document.getElementById('do_upi_panel');
        window.NkdUpiPay.updateAppLinks(panel, total, note, function (selectedApp) {
            const appInput = document.getElementById('do_payment_app');
            if (appInput) appInput.value = selectedApp;
        });
    }

    function setDirectOrderStep(step) {
        window.doCurrentStep = step;
        const s1 = document.getElementById('do_step_1');
        const s2 = document.getElementById('do_step_2');
        const p1 = document.getElementById('do_step_pill_1');
        const p2 = document.getElementById('do_step_pill_2');
        const sub = document.getElementById('do_header_subtitle');
        const err = document.getElementById('directOrderError');

        if (err) err.classList.add('hidden');

        if (step === 1) {
            if (s1) s1.classList.remove('hidden');
            if (s2) s2.classList.add('hidden');
            if (p1) { p1.classList.add('is-active'); p1.classList.remove('is-done'); }
            if (p2) { p2.classList.remove('is-active', 'is-done'); }
            if (sub) sub.textContent = 'Step 1 of 2: Enter delivery details, then pay via UPI QR';
        } else {
            if (s1) s1.classList.add('hidden');
            if (s2) s2.classList.remove('hidden');
            if (p1) { p1.classList.remove('is-active'); p1.classList.add('is-done'); }
            if (p2) { p2.classList.add('is-active'); }
            if (sub) sub.textContent = 'Step 2 of 2: Pay exact price via PhonePe, GPay, Paytm or any UPI app';
            refreshDirectOrderPriceDisplays();
            renderDirectOrderQr();
        }
    }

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
        if (window.doCurrentStep === 2) {
            renderDirectOrderQr();
        }
    };

    window.triggerDirectOrder = function (productId, variantId = null, qty = 1, productTitle = '', price = 0, imageUrl = '', variantName = 'Standard', minQty = 1, maxQty = 20) {
        const directTask = function () {
            const modal = document.getElementById('directOrderModal');
            if (!modal) return;

            window.doUnitPrice = Number(price) || 0;
            window.doMinQty = Math.max(1, parseInt(minQty || 1, 10));
            window.doMaxQty = Math.max(window.doMinQty, parseInt(maxQty || 20, 10));
            window.doProductTitle = productTitle || 'Product';

            let safeQty = Math.max(window.doMinQty, Math.min(window.doMaxQty, parseInt(qty || window.doMinQty, 10)));

            document.getElementById('do_product_id').value = productId;
            document.getElementById('do_variant_id').value = variantId || '';
            document.getElementById('do_quantity').value = safeQty;
            if (document.getElementById('do_payment_app')) {
                document.getElementById('do_payment_app').value = 'upi_qr';
            }

            document.getElementById('do_product_title').textContent = productTitle;
            document.getElementById('do_product_price').textContent = '₹' + Number(price).toFixed(2);
            document.getElementById('do_variant_label').textContent = variantName;
            document.getElementById('do_display_qty').textContent = safeQty;

            const hintEl = document.getElementById('do_limit_hint');
            if (hintEl) {
                hintEl.textContent = `(Min: ${window.doMinQty}, Max: ${window.doMaxQty})`;
            }

            if (imageUrl) {
                document.getElementById('do_product_image').src = imageUrl;
            }

            if (window.currentUser) {
                document.getElementById('do_name').value = window.currentUser.name || '';
                document.getElementById('do_phone').value = window.currentUser.phone || '';
            }

            // Reset optional proof fields
            const utrEl = document.getElementById('do_utr');
            if (utrEl) utrEl.value = '';
            window.clearDirectOrderScreenshot();

            refreshDirectOrderPriceDisplays();
            setDirectOrderStep(1);
            modal.classList.remove('hidden');
        };

        if (!window.isCustomerAuthenticated()) {
            window.openQuickLoginModal(directTask);
        } else {
            directTask();
        }
    };

    window.proceedToDirectOrderPayment = function () {
        const errBox = document.getElementById('directOrderError');
        const errText = document.getElementById('directOrderErrorText');
        const name = document.getElementById('do_name')?.value.trim() || '';
        const phone = document.getElementById('do_phone')?.value.trim() || '';
        const address = document.getElementById('do_address')?.value.trim() || '';

        if (!name || !phone || !address) {
            errText.textContent = 'Please fill in your name, phone number, and delivery address first to open the UPI payment scanner.';
            errBox.classList.remove('hidden');
            return;
        }

        if (phone.replace(/[^0-9]/g, '').length < 8) {
            errText.textContent = 'Please enter a valid mobile number (at least 8 digits).';
            errBox.classList.remove('hidden');
            return;
        }

        setDirectOrderStep(2);
    };

    window.backToDirectOrderDetails = function () {
        setDirectOrderStep(1);
    };

    window.downloadDirectOrderQr = function () {
        const canvas = document.getElementById('do_qr_canvas');
        if (window.NkdUpiPay && canvas) {
            window.NkdUpiPay.downloadBrandedQr(canvas, getDirectOrderTotal(), window.doProductTitle);
        }
    };

    window.previewDirectOrderScreenshot = function (inputEl) {
        const wrap = document.getElementById('do_screenshot_preview_wrap');
        const img = document.getElementById('do_screenshot_preview_img');
        const nameEl = document.getElementById('do_screenshot_preview_name');
        if (!wrap || !img) return;

        const file = inputEl && inputEl.files && inputEl.files[0];
        if (!file) {
            wrap.classList.add('hidden');
            return;
        }
        const reader = new FileReader();
        reader.onload = function (e) {
            img.src = e.target.result;
            if (nameEl) nameEl.textContent = file.name;
            wrap.classList.remove('hidden');
        };
        reader.readAsDataURL(file);
    };

    window.clearDirectOrderScreenshot = function () {
        const fileEl = document.getElementById('do_screenshot');
        const wrap = document.getElementById('do_screenshot_preview_wrap');
        const img = document.getElementById('do_screenshot_preview_img');
        if (fileEl) fileEl.value = '';
        if (img) img.src = '';
        if (wrap) wrap.classList.add('hidden');
    };

    window.closeDirectOrderModal = function () {
        const modal = document.getElementById('directOrderModal');
        if (modal) modal.classList.add('hidden');
        const err = document.getElementById('directOrderError');
        if (err) err.classList.add('hidden');
    };

    /**
     * Submit Direct Order Form (Only allowed from Step 2 after UPI Payment)
     */
    window.submitDirectOrder = function (event) {
        event.preventDefault();

        // Guard: if user presses Enter on Step 1, take them to Step 2 UPI Scanner instead of bypassing payment!
        if (window.doCurrentStep !== 2) {
            window.proceedToDirectOrderPayment();
            return;
        }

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
        const paymentApp = document.getElementById('do_payment_app')?.value || 'upi_qr';
        const utr = document.getElementById('do_utr')?.value.trim() || '';
        const screenshotFile = document.getElementById('do_screenshot')?.files?.[0] || null;

        if (!name || !phone || !address) {
            errText.textContent = 'Please fill in your name, phone number, and complete delivery address.';
            errBox.classList.remove('hidden');
            return;
        }

        const totalFormatted = '₹' + getDirectOrderTotal().toFixed(2);
        btn.disabled = true;
        btn.innerHTML = '<span>⏳ Confirming Payment &amp; Placing Order...</span>';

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
        formData.append('payment_app', paymentApp);
        if (utr) formData.append('payment_transaction_id', utr);
        if (screenshotFile) formData.append('payment_screenshot', screenshotFile);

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
            btn.disabled = false;
            btn.innerHTML = `<span>✅ I Have Paid <span id="do_confirm_amount">${totalFormatted}</span> — Confirm Order</span>`;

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
                        upi: 'UPI Online (BHIM / Any UPI)',
                        upi_qr: 'UPI Online (QR Scanner)'
                    };
                    const pmEl = document.getElementById('succ_payment_method');
                    if (pmEl) pmEl.textContent = appLabels[data.payment_app] || 'UPI Online';

                    const utrRow = document.getElementById('succ_utr_row');
                    const utrEl = document.getElementById('succ_order_utr');
                    if (utrRow && utrEl) {
                        if (data.payment_transaction_id) {
                            utrEl.textContent = data.payment_transaction_id;
                            utrRow.classList.remove('hidden');
                        } else {
                            utrRow.classList.add('hidden');
                        }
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
                        let waText = `🐟 *UPI Paid Order Confirmation*\nOrder Number: ${data.order_number}\nProduct: ${window.doProductTitle} (Qty: ${quantity})\nAmount Paid: ₹${Number(data.total_amount).toFixed(2)}\nPayment: ${appLabels[data.payment_app] || 'UPI Online'}`;
                        if (data.payment_transaction_id) {
                            waText += `\nUTR / Ref: ${data.payment_transaction_id}`;
                        }
                        waText += `\nCustomer: ${name}\nPhone: ${phone}\nAddress: ${address}\n\nI have completed the UPI payment. Please confirm dispatch!`;
                        waBtn.href = `https://wa.me/${cleanWa}?text=${encodeURIComponent(waText)}`;
                    }

                    succModal.classList.remove('hidden');
                } else if (data.redirect_url) {
                    window.location.href = data.redirect_url;
                }
            } else {
                const firstErr = data?.errors ? Object.values(data.errors)[0]?.[0] : null;
                errText.textContent = firstErr || data.message || 'Failed to place order. Please try again.';
                errBox.classList.remove('hidden');
            }
        })
        .catch(() => {
            btn.disabled = false;
            btn.innerHTML = `<span>✅ I Have Paid <span id="do_confirm_amount">${totalFormatted}</span> — Confirm Order</span>`;
            errText.textContent = 'Server connection error. Please try again.';
            errBox.classList.remove('hidden');
        });
    };

    window.closeOrderSuccessModal = function () {
        const modal = document.getElementById('orderSuccessModal');
        if (modal) modal.classList.add('hidden');
    };

})();
