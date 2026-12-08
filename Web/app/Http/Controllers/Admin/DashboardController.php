<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\InventoryTransaction;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\StockAudit;
use App\Models\StockExport;
use App\Models\StockImport;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $totalRevenue = Order::where('status', Order::STATUS_COMPLETED)
            ->orWhere('payment_status', Order::PAYMENT_PAID)
            ->sum('total_amount');

        $totalOrders = Order::count();
        $pendingOrders = Order::where('status', Order::STATUS_PENDING)->count();
        $totalProducts = Product::withTrashed()->count();
        $totalCustomers = User::whereHas('role', fn($q) => $q->where('slug', 'customer'))->count();
        $totalStaff = User::whereHas('role', fn($q) => $q->whereIn('slug', ['admin', 'seller', 'sales', 'warehouse', 'shipper']))->count();

        $totalAvailableStock = (int) ProductVariant::sum('stock');
        $totalReservedStock = (int) ProductVariant::sum('reserved_stock');
        $lowStockCount = ProductVariant::where('stock', '>', 0)->where('stock', '<', 10)->count();
        $outOfStockCount = ProductVariant::where('stock', '<=', 0)->count();

        // Warning: Flowers stock < 10
        $lowStockVariants = ProductVariant::with('product')
            ->where('stock', '<', 10)
            ->orderBy('stock')
            ->take(5)
            ->get();

        $recentOrders = Order::with('orderAddress')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        $pendingReceiptsCount = StockImport::where('status', StockImport::STATUS_PENDING)->count()
            + StockExport::where('status', StockExport::STATUS_PENDING)->count()
            + StockAudit::where('status', StockAudit::STATUS_PENDING)->count();

        $recentImports = StockImport::with(['supplier', 'creator'])->orderByDesc('created_at')->take(4)->get();
        $recentExports = StockExport::with(['order', 'creator'])->orderByDesc('created_at')->take(4)->get();
        $recentTransactions = InventoryTransaction::orderByDesc('transacted_at')->orderByDesc('id')->take(6)->get();
        $recentLogs = ActivityLog::orderByDesc('created_at')->take(8)->get();

        return view('admin.dashboard', compact(
            'totalRevenue',
            'totalOrders',
            'pendingOrders',
            'totalProducts',
            'totalCustomers',
            'totalStaff',
            'totalAvailableStock',
            'totalReservedStock',
            'lowStockCount',
            'outOfStockCount',
            'lowStockVariants',
            'recentOrders',
            'pendingReceiptsCount',
            'recentImports',
            'recentExports',
            'recentTransactions',
            'recentLogs'
        ));
    }
}
