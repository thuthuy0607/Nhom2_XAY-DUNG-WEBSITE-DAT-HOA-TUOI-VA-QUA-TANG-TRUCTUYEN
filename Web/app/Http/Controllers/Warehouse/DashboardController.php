<?php

namespace App\Http\Controllers\Warehouse;

use App\Http\Controllers\Controller;
use App\Models\InventoryTransaction;
use App\Models\Order;
use App\Models\ProductVariant;
use App\Models\StockAudit;
use App\Models\StockExport;
use App\Models\StockImport;

class DashboardController extends Controller
{
    public function index()
    {
        $totalVariants = ProductVariant::count();
        $totalSellableStock = (int) ProductVariant::sum('stock');
        $totalReservedStock = (int) ProductVariant::sum('reserved_stock');
        $totalDamagedStock = (int) ProductVariant::sum('damaged_stock');
        $lowStockCount = ProductVariant::where('stock', '>', 0)->where('stock', '<', 10)->count();
        $outOfStockCount = ProductVariant::where('stock', '<=', 0)->count();
        $lowStockVariants = ProductVariant::with('product')
            ->where('stock', '<', 10)
            ->orderBy('stock')
            ->take(8)
            ->get();

        // Orders awaiting warehouse export (requested by Sales, not yet exported)
        $exportRequestOrders = Order::with(['items.variant.product', 'salesUser'])
            ->whereNotNull('export_requested_at')
            ->where('stock_exported', false)
            ->whereNotIn('status', [Order::STATUS_CANCELLED, Order::STATUS_DELIVERY_FAILED])
            ->orderBy('export_requested_at', 'asc')
            ->get();

        // Orders awaiting return inspection & import
        $pendingReturnOrders = Order::with(['items.variant.product', 'shipper'])
            ->where('return_status', 'pending_return')
            ->orderByDesc('updated_at')
            ->get();

        $pendingImportsCount = StockImport::where('status', StockImport::STATUS_PENDING)->count();
        $approvedImportsCount = StockImport::where('status', StockImport::STATUS_APPROVED)->count();
        $pendingExportsCount = StockExport::where('status', StockExport::STATUS_PENDING)->count();
        $approvedExportsCount = StockExport::where('status', StockExport::STATUS_APPROVED)->count();
        $pendingAuditsCount = StockAudit::where('status', StockAudit::STATUS_PENDING)->count();

        $recentImports = StockImport::with(['supplier', 'creator'])->orderByDesc('created_at')->take(5)->get();
        $recentExports = StockExport::with(['order', 'creator'])->orderByDesc('created_at')->take(5)->get();
        $recentTransactions = InventoryTransaction::orderByDesc('transacted_at')->orderByDesc('id')->take(8)->get();

        return view('warehouse.dashboard', compact(
            'totalVariants',
            'totalSellableStock',
            'totalReservedStock',
            'totalDamagedStock',
            'lowStockCount',
            'outOfStockCount',
            'lowStockVariants',
            'exportRequestOrders',
            'pendingReturnOrders',
            'pendingImportsCount',
            'approvedImportsCount',
            'pendingExportsCount',
            'approvedExportsCount',
            'pendingAuditsCount',
            'recentImports',
            'recentExports',
            'recentTransactions'
        ));
    }
}
