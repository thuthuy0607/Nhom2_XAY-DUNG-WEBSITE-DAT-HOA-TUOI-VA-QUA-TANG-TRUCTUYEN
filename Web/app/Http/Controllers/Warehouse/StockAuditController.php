<?php

namespace App\Http\Controllers\Warehouse;

use App\Http\Controllers\Controller;
use App\Models\ProductVariant;
use App\Models\StockAudit;
use App\Services\ActivityLogger;
use App\Services\WarehouseReceiptService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class StockAuditController extends Controller
{
    public function __construct(private readonly WarehouseReceiptService $receiptService)
    {
    }

    public function index(Request $request)
    {
        $query = StockAudit::with(['creator', 'approver', 'items.variant.product']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $audits = $query->orderByDesc('created_at')->paginate(12)->withQueryString();

        return view('warehouse.audits.index', compact('audits'));
    }

    public function create()
    {
        $variants = ProductVariant::with('product')->orderBy('sku')->get();
        return view('warehouse.audits.create', compact('variants'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'audited_at' => 'nullable|date',
            'reason' => 'required|string|max:500',
            'note' => 'nullable|string|max:1000',
            'evidence_image_file' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'save_as_draft' => 'nullable|boolean',
            'items' => 'required|array|min:1',
            'items.*.variant_id' => 'required|exists:product_variants,id',
            'items.*.actual_quantity' => 'required|integer|min:0',
            'items.*.unit' => 'nullable|string|max:30',
            'items.*.quality_status' => 'nullable|in:good,near_expiry,damaged,expired',
            'items.*.reason' => 'nullable|string|max:255',
        ]);

        $evidenceUrl = null;
        if ($request->hasFile('evidence_image_file')) {
            $path = $request->file('evidence_image_file')->store('warehouse_audits', 'public');
            $evidenceUrl = Storage::url($path);
        }

        try {
            $audit = $this->receiptService->createAudit(
                auth()->user(),
                [
                    'audited_at' => $request->audited_at ?: now(),
                    'reason' => $request->reason,
                    'note' => $request->note,
                    'evidence_image' => $evidenceUrl,
                    'save_as_draft' => $request->boolean('save_as_draft'),
                ],
                $request->items
            );

            $msg = $audit->status === StockAudit::STATUS_DRAFT
                ? "Đã lưu nháp phiếu điều chỉnh kho {$audit->code}."
                : "Đã lập phiếu kiểm kê / điều chỉnh {$audit->code} (chờ Quản lý duyệt).";

            return redirect()->route('warehouse.audits.show', $audit->id)->with('success', $msg);
        } catch (\Throwable $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function show(int $id)
    {
        $audit = StockAudit::with(['creator', 'approver', 'canceller', 'items.variant.product'])->findOrFail($id);
        return view('warehouse.audits.show', compact('audit'));
    }

    public function submit(int $id)
    {
        try {
            $audit = $this->receiptService->submitAudit(auth()->user(), $id);
            return back()->with('success', "Đã gửi phiếu điều chỉnh {$audit->code} chờ Quản lý xác nhận.");
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function cancel(Request $request, int $id)
    {
        try {
            $audit = $this->receiptService->cancelAudit(auth()->user(), $id, $request->input('reason'));
            return back()->with('success', "Đã hủy phiếu điều chỉnh {$audit->code}.");
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function destroy(int $id)
    {
        $audit = StockAudit::findOrFail($id);

        if ($audit->status === StockAudit::STATUS_APPROVED) {
            abort(403, 'Không được phép xóa phiếu kiểm kê đã được duyệt.');
        }

        $audit->delete();

        ActivityLogger::log(
            'stock_audit.delete',
            'StockAudit',
            $audit->id,
            $audit->code,
            ['status' => $audit->status],
            ['deleted_at' => now()->toDateTimeString()],
            'Xóa mềm phiếu kiểm kê chưa duyệt'
        );

        return redirect()->route('warehouse.audits.index')->with('success', "Đã xóa phiếu kiểm kê {$audit->code}.");
    }
}
