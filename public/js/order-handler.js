/**
 * N.K.D Aquatic Fish - Customer Quick Order & Login System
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
                // Save customer state
                window.isCustomerLoggedIn = true;
                window.currentUser = data.user;
                localStorage.setItem('nkd_customer', JSON.stringify(data.user));

                // Close login modal
                window.closeQuickLoginModal();

                if (window.showToast) {
                    window.showToast(data.message, 'success');
                }

                // If there was an action waiting, execute it!
                if (window.pendingOrderAction && typeof window.pendingOrderAction === 'function') {
                    const action = window.pendingOrderAction;
                    window.pendingOrderAction = null;
                    action();
                } else {
                    // Update user badge in header
                    location.reload();
                }
            } else {
                errText.textContent = data.message || 'Login failed. Please try again.';
                errBox.classList.remove('hidden');
            }
        })
        .catch(err => {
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
                    // Open WhatsApp in new tab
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
     * Trigger Direct Order Modal
     */
    window.doUnitPrice = 0;
    window.doMinQty = 1;
    window.doMaxQty = 20;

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
        const total = Number(window.doUnitPrice) * Number(next);
        document.getElementById('do_subtotal_calc').textContent = '₹' + total.toFixed(2);
        document.getElementById('do_total_calc').textContent = '₹' + total.toFixed(2);
    };

    window.triggerDirectOrder = function (productId, variantId = null, qty = 1, productTitle = '', price = 0, imageUrl = '', variantName = 'Standard', minQty = 1, maxQty = 20) {
        const directTask = function () {
            const modal = document.getElementById('directOrderModal');
            if (!modal) return;

            window.doUnitPrice = Number(price) || 0;
            window.doMinQty = Math.max(1, parseInt(minQty || 1, 10));
            window.doMaxQty = Math.max(window.doMinQty, parseInt(maxQty || 20, 10));

            let safeQty = Math.max(window.doMinQty, Math.min(window.doMaxQty, parseInt(qty || window.doMinQty, 10)));

            document.getElementById('do_product_id').value = productId;
            document.getElementById('do_variant_id').value = variantId || '';
            document.getElementById('do_quantity').value = safeQty;

            document.getElementById('do_product_title').textContent = productTitle;
            document.getElementById('do_product_price').textContent = '₹' + Number(price).toFixed(2);
            document.getElementById('do_variant_label').textContent = variantName;
            document.getElementById('do_display_qty').textContent = safeQty;

            const hintEl = document.getElementById('do_limit_hint');
            if (hintEl) {
                hintEl.textContent = `(Min: ${window.doMinQty}, Max: ${window.doMaxQty})`;
            }
            
            const total = Number(price) * Number(safeQty);
            document.getElementById('do_subtotal_calc').textContent = '₹' + total.toFixed(2);
            document.getElementById('do_total_calc').textContent = '₹' + total.toFixed(2);

            if (imageUrl) {
                document.getElementById('do_product_image').src = imageUrl;
            }

            // Fill customer details if available
            if (window.currentUser) {
                document.getElementById('do_name').value = window.currentUser.name || '';
                document.getElementById('do_phone').value = window.currentUser.phone || '';
            }

            modal.classList.remove('hidden');
        };

        if (!window.isCustomerAuthenticated()) {
            window.openQuickLoginModal(directTask);
        } else {
            directTask();
        }
    };

    window.closeDirectOrderModal = function () {
        const modal = document.getElementById('directOrderModal');
        if (modal) modal.classList.add('hidden');
        const err = document.getElementById('directOrderError');
        if (err) err.classList.add('hidden');
    };

    /**
     * Submit Direct Order Form
     */
    window.submitDirectOrder = function (event) {
        event.preventDefault();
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

        if (!name || !phone || !address) {
            errText.textContent = 'Please fill in your name, phone number, and complete delivery address.';
            errBox.classList.remove('hidden');
            return;
        }

        btn.disabled = true;
        btn.innerHTML = '<span>Processing order...</span>';

        const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

        fetch('/customer/quick-order', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': token || ''
            },
            body: JSON.stringify({
                product_id: productId,
                variant_id: variantId || null,
                quantity: quantity,
                name: name,
                phone: phone,
                address: address,
                notes: notes
            })
        })
        .then(r => r.json())
        .then(data => {
            btn.disabled = false;
            btn.innerHTML = '<span>Confirm Order (Cash on Delivery)</span>';

            if (data.success) {
                window.closeDirectOrderModal();

                // Open Order Success Modal
                const succModal = document.getElementById('orderSuccessModal');
                if (succModal) {
                    document.getElementById('succ_order_no').textContent = data.order_number;
                    document.getElementById('succ_order_amount').textContent = '₹' + Number(data.total_amount).toFixed(2);
                    
                    const waBtn = document.getElementById('succ_whatsapp_btn');
                    if (waBtn) {
                        const storeWa = '8101606592';
                        const waMsg = encodeURIComponent(`🐟 *Order Confirmation*\nOrder Number: ${data.order_number}\nTotal Amount: ₹${data.total_amount}\nCustomer Name: ${name}\nPhone: ${phone}\nAddress: ${address}\n\nPlease confirm my order.`);
                        waBtn.href = `https://wa.me/91${storeWa}?text=${waMsg}`;
                    }

                    succModal.classList.remove('hidden');
                } else if (data.redirect_url) {
                    window.location.href = data.redirect_url;
                }
            } else {
                errText.textContent = data.message || 'Failed to place order. Please try again.';
                errBox.classList.remove('hidden');
            }
        })
        .catch(err => {
            btn.disabled = false;
            btn.innerHTML = '<span>Confirm Order (Cash on Delivery)</span>';
            errText.textContent = 'Server connection error. Please try again.';
            errBox.classList.remove('hidden');
        });
    };

    window.closeOrderSuccessModal = function () {
        const modal = document.getElementById('orderSuccessModal');
        if (modal) modal.classList.add('hidden');
    };

})();
