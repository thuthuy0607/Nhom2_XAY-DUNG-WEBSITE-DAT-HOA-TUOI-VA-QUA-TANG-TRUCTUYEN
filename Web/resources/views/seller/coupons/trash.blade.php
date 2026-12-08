@extends('layouts.seller', ['title' => 'Thùng rác mã giảm giá'])

@section('page_title', 'Thùng rác mã giảm giá (Soft Deletes)')

@section('content')
<div class="space-y-6">
    <div class="bg-white p-6 rounded-2xl border border-[#F0DAD6] shadow-sm flex items-center justify-between">
        <div>
            <h2 class="text-base font-bold text-[#594743] flex items-center gap-2">
                <i class="fa-solid fa-trash-can text-rose-500"></i> Các mã giảm giá đã xóa tạm thời
            </h2>
            <p class="text-xs text-[#9A8580] mt-1">Bạn có thể khôi phục mã giảm giá bất cứ lúc nào</p>
        </div>
        <a href="{{ route('seller.coupons.index') }}" class="text-xs font-bold text-[#DF7788] hover:text-[#D96F83] bg-[#FCEDEA] px-4 py-2.5 rounded-xl border border-[#F0DAD6] transition">
            &larr; Về danh sách mã giảm giá
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-[#F0DAD6] shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-[#594743]">
                <thead class="bg-[#FCEDEA]/50 font-bold text-[#9A8580] uppercase tracking-wider">
                    <tr>
                        <th class="px-6 py-4">Mã Code</th>
                        <th class="px-6 py-4">Mức giảm</th>
                        <th class="px-6 py-4">Thời gian xóa</th>
                        <th class="px-6 py-4 text-right">Khôi phục</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#F0DAD6]">
                    @forelse($coupons as $coupon)
                        <tr class="hover:bg-[#FCEDEA]/10 transition">
                            <td class="px-6 py-4">
                                <span class="font-bold font-mono text-sm text-gray-500 line-through bg-gray-100 px-2 py-0.5 rounded">
                                    {{ $coupon->code }}
                                </span>
                            </td>
                            <td class="px-6 py-4 font-bold text-gray-500">
                                @if($coupon->discount_type === 'percent')
                                    {{ (int)$coupon->discount_value }}%
                                @else
                                    {{ number_format($coupon->discount_value, 0, ',', '.') }} đ
                                @endif
                            </td>
                            <td class="px-6 py-4 text-[#9A8580]">
                                {{ $coupon->deleted_at ? $coupon->deleted_at->format('H:i - d/m/Y') : '' }}
                            </td>
                            <td class="px-6 py-4 text-right">
                                <form method="POST" action="{{ route('seller.coupons.restore', $coupon->id) }}">
                                    @csrf
                                    <button type="submit" class="text-xs font-bold bg-emerald-50 hover:bg-emerald-100 text-emerald-700 px-3.5 py-1.5 rounded-lg border border-emerald-200 transition">
                                        <i class="fa-solid fa-arrow-rotate-left mr-1"></i> Khôi phục mã
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-12 text-center text-[#9A8580]">
                                <i class="fa-solid fa-trash-arrow-up text-3xl mb-3 text-emerald-500 block"></i>
                                Thùng rác rỗng. Không có mã giảm giá nào bị xóa.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($coupons->hasPages())
            <div class="p-4 border-t border-[#F0DAD6] bg-[#FFF8F5]">
                {{ $coupons->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
