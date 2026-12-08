<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StockAudit;
use App\Models\StockExport;
use App\Models\StockImport;
use App\Models\User;
use App\Services\WarehouseReceiptService;
use Illuminate\Http\Request;

class WarehouseReceiptController extends Controller
{
    public function __construct(private readonly WarehouseReceiptService $receiptService)
    {
    }

    public function index(Request $request)
    {
        $tab = $request->get('tab', 'imports');
        $status = $request->get('status');

        $imports = StockImport::with(['supplier', 'order', 'creator', 'approver', 'receiver', 'items.variant.product'])
            ->when($status, fn ($q) => $q->where('status', $status))
            ->orderByDesc('created_at')
            ->paginate(10, ['*'], 'imports_page')
            ->withQueryString();

        $exports = StockExport::with(['order', 'creator', 'approver', 'exporter', 'shipper', 'items.variant.product'])
            ->when($status, fn ($q) => $q->where('status', $status))
            ->orderByDesc('created_at')
            ->paginate(10, ['*'], 'exports_page')
            ->withQueryString();

        $audits = StockAudit::with(['creator', 'approver', 'items.variant.product'])
            ->when($status, fn ($q) => $q->where('status', $status))
            ->orderByDesc('created_at')
            ->paginate(10, ['*'], 'audits_page')
            ->withQueryString();

        $shippers = User::whereHas('role', fn ($q) => $q->where('slug', 'shipper'))
            ->where('status', 'active')
            ->get();

        $pendingCounts = [
            'imports' => StockImport::where('status', StockImport::STATUS_PENDING)->count(),
            'exports' => StockExport::where('status', StockExport::STATUS_PENDING)->count(),
            'audits' => StockAudit::where('status', StockAudit::STATUS_PENDING)->count(),
        ];

        return view('admin.warehouse.receipts', compact(
            'tab',
            'imports',
            'exports',
            'audits',
            'shippers',
            'pendingCounts'
        ));
    }

    public function showImport(int $id)
    {
        $import = StockImport::with(['supplier', 'order', 'creator', 'approver', 'receiver', 'canceller', 'items.variant.product'])
            ->findOrFail($id);

        return view('admin.warehouse.import-show', compact('import'));
    }

    public function showExport(int $id)
    {
        $export = StockExport::with(['order', 'creator', 'approver', 'exporter', 'shipper', 'canceller', 'items.variant.product'])
            ->findOrFail($id);

        $shippers = User::whereHas('role', fn ($q) => $q->where('slug', 'shipper'))
            ->where('status', 'active')
            ->orderBy('full_name')
            ->get();

        return view('admin.warehouse.export-show', compact('export', 'shippers'));
    }

    public function showAudit(int $id)
    {
        $audit = StockAudit::with(['creator', 'approver', 'canceller', 'items.variant.product'])
            ->findOrFail($id);

        return view('admin.warehouse.audit-show', compact('audit'));
    }

    public function completeImport(Request $request, int $id)
    {
        try {
            $import = $this->receiptService->completeImport(auth()->user(), $id, $request->input('note'));
            return back()->with('success', "Đã xác nhận hoàn tất nhập kho phiếu {$import->code}.");
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function completeExport(Request $request, int $id)
    {
        try {
            $export = $this->receiptService->completeExport(
                auth()->user(),
                $id,
                $request->filled('shipper_id') ? (int) $request->shipper_id : null,
                $request->input('note')
            );
            return back()->with('success', "Đã xác nhận hoàn tất xuất kho phiếu {$export->code}.");
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function approveImport(Request $request, int $id)
    {
        try {
            $import = $this->receiptService->approveImport(auth()->user(), $id, $request->input('reason'));
            return back()->with('success', "Đã duyệt phiếu nhập {$import->code}. Nhân viên kho có thể xác nhận nhập hàng.");
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function rejectImport(Request $request, int $id)
    {
        $request->validate(['reason' => 'required|string|max:500']);
        try {
            $import = $this->receiptService->rejectImport(auth()->user(), $id, $request->reason);
            return back()->with('success', "Đã từ chối phiếu nhập {$import->code}.");
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function approveExport(Request $request, int $id)
    {
        try {
            $export = $this->receiptService->approveExport(
                auth()->user(),
                $id,
                $request->filled('shipper_id') ? (int) $request->shipper_id : null,
                $request->input('reason')
            );
            return back()->with('success', "Đã duyệt phiếu xuất {$export->code}. Nhân viên kho có thể xác nhận xuất hàng.");
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function rejectExport(Request $request, int $id)
    {
        $request->validate(['reason' => 'required|string|max:500']);
        try {
            $export = $this->receiptService->rejectExport(auth()->user(), $id, $request->reason);
            return back()->with('success', "Đã từ chối phiếu xuất {$export->code}.");
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function approveAudit(Request $request, int $id)
    {
        try {
            $audit = $this->receiptService->approveAudit(auth()->user(), $id, $request->input('reason'));
            return back()->with('success', "Đã duyệt và cập nhật điều chỉnh tồn kho theo phiếu {$audit->code}.");
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function rejectAudit(Request $request, int $id)
    {
        $request->validate(['reason' => 'required|string|max:500']);
        try {
            $audit = $this->receiptService->rejectAudit(auth()->user(), $id, $request->reason);
            return back()->with('success', "Đã từ chối phiếu kiểm kê {$audit->code}.");
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
