@extends('layouts.warehouse', ['title' => 'Lập Phiếu kiểm kê / điều chỉnh kho'])

@section('page_title', 'Lập Phiếu Kiểm kê & Điều chỉnh Tồn kho')

@section('content')
<div class="bg-white rounded-2xl border shadow-sm p-6 max-w-5xl mx-auto">
    <form method="POST" action="{{ route('warehouse.audits.store') }}" enctype="multipart/form-data" class="space-y-6 text-xs">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="font-bold block mb-1">Ngày giờ kiểm kê</label>
                <input type="datetime-local" name="audited_at" value="{{ old('audited_at', now()->format('Y-m-d\TH:i')) }}" class="w-full border rounded-xl p-2.5">
            </div>
            <div class="md:col-span-2">
                <label class="font-bold block mb-1">Lý do kiểm kê / điều chỉnh *</label>
                <input type="text" name="reason" value="{{ old('reason') }}" required placeholder="VD: Kiểm kê hoa héo/dập cuối ngày, phát hiện thiếu hàng..." class="w-full border rounded-xl p-2.5">
            </div>
            <div class="md:col-span-2">
                <label class="font-bold block mb-1">Ghi chú chi tiết</label>
                <input type="text" name="note" value="{{ old('note') }}" placeholder="Ghi chú thêm về đợt kiểm kê..." class="w-full border rounded-xl p-2.5">
            </div>
            <div>
                <label class="font-bold block mb-1">Ảnh minh chứng (hoa hư hỏng/biên bản)</label>
                <input type="file" name="evidence_image_file" accept="image/*" class="w-full border rounded-xl p-2">
            </div>
        </div>

        <div class="border-t pt-4 space-y-3">
            <div class="flex items-center justify-between">
                <h3 class="font-bold text-sm text-slate-900">Chi tiết sản phẩm kiểm kê</h3>
                <button type="button" onclick="addAuditRow()" class="px-3 py-1.5 bg-indigo-600 text-white rounded-lg font-bold">
                    <i class="fa-solid fa-plus mr-1"></i> Thêm dòng
                </button>
            </div>

            <div class="overflow-x-auto border rounded-xl">
                <table class="w-full text-left">
                    <thead class="bg-slate-50 border-b text-slate-500 uppercase">
                        <tr>
                            <th class="p-2.5">Sản phẩm (SKU - Tồn hệ thống) *</th>
                            <th class="p-2.5 w-24">ĐVT</th>
                            <th class="p-2.5 w-28">SL thực tế *</th>
                            <th class="p-2.5 w-36">Chất lượng</th>
                            <th class="p-2.5">Lý do chênh lệch</th>
                            <th class="p-2.5 w-12"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y" id="audit-items-body">
                        <tr>
                            <td class="p-2">
                                <select name="items[0][variant_id]" required class="w-full border rounded-lg p-2">
                                    @foreach($variants as $v)
                                        <option value="{{ $v->id }}" {{ request('variant_id') == $v->id ? 'selected' : '' }}>
                                            {{ $v->sku }} - {{ $v->product?->name }} ({{ $v->size }}) [HT: {{ $v->stock }}]
                                        </option>
                                    @endforeach
                                </select>
                            </td>
                            <td class="p-2"><input type="text" name="items[0][unit]" value="Bó" class="w-full border rounded-lg p-2"></td>
                            <td class="p-2"><input type="number" name="items[0][actual_quantity]" value="0" min="0" required class="w-full border rounded-lg p-2"></td>
                            <td class="p-2">
                                <select name="items[0][quality_status]" class="w-full border rounded-lg p-2">
                                    <option value="good">Tốt</option>
                                    <option value="near_expiry">Sắp héo</option>
                                    <option value="damaged">Hư hỏng/Dập</option>
                                    <option value="expired">Hết hạn</option>
                                </select>
                            </td>
                            <td class="p-2"><input type="text" name="items[0][reason]" placeholder="VD: Hoa dập 2 bó..." class="w-full border rounded-lg p-2"></td>
                            <td class="p-2 text-center"><button type="button" onclick="this.closest('tr').remove()" class="text-rose-500 font-bold">&times;</button></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="flex flex-wrap justify-end gap-3 pt-4 border-t">
            <a href="{{ route('warehouse.audits.index') }}" class="px-4 py-2.5 rounded-xl bg-slate-100 text-slate-700 font-bold">Hủy</a>
            <button type="submit" name="save_as_draft" value="1" class="px-4 py-2.5 rounded-xl bg-slate-700 hover:bg-slate-800 text-white font-bold">Lưu nháp</button>
            <button type="submit" class="px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-bold">Gửi duyệt điều chỉnh</button>
        </div>
    </form>
</div>

<script>
let auditIdx = 1;
const auditVariantOptions = `@foreach($variants as $v)<option value="{{ $v->id }}">{{ addslashes($v->sku . ' - ' . ($v->product?->name ?? '') . ' (' . $v->size . ') [HT: ' . $v->stock . ']') }}</option>@endforeach`;

function addAuditRow() {
    const tbody = document.getElementById('audit-items-body');
    const tr = document.createElement('tr');
    tr.innerHTML = `
        <td class="p-2"><select name="items[${auditIdx}][variant_id]" required class="w-full border rounded-lg p-2">${auditVariantOptions}</select></td>
        <td class="p-2"><input type="text" name="items[${auditIdx}][unit]" value="Bó" class="w-full border rounded-lg p-2"></td>
        <td class="p-2"><input type="number" name="items[${auditIdx}][actual_quantity]" value="0" min="0" required class="w-full border rounded-lg p-2"></td>
        <td class="p-2"><select name="items[${auditIdx}][quality_status]" class="w-full border rounded-lg p-2"><option value="good">Tốt</option><option value="near_expiry">Sắp héo</option><option value="damaged">Hư hỏng/Dập</option><option value="expired">Hết hạn</option></select></td>
        <td class="p-2"><input type="text" name="items[${auditIdx}][reason]" class="w-full border rounded-lg p-2"></td>
        <td class="p-2 text-center"><button type="button" onclick="this.closest('tr').remove()" class="text-rose-500 font-bold">&times;</button></td>
    `;
    tbody.appendChild(tr);
    auditIdx++;
}
</script>
@endsection
