<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Packing Slip #{{ $order->order_number }} - N.K.D Aquatic Fish Fulfillment</title>
    <style>
        body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Arial, sans-serif; color: #1e293b; margin: 0; padding: 20px; font-size: 13px; line-height: 1.4; }
        .box { max-width: 800px; margin: auto; padding: 25px; border: 2px dashed #94a3b8; border-radius: 8px; }
        .header { display: flex; justify-content: space-between; border-bottom: 2px solid #0f172a; padding-bottom: 15px; margin-bottom: 20px; }
        .title { font-size: 20px; font-weight: 800; text-transform: uppercase; }
        .table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        .table th { background: #f1f5f9; border: 1px solid #cbd5e1; padding: 8px; text-align: left; font-size: 11px; text-transform: uppercase; }
        .table td { border: 1px solid #cbd5e1; padding: 8px; }
        .check-box { width: 20px; height: 20px; border: 2px solid #64748b; display: inline-block; border-radius: 3px; }
        .btn-print { background: #0f172a; color: #fff; border: none; padding: 8px 16px; border-radius: 6px; cursor: pointer; font-weight: bold; margin-bottom: 15px; }
        @media print {
            .btn-print { display: none; }
            body { padding: 0; }
            .box { border: 1px solid #000; padding: 0; }
        }
    </style>
</head>
<body>
    <div style="max-width: 800px; margin: auto; text-align: right;">
        <button class="btn-print" onclick="window.print()">🖨️ Print Packing Slip</button>
    </div>

    <div class="box">
        <div class="header">
            <div style="display: flex; align-items: center; gap: 12px;">
                <img src="/images/nkd-logo.jpg" alt="N.K.D Aquatic Fish" style="width: 50px; height: 50px; border-radius: 50%; object-fit: cover;">
                <div>
                    <div class="title">PACKING & DISPATCH SLIP</div>
                    <div style="font-size: 14px; font-weight: bold; color: #059669; margin-top: 4px;">
                        N.K.D Aquatic Fish Order #{{ $order->order_number }}
                    </div>
                </div>
            </div>
            <div style="text-align: right; font-size: 12px;">
                <div>Slot: <strong>{{ $order->delivery_slot_title }}</strong></div>
                <div>Delivery Date: <strong>{{ $order->delivery_date?->format('d M Y') }}</strong></div>
                <div>Status: <strong>{{ strtoupper($order->order_status) }}</strong></div>
            </div>
        </div>

        <div style="display: flex; justify-content: space-between; margin-bottom: 20px; font-size: 12px; background: #f8fafc; padding: 12px; border-radius: 6px;">
            <div>
                <strong>Customer:</strong> {{ $order->customer_name }} ({{ $order->customer_phone }})<br>
                <strong>Address:</strong> {{ $order->address_line1 }}, {{ $order->city }} - {{ $order->pincode }}
            </div>
            <div style="text-align: right;">
                <strong>Payment:</strong> {{ strtoupper($order->payment_method) }} ({{ strtoupper($order->payment_status) }})<br>
                <strong>Total Items:</strong> {{ $order->items->sum('quantity') }} units
            </div>
        </div>

        @if($order->delivery_notes)
            <div style="background: #fffbeb; border: 1px solid #fde68a; padding: 8px; border-radius: 4px; font-size: 11px; margin-bottom: 15px;">
                <strong>Customer Instructions:</strong> {{ $order->delivery_notes }}
            </div>
        @endif

        <table class="table">
            <thead>
                <tr>
                    <th style="width: 40px; text-align: center;">Picked</th>
                    <th style="width: 120px;">SKU</th>
                    <th>Product Name</th>
                    <th>Unit / Weight</th>
                    <th style="width: 70px; text-align: center;">Qty</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->items as $item)
                    <tr>
                        <td style="text-align: center;"><div class="check-box"></div></td>
                        <td style="font-family: monospace; font-size: 11px;">{{ $item->sku ?? 'N/A' }}</td>
                        <td><strong>{{ $item->product_name }}</strong></td>
                        <td>{{ $item->unit_name }} @if($item->weight_kg) ({{ $item->weight_kg * 1000 }}g) @endif</td>
                        <td style="text-align: center; font-size: 14px; font-weight: bold;">{{ $item->quantity }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div style="margin-top: 40px; display: flex; justify-content: space-between; font-size: 12px;">
            <div>Packed By (Staff Signature): ____________________</div>
            <div>Dispatched By (Driver): ____________________</div>
        </div>
    </div>
</body>
</html>
