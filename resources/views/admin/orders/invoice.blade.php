<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Tax Invoice #{{ $order->order_number }} - N.K.D Aquatic Fish</title>
    <style>
        body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Arial, sans-serif; color: #1e293b; margin: 0; padding: 20px; font-size: 13px; line-height: 1.4; }
        .invoice-box { max-width: 800px; margin: auto; padding: 30px; border: 1px solid #e2e8f0; border-radius: 8px; }
        .header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 25px; border-bottom: 2px solid #10b981; padding-bottom: 15px; }
        .logo { font-size: 24px; font-weight: 800; color: #059669; }
        .logo span { color: #f59e0b; }
        .meta-table { width: 100%; margin-bottom: 25px; }
        .meta-table td { vertical-align: top; }
        .items-table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        .items-table th { background: #f8fafc; border-bottom: 2px solid #cbd5e1; padding: 10px 8px; text-align: left; font-size: 11px; text-transform: uppercase; color: #64748b; }
        .items-table td { padding: 10px 8px; border-bottom: 1px solid #f1f5f9; }
        .totals { width: 280px; margin-left: auto; margin-top: 15px; }
        .totals-row { display: flex; justify-content: space-between; padding: 5px 0; }
        .totals-row.grand-total { font-weight: bold; font-size: 15px; border-top: 2px solid #e2e8f0; color: #059669; padding-top: 8px; }
        .footer { margin-top: 30px; padding-top: 15px; border-top: 1px solid #e2e8f0; font-size: 11px; color: #64748b; text-align: center; }
        .btn-print { background: #059669; color: #fff; border: none; padding: 8px 16px; border-radius: 6px; cursor: pointer; font-weight: bold; margin-bottom: 15px; }
        @media print {
            .btn-print { display: none; }
            body { padding: 0; }
            .invoice-box { border: none; padding: 0; }
        }
    </style>
</head>
<body>
    <div style="max-width: 800px; margin: auto; text-align: right;">
        <button class="btn-print" onclick="window.print()">🖨️ Print / Save PDF</button>
    </div>

    <div class="invoice-box">
        <div class="header">
            <div style="display: flex; align-items: center; gap: 14px;">
                <img src="/images/nkd-logo.jpg" alt="N.K.D Aquatic Fish" style="width: 55px; height: 55px; border-radius: 50%; object-fit: cover; border: 2px solid #059669;">
                <div>
                    <div class="logo">N.K.D <span>Aquatic Fish</span></div>
                    <div style="font-size: 11px; color: #64748b; margin-top: 4px;">
                        Live Ornamental Fish & Aquarium Pets • Nilkumar Das<br>
                        Alipurduar, West Bengal - Pin 736207 | Helpline / WhatsApp: 8101606592<br>
                        Email: nilkumardas90@gmail.com
                    </div>
                </div>
            </div>
            <div style="text-align: right;">
                <h2 style="margin: 0; color: #0f172a; font-size: 18px; text-transform: uppercase;">Tax Invoice</h2>
                <div style="color: #64748b; font-size: 12px; margin-top: 4px;">
                    Invoice #: <strong>INV-{{ $order->order_number }}</strong><br>
                    Order Date: {{ $order->created_at->format('d M Y') }}<br>
                    Payment: <strong>{{ strtoupper($order->payment_method) }} ({{ strtoupper($order->payment_status) }})</strong>
                </div>
            </div>
        </div>

        <table class="meta-table">
            <tr>
                <td style="width: 50%;">
                    <strong style="color: #475569; text-transform: uppercase; font-size: 10px;">Billed & Delivered To:</strong>
                    <div style="font-weight: bold; font-size: 14px; margin-top: 4px;">{{ $order->customer_name }}</div>
                    <div>{{ $order->address_line1 }}</div>
                    @if($order->address_line2) <div>{{ $order->address_line2 }}</div> @endif
                    @if($order->landmark) <div style="color: #64748b;">Landmark: {{ $order->landmark }}</div> @endif
                    <div>{{ $order->city }}, {{ $order->state }} - {{ $order->pincode }}</div>
                    <div style="margin-top: 4px;">Phone: <strong>{{ $order->customer_phone }}</strong> | Email: {{ $order->customer_email }}</div>
                </td>
                <td style="width: 50%; text-align: right;">
                    <strong style="color: #475569; text-transform: uppercase; font-size: 10px;">Delivery Details:</strong>
                    <div style="margin-top: 4px;">Delivery Date: <strong>{{ $order->delivery_date?->format('d M Y') }}</strong></div>
                    <div>Slot: <strong>{{ $order->delivery_slot_title }}</strong></div>
                    @if($order->payment_transaction_id)
                        <div>Txn Ref: <code>{{ $order->payment_transaction_id }}</code></div>
                    @endif
                </td>
            </tr>
        </table>

        <table class="items-table">
            <thead>
                <tr>
                    <th style="width: 40px;">#</th>
                    <th>Item Description</th>
                    <th>Variant / Unit</th>
                    <th style="text-align: right;">Rate</th>
                    <th style="text-align: center;">Qty</th>
                    <th style="text-align: right;">Amount</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->items as $idx => $item)
                    <tr>
                        <td>{{ $idx + 1 }}</td>
                        <td>
                            <strong>{{ $item->product_name }}</strong>
                            @if($item->sku) <span style="font-size: 10px; color: #94a3b8; font-family: monospace;">({{ $item->sku }})</span> @endif
                        </td>
                        <td>{{ $item->unit_name }}</td>
                        <td style="text-align: right; font-family: monospace;">₹{{ number_format($item->unit_price, 2) }}</td>
                        <td style="text-align: center; font-weight: bold;">{{ $item->quantity }}</td>
                        <td style="text-align: right; font-weight: bold; font-family: monospace;">₹{{ number_format($item->total_price, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="totals">
            <div class="totals-row">
                <span>Subtotal:</span>
                <span>₹{{ number_format($order->subtotal, 2) }}</span>
            </div>
            @if($order->discount_amount > 0)
                <div class="totals-row" style="color: #059669;">
                    <span>Discount ({{ $order->coupon_code }}):</span>
                    <span>-₹{{ number_format($order->discount_amount, 2) }}</span>
                </div>
            @endif
            <div class="totals-row">
                <span>Delivery Charges:</span>
                <span>{{ $order->delivery_fee > 0 ? '₹' . number_format($order->delivery_fee, 2) : 'FREE' }}</span>
            </div>
            @if($order->tax_amount > 0)
                <div class="totals-row">
                    <span>Taxes / GST:</span>
                    <span>₹{{ number_format($order->tax_amount, 2) }}</span>
                </div>
            @endif
            <div class="totals-row grand-total">
                <span>Total Payable:</span>
                <span>₹{{ number_format($order->total_amount, 2) }}</span>
            </div>
        </div>

        <div class="footer">
            Thank you for shopping at <strong>N.K.D Aquatic Fish</strong>!<br>
            This is a computer-generated tax invoice. For queries or support, contact 8101606592 / nilkumardas90@gmail.com.
        </div>
    </div>
</body>
</html>
