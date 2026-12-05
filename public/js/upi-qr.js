/**
 * N.K.D Aquatic Fish — Dynamic Multi-UPI QR Code & Deep-Link Engine
 * Generates scannable UPI QR codes with exact auto-locked product price
 * Works seamlessly with PhonePe, Google Pay (GPay), Paytm, BHIM & all UPI apps
 */
(function () {
    const getConfig = function () {
        const cfg = window.NKD_UPI_CONFIG || {};
        return {
            upi_id: (cfg.upi_id && String(cfg.upi_id).trim()) || '8101606592@axl',
            payee_name: (cfg.payee_name && String(cfg.payee_name).trim()) || 'NILKUMAR DAS',
            static_qr_url: cfg.static_qr_url || '/images/upi-scanner.png',
            store_name: cfg.store_name || 'N.K.D Aquatic Fish',
            whatsapp: cfg.whatsapp || '8101606592'
        };
    };

    const cleanNote = function (note) {
        const cleaned = String(note || 'NKD Aquatic Fish Order')
            .replace(/[^a-zA-Z0-9\s\-._]/g, ' ')
            .replace(/\s+/g, ' ')
            .trim();
        return (cleaned || 'NKD Aquatic Fish Order').slice(0, 60);
    };

    const formatAmount = function (amount) {
        const num = Number(amount);
        if (!Number.isFinite(num) || num <= 0) {
            return '1.00';
        }
        return num.toFixed(2);
    };

    /**
     * Build standard UPI or app-specific URI with exact amount pre-filled
     */
    const buildUpiUri = function (amount, note, appKey) {
        const cfg = getConfig();
        const am = formatAmount(amount);
        const tn = cleanNote(note);

        const query =
            'pa=' + encodeURIComponent(cfg.upi_id).replace(/%40/g, '@') +
            '&pn=' + encodeURIComponent(cfg.payee_name) +
            '&am=' + encodeURIComponent(am) +
            '&cu=INR' +
            '&tn=' + encodeURIComponent(tn);

        switch (appKey) {
            case 'phonepe':
                return 'phonepe://pay?' + query;
            case 'gpay':
                return 'tez://upi/pay?' + query;
            case 'paytm':
                return 'paytmmp://pay?' + query;
            case 'bhim':
            case 'upi':
            default:
                return 'upi://pay?' + query;
        }
    };

    /**
     * Render scannable dynamic UPI QR code onto a <canvas> with High ECC (Level H)
     * and an authentic centered PhonePe-style "पे" badge (kept <=17% so every scanner reads cleanly)
     */
    const renderQrToCanvas = function (canvasEl, amount, note) {
        if (!canvasEl || typeof window.qrcode !== 'function') {
            return null;
        }

        const upiUri = buildUpiUri(amount, note, 'upi');

        // TypeNumber 0 = auto-size, ErrorCorrectionLevel 'H' (30% recovery)
        const qr = window.qrcode(0, 'H');
        qr.addData(upiUri);
        qr.make();

        const moduleCount = qr.getModuleCount();
        const quietZone = 4;
        const totalModules = moduleCount + quietZone * 2;
        const size = 360; // high-DPI internal resolution for sharp display & reliable camera scan
        const cellSize = size / totalModules;

        canvasEl.width = size;
        canvasEl.height = size;
        const ctx = canvasEl.getContext('2d');

        // Pure white background
        ctx.fillStyle = '#FFFFFF';
        ctx.fillRect(0, 0, size, size);

        // Draw crisp black QR modules
        ctx.fillStyle = '#0F172A';
        for (let r = 0; r < moduleCount; r++) {
            for (let c = 0; c < moduleCount; c++) {
                if (qr.isDark(r, c)) {
                    const x = Math.floor((c + quietZone) * cellSize);
                    const y = Math.floor((r + quietZone) * cellSize);
                    const w = Math.ceil((c + quietZone + 1) * cellSize) - x;
                    const h = Math.ceil((r + quietZone + 1) * cellSize) - y;
                    ctx.fillRect(x, y, w, h);
                }
            }
        }

        // Draw authentic centered PhonePe "पे" circular emblem (16% of QR area — well inside 30% H-ECC margin)
        const cx = size / 2;
        const cy = size / 2;
        const outerR = Math.round(size * 0.088);
        const innerR = Math.round(size * 0.072);

        ctx.beginPath();
        ctx.arc(cx, cy, outerR, 0, Math.PI * 2);
        ctx.fillStyle = '#FFFFFF';
        ctx.fill();

        ctx.beginPath();
        ctx.arc(cx, cy, innerR, 0, Math.PI * 2);
        ctx.fillStyle = '#111827';
        ctx.fill();

        ctx.fillStyle = '#FFFFFF';
        ctx.font = 'bold ' + Math.round(innerR * 1.15) + 'px system-ui, -apple-system, sans-serif';
        ctx.textAlign = 'center';
        ctx.textBaseline = 'middle';
        ctx.fillText('पे', cx, cy + 2);

        canvasEl.dataset.upiUri = upiUri;
        canvasEl.dataset.amount = formatAmount(amount);
        return upiUri;
    };

    /**
     * Download a branded PhonePe-style payment card PNG containing the exact-amount QR code
     * so mobile users can also upload & scan directly from their PhonePe/GPay/Paytm gallery
     */
    const downloadBrandedQr = function (canvasEl, amount, productTitle) {
        if (!canvasEl) return;
        const cfg = getConfig();
        const am = formatAmount(amount);

        const card = document.createElement('canvas');
        card.width = 520;
        card.height = 680;
        const ctx = card.getContext('2d');

        // Background
        ctx.fillStyle = '#FFFFFF';
        ctx.fillRect(0, 0, card.width, card.height);

        // Top purple accent bar
        ctx.fillStyle = '#5F259F';
        ctx.fillRect(0, 0, card.width, 12);

        // PhonePe circle + wordmark
        ctx.beginPath();
        ctx.arc(178, 66, 24, 0, Math.PI * 2);
        ctx.fillStyle = '#5F259F';
        ctx.fill();
        ctx.fillStyle = '#FFFFFF';
        ctx.font = 'bold 26px system-ui, sans-serif';
        ctx.textAlign = 'center';
        ctx.textBaseline = 'middle';
        ctx.fillText('पे', 178, 68);

        ctx.fillStyle = '#111827';
        ctx.font = 'bold 30px system-ui, sans-serif';
        ctx.textAlign = 'left';
        ctx.fillText('PhonePe', 214, 68);

        // Subtitle
        ctx.textAlign = 'center';
        ctx.fillStyle = '#5F259F';
        ctx.font = 'bold 17px system-ui, sans-serif';
        ctx.fillText('ACCEPTED HERE • ALL UPI APPS', card.width / 2, 114);

        // Amount pill
        ctx.fillStyle = '#5F259F';
        ctx.beginPath();
        if (ctx.roundRect) {
            ctx.roundRect(120, 134, 280, 44, 22);
        } else {
            ctx.rect(120, 134, 280, 44);
        }
        ctx.fill();

        ctx.fillStyle = '#FFFFFF';
        ctx.font = 'bold 22px system-ui, sans-serif';
        ctx.fillText('Pay Exact: ₹' + am, card.width / 2, 158);

        // Draw dynamic QR canvas
        ctx.drawImage(canvasEl, 80, 198, 360, 360);

        // Payee Name & UPI ID
        ctx.fillStyle = '#0F172A';
        ctx.font = 'bold 22px system-ui, sans-serif';
        ctx.fillText(cfg.payee_name, card.width / 2, 588);

        ctx.fillStyle = '#475569';
        ctx.font = '600 16px monospace';
        ctx.fillText('UPI ID: ' + cfg.upi_id, card.width / 2, 618);

        ctx.fillStyle = '#64748B';
        ctx.font = '600 13px system-ui, sans-serif';
        ctx.fillText(cleanNote(productTitle || cfg.store_name), card.width / 2, 648);

        const link = document.createElement('a');
        link.download = 'NKD_UPI_Pay_Rs_' + am.replace('.', '_') + '.png';
        link.href = card.toDataURL('image/png');
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
    };

    /**
     * Copy UPI ID to clipboard with visual feedback
     */
    const copyUpiId = function (btnEl) {
        const cfg = getConfig();
        const done = function () {
            if (btnEl) {
                const prev = btnEl.textContent;
                btnEl.textContent = '✓ Copied';
                setTimeout(() => { btnEl.textContent = prev; }, 2000);
            }
            if (window.showNotificationToast) {
                window.showNotificationToast('UPI ID copied: ' + cfg.upi_id, 'success');
            }
        };

        if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(cfg.upi_id).then(done).catch(() => {
                fallbackCopy(cfg.upi_id);
                done();
            });
        } else {
            fallbackCopy(cfg.upi_id);
            done();
        }
    };

    const fallbackCopy = function (text) {
        const ta = document.createElement('textarea');
        ta.value = text;
        ta.style.position = 'fixed';
        ta.style.opacity = '0';
        document.body.appendChild(ta);
        ta.select();
        try { document.execCommand('copy'); } catch (e) {}
        document.body.removeChild(ta);
    };

    /**
     * Bind all 1-Tap UPI App Links inside a container to the exact amount & note
     */
    const updateAppLinks = function (containerEl, amount, note, onSelectApp) {
        if (!containerEl) return;
        const buttons = containerEl.querySelectorAll('[data-upi-app]');
        buttons.forEach((btn) => {
            const appKey = btn.getAttribute('data-upi-app');
            const uri = buildUpiUri(amount, note, appKey);
            btn.setAttribute('href', uri);

            if (!btn.dataset.upiBound) {
                btn.dataset.upiBound = '1';
                btn.addEventListener('click', function () {
                    buttons.forEach((b) => b.classList.remove('is-selected'));
                    btn.classList.add('is-selected');
                    if (typeof onSelectApp === 'function') {
                        onSelectApp(appKey);
                    }
                    const isMobile = /Android|iPhone|iPad|iPod/i.test(navigator.userAgent || '');
                    if (!isMobile && window.showNotificationToast) {
                        window.showNotificationToast(
                            'Scan the QR code above with PhonePe, Google Pay, or Paytm on your phone — ₹' +
                                formatAmount(amount) +
                                ' is auto-filled!',
                            'info'
                        );
                    }
                });
            }
        });
    };

    /**
     * Trigger direct native UPI app launch immediately inside user click gesture.
     * On mobile Android/iOS, `upi://pay?...` opens the native UPI app chooser
     * (PhonePe, Google Pay, Paytm, BHIM, Amazon Pay, etc.) with exact amount pre-filled!
     */
    const launchDirectUpiApp = function (amount, note, appKey) {
        const uri = buildUpiUri(amount, note, appKey || 'upi');

        // Use a real programmatic anchor click inside the synchronous click event
        // so Chrome Android / Safari iOS never block custom URL schemes
        const link = document.createElement('a');
        link.href = uri;
        link.style.display = 'none';
        document.body.appendChild(link);
        link.click();
        setTimeout(() => {
            if (link.parentNode) link.parentNode.removeChild(link);
        }, 300);

        return uri;
    };

    window.NkdUpiPay = {
        getConfig: getConfig,
        formatAmount: formatAmount,
        buildUpiUri: buildUpiUri,
        launchDirectUpiApp: launchDirectUpiApp,
        renderQrToCanvas: renderQrToCanvas,
        downloadBrandedQr: downloadBrandedQr,
        copyUpiId: copyUpiId,
        updateAppLinks: updateAppLinks
    };
})();
