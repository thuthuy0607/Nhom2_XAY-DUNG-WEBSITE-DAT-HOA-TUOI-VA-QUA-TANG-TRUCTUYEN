<style>
    @media print {
        aside, header, footer, .no-print { display: none !important; }
        body, main { background: #fff !important; padding: 0 !important; margin: 0 !important; }
        .print-card { border: none !important; box-shadow: none !important; padding: 0 !important; }
    }
</style>

<div class="bg-white rounded-2xl border shadow-sm p-6 sm:p-8 print-card space-y-6 max-w-5xl mx-auto">
    <!-- Top Actions -->
    <div class="flex flex-wrap items-center justify-between gap-3 pb-4 border-b no-print">
        <a href="{{ $backUrl }}" class="text-xs font-bold text-slate-600 hover:text-slate-900 bg-slate-100 px-3.5 py-2 rounded-xl">
            &larr; Quay lại danh sách
        </a>
        <div class="flex flex-wrap items-center gap-2">
            <button type="button" onclick="window.print()" class="text-xs font-bold bg-slate-800 hover:bg-black text-white px-4 py-2 rounded-xl flex items-center gap-1.5">
                <i class="fa-solid fa-print"></i> In phiếu / Lưu PDF
            </button>
        </div>
    </div>

    <!-- Receipt Header -->
    <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4 border-b pb-5">
        <div>
            <p class="text-[11px] font-bold uppercase tracking-widest text-amber-700">Bloom &amp; Gift Flower Shop</p>
            <h2 class="text-2xl font-black text-slate-900 mt-1">PHIẾU NHẬP KHO</h2>
            <p class="text-xs text-slate-500 mt-1">Mã phiếu: <strong class="font-mono text-indigo-700 text-sm">{{ $import->code }}</strong></p>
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
            <span class="inline-block px-3 py-1 rounded-full border font-bold {{ $badgeMap[$import->status] ?? 'bg-slate-100 text-slate-700' }}">
                {{ $import->statusLabel() }}
            </span>
            <p class="text-slate-500">Ngày lập: <strong>{{ $import->created_at?->format('d/m/Y H:i') }}</strong></p>
            <p class="text-slate-500">Ngày nhập kho: <strong>{{ ($import->imported_at ?? $import->created_at)?->format('d/m/Y H:i') }}</strong></p>
        </div>
    </div>

    <!-- Meta Info -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs bg-slate-50 p-4 rounded-xl border">
        <div class="space-y-1.5">
            <p><span class="text-slate-500">Loại nhập kho:</span> <strong>{{ $import->import_type === 'order_return' ? 'Nhập hoàn đơn hàng' : 'Nhập hàng nhà cung cấp' }}</strong></p>
            @if($import->supplier)
                <p><span class="text-slate-500">Nhà cung cấp:</span> <strong>{{ $import->supplier->name }} ({{ $import->supplier->code }})</strong></p>
            @endif
            @if($import->order)
                <p><span class="text-slate-500">Đơn hàng liên quan:</span> <strong class="font-mono text-indigo-700">#{{ $import->order->order_code }}</strong></p>
            @endif
            <p><span class="text-slate-500">Chứng từ tham chiếu:</span> <strong>{{ $import->document_ref ?: 'Không có' }}</strong></p>
            <p><span class="text-slate-500">Lý do nhập kho:</span> <strong>{{ $import->reason ?: ($import->import_type === 'order_return' ? 'Nhận hàng hoàn về kho' : 'Nhập bổ sung hàng hóa') }}</strong></p>
        </div>
        <div class="space-y-1.5">
            <p><span class="text-slate-500">Người lập phiếu:</span> <strong>{{ $import->creator?->full_name ?? '-' }}</strong></p>
            <p><span class="text-slate-500">Người thực hiện nhập kho:</span> <strong>{{ $import->receiver?->full_name ?? '-' }}</strong></p>
            <p><span class="text-slate-500">Người xác nhận / phê duyệt:</span> <strong>{{ $import->approver?->full_name ?? 'Chưa duyệt' }}</strong></p>
            <p><span class="text-slate-500">Thời gian phê duyệt:</span> <strong>{{ $import->approved_at?->format('d/m/Y H:i') ?? '-' }}</strong></p>
            <p><span class="text-slate-500">Thời gian hoàn tất nhập:</span> <strong>{{ $import->completed_at?->format('d/m/Y H:i') ?? '-' }}</strong></p>
        </div>
    </div>

    @if($import->reject_reason)
        <div class="bg-rose-50 border border-rose-200 text-rose-800 rounded-xl p-3 text-xs">
            <strong>Lý do từ chối / hủy:</strong> {{ $import->reject_reason }}
        </div>
    @endif

    <!-- Items Table -->
    <div class="overflow-x-auto border rounded-xl">
        <table class="w-full text-xs text-left">
            <thead class="bg-slate-100 text-slate-600 uppercase font-bold border-b">
                <tr>
                    <th class="p-3 text-center w-12">STT</th>
                    <th class="p-3">Mã SP</th>
                    <th class="p-3">Tên sản phẩm</th>
                    <th class="p-3 text-center">Đơn vị</th>
                    <th class="p-3 text-center">Tình trạng</th>
                    <th class="p-3 text-right">Số lượng</th>
                    <th class="p-3 text-right">Đơn giá</th>
                    <th class="p-3 text-right">Thành tiền</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @php $totalQty = 0; @endphp
                @foreach($import->items as $idx => $item)
                    @php $totalQty += (int) $item->quantity; @endphp
                    <tr>
                        <td class="p-3 text-center text-slate-500">{{ $idx + 1 }}</td>
                        <td class="p-3 font-mono font-bold text-rose-600">{{ $item->product_sku ?: $item->variant?->sku }}</td>
                        <td class="p-3 font-semibold text-slate-900">
                            {{ $item->product_name ?: ($item->product?->name ?? '-') }}
                            @if($item->variant?->size)
                                <span class="text-slate-500 font-normal">({{ $item->variant->size }})</span>
                            @endif
                            @if($item->note)
                                <span class="block text-[11px] text-slate-500 font-normal">Ghi chú: {{ $item->note }}</span>
                            @endif
                        </td>
                        <td class="p-3 text-center">{{ $item->unit ?: 'Bó' }}</td>
                        <td class="p-3 text-center">
                            <span class="px-2 py-0.5 rounded font-bold {{ $item->condition_status === 'good' ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700' }}">
                                {{ $item->condition_status === 'good' ? 'Tốt' : ($item->condition_status === 'damaged' ? 'Hư hỏng/Dập' : 'Hết hạn') }}
                            </span>
                        </td>
                        <td class="p-3 text-right font-bold">{{ number_format($item->quantity) }}</td>
                        <td class="p-3 text-right">{{ number_format($item->unit_cost, 0, ',', '.') }} đ</td>
                        <td class="p-3 text-right font-bold text-slate-900">{{ number_format($item->subtotal, 0, ',', '.') }} đ</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot class="bg-slate-50 border-t font-bold text-slate-900">
                <tr>
                    <td colspan="5" class="p-3 text-right uppercase">Tổng cộng:</td>
                    <td class="p-3 text-right">{{ number_format($totalQty) }}</td>
                    <td class="p-3 text-right">Tổng giá trị:</td>
                    <td class="p-3 text-right text-indigo-700 text-sm">{{ number_format($import->total_amount, 0, ',', '.') }} đ</td>
                </tr>
            </tfoot>
        </table>
    </div>

    @if($import->note || $import->document_image)
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs">
            <div class="p-4 bg-slate-50 rounded-xl border">
                <p class="font-bold text-slate-700 mb-1">Ghi chú phiếu nhập:</p>
                <p class="text-slate-600">{{ $import->note ?: 'Không có ghi chú thêm.' }}</p>
            </div>
            @if($import->document_image)
                <div class="p-4 bg-slate-50 rounded-xl border">
                    <p class="font-bold text-slate-700 mb-2">Ảnh chứng từ đính kèm:</p>
                    <a href="{{ $import->document_image }}" target="_blank">
                        <img src="{{ $import->document_image }}" alt="Chứng từ {{ $import->code }}" class="max-h-40 rounded-lg border">
                    </a>
                </div>
            @endif
        </div>
    @endif

    <!-- Signatures -->
    <div class="grid grid-cols-3 gap-4 pt-6 text-center text-xs">
        <div>
            <p class="font-bold text-slate-800">Người lập phiếu</p>
            <p class="text-[11px] text-slate-400">(Ký, ghi rõ họ tên)</p>
            <p class="mt-10 font-bold text-slate-900">{{ $import->creator?->full_name ?? '................' }}</p>
        </div>
        <div>
            <p class="font-bold text-slate-800">Người thực hiện nhập</p>
            <p class="text-[11px] text-slate-400">(Ký, ghi rõ họ tên)</p>
            <p class="mt-10 font-bold text-slate-900">{{ $import->receiver?->full_name ?? '................' }}</p>
        </div>
        <div>
            <p class="font-bold text-slate-800">Người xác nhận / Phê duyệt</p>
            <p class="text-[11px] text-slate-400">{{ $import->approved_at?->format('d/m/Y H:i') ?? '(Chờ duyệt)' }}</p>
            <p class="mt-10 font-bold text-slate-900">{{ $import->approver?->full_name ?? '................' }}</p>
        </div>
    </div>
</div>
