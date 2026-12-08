@extends('layouts.warehouse', ['title' => 'Lập Phiếu xuất kho'])

@section('page_title', 'Lập Phiếu Xuất Kho Mới')

@section('content')
<div class="bg-white rounded-2xl border shadow-sm p-6 max-w-5xl mx-auto">
    <form method="POST" action="{{ route('warehouse.exports.store') }}" class="space-y-6 text-xs">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="font-bold block mb-1">Loại / Lý do xuất kho *</label>
                <select name="export_type" id="export_type" onchange="toggleExportType()" class="w-full border rounded-xl p-2.5">
                    <option value="order" {{ old('export_type', $selectedOrder ? 'order' : '') === 'order' ? 'selected' : '' }}>Xuất hàng giao cho khách (Theo đơn)</option>
                    <option value="direct_sale" {{ old('export_type') === 'direct_sale' ? 'selected' : '' }}>Xuất hàng bán trực tiếp</option>
                    <option value="transfer" {{ old('export_type') === 'transfer' ? 'selected' : '' }}>Xuất hàng chuyển kho</option>
                    <option value="disposal" {{ old('export_type') === 'disposal' ? 'selected' : '' }}>Xuất hàng hư hỏng / Hết hạn</option>
                    <option value="internal" {{ old('export_type') === 'internal' ? 'selected' : '' }}>Xuất phục vụ mục đích khác</option>
                </select>
            </div>

            <div id="export_order_field">
                <label class="font-bold block mb-1">Mã đơn hàng liên quan</label>
                <select name="order_id" class="w-full border rounded-xl p-2.5">
                    <option value="">-- Chọn đơn hàng chờ xuất --</option>
                    @foreach($pendingOrderRequests as $ord)
                        <option value="{{ $ord->id }}" {{ old('order_id', $selectedOrder?->id) == $ord->id ? 'selected' : '' }}>
                            #{{ $ord->order_code }} - {{ $ord->recipient_name }}
                        </option>
                    @endforeach
                    @if($selectedOrder && !$pendingOrderRequests->contains('id', $selectedOrder->id))
                        <option value="{{ $selectedOrder->id }}" selected>#{{ $selectedOrder->order_code }} - {{ $selectedOrder->recipient_name }}</option>
                    @endif
                </select>
            </div>

            <div>
                <label class="font-bold block mb-1">Nhân viên giao hoa nhận hàng</label>
                <select name="shipper_id" class="w-full border rounded-xl p-2.5">
                    <option value="">-- Chọn Shipper (nếu giao khách) --</option>
                    @foreach($shippers as $sp)
                        <option value="{{ $sp->id }}" {{ old('shipper_id', $selectedOrder?->shipper_id) == $sp->id ? 'selected' : '' }}>
                            {{ $sp->full_name }} ({{ $sp->phone }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="font-bold block mb-1">Ngày giờ xuất kho</label>
                <input type="datetime-local" name="exported_at" value="{{ old('exported_at', now()->format('Y-m-d\TH:i')) }}" class="w-full border rounded-xl p-2.5">
            </div>

            <div>
                <label class="font-bold block mb-1">Người / Bộ phận nhận hàng</label>
                <input type="text" name="recipient_department" value="{{ old('recipient_department') }}" placeholder="VD: Bộ phận giao hoa / Cửa hàng Q1" class="w-full border rounded-xl p-2.5">
            </div>

            <div>
                <label class="font-bold block mb-1">Chi tiết lý do xuất</label>
                <input type="text" name="export_reason" value="{{ old('export_reason') }}" placeholder="VD: Xuất giao đơn hàng hoa tươi..." class="w-full border rounded-xl p-2.5">
            </div>

            <div class="md:col-span-3">
                <label class="font-bold block mb-1">Ghi chú phiếu xuất</label>
                <input type="text" name="note" value="{{ old('note') }}" placeholder="Ghi chú đóng gói, bảo quản lạnh..." class="w-full border rounded-xl p-2.5">
            </div>
        </div>

        <div class="border-t pt-4 space-y-3">
            <div class="flex items-center justify-between">
                <h3 class="font-bold text-sm text-slate-900">Danh sách sản phẩm xuất kho</h3>
                <button type="button" onclick="addExportRow()" class="px-3 py-1.5 bg-indigo-600 text-white rounded-lg font-bold">
                    <i class="fa-solid fa-plus mr-1"></i> Thêm dòng
                </button>
            </div>

            <div class="overflow-x-auto border rounded-xl">
                <table class="w-full text-left">
                    <thead class="bg-slate-50 border-b text-slate-500 uppercase">
                        <tr>
                            <th class="p-2.5">Sản phẩm (SKU - Size) *</th>
                            <th class="p-2.5 w-24">ĐVT</th>
                            <th class="p-2.5 w-28">Số lượng *</th>
                            <th class="p-2.5">Ghi chú</th>
                            <th class="p-2.5 w-12"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y" id="export-items-body">
                        @if($selectedOrder && $selectedOrder->items->isNotEmpty())
                            @foreach($selectedOrder->items as $idx => $oItem)
                                <tr>
                                    <td class="p-2">
                                        <select name="items[{{ $idx }}][variant_id]" required class="w-full border rounded-lg p-2">
                                            @foreach($variants as $v)
                                                <option value="{{ $v->id }}" {{ $oItem->variant_id == $v->id ? 'selected' : '' }}>
                                                    {{ $v->sku }} - {{ $v->product?->name }} ({{ $v->size }}) [Khả dụng: {{ $v->stock }} | Giữ đơn: {{ $v->reserved_stock }}]
                                                </option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td class="p-2"><input type="text" name="items[{{ $idx }}][unit]" value="Bó" class="w-full border rounded-lg p-2"></td>
                                    <td class="p-2"><input type="number" name="items[{{ $idx }}][quantity]" value="{{ $oItem->quantity }}" min="1" required class="w-full border rounded-lg p-2"></td>
                                    <td class="p-2"><input type="text" name="items[{{ $idx }}][note]" class="w-full border rounded-lg p-2"></td>
                                    <td class="p-2 text-center"><button type="button" onclick="this.closest('tr').remove()" class="text-rose-500 font-bold">&times;</button></td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td class="p-2">
                                    <select name="items[0][variant_id]" required class="w-full border rounded-lg p-2">
                                        @foreach($variants as $v)
                                            <option value="{{ $v->id }}">{{ $v->sku }} - {{ $v->product?->name }} ({{ $v->size }}) [Khả dụng: {{ $v->stock }}]</option>
                                        @endforeach
                                    </select>
                                </td>
                                <td class="p-2"><input type="text" name="items[0][unit]" value="Bó" class="w-full border rounded-lg p-2"></td>
                                <td class="p-2"><input type="number" name="items[0][quantity]" value="1" min="1" required class="w-full border rounded-lg p-2"></td>
                                <td class="p-2"><input type="text" name="items[0][note]" class="w-full border rounded-lg p-2"></td>
                                <td class="p-2 text-center"><button type="button" onclick="this.closest('tr').remove()" class="text-rose-500 font-bold">&times;</button></td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>

        <div class="flex flex-wrap justify-end gap-3 pt-4 border-t">
            <a href="{{ route('warehouse.exports.index') }}" class="px-4 py-2.5 rounded-xl bg-slate-100 text-slate-700 font-bold">Hủy</a>
            <button type="submit" name="save_as_draft" value="1" class="px-4 py-2.5 rounded-xl bg-slate-700 hover:bg-slate-800 text-white font-bold">Lưu nháp</button>
            <button type="submit" class="px-5 py-2.5 rounded-xl bg-amber-600 hover:bg-amber-700 text-white font-bold">Gửi duyệt phiếu xuất</button>
        </div>
    </form>
</div>

<script>
let exportIdx = {{ $selectedOrder && $selectedOrder->items->isNotEmpty() ? $selectedOrder->items->count() : 1 }};
const exportVariantOptions = `@foreach($variants as $v)<option value="{{ $v->id }}">{{ addslashes($v->sku . ' - ' . ($v->product?->name ?? '') . ' (' . $v->size . ') [Khả dụng: ' . $v->stock . ']') }}</option>@endforeach`;

function addExportRow() {
    const tbody = document.getElementById('export-items-body');
    const tr = document.createElement('tr');
    tr.innerHTML = `
        <td class="p-2"><select name="items[${exportIdx}][variant_id]" required class="w-full border rounded-lg p-2">${exportVariantOptions}</select></td>
        <td class="p-2"><input type="text" name="items[${exportIdx}][unit]" value="Bó" class="w-full border rounded-lg p-2"></td>
        <td class="p-2"><input type="number" name="items[${exportIdx}][quantity]" value="1" min="1" required class="w-full border rounded-lg p-2"></td>
        <td class="p-2"><input type="text" name="items[${exportIdx}][note]" class="w-full border rounded-lg p-2"></td>
        <td class="p-2 text-center"><button type="button" onclick="this.closest('tr').remove()" class="text-rose-500 font-bold">&times;</button></td>
    `;
    tbody.appendChild(tr);
    exportIdx++;
}

function toggleExportType() {
    const type = document.getElementById('export_type').value;
    document.getElementById('export_order_field').style.display = type === 'order' ? 'block' : 'none';
}
toggleExportType();
</script>
@endsection
