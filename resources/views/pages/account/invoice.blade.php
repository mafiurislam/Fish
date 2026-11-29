<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Tax Invoice #{{ $order->order_number }} - N.K.D Aquatic Fish</title>
    <style>
        body {
            font-family: system-ui, -apple-system, sans-serif;
            color: #1e293b;
            background: #f8fafc;
            padding: 30px;
            font-size: 13px;
            line-height: 1.5;
        }
        .invoice-card {
            max-width: 800px;
            margin: 0 auto;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 40px;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            border-bottom: 2px solid #10b981;
            padding-bottom: 20px;
            margin-bottom: 25px;
        }
        .brand-title {
            font-size: 26px;
            font-weight: 800;
            color: #047857;
            margin: 0;
        }
        .brand-sub {
            font-size: 11px;
            color: #64748b;
            margin-top: 2px;
        }
        .invoice-title {
            text-align: right;
        }
        .invoice-title h2 {
            margin: 0;
            font-size: 20px;
            color: #0f172a;
        }
        .invoice-title p {
            margin: 2px 0 0 0;
            font-family: monospace;
            font-size: 12px;
            color: #64748b;
        }
        .grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 25px;
        }
        .box {
            background: #f8fafc;
            padding: 16px;
            border-radius: 10px;
            border: 1px solid #f1f5f9;
        }
        .box-title {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            color: #94a3b8;
            margin-bottom: 6px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        th {
            background: #f1f5f9;
            text-align: left;
            padding: 10px 12px;
            font-size: 11px;
            text-transform: uppercase;
            color: #475569;
            border-bottom: 1px solid #e2e8f0;
        }
        td {
            padding: 12px;
            border-bottom: 1px solid #f1f5f9;
        }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .summary-table {
            width: 320px;
            margin-left: auto;
            border-collapse: collapse;
        }
        .summary-table td {
            padding: 6px 12px;
            border: none;
        }
        .total-row {
            font-size: 16px;
            font-weight: 800;
            color: #047857;
            border-top: 2px solid #e2e8f0 !important;
        }
        .print-btn {
            background: #059669;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
            margin-bottom: 20px;
        }
        @media print {
            body { background: white; padding: 0; }
            .invoice-card { border: none; box-shadow: none; padding: 0; }
            .no-print { display: none !important; }
        }
    </style>
</head>
<body>

    <div class="no-print" style="max-width: 800px; margin: 0 auto 15px auto; text-align: right;">
        <button class="print-btn" onclick="window.print()">🖨️ Print / Save as PDF</button>
    </div>

    <div class="invoice-card">
        <!-- Header -->
        <div class="header">
            <div style="display: flex; align-items: center; gap: 14px;">
                <img src="/images/nkd-logo.jpg" alt="N.K.D Aquatic Fish" style="width: 60px; height: 60px; border-radius: 50%; object-fit: cover; border: 2px solid #059669;">
                <div>
                    <h1 class="brand-title">N.K.D Aquatic Fish</h1>
                    <div class="brand-sub">Live Ornamental Fish & Aquarium Pets • Nilkumar Das</div>
                    <div style="font-size: 11px; color: #64748b; margin-top: 4px;">
                        Alipurduar, West Bengal - Pin 736207<br>
                        Helpline / WhatsApp: 8101606592 | Email: nilkumardas90@gmail.com
                    </div>
                </div>
            </div>

            <div class="invoice-title">
                <h2>TAX INVOICE</h2>
                <p>Invoice #: INV-{{ $order->order_number }}</p>
                <p>Date: {{ $order->created_at->format('d M Y, h:i A') }}</p>
                <div style="margin-top: 8px; display: inline-block; padding: 3px 8px; border-radius: 4px; font-weight: bold; font-size: 11px; background: #ecfdf5; color: #047857;">
                    Status: {{ strtoupper($order->payment_status) }} ({{ strtoupper($order->payment_method) }})
                </div>
            </div>
        </div>

        <!-- Addresses -->
        <div class="grid-2">
            <div class="box">
                <div class="box-title">Billed To / Delivered To</div>
                <div style="font-weight: bold; font-size: 14px;">{{ $order->recipient_name }}</div>
                <div style="color: #475569; margin-top: 3px;">{{ $order->full_address }}</div>
                <div style="color: #64748b; margin-top: 4px;">Phone: {{ $order->delivery_phone }}</div>
                <div style="color: #64748b;">Email: {{ $order->customer_email }}</div>
            </div>

            <div class="box">
                <div class="box-title">Order Logistics</div>
                <div><strong>Order Number:</strong> {{ $order->order_number }}</div>
                <div><strong>Delivery Date:</strong> {{ $order->delivery_date ? $order->delivery_date->format('d M Y') : 'Today' }}</div>
                <div><strong>Delivery Slot:</strong> {{ $order->delivery_slot }}</div>
                <div><strong>Payment Mode:</strong> {{ strtoupper($order->payment_method) }}</div>
                @if($order->payment_transaction_id)
                    <div><strong>Txn ID:</strong> {{ $order->payment_transaction_id }}</div>
                @endif
            </div>
        </div>

        <!-- Itemized Table -->
        <table>
            <thead>
                <tr>
                    <th style="width: 40px;" class="text-center">#</th>
                    <th>Product & Pack Description</th>
                    <th class="text-center">Unit / Weight</th>
                    <th class="text-center">Qty</th>
                    <th class="text-right">Unit Price</th>
                    <th class="text-right">Total (INR)</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->items as $idx => $item)
                    <tr>
                        <td class="text-center">{{ $idx + 1 }}</td>
                        <td>
                            <strong>{{ $item->product_name }}</strong>
                            @if($item->variant_name)
                                <div style="font-size: 11px; color: #64748b;">{{ $item->variant_name }}</div>
                            @endif
                        </td>
                        <td class="text-center">{{ $item->unit_label }}</td>
                        <td class="text-center font-bold">{{ $item->quantity }}</td>
                        <td class="text-right">₹{{ number_format($item->unit_price, 2) }}</td>
                        <td class="text-right"><strong>₹{{ number_format($item->total_price, 2) }}</strong></td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Summary Totals -->
        <table class="summary-table">
            <tr>
                <td>Subtotal:</td>
                <td class="text-right"><strong>₹{{ number_format($order->subtotal, 2) }}</strong></td>
            </tr>
            @if($order->discount_amount > 0)
                <tr style="color: #047857;">
                    <td>Coupon Discount ({{ $order->coupon_code }}):</td>
                    <td class="text-right"><strong>-₹{{ number_format($order->discount_amount, 2) }}</strong></td>
                </tr>
            @endif
            <tr>
                <td>Delivery Charges:</td>
                <td class="text-right">{{ $order->delivery_fee == 0 ? 'FREE' : '₹' . number_format($order->delivery_fee, 2) }}</td>
            </tr>
            <tr>
                <td>GST (CGST 2.5% + SGST 2.5%):</td>
                <td class="text-right">₹{{ number_format($order->tax_amount, 2) }}</td>
            </tr>
            <tr class="total-row">
                <td>Grand Total:</td>
                <td class="text-right">₹{{ number_format($order->total_amount, 2) }}</td>
            </tr>
        </table>

        <!-- Terms & Signature -->
        <div style="margin-top: 40px; padding-top: 20px; border-top: 1px dashed #cbd5e1; display: flex; justify-content: space-between; align-items: flex-end; font-size: 11px; color: #64748b;">
            <div>
                <strong>Terms & Conditions:</strong><br>
                1. Goods once sold can be returned within 24 hours if perishable produce is damaged.<br>
                2. This is a computer generated invoice and requires no physical signature.<br>
                3. Subject to Bangalore jurisdiction.
            </div>

            <div style="text-align: right;">
                <div style="margin-bottom: 30px; font-weight: bold; color: #047857;">For N.K.D Aquatic Fish</div>
                <div>Authorised Signatory (Nilkumar Das)</div>
            </div>
        </div>
    </div>

</body>
</html>
