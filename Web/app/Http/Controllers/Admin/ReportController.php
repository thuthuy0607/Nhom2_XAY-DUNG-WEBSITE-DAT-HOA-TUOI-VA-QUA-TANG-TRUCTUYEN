<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\ProductVariant;
use App\Models\StockAudit;
use App\Models\StockExport;
use App\Models\StockExportItem;
use App\Models\StockImport;
use App\Models\StockImportItem;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $fromDate = $request->input('from_date', now()->subDays(30)->toDateString());
        $toDate = $request->input('to_date', now()->toDateString());

        // 1. Revenue metrics
        $revenueOrdersQuery = Order::whereDate('created_at', '>=', $fromDate)
            ->whereDate('created_at', '<=', $toDate);

        $totalOrdersCount = (clone $revenueOrdersQuery)->count();
        $completedOrdersCount = (clone $revenueOrdersQuery)->whereIn('status', [Order::STATUS_DELIVERED, Order::STATUS_COMPLETED])->count();
        $cancelledOrdersCount = (clone $revenueOrdersQuery)->whereIn('status', [Order::STATUS_CANCELLED, Order::STATUS_DELIVERY_FAILED])->count();

        $totalRevenue = (clone $revenueOrdersQuery)
            ->where(function ($q) {
                $q->whereIn('status', [Order::STATUS_DELIVERED, Order::STATUS_COMPLETED])
                  ->orWhere('payment_status', Order::PAYMENT_PAID);
            })
            ->sum('total_amount');

        $totalImportCost = StockImport::where('status', StockImport::STATUS_COMPLETED)
            ->where('import_type', StockImport::TYPE_SUPPLIER)
            ->whereDate('completed_at', '>=', $fromDate)
            ->whereDate('completed_at', '<=', $toDate)
            ->sum('total_amount');

        // 2. Import - Export - Stock summary per variant
        $importTotals = StockImportItem::query()
            ->select('variant_id', DB::raw('SUM(quantity) as total_imported'))
            ->whereHas('stockImport', fn ($q) => $q
                ->where('status', StockImport::STATUS_COMPLETED)
                ->whereDate('completed_at', '>=', $fromDate)
                ->whereDate('completed_at', '<=', $toDate)
            )
            ->groupBy('variant_id')
            ->pluck('total_imported', 'variant_id');

        $exportTotals = StockExportItem::query()
            ->select('variant_id', DB::raw('SUM(quantity) as total_exported'))
            ->whereHas('stockExport', fn ($q) => $q
                ->where('status', StockExport::STATUS_COMPLETED)
                ->whereDate('completed_at', '>=', $fromDate)
                ->whereDate('completed_at', '<=', $toDate)
            )
            ->groupBy('variant_id')
            ->pluck('total_exported', 'variant_id');

        $variants = ProductVariant::with('product')->orderBy('sku')->get();

        // 3. Employee performance metrics across roles
        $salesStaff = User::with('role')
            ->whereHas('role', fn ($q) => $q->whereIn('slug', ['sales', 'seller']))
            ->get()
            ->map(function (User $u) use ($fromDate, $toDate) {
                $ordersCount = Order::where('sales_user_id', $u->id)
                    ->whereDate('created_at', '>=', $fromDate)
                    ->whereDate('created_at', '<=', $toDate)
                    ->count();
                $salesRevenue = Order::where('sales_user_id', $u->id)
                    ->whereDate('created_at', '>=', $fromDate)
                    ->whereDate('created_at', '<=', $toDate)
                    ->whereNotIn('status', [Order::STATUS_CANCELLED, Order::STATUS_DELIVERY_FAILED])
                    ->sum('total_amount');
                return [
                    'user' => $u,
                    'orders_handled' => $ordersCount,
                    'revenue' => (float) $salesRevenue,
                ];
            });

        $warehouseStaff = User::with('role')
            ->whereHas('role', fn ($q) => $q->where('slug', 'warehouse'))
            ->get()
            ->map(function (User $u) use ($fromDate, $toDate) {
                $imports = StockImport::where('created_by', $u->id)
                    ->whereDate('created_at', '>=', $fromDate)
                    ->whereDate('created_at', '<=', $toDate)
                    ->count();
                $exports = StockExport::where('created_by', $u->id)
                    ->whereDate('created_at', '>=', $fromDate)
                    ->whereDate('created_at', '<=', $toDate)
                    ->count();
                $audits = StockAudit::where('created_by', $u->id)
                    ->whereDate('created_at', '>=', $fromDate)
                    ->whereDate('created_at', '<=', $toDate)
                    ->count();
                return [
                    'user' => $u,
                    'imports' => $imports,
                    'exports' => $exports,
                    'audits' => $audits,
                ];
            });

        $shipperStaff = User::with('role')
            ->whereHas('role', fn ($q) => $q->where('slug', 'shipper'))
            ->get()
            ->map(function (User $u) use ($fromDate, $toDate) {
                $assigned = Order::where('shipper_id', $u->id)
                    ->whereDate('created_at', '>=', $fromDate)
                    ->whereDate('created_at', '<=', $toDate)
                    ->count();
                $delivered = Order::where('shipper_id', $u->id)
                    ->whereIn('delivery_status', [Order::DELIVERY_DELIVERED])
                    ->whereDate('created_at', '>=', $fromDate)
                    ->whereDate('created_at', '<=', $toDate)
                    ->count();
                $failed = Order::where('shipper_id', $u->id)
                    ->whereIn('delivery_status', [Order::DELIVERY_FAILED, Order::DELIVERY_RETURNED])
                    ->whereDate('created_at', '>=', $fromDate)
                    ->whereDate('created_at', '<=', $toDate)
                    ->count();
                return [
                    'user' => $u,
                    'assigned' => $assigned,
                    'delivered' => $delivered,
                    'failed' => $failed,
                    'success_rate' => $assigned > 0 ? round(($delivered / $assigned) * 100, 1) : 0,
                ];
            });

        return view('admin.reports.index', compact(
            'fromDate',
            'toDate',
            'totalOrdersCount',
            'completedOrdersCount',
            'cancelledOrdersCount',
            'totalRevenue',
            'totalImportCost',
            'variants',
            'importTotals',
            'exportTotals',
            'salesStaff',
            'warehouseStaff',
            'shipperStaff'
        ));
    }
}
