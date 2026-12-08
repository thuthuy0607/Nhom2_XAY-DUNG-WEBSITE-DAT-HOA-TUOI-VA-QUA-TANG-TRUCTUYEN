<style>
    @media print {
        aside, header, footer, .no-print { display: none !important; }
        body, main { background: #fff !important; padding: 0 !important; margin: 0 !important; }
        .print-card { border: none !important; box-shadow: none !important; padding: 0 !important; }
    }
</style>

<div class="bg-white rounded-2xl border shadow-sm p-6 sm:p-8 print-card space-y-6 max-w-5xl mx-auto">
    <div class="flex flex-wrap items-center justify-between gap-3 pb-4 border-b no-print">
        <a href="{{ $backUrl }}" class="text-xs font-bold text-slate-600 hover:text-slate-900 bg-slate-100 px-3.5 py-2 rounded-xl">
            &larr; Quay lại danh sách
        </a>
        <button type="button" onclick="window.print()" class="text-xs font-bold bg-slate-800 hover:bg-black text-white px-4 py-2 rounded-xl flex items-center gap-1.5">
            <i class="fa-solid fa-print"></i> In phiếu / Lưu PDF
        </button>
    </div>

    <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4 border-b pb-5">
        <div>
            <p class="text-[11px] font-bold uppercase tracking-widest text-amber-700">Bloom &amp; Gift Flower Shop</p>
            <h2 class="text-2xl font-black text-slate-900 mt-1">PHIẾU XUẤT KHO</h2>
            <p class="text-xs text-slate-500 mt-1">Mã phiếu: <strong class="font-mono text-indigo-700 text-sm">{{ $export->code }}</strong></p>
        </div>
        <div class="text-left sm:text-right text-xs space-y-1">
            @php
                $badgeMap = [
                    'draft' => 'bg-slate-100 text-slate-700 border-slate-300',
                    'pending' => 'bg-amber-100 text-amber-800 border-amber-300',
                    'approved' => 'bg-blue-100 text-blue-800 border-blue-300',
                    'completed' => 'bg-emerald-100 text-emerald-800 border-emerald-300',
                    'rejected' => 'bg-rose-100 text-rose-800 border-rose-300',
                    'cancelled' => 'bg-gray-100 text-gray-600 border-gray-300',
                ];
            @endphp
            <span class="inline-block px-3 py-1 rounded-full border font-bold {{ $badgeMap[$export->status] ?? 'bg-slate-100 text-slate-700' }}">
                {{ $export->statusLabel() }}
            </span>
            <p class="text-slate-500">Ngày lập: <strong>{{ $export->created_at?->format('d/m/Y H:i') }}</strong></p>
            <p class="text-slate-500">Ngày xuất kho: <strong>{{ ($export->exported_at ?? $export->created_at)?->format('d/m/Y H:i') }}</strong></p>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs bg-slate-50 p-4 rounded-xl border">
        <div class="space-y-1.5">
            <p><span class="text-slate-500">Loại xuất kho:</span> <strong>{{ $export->exportTypeLabel() }}</strong></p>
            <p><span class="text-slate-500">Lý do xuất kho:</span> <strong>{{ $export->export_reason ?: $export->exportTypeLabel() }}</strong></p>
            @if($export->order)
                <p><span class="text-slate-500">Mã đơn hàng liên quan:</span> <strong class="font-mono text-indigo-700">#{{ $export->order->order_code }}</strong></p>
                <p><span class="text-slate-500">Khách nhận hoa:</span> <strong>{{ $export->order->recipient_name }} ({{ $export->order->recipient_phone }})</strong></p>
            @endif
            <p><span class="text-slate-500">Người / Bộ phận nhận hàng:</span> <strong>{{ $export->shipper?->full_name ?: ($export->recipient_department ?: 'Chưa gán') }}</strong></p>
            <p><span class="text-slate-500">Shipper nhận bàn giao lúc:</span> <strong>{{ $export->shipper_confirmed_at?->format('d/m/Y H:i') ?? 'Chưa nhận' }}</strong></p>
        </div>
        <div class="space-y-1.5">
            <p><span class="text-slate-500">Người lập phiếu:</span> <strong>{{ $export->creator?->full_name ?? '-' }}</strong></p>
            <p><span class="text-slate-500">Người thực hiện xuất kho:</span> <strong>{{ $export->exporter?->full_name ?? '-' }}</strong></p>
            <p><span class="text-slate-500">Người xác nhận / phê duyệt:</span> <strong>{{ $export->approver?->full_name ?? 'Chưa duyệt' }}</strong></p>
            <p><span class="text-slate-500">Thời gian phê duyệt:</span> <strong>{{ $export->approved_at?->format('d/m/Y H:i') ?? '-' }}</strong></p>
            <p><span class="text-slate-500">Thời gian hoàn tất xuất:</span> <strong>{{ $export->completed_at?->format('d/m/Y H:i') ?? '-' }}</strong></p>
        </div>
    </div>

    @if($export->reject_reason)
        <div class="bg-rose-50 border border-rose-200 text-rose-800 rounded-xl p-3 text-xs">
            <strong>Lý do từ chối / hủy:</strong> {{ $export->reject_reason }}
        </div>
    @endif

    <div class="overflow-x-auto border rounded-xl">
        <table class="w-full text-xs text-left">
            <thead class="bg-slate-100 text-slate-600 uppercase font-bold border-b">
                <tr>
                    <th class="p-3 text-center w-12">STT</th>
                    <th class="p-3">Mã SP</th>
                    <th class="p-3">Tên sản phẩm</th>
                    <th class="p-3 text-center">Đơn vị</th>
                    <th class="p-3 text-right">Số lượng xuất</th>
                    <th class="p-3">Ghi chú</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @php $totalQty = 0; @endphp
                @foreach($export->items as $idx => $item)
                    @php $totalQty += (int) $item->quantity; @endphp
                    <tr>
                        <td class="p-3 text-center text-slate-500">{{ $idx + 1 }}</td>
                        <td class="p-3 font-mono font-bold text-rose-600">{{ $item->product_sku ?: $item->variant?->sku }}</td>
                        <td class="p-3 font-semibold text-slate-900">
                            {{ $item->product_name ?: ($item->product?->name ?? '-') }}
                            @if($item->variant?->size)
                                <span class="text-slate-500 font-normal">({{ $item->variant->size }})</span>
                            @endif
                        </td>
                        <td class="p-3 text-center">{{ $item->unit ?: 'Bó' }}</td>
                        <td class="p-3 text-right font-bold text-amber-700">{{ number_format($item->quantity) }}</td>
                        <td class="p-3 text-slate-600">{{ $item->note ?: '-' }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot class="bg-slate-50 border-t font-bold text-slate-900">
                <tr>
                    <td colspan="4" class="p-3 text-right uppercase">Tổng số lượng xuất:</td>
                    <td class="p-3 text-right text-amber-700 text-sm">{{ number_format($totalQty) }}</td>
                    <td class="p-3"></td>
                </tr>
            </tfoot>
        </table>
    </div>

    @if($export->note)
        <div class="p-4 bg-slate-50 rounded-xl border text-xs">
            <p class="font-bold text-slate-700 mb-1">Ghi chú phiếu xuất:</p>
            <p class="text-slate-600">{{ $export->note }}</p>
        </div>
    @endif

    <div class="grid grid-cols-4 gap-4 pt-6 text-center text-xs">
        <div>
            <p class="font-bold text-slate-800">Người lập phiếu</p>
            <p class="text-[11px] text-slate-400">(Ký, ghi rõ họ tên)</p>
            <p class="mt-10 font-bold text-slate-900">{{ $export->creator?->full_name ?? '................' }}</p>
        </div>
        <div>
            <p class="font-bold text-slate-800">Người xuất kho</p>
            <p class="text-[11px] text-slate-400">(Ký, ghi rõ họ tên)</p>
            <p class="mt-10 font-bold text-slate-900">{{ $export->exporter?->full_name ?? '................' }}</p>
        </div>
        <div>
            <p class="font-bold text-slate-800">Người nhận hàng</p>
            <p class="text-[11px] text-slate-400">(Shipper / Bộ phận)</p>
            <p class="mt-10 font-bold text-slate-900">{{ $export->shipper?->full_name ?: ($export->recipient_department ?: '................') }}</p>
        </div>
        <div>
            <p class="font-bold text-slate-800">Người xác nhận</p>
            <p class="text-[11px] text-slate-400">{{ $export->approved_at?->format('d/m/Y H:i') ?? '(Chờ duyệt)' }}</p>
            <p class="mt-10 font-bold text-slate-900">{{ $export->approver?->full_name ?? '................' }}</p>
        </div>
    </div>
</div>
