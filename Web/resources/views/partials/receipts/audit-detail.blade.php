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
            <h2 class="text-2xl font-black text-slate-900 mt-1">PHIẾU ĐIỀU CHỈNH / KIỂM KÊ KHO</h2>
            <p class="text-xs text-slate-500 mt-1">Mã phiếu: <strong class="font-mono text-indigo-700 text-sm">{{ $audit->code }}</strong></p>
        </div>
        <div class="text-left sm:text-right text-xs space-y-1">
            @php
                $badgeMap = [
                    'draft' => 'bg-slate-100 text-slate-700 border-slate-300',
                    'pending' => 'bg-amber-100 text-amber-800 border-amber-300',
                    'approved' => 'bg-emerald-100 text-emerald-800 border-emerald-300',
                    'rejected' => 'bg-rose-100 text-rose-800 border-rose-300',
                    'cancelled' => 'bg-gray-100 text-gray-600 border-gray-300',
                ];
            @endphp
            <span class="inline-block px-3 py-1 rounded-full border font-bold {{ $badgeMap[$audit->status] ?? 'bg-slate-100 text-slate-700' }}">
                {{ $audit->statusLabel() }}
            </span>
            <p class="text-slate-500">Ngày giờ tạo: <strong>{{ $audit->created_at?->format('d/m/Y H:i') }}</strong></p>
            <p class="text-slate-500">Thời gian kiểm kê: <strong>{{ ($audit->audited_at ?? $audit->created_at)?->format('d/m/Y H:i') }}</strong></p>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs bg-slate-50 p-4 rounded-xl border">
        <div class="space-y-1.5">
            <p><span class="text-slate-500">Lý do điều chỉnh:</span> <strong>{{ $audit->reason ?: 'Kiểm kê định kỳ' }}</strong></p>
            <p><span class="text-slate-500">Ghi chú:</span> <strong>{{ $audit->note ?: 'Không có' }}</strong></p>
        </div>
        <div class="space-y-1.5">
            <p><span class="text-slate-500">Người lập phiếu:</span> <strong>{{ $audit->creator?->full_name ?? '-' }}</strong></p>
            <p><span class="text-slate-500">Người xác nhận / phê duyệt:</span> <strong>{{ $audit->approver?->full_name ?? 'Chưa duyệt' }}</strong></p>
            <p><span class="text-slate-500">Thời gian xác nhận:</span> <strong>{{ $audit->approved_at?->format('d/m/Y H:i') ?? '-' }}</strong></p>
        </div>
    </div>

    @if($audit->reject_reason)
        <div class="bg-rose-50 border border-rose-200 text-rose-800 rounded-xl p-3 text-xs">
            <strong>Lý do từ chối / hủy:</strong> {{ $audit->reject_reason }}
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
                    <th class="p-3 text-right">SL trước ĐC</th>
                    <th class="p-3 text-right">SL thực tế</th>
                    <th class="p-3 text-right">Chênh lệch</th>
                    <th class="p-3 text-center">Chất lượng</th>
                    <th class="p-3">Lý do chi tiết</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @foreach($audit->items as $idx => $item)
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
                        <td class="p-3 text-right font-semibold">{{ number_format($item->system_quantity) }}</td>
                        <td class="p-3 text-right font-bold text-indigo-700">{{ number_format($item->actual_quantity) }}</td>
                        <td class="p-3 text-right font-extrabold {{ $item->difference < 0 ? 'text-rose-600' : ($item->difference > 0 ? 'text-emerald-600' : 'text-slate-500') }}">
                            {{ $item->difference > 0 ? '+' . $item->difference : $item->difference }}
                        </td>
                        <td class="p-3 text-center">{{ $item->quality_status }}</td>
                        <td class="p-3 text-slate-600">{{ $item->reason ?: '-' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    @if($audit->evidence_image)
        <div class="p-4 bg-slate-50 rounded-xl border text-xs">
            <p class="font-bold text-slate-700 mb-2">Hình ảnh minh chứng kiểm kê / hư hỏng:</p>
            <a href="{{ $audit->evidence_image }}" target="_blank">
                <img src="{{ $audit->evidence_image }}" alt="Minh chứng {{ $audit->code }}" class="max-h-48 rounded-lg border">
            </a>
        </div>
    @endif

    <div class="grid grid-cols-2 gap-4 pt-6 text-center text-xs">
        <div>
            <p class="font-bold text-slate-800">Người lập phiếu / Kiểm kê</p>
            <p class="text-[11px] text-slate-400">(Ký, ghi rõ họ tên)</p>
            <p class="mt-10 font-bold text-slate-900">{{ $audit->creator?->full_name ?? '................' }}</p>
        </div>
        <div>
            <p class="font-bold text-slate-800">Người xác nhận / Phê duyệt</p>
            <p class="text-[11px] text-slate-400">{{ $audit->approved_at?->format('d/m/Y H:i') ?? '(Chờ duyệt)' }}</p>
            <p class="mt-10 font-bold text-slate-900">{{ $audit->approver?->full_name ?? '................' }}</p>
        </div>
    </div>
</div>
