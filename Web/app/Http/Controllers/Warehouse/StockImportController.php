<?php

namespace App\Http\Controllers\Warehouse;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\ProductVariant;
use App\Models\StockImport;
use App\Models\Supplier;
use App\Services\ActivityLogger;
use App\Services\WarehouseReceiptService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class StockImportController extends Controller
{
    public function __construct(private readonly WarehouseReceiptService $receiptService)
    {
    }

    public function index(Request $request)
    {
        $query = StockImport::with(['supplier', 'order', 'creator', 'approver', 'receiver', 'items.variant.product']);

        if ($request->filled('import_type')) {
            $query->where('import_type', $request->import_type);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('keyword')) {
            $kw = trim($request->keyword);
            $query->where('code', 'like', "%{$kw}%");
        }

        $imports = $query->orderByDesc('created_at')->paginate(12)->withQueryString();

        return view('warehouse.imports.index', compact('imports'));
    }

    public function create(Request $request)
    {
        $suppliers = Supplier::active()->orderBy('name')->get();
        $variants = ProductVariant::with('product')->orderBy('sku')->get();
        $pendingReturnOrders = Order::with(['items.variant.product'])
            ->where('return_status', 'pending_return')
            ->orderByDesc('updated_at')
            ->get();

        $selectedOrder = $request->filled('order_id')
            ? Order::with(['items.variant.product'])->find($request->order_id)
            : null;

        return view('warehouse.imports.create', compact('suppliers', 'variants', 'pendingReturnOrders', 'selectedOrder'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'import_type' => 'required|in:supplier,order_return',
            'supplier_id' => 'nullable|exists:suppliers,id',
            'order_id' => 'nullable|exists:orders,id',
            'imported_at' => 'nullable|date',
            'document_ref' => 'nullable|string|max:255',
            'document_image_file' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'reason' => 'nullable|string|max:255',
            'note' => 'nullable|string|max:1000',
            'save_as_draft' => 'nullable|boolean',
            'items' => 'required|array|min:1',
            'items.*.variant_id' => 'required|exists:product_variants,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.unit' => 'nullable|string|max:30',
            'items.*.unit_cost' => 'nullable|numeric|min:0',
            'items.*.condition_status' => 'nullable|in:good,damaged,expired',
            'items.*.note' => 'nullable|string|max:255',
        ]);

        if ($request->import_type === 'supplier' && !$request->filled('supplier_id')) {
            return back()->withInput()->with('error', 'Vui lòng chọn nhà cung cấp cho phiếu nhập hàng.');
        }

        $docImageUrl = null;
        if ($request->hasFile('document_image_file')) {
            $path = $request->file('document_image_file')->store('warehouse_docs', 'public');
            $docImageUrl = Storage::url($path);
        }

        try {
            $import = $this->receiptService->createImport(
                auth()->user(),
                [
                    'import_type' => $request->import_type,
                    'supplier_id' => $request->supplier_id,
                    'order_id' => $request->order_id,
                    'imported_at' => $request->imported_at ?: now(),
                    'document_ref' => $request->document_ref,
                    'document_image' => $docImageUrl,
                    'reason' => $request->reason,
                    'note' => $request->note,
                    'save_as_draft' => $request->boolean('save_as_draft'),
                ],
                $request->items
            );

            $msg = $import->status === StockImport::STATUS_DRAFT
                ? "Đã lưu nháp phiếu nhập kho {$import->code}."
                : "Đã lập phiếu nhập kho {$import->code} (chờ Quản lý duyệt).";

            return redirect()->route('warehouse.imports.show', $import->id)->with('success', $msg);
        } catch (\Throwable $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function show(int $id)
    {
        $import = StockImport::with(['supplier', 'order', 'creator', 'approver', 'receiver', 'canceller', 'items.variant.product'])
            ->findOrFail($id);

        return view('warehouse.imports.show', compact('import'));
    }

    public function submit(int $id)
    {
        try {
            $import = $this->receiptService->submitImport(auth()->user(), $id);
            return back()->with('success', "Đã gửi phiếu nhập {$import->code} chờ Quản lý xác nhận.");
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function cancel(Request $request, int $id)
    {
        try {
            $import = $this->receiptService->cancelImport(auth()->user(), $id, $request->input('reason'));
            return back()->with('success', "Đã hủy phiếu nhập {$import->code}.");
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function complete(Request $request, int $id)
    {
        try {
            $import = $this->receiptService->completeImport(auth()->user(), $id, $request->input('note'));
            return back()->with('success', "Đã xác nhận nhập hàng hoàn tất cho phiếu {$import->code}.");
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function destroy(int $id)
    {
        $import = StockImport::findOrFail($id);

        if ($import->status === StockImport::STATUS_COMPLETED) {
            abort(403, 'Không được phép xóa phiếu nhập kho đã hoàn thành.');
        }

        if ($import->status === StockImport::STATUS_APPROVED && !auth()->user()->isAdmin()) {
            abort(403, 'Không được phép xóa phiếu đã được phê duyệt.');
        }

        $import->delete();

        ActivityLogger::log(
            'stock_import.delete',
            'StockImport',
            $import->id,
            $import->code,
            ['status' => $import->status],
            ['deleted_at' => now()->toDateTimeString()],
            'Xóa mềm phiếu nhập kho chưa hoàn thành'
        );

        return redirect()->route('warehouse.imports.index')->with('success', "Đã xóa phiếu nhập {$import->code}.");
    }
}
