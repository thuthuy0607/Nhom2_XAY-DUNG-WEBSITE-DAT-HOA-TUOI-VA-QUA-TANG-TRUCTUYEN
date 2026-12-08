<?php

namespace App\Http\Controllers\Warehouse;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\ProductVariant;
use App\Models\StockExport;
use App\Models\User;
use App\Services\ActivityLogger;
use App\Services\WarehouseReceiptService;
use Illuminate\Http\Request;

class StockExportController extends Controller
{
    public function __construct(private readonly WarehouseReceiptService $receiptService)
    {
    }

    public function index(Request $request)
    {
        $query = StockExport::with(['order', 'creator', 'approver', 'exporter', 'shipper', 'items.variant.product']);

        if ($request->filled('export_type')) {
            $query->where('export_type', $request->export_type);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('keyword')) {
            $kw = trim($request->keyword);
            $query->where('code', 'like', "%{$kw}%");
        }

        $exports = $query->orderByDesc('created_at')->paginate(12)->withQueryString();

        $pendingOrderRequests = Order::with(['items.variant.product', 'salesUser'])
            ->whereNotNull('export_requested_at')
            ->where('stock_exported', false)
            ->whereNotIn('status', [Order::STATUS_CANCELLED, Order::STATUS_DELIVERY_FAILED])
            ->whereDoesntHave('stockExports', fn ($q) => $q->whereIn('status', [StockExport::STATUS_PENDING, StockExport::STATUS_APPROVED, StockExport::STATUS_COMPLETED]))
            ->orderBy('export_requested_at')
            ->get();

        return view('warehouse.exports.index', compact('exports', 'pendingOrderRequests'));
    }

    public function create(Request $request)
    {
        $variants = ProductVariant::with('product')->orderBy('sku')->get();
        $shippers = User::whereHas('role', fn ($q) => $q->where('slug', 'shipper'))
            ->where('status', 'active')
            ->orderBy('full_name')
            ->get();

        $pendingOrderRequests = Order::with(['items.variant.product'])
            ->whereNotNull('export_requested_at')
            ->where('stock_exported', false)
            ->whereNotIn('status', [Order::STATUS_CANCELLED, Order::STATUS_DELIVERY_FAILED])
            ->whereDoesntHave('stockExports', fn ($q) => $q->whereIn('status', [StockExport::STATUS_PENDING, StockExport::STATUS_APPROVED, StockExport::STATUS_COMPLETED]))
            ->orderBy('export_requested_at')
            ->get();

        $selectedOrder = $request->filled('order_id')
            ? Order::with(['items.variant.product'])->find($request->order_id)
            : null;

        return view('warehouse.exports.create', compact('variants', 'shippers', 'pendingOrderRequests', 'selectedOrder'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'export_type' => 'required|in:order,direct_sale,transfer,internal,disposal',
            'export_reason' => 'nullable|string|max:255',
            'order_id' => 'nullable|exists:orders,id',
            'shipper_id' => 'nullable|exists:users,id',
            'recipient_department' => 'nullable|string|max:150',
            'exported_at' => 'nullable|date',
            'note' => 'nullable|string|max:1000',
            'save_as_draft' => 'nullable|boolean',
            'items' => 'required|array|min:1',
            'items.*.variant_id' => 'required|exists:product_variants,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.unit' => 'nullable|string|max:30',
            'items.*.note' => 'nullable|string|max:255',
        ]);

        if ($request->export_type === 'order' && !$request->filled('order_id')) {
            return back()->withInput()->with('error', 'Vui lòng chọn đơn hàng liên quan cho phiếu xuất giao khách.');
        }

        try {
            $export = $this->receiptService->createExport(
                auth()->user(),
                [
                    'export_type' => $request->export_type,
                    'export_reason' => $request->export_reason,
                    'order_id' => $request->order_id,
                    'shipper_id' => $request->shipper_id,
                    'recipient_department' => $request->recipient_department,
                    'exported_at' => $request->exported_at ?: now(),
                    'note' => $request->note,
                    'save_as_draft' => $request->boolean('save_as_draft'),
                ],
                $request->items
            );

            $msg = $export->status === StockExport::STATUS_DRAFT
                ? "Đã lưu nháp phiếu xuất kho {$export->code}."
                : "Đã lập phiếu xuất kho {$export->code} (chờ Quản lý duyệt).";

            return redirect()->route('warehouse.exports.show', $export->id)->with('success', $msg);
        } catch (\Throwable $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function show(int $id)
    {
        $export = StockExport::with(['order', 'creator', 'approver', 'exporter', 'shipper', 'canceller', 'items.variant.product'])
            ->findOrFail($id);

        $shippers = User::whereHas('role', fn ($q) => $q->where('slug', 'shipper'))
            ->where('status', 'active')
            ->orderBy('full_name')
            ->get();

        return view('warehouse.exports.show', compact('export', 'shippers'));
    }

    public function submit(int $id)
    {
        try {
            $export = $this->receiptService->submitExport(auth()->user(), $id);
            return back()->with('success', "Đã gửi phiếu xuất {$export->code} chờ Quản lý xác nhận.");
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function cancel(Request $request, int $id)
    {
        try {
            $export = $this->receiptService->cancelExport(auth()->user(), $id, $request->input('reason'));
            return back()->with('success', "Đã hủy phiếu xuất {$export->code}.");
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function complete(Request $request, int $id)
    {
        try {
            $export = $this->receiptService->completeExport(
                auth()->user(),
                $id,
                $request->filled('shipper_id') ? (int) $request->shipper_id : null,
                $request->input('note')
            );
            return back()->with('success', "Đã xác nhận xuất hàng hoàn tất cho phiếu {$export->code}!");
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function destroy(int $id)
    {
        $export = StockExport::findOrFail($id);

        if ($export->status === StockExport::STATUS_COMPLETED) {
            abort(403, 'Không được phép xóa phiếu xuất kho đã hoàn thành.');
        }

        if ($export->status === StockExport::STATUS_APPROVED && !auth()->user()->isAdmin()) {
            abort(403, 'Không được phép xóa phiếu đã được phê duyệt.');
        }

        $export->delete();

        ActivityLogger::log(
            'stock_export.delete',
            'StockExport',
            $export->id,
            $export->code,
            ['status' => $export->status],
            ['deleted_at' => now()->toDateTimeString()],
            'Xóa mềm phiếu xuất kho chưa hoàn thành'
        );

        return redirect()->route('warehouse.exports.index')->with('success', "Đã xóa phiếu xuất {$export->code}.");
    }
}
