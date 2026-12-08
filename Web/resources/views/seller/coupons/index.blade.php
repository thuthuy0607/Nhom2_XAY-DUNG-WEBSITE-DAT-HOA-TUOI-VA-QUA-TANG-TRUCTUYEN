@extends('layouts.seller', ['title' => 'Quản lý mã giảm giá'])

@section('page_title', 'Quản lý mã giảm giá (Coupons)')

@section('content')
<div class="space-y-6">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Create Coupon Form -->
        <div class="bg-white p-6 rounded-2xl border border-[#F0DAD6] shadow-sm">
            <h3 class="font-bold text-[#594743] text-base mb-1 flex items-center gap-2">
                <i class="fa-solid fa-plus-circle text-[#DF7788]"></i> Tạo mã giảm giá mới
            </h3>
            <p class="text-xs text-[#9A8580] mb-4">Khuyến mãi kích cầu mua sắm hoa tươi</p>

            <form method="POST" action="{{ route('seller.coupons.store') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-[#594743] uppercase tracking-wider mb-1">Mã code <span class="text-rose-500">*</span></label>
                    <input type="text" name="code" required placeholder="Ví dụ: TRIAN20, HOA10"
                           class="w-full px-3 py-2.5 bg-[#FFF8F5] border border-[#F0DAD6] rounded-xl text-xs uppercase font-bold text-[#DF7788] focus:outline-none focus:border-[#DF7788]">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-[#594743] uppercase tracking-wider mb-1">Loại giảm</label>
                        <select name="discount_type" class="w-full px-3 py-2.5 bg-[#FFF8F5] border border-[#F0DAD6] rounded-xl text-xs text-[#594743] focus:outline-none focus:border-[#DF7788]">
                            <option value="fixed">Số tiền cố định (đ)</option>
                            <option value="percent">Phần trăm (%)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-[#594743] uppercase tracking-wider mb-1">Giá trị giảm <span class="text-rose-500">*</span></label>
                        <input type="number" name="discount_value" required min="1" placeholder="30000 hoặc 10"
                               class="w-full px-3 py-2.5 bg-[#FFF8F5] border border-[#F0DAD6] rounded-xl text-xs text-[#594743] focus:outline-none focus:border-[#DF7788]">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-[#594743] uppercase tracking-wider mb-1">Đơn tối thiểu (VNĐ)</label>
                    <input type="number" name="min_order_amount" value="0" min="0" step="10000"
                           class="w-full px-3 py-2.5 bg-[#FFF8F5] border border-[#F0DAD6] rounded-xl text-xs text-[#594743] focus:outline-none focus:border-[#DF7788]">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-[#594743] uppercase tracking-wider mb-1">Lượt dùng tối đa</label>
                        <input type="number" name="usage_limit" value="100" min="1"
                               class="w-full px-3 py-2.5 bg-[#FFF8F5] border border-[#F0DAD6] rounded-xl text-xs text-[#594743] focus:outline-none focus:border-[#DF7788]">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-[#594743] uppercase tracking-wider mb-1">Hạn sử dụng</label>
                        <input type="date" name="expires_at"
                               class="w-full px-3 py-2 bg-[#FFF8F5] border border-[#F0DAD6] rounded-xl text-xs text-[#594743] focus:outline-none focus:border-[#DF7788]">
                    </div>
                </div>

                <button type="submit" class="w-full bg-[#DF7788] hover:bg-[#D96F83] text-white text-xs font-bold py-3 rounded-xl shadow-md shadow-pink-200 transition">
                    Tạo Mã Khuyến Mãi
                </button>
            </form>
        </div>

        <!-- Coupons List -->
        <div class="lg:col-span-2 bg-white rounded-2xl border border-[#F0DAD6] shadow-sm overflow-hidden flex flex-col justify-between">
            <div>
                <div class="p-6 pb-4 border-b border-[#F0DAD6] flex items-center justify-between">
                    <div>
                        <h3 class="font-bold text-[#594743] text-base">Danh sách mã khuyến mãi</h3>
                        <p class="text-xs text-[#9A8580]">Các mã giảm giá đang kích hoạt và lượt sử dụng</p>
                    </div>
                    <a href="{{ route('seller.coupons.trash') }}" class="text-xs font-bold text-[#9A8580] hover:text-[#594743] bg-[#FCEDEA] px-3 py-1.5 rounded-xl border border-[#F0DAD6] transition">
                        <i class="fa-solid fa-trash-can text-rose-500 mr-1"></i> Thùng rác ({{ $trashedCount }})
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs text-[#594743]">
                        <thead class="bg-[#FCEDEA]/50 font-bold text-[#9A8580] uppercase tracking-wider">
                            <tr>
                                <th class="px-5 py-3.5">Mã Code</th>
                                <th class="px-5 py-3.5">Mức giảm</th>
                                <th class="px-5 py-3.5">Đơn tối thiểu</th>
                                <th class="px-5 py-3.5">Đã dùng / Giới hạn</th>
                                <th class="px-5 py-3.5">Trạng thái</th>
                                <th class="px-5 py-3.5 text-right">Thao tác</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#F0DAD6]">
                            @forelse($coupons as $coupon)
                                <tr class="hover:bg-[#FCEDEA]/10 transition">
                                    <td class="px-5 py-4">
                                        <span class="font-bold font-mono text-sm text-[#DF7788] bg-[#FCEDEA] px-2 py-0.5 rounded border border-[#F0DAD6]">
                                            {{ $coupon->code }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-4 font-bold">
                                        @if($coupon->discount_type === 'percent')
                                            {{ (int)$coupon->discount_value }}%
                                        @else
                                            {{ number_format($coupon->discount_value, 0, ',', '.') }} đ
                                        @endif
                                    </td>
                                    <td class="px-5 py-4 text-[#9A8580]">
                                        {{ number_format($coupon->min_order_amount, 0, ',', '.') }} đ
                                    </td>
                                    <td class="px-5 py-4">
                                        {{ $coupon->used_count }} / {{ $coupon->usage_limit ?? '&infin;' }}
                                    </td>
                                    <td class="px-5 py-4">
                                        <form method="POST" action="{{ route('seller.coupons.toggle', $coupon->id) }}">
                                            @csrf
                                            <button type="submit" class="font-bold px-2.5 py-1 rounded-full border text-[11px] transition {{ $coupon->is_active ? 'bg-emerald-50 text-emerald-700 border-emerald-200 hover:bg-emerald-100' : 'bg-gray-100 text-gray-700 border-gray-200 hover:bg-gray-200' }}">
                                                {{ $coupon->is_active ? 'Đang bật' : 'Đã tắt' }}
                                            </button>
                                        </form>
                                    </td>
                                    <td class="px-5 py-4 text-right">
                                        <form method="POST" action="{{ route('seller.coupons.destroy', $coupon->id) }}"
                                              onsubmit="return confirm('Chuyển mã này vào thùng rác?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-rose-500 hover:bg-rose-50 p-2 rounded-lg transition" title="Xóa tạm thời">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-5 py-8 text-center text-[#9A8580]">
                                        Chưa có mã giảm giá nào. Hãy tạo mã đầu tiên ở cột bên trái!
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            @if($coupons->hasPages())
                <div class="p-4 border-t border-[#F0DAD6] bg-[#FFF8F5]">
                    {{ $coupons->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
