<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProductVariant;
use App\Services\ActivityLogger;
use App\Services\InventoryQueryService;
use App\Services\WarehouseReceiptService;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    public function __construct(
        private readonly InventoryQueryService $inventoryQuery,
        private readonly WarehouseReceiptService $receiptService
    ) {
    }

    public function index(Request $request)
    {
        $variants = $this->inventoryQuery->filterVariants($request)
            ->orderBy('stock')
            ->paginate(15)
            ->withQueryString();

        $categories = $this->inventoryQuery->categories();
        $summary = $this->inventoryQuery->inventorySummary();

        return view('admin.inventory.index', compact('variants', 'categories', 'summary'));
    }

    public function exportReport(Request $request)
    {
        ActivityLogger::log('inventory.export_report', 'Inventory', null, null, null, $request->only(['keyword', 'category_id', 'stock_status']), 'Xuất báo cáo tồn kho CSV/Excel');
        return $this->inventoryQuery->exportInventoryCsv($request);
    }

    public function transactions(Request $request)
    {
        $transactions = $this->inventoryQuery->filterTransactions($request)->paginate(20)->withQueryString();
        $actors = $this->inventoryQuery->staffActors();

        return view('admin.inventory.transactions', compact('transactions', 'actors'));
    }

    /**
     * Cost price updates are allowed for Admin; any stock adjustment MUST create a documented StockAudit + InventoryTransaction.
     */
    public function updateStock(Request $request, $id)
    {
        $request->validate([
            'stock' => 'nullable|integer|min:0',
            'cost_price' => 'nullable|numeric|min:0',
            'reason' => 'nullable|string|max:500',
        ]);

        $variant = ProductVariant::findOrFail($id);
        $beforeCost = (float) $variant->cost_price;

        if ($request->filled('cost_price') && (float) $request->cost_price !== $beforeCost) {
            $variant->cost_price = (float) $request->cost_price;
            $variant->save();

            ActivityLogger::log(
                'inventory.cost_price_update',
                'ProductVariant',
                $variant->id,
                $variant->sku,
                ['cost_price' => $beforeCost],
                ['cost_price' => (float) $variant->cost_price],
                'Admin cập nhật giá vốn sản phẩm'
            );
        }

        if ($request->filled('stock') && (int) $request->stock !== (int) $variant->stock) {
            $this->receiptService->adjustStockViaAudit(
                auth()->user(),
                $variant,
                (int) $request->stock,
                $request->input('reason') ?: 'Admin điều chỉnh tồn kho qua phiếu kiểm kê tự động'
            );
        }

        return back()->with('success', 'Đã cập nhật thông tin & ghi nhận chứng từ kiểm kê tồn kho!');
    }
}
