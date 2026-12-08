@extends('layouts.admin', ['title' => 'Quản lý khuyến mãi'])

@section('page_title', 'Quản lý mã khuyến mãi (SCOPE-13 & BR-007)')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Add Coupon Form (1 col) -->
    <div class="lg:col-span-1 bg-white rounded-2xl border shadow-sm p-6">
        <h3 class="font-bold text-gray-900 text-sm mb-4">Tạo mã giảm giá mới</h3>
        <form action="{{ route('admin.coupons.store') }}" method="POST" class="space-y-3">
            @csrf
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Mã giảm giá (Code) <span class="text-red-500">*</span></label>
                <input type="text" name="code" required placeholder="VD: GIAM100K"
                       class="w-full text-xs border rounded-xl p-2.5 uppercase font-mono">
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Loại giảm giá <span class="text-red-500">*</span></label>
                <select name="discount_type" class="w-full text-xs border rounded-xl p-2.5">
                    <option value="fixed">Số tiền cố định (VNĐ)</option>
                    <option value="percent">Phần trăm (%)</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Giá trị giảm <span class="text-red-500">*</span></label>
                <input type="number" name="discount_value" required min="1" placeholder="50000 hoặc 10"
                       class="w-full text-xs border rounded-xl p-2.5">
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Đơn hàng tối thiểu (VNĐ)</label>
                <input type="number" name="min_order_amount" value="0" min="0"
                       class="w-full text-xs border rounded-xl p-2.5">
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Giảm tối đa (áp dụng cho %)</label>
                <input type="number" name="max_discount_amount" placeholder="Tùy chọn"
                       class="w-full text-xs border rounded-xl p-2.5">
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Ngày hết hạn</label>
                <input type="date" name="expires_at" class="w-full text-xs border rounded-xl p-2.5">
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Số lượt sử dụng tối đa</label>
                <input type="number" name="usage_limit" placeholder="Không giới hạn"
                       class="w-full text-xs border rounded-xl p-2.5">
            </div>

            <button type="submit" class="w-full py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-xs font-bold shadow">
                Tạo mã khuyến mãi
            </button>
        </form>
    </div>

    <!-- Existing Coupons List (2 cols) -->
    <div class="lg:col-span-2 bg-white rounded-2xl border shadow-sm p-6">
        <h3 class="font-bold text-gray-900 text-sm mb-4">Danh sách mã khuyến mãi</h3>
        <div class="overflow-x-auto">
            <table class="w-full text-xs text-left">
                <thead class="bg-gray-50 border-b uppercase font-semibold text-gray-500">
                    <tr>
                        <th class="p-3">Mã code</th>
                        <th class="p-3">Loại giảm</th>
                        <th class="p-3">Giá trị</th>
                        <th class="p-3">Đơn tối thiểu</th>
                        <th class="p-3 text-center">Đã dùng</th>
                        <th class="p-3">Trạng thái</th>
                        <th class="p-3 text-right">Hành động</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @foreach($coupons as $c)
                        <tr>
                            <td class="p-3 font-mono font-bold text-indigo-700">{{ $c->code }}</td>
                            <td class="p-3">{{ $c->discount_type === 'fixed' ? 'Tiền cố định' : 'Phần trăm' }}</td>
                            <td class="p-3 font-bold text-emerald-600">
                                {{ $c->discount_type === 'fixed' ? number_format($c->discount_value, 0, ',', '.') . ' đ' : $c->discount_value . '%' }}
                            </td>
                            <td class="p-3">{{ number_format($c->min_order_amount, 0, ',', '.') }} đ</td>
                            <td class="p-3 text-center">{{ $c->used_count }} / {{ $c->usage_limit ?: '∞' }}</td>
                            <td class="p-3">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold {{ $c->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-red-100 text-red-800' }}">
                                    {{ $c->is_active ? 'Active' : 'Disabled' }}
                                </span>
                            </td>
                            <td class="p-3 text-right">
                                <form action="{{ route('admin.coupons.toggle', $c->id) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="text-xs font-semibold {{ $c->is_active ? 'text-amber-600 hover:text-amber-700' : 'text-emerald-600 hover:text-emerald-700' }}">
                                        {{ $c->is_active ? 'Tắt' : 'Bật' }}
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
