<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminReportController extends Controller
{
    public function index(Request $request)
    {
        $startDate = $request->input('start_date', now()->subDays(30)->toDateString());
        $endDate = $request->input('end_date', now()->toDateString());

        $orders = Order::whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->where('order_status', '!=', 'cancelled')
            ->get();

        $totalRevenue = $orders->sum('total_amount');
        $totalOrdersCount = $orders->count();
        $averageOrderValue = $totalOrdersCount > 0 ? round($totalRevenue / $totalOrdersCount, 2) : 0;
        $totalDiscountGiven = $orders->sum('discount_amount');

        // 1. Daily Sales Report (past 30 days or filtered range)
        $dailySales = Order::whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->where('order_status', '!=', 'cancelled')
            ->selectRaw('DATE(created_at) as sale_date, COUNT(*) as orders_count, SUM(total_amount) as total_sales, AVG(total_amount) as avg_order')
            ->groupBy('sale_date')
            ->orderByDesc('sale_date')
            ->get();

        // 2. Monthly Sales Report (Last 12 Months)
        $monthlySales = Order::where('order_status', '!=', 'cancelled')
            ->selectRaw('DATE_FORMAT(created_at, "%Y-%m") as month_key, COUNT(*) as orders_count, SUM(total_amount) as total_sales')
            ->groupBy('month_key')
            ->orderByDesc('month_key')
            ->take(12)
            ->get();

        // 3. Total Orders Breakdown by Status
        $ordersByStatus = Order::selectRaw('order_status, COUNT(*) as count, SUM(total_amount) as total_val')
            ->groupBy('order_status')
            ->get();

        // 4. Product Sales Report
        $productSales = \Illuminate\Support\Facades\DB::table('order_items')
            ->select('product_name', \Illuminate\Support\Facades\DB::raw('SUM(quantity) as total_qty'), \Illuminate\Support\Facades\DB::raw('SUM(total_price) as total_revenue'))
            ->groupBy('product_name')
            ->orderByDesc('total_revenue')
            ->take(20)
            ->get();

        // 5. Customer Report (Top customers by spend)
        $customerReport = \App\Models\User::where('role', 'customer')
            ->withCount('orders')
            ->withSum(['orders as total_spend' => fn($q) => $q->where('order_status', '!=', 'cancelled')], 'total_amount')
            ->orderByDesc('total_spend')
            ->take(20)
            ->get();

        return view('admin.reports.index', compact(
            'startDate',
            'endDate',
            'totalRevenue',
            'totalOrdersCount',
            'averageOrderValue',
            'totalDiscountGiven',
            'orders',
            'dailySales',
            'monthlySales',
            'ordersByStatus',
            'productSales',
            'customerReport'
        ));
    }

    public function exportOrdersCsv(Request $request): StreamedResponse
    {
        $fileName = 'grambazar-orders-' . date('Y-m-d') . '.csv';

        $orders = Order::latest()->get();

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$fileName}\"",
        ];

        $callback = function () use ($orders) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, [
                'Order Number',
                'Date',
                'Customer Name',
                'Customer Email',
                'Customer Phone',
                'PIN Code',
                'Subtotal (INR)',
                'Discount (INR)',
                'Delivery Fee (INR)',
                'Tax (INR)',
                'Total Amount (INR)',
                'Payment Method',
                'Payment Status',
                'Order Status',
            ]);

            foreach ($orders as $o) {
                fputcsv($handle, [
                    $o->order_number,
                    $o->created_at->format('Y-m-d H:i'),
                    $o->customer_name,
                    $o->customer_email,
                    $o->customer_phone,
                    $o->pincode,
                    $o->subtotal,
                    $o->discount_amount,
                    $o->delivery_fee,
                    $o->tax_amount,
                    $o->total_amount,
                    strtoupper($o->payment_method),
                    strtoupper($o->payment_status),
                    ucfirst(str_replace('_', ' ', $o->order_status)),
                ]);
            }
            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function exportProductsCsv(): StreamedResponse
    {
        $fileName = 'grambazar-products-' . date('Y-m-d') . '.csv';
        $products = Product::with('category')->get();

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$fileName}\"",
        ];

        $callback = function () use ($products) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, [
                'ID',
                'SKU',
                'Name',
                'Category',
                'Product Type',
                'Base Unit',
                'Base Price',
                'Compare Price',
                'Stock Quantity',
                'Is Loose Weight',
                'Is Active',
            ]);

            foreach ($products as $p) {
                fputcsv($handle, [
                    $p->id,
                    $p->sku,
                    $p->name,
                    $p->category?->name,
                    $p->product_type,
                    $p->base_unit,
                    $p->base_price,
                    $p->compare_price,
                    $p->stock_quantity,
                    $p->is_loose_weight ? 'Yes' : 'No',
                    $p->is_active ? 'Active' : 'Inactive',
                ]);
            }
            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }
}
