<?php

namespace App\Http\Controllers\Warehouse;

use App\Http\Controllers\Controller;
use App\Models\ProductVariant;
use App\Services\ActivityLogger;
use App\Services\InventoryQueryService;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    public function __construct(private readonly InventoryQueryService $inventoryQuery)
    {
    }

    public function index(Request $request)
    {
        $variants = $this->inventoryQuery->filterVariants($request)
            ->orderBy('stock')
            ->paginate(15)
            ->withQueryString();

        $categories = $this->inventoryQuery->categories();
        $summary = $this->inventoryQuery->inventorySummary();

        return view('warehouse.inventory.index', compact('variants', 'categories', 'summary'));
    }

    public function exportReport(Request $request)
    {
        ActivityLogger::log('inventory.export_report', 'Inventory', null, null, null, $request->only(['keyword', 'category_id', 'stock_status']), 'Nhân viên kho xuất báo cáo tồn kho CSV/Excel');
        return $this->inventoryQuery->exportInventoryCsv($request);
    }

    public function transactions(Request $request)
    {
        $transactions = $this->inventoryQuery->filterTransactions($request)->paginate(20)->withQueryString();
        $actors = $this->inventoryQuery->staffActors();

        return view('warehouse.transactions.index', compact('transactions', 'actors'));
    }

    /**
     * Warehouse staff can ONLY update product quality status/notes (damaged, near_expiry, expired, good),
     * NEVER directly modify sellable stock quantity without an approved receipt.
     */
    public function updateQuality(Request $request, int $id)
    {
        $request->validate([
            'quality_status' => 'required|in:good,near_expiry,damaged,expired',
            'quality_note' => 'nullable|string|max:500',
        ]);

        $variant = ProductVariant::findOrFail($id);
        $before = [
            'quality_status' => $variant->quality_status,
            'quality_note' => $variant->quality_note,
        ];

        $variant->update([
            'quality_status' => $request->quality_status,
            'quality_note' => $request->quality_note,
        ]);

        ActivityLogger::log(
            'warehouse.quality_update',
            'ProductVariant',
            $variant->id,
            $variant->sku,
            $before,
            ['quality_status' => $variant->quality_status, 'quality_note' => $variant->quality_note],
            $request->quality_note ?? 'Cập nhật tình trạng chất lượng hàng hóa trong kho'
        );

        return back()->with('success', "Đã cập nhật tình trạng chất lượng sản phẩm {$variant->sku}. (Lưu ý: Mọi thay đổi số lượng tồn kho phải thực hiện qua phiếu Nhập/Xuất/Kiểm kê.)");
    }
}
