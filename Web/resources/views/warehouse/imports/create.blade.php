@extends('layouts.warehouse', ['title' => 'Lập Phiếu nhập kho'])

@section('page_title', 'Lập Phiếu Nhập Kho Mới')

@section('content')
<div class="bg-white rounded-2xl border shadow-sm p-6 max-w-5xl mx-auto">
    <form method="POST" action="{{ route('warehouse.imports.store') }}" enctype="multipart/form-data" class="space-y-6 text-xs">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="font-bold block mb-1">Loại phiếu nhập *</label>
                <select name="import_type" id="import_type" onchange="toggleImportType()" class="w-full border rounded-xl p-2.5">
                    <option value="supplier" {{ old('import_type', request('import_type')) === 'order_return' ? '' : 'selected' }}>Nhập hàng từ Nhà cung cấp</option>
                    <option value="order_return" {{ old('import_type', request('import_type')) === 'order_return' || $selectedOrder ? 'selected' : '' }}>Nhập hoàn đơn hàng</option>
                </select>
            </div>

            <div id="supplier_field">
                <label class="font-bold block mb-1">Nhà cung cấp</label>
                <select name="supplier_id" class="w-full border rounded-xl p-2.5">
                    <option value="">-- Chọn nhà cung cấp --</option>
                    @foreach($suppliers as $sup)
                        <option value="{{ $sup->id }}" {{ old('supplier_id') == $sup->id ? 'selected' : '' }}>{{ $sup->code }} - {{ $sup->name }}</option>
                    @endforeach
                </select>
            </div>

            <div id="order_field">
                <label class="font-bold block mb-1">Đơn hàng hoàn (nếu nhập hoàn)</label>
                <select name="order_id" class="w-full border rounded-xl p-2.5">
                    <option value="">-- Chọn đơn hàng hoàn --</option>
                    @foreach($pendingReturnOrders as $ord)
                        <option value="{{ $ord->id }}" {{ old('order_id', $selectedOrder?->id) == $ord->id ? 'selected' : '' }}>
                            #{{ $ord->order_code }} - {{ $ord->recipient_name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="font-bold block mb-1">Ngày giờ nhập kho</label>
                <input type="datetime-local" name="imported_at" value="{{ old('imported_at', now()->format('Y-m-d\TH:i')) }}" class="w-full border rounded-xl p-2.5">
            </div>

            <div>
                <label class="font-bold block mb-1">Số hóa đơn / Chứng từ NCC</label>
                <input type="text" name="document_ref" value="{{ old('document_ref') }}" placeholder="VD: HD-NCC-001" class="w-full border rounded-xl p-2.5">
            </div>

            <div>
                <label class="font-bold block mb-1">Ảnh chứng từ (nếu có)</label>
                <input type="file" name="document_image_file" accept="image/*" class="w-full border rounded-xl p-2">
            </div>

            <div class="md:col-span-2">
                <label class="font-bold block mb-1">Lý do nhập kho</label>
                <input type="text" name="reason" value="{{ old('reason') }}" placeholder="VD: Nhập hoa tươi sáng sớm từ vườn Đà Lạt..." class="w-full border rounded-xl p-2.5">
            </div>

            <div>
                <label class="font-bold block mb-1">Ghi chú</label>
                <input type="text" name="note" value="{{ old('note') }}" placeholder="Ghi chú thêm..." class="w-full border rounded-xl p-2.5">
            </div>
        </div>

        <div class="border-t pt-4 space-y-3">
            <div class="flex items-center justify-between">
                <h3 class="font-bold text-sm text-slate-900">Danh sách sản phẩm nhập kho</h3>
                <button type="button" onclick="addImportRow()" class="px-3 py-1.5 bg-indigo-600 text-white rounded-lg font-bold">
                    <i class="fa-solid fa-plus mr-1"></i> Thêm dòng
                </button>
            </div>

            <div class="overflow-x-auto border rounded-xl">
                <table class="w-full text-left" id="import-items-table">
                    <thead class="bg-slate-50 border-b text-slate-500 uppercase">
                        <tr>
                            <th class="p-2.5">Sản phẩm (SKU - Size) *</th>
                            <th class="p-2.5 w-24">ĐVT</th>
                            <th class="p-2.5 w-28">Số lượng *</th>
                            <th class="p-2.5 w-36">Giá nhập (VNĐ)</th>
                            <th class="p-2.5 w-36">Tình trạng</th>
                            <th class="p-2.5">Ghi chú</th>
                            <th class="p-2.5 w-12"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y" id="import-items-body">
                        @if($selectedOrder && $selectedOrder->items->isNotEmpty())
                            @foreach($selectedOrder->items as $idx => $oItem)
                                <tr>
                                    <td class="p-2">
                                        <select name="items[{{ $idx }}][variant_id]" required class="w-full border rounded-lg p-2">
                                            @foreach($variants as $v)
                                                <option value="{{ $v->id }}" {{ $oItem->variant_id == $v->id ? 'selected' : '' }}>{{ $v->sku }} - {{ $v->product?->name }} ({{ $v->size }})</option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td class="p-2"><input type="text" name="items[{{ $idx }}][unit]" value="Bó" class="w-full border rounded-lg p-2"></td>
                                    <td class="p-2"><input type="number" name="items[{{ $idx }}][quantity]" value="{{ $oItem->quantity }}" min="1" required class="w-full border rounded-lg p-2"></td>
                                    <td class="p-2"><input type="number" name="items[{{ $idx }}][unit_cost]" value="0" min="0" class="w-full border rounded-lg p-2"></td>
                                    <td class="p-2">
                                        <select name="items[{{ $idx }}][condition_status]" class="w-full border rounded-lg p-2">
                                            <option value="good">Tốt (Cộng tồn bán)</option>
                                            <option value="damaged">Hư hỏng / Dập</option>
                                            <option value="expired">Hết hạn</option>
                                        </select>
                                    </td>
                                    <td class="p-2"><input type="text" name="items[{{ $idx }}][note]" class="w-full border rounded-lg p-2"></td>
                                    <td class="p-2 text-center"><button type="button" onclick="this.closest('tr').remove()" class="text-rose-500 font-bold">&times;</button></td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td class="p-2">
                                    <select name="items[0][variant_id]" required class="w-full border rounded-lg p-2">
                                        @foreach($variants as $v)
                                            <option value="{{ $v->id }}">{{ $v->sku }} - {{ $v->product?->name }} ({{ $v->size }}) [Tồn: {{ $v->stock }}]</option>
                                        @endforeach
                                    </select>
                                </td>
                                <td class="p-2"><input type="text" name="items[0][unit]" value="Bó" class="w-full border rounded-lg p-2"></td>
                                <td class="p-2"><input type="number" name="items[0][quantity]" value="10" min="1" required class="w-full border rounded-lg p-2"></td>
                                <td class="p-2"><input type="number" name="items[0][unit_cost]" value="100000" min="0" class="w-full border rounded-lg p-2"></td>
                                <td class="p-2">
                                    <select name="items[0][condition_status]" class="w-full border rounded-lg p-2">
                                        <option value="good">Tốt (Cộng tồn bán)</option>
                                        <option value="damaged">Hư hỏng / Dập</option>
                                        <option value="expired">Hết hạn</option>
                                    </select>
                                </td>
                                <td class="p-2"><input type="text" name="items[0][note]" class="w-full border rounded-lg p-2"></td>
                                <td class="p-2 text-center"><button type="button" onclick="this.closest('tr').remove()" class="text-rose-500 font-bold">&times;</button></td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>

        <div class="flex flex-wrap justify-end gap-3 pt-4 border-t">
            <a href="{{ route('warehouse.imports.index') }}" class="px-4 py-2.5 rounded-xl bg-slate-100 text-slate-700 font-bold">Hủy</a>
            <button type="submit" name="save_as_draft" value="1" class="px-4 py-2.5 rounded-xl bg-slate-700 hover:bg-slate-800 text-white font-bold">Lưu nháp</button>
            <button type="submit" class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold">Gửi duyệt phiếu nhập</button>
        </div>
    </form>
</div>

<script>
let importIdx = {{ $selectedOrder && $selectedOrder->items->isNotEmpty() ? $selectedOrder->items->count() : 1 }};
const importVariantOptions = `@foreach($variants as $v)<option value="{{ $v->id }}">{{ addslashes($v->sku . ' - ' . ($v->product?->name ?? '') . ' (' . $v->size . ') [Tồn: ' . $v->stock . ']') }}</option>@endforeach`;

function addImportRow() {
    const tbody = document.getElementById('import-items-body');
    const tr = document.createElement('tr');
    tr.innerHTML = `
        <td class="p-2"><select name="items[${importIdx}][variant_id]" required class="w-full border rounded-lg p-2">${importVariantOptions}</select></td>
        <td class="p-2"><input type="text" name="items[${importIdx}][unit]" value="Bó" class="w-full border rounded-lg p-2"></td>
        <td class="p-2"><input type="number" name="items[${importIdx}][quantity]" value="1" min="1" required class="w-full border rounded-lg p-2"></td>
        <td class="p-2"><input type="number" name="items[${importIdx}][unit_cost]" value="0" min="0" class="w-full border rounded-lg p-2"></td>
        <td class="p-2"><select name="items[${importIdx}][condition_status]" class="w-full border rounded-lg p-2"><option value="good">Tốt (Cộng tồn bán)</option><option value="damaged">Hư hỏng / Dập</option><option value="expired">Hết hạn</option></select></td>
        <td class="p-2"><input type="text" name="items[${importIdx}][note]" class="w-full border rounded-lg p-2"></td>
        <td class="p-2 text-center"><button type="button" onclick="this.closest('tr').remove()" class="text-rose-500 font-bold">&times;</button></td>
    `;
    tbody.appendChild(tr);
    importIdx++;
}

function toggleImportType() {
    const type = document.getElementById('import_type').value;
    document.getElementById('supplier_field').style.display = type === 'supplier' ? 'block' : 'none';
    document.getElementById('order_field').style.display = type === 'order_return' ? 'block' : 'none';
}
toggleImportType();
</script>
@endsection
