<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Models\InventoryLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    public function index()
    {
        // Summary Metrics
        $totalSales = Order::whereIn('order_status', ['confirmed', 'processing', 'packed', 'ready_for_dispatch', 'out_for_delivery', 'delivered'])->sum('total_amount');
        $totalOrders = Order::count();
        $pendingOrders = Order::where('order_status', 'pending')->count();
        $processingOrders = Order::whereIn('order_status', ['confirmed', 'processing', 'packed', 'ready_for_dispatch'])->count();
        $outForDeliveryOrders = Order::where('order_status', 'out_for_delivery')->count();
        $deliveredOrders = Order::where('order_status', 'delivered')->count();
        $cancelledOrders = Order::where('order_status', 'cancelled')->count();
        
        $todayRevenue = Order::whereDate('created_at', today())
            ->where('order_status', '!=', 'cancelled')
            ->sum('total_amount');

        $avgPurchaseAmount = $totalOrders > 0 ? ($totalSales / $totalOrders) : 0;

        $totalCustomers = User::where('role', 'customer')->count();
        $totalProducts = Product::count();

        // Low stock products
        $lowStockProducts = Product::with('category')
            ->where('manage_stock', true)
            ->whereColumn('stock_quantity', '<=', 'low_stock_threshold')
            ->where('stock_quantity', '>', 0)
            ->get();

        $outOfStockProducts = Product::with('category')
            ->where('manage_stock', true)
            ->where('stock_quantity', '<=', 0)
            ->get();

        // Recent 8 Orders with products and users
        $recentOrders = Order::with(['items.product', 'user'])->latest()->take(8)->get();

        // 12-month sales analytics (Jan - Dec style matching Image 1)
        $monthlyLabels = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
        $monthlySales = [];
        $currentYear = now()->year;
        for ($m = 1; $m <= 12; $m++) {
            $monthTotal = (float) Order::whereYear('created_at', $currentYear)
                ->whereMonth('created_at', $m)
                ->where('order_status', '!=', 'cancelled')
                ->sum('total_amount');
            $monthlySales[] = $monthTotal;
        }

        // 7-day sales chart data
        $chartDates = [];
        $chartSales = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i)->format('Y-m-d');
            $chartDates[] = now()->subDays($i)->format('D, d M');
            $chartSales[] = (float) Order::whereDate('created_at', $date)
                ->where('order_status', '!=', 'cancelled')
                ->sum('total_amount');
        }

        // Top 5 selling products
        $topProducts = DB::table('order_items')
            ->select('product_name', DB::raw('SUM(quantity) as total_qty'), DB::raw('SUM(total_price) as total_revenue'))
            ->groupBy('product_name')
            ->orderByDesc('total_qty')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalSales',
            'totalOrders',
            'pendingOrders',
            'processingOrders',
            'outForDeliveryOrders',
            'deliveredOrders',
            'cancelledOrders',
            'todayRevenue',
            'avgPurchaseAmount',
            'totalCustomers',
            'totalProducts',
            'lowStockProducts',
            'outOfStockProducts',
            'recentOrders',
            'chartDates',
            'chartSales',
            'monthlyLabels',
            'monthlySales',
            'topProducts'
        ));
    }
}
