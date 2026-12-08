@extends('layouts.seller', ['title' => 'Quản lý đơn hàng'])

@section('page_title', 'Danh sách đơn hàng')

@section('content')
<div class="space-y-6">
    <!-- Filter Bar -->
    <div class="bg-white p-6 rounded-2xl border border-[#F0DAD6] shadow-sm">
        <form method="GET" action="{{ route('seller.orders.index') }}" class="flex flex-wrap items-center gap-4">
            <div class="relative flex-1 min-w-[220px]">
                <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-[#9A8580]">
                    <i class="fa-solid fa-magnifying-glass text-xs"></i>
                </span>
                <input type="text" name="keyword" value="{{ request('keyword') }}"
                       placeholder="Mã đơn hàng, tên người nhận, SĐT..."
                       class="w-full pl-9 pr-4 py-2.5 bg-[#FFF8F5] border border-[#F0DAD6] rounded-xl text-sm focus:outline-none focus:border-[#DF7788] text-[#594743]">
            </div>

            <select name="status" class="px-3.5 py-2.5 bg-[#FFF8F5] border border-[#F0DAD6] rounded-xl text-sm text-[#594743] focus:outline-none focus:border-[#DF7788]">
                <option value="">-- Tất cả trạng thái --</option>
                @foreach($statuses as $st)
                    <option value="{{ $st }}" {{ request('status') === $st ? 'selected' : '' }}>
                        {{ $st }}
                    </option>
                @endforeach
            </select>

            <select name="payment_status" class="px-3.5 py-2.5 bg-[#FFF8F5] border border-[#F0DAD6] rounded-xl text-sm text-[#594743] focus:outline-none focus:border-[#DF7788]">
                <option value="">-- Thanh toán --</option>
                <option value="PAID" {{ request('payment_status') === 'PAID' ? 'selected' : '' }}>Đã thanh toán (PAID)</option>
                <option value="UNPAID" {{ request('payment_status') === 'UNPAID' ? 'selected' : '' }}>Chưa thanh toán (UNPAID)</option>
                <option value="PENDING" {{ request('payment_status') === 'PENDING' ? 'selected' : '' }}>Đang xử lý (PENDING)</option>
            </select>

            <button type="submit" class="bg-[#DF7788] hover:bg-[#D96F83] text-white text-xs font-bold px-5 py-2.5 rounded-xl shadow-sm transition">
                <i class="fa-solid fa-filter mr-1"></i> Tìm kiếm
            </button>
            @if(request()->hasAny(['keyword', 'status', 'payment_status']))
                <a href="{{ route('seller.orders.index') }}" class="text-xs text-[#9A8580] hover:text-[#594743] font-bold px-2 py-2">
                    Xóa lọc
                </a>
            @endif
        </form>
    </div>

    <!-- Orders Table -->
    <div class="bg-white rounded-2xl border border-[#F0DAD6] shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-[#594743]">
                <thead class="bg-[#FCEDEA]/50 text-xs font-bold text-[#9A8580] uppercase tracking-wider">
                    <tr>
                        <th class="px-6 py-4">Mã đơn & Ngày đặt</th>
                        <th class="px-6 py-4">Người nhận & Địa chỉ</th>
                        <th class="px-6 py-4">Sản phẩm</th>
                        <th class="px-6 py-4">Tổng tiền & TT</th>
                        <th class="px-6 py-4">Trạng thái đơn</th>
                        <th class="px-6 py-4 text-right">Chi tiết</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#F0DAD6]">
                    @forelse($orders as $order)
                        <tr class="hover:bg-[#FCEDEA]/10 transition">
                            <!-- Code & Date -->
                            <td class="px-6 py-4">
                                <a href="{{ route('seller.orders.show', $order->order_code) }}" class="font-bold text-[#DF7788] hover:underline">
                                    #{{ $order->order_code }}
                                </a>
                                <p class="text-xs text-[#9A8580] mt-1">{{ $order->created_at->format('d/m/Y H:i:s') }}</p>
                            </td>

                            <!-- Recipient & Address -->
                            <td class="px-6 py-4">
                                <p class="font-bold text-[#594743]">{{ $order->recipient_name }}</p>
                                <p class="text-xs text-[#9A8580]">{{ $order->recipient_phone }}</p>
                                <p class="text-xs text-[#9A8580] mt-0.5 line-clamp-1" title="{{ $order->delivery_address }}">
                                    <i class="fa-solid fa-location-dot text-[#DF7788] mr-1"></i>{{ $order->delivery_address }}
                                </p>
                            </td>

                            <!-- Items -->
                            <td class="px-6 py-4">
                                <p class="text-xs font-semibold">{{ $order->items->count() }} món hoa/quà</p>
                                @if($order->items->isNotEmpty())
                                    @php $firstItem = $order->items->first(); @endphp
                                    <p class="text-xs text-[#9A8580] truncate max-w-[200px]">
                                        {{ $firstItem->product_name }}
                                        @if($firstItem->product && $firstItem->product->trashed())
                                            <span class="ml-1 text-[10px] font-semibold px-1.5 py-0.5 rounded bg-amber-50 text-amber-700 border border-amber-200">Đã ẩn với khách</span>
                                        @endif
                                    </p>
                                @endif
                            </td>

                            <!-- Total & Payment -->
                            <td class="px-6 py-4">
                                <p class="font-bold text-[#594743]">{{ number_format($order->total_amount, 0, ',', '.') }} đ</p>
                                <span class="inline-block mt-1 text-[11px] font-bold px-2 py-0.5 rounded {{ $order->payment_status === 'PAID' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                    {{ $order->payment_status === 'PAID' ? 'Đã TT' : 'Chưa TT (' . $order->payment_method . ')' }}
                                </span>
                            </td>

                            <!-- Status -->
                            <td class="px-6 py-4">
                                @php
                                    $badgeColors = [
                                        'PENDING' => 'bg-amber-100 text-amber-800 border-amber-200',
                                        'CONFIRMED' => 'bg-blue-100 text-blue-800 border-blue-200',
                                        'PREPARING' => 'bg-purple-100 text-purple-800 border-purple-200',
                                        'SHIPPING' => 'bg-sky-100 text-sky-800 border-sky-200',
                                        'DELIVERED' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
                                        'COMPLETED' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
                                        'CANCELLED' => 'bg-rose-100 text-rose-800 border-rose-200',
                                    ];
                                @endphp
                                <span class="text-xs font-bold px-2.5 py-1 rounded-full border {{ $badgeColors[$order->status] ?? 'bg-gray-100 text-gray-800' }}">
                                    {{ $order->status }}
                                </span>
                            </td>

                            <!-- Action -->
                            <td class="px-6 py-4 text-right">
                                <a href="{{ route('seller.orders.show', $order->order_code) }}"
                                   class="text-xs font-bold bg-[#FCEDEA] hover:bg-[#DF7788] text-[#DF7788] hover:text-white px-3 py-1.5 rounded-xl border border-[#F0DAD6] transition">
                                    Xem & Cập nhật
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-[#9A8580]">
                                <i class="fa-solid fa-clipboard-list text-3xl mb-3 text-[#DF7788] block"></i>
                                Không có đơn hàng nào phù hợp với điều kiện tìm kiếm.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($orders->hasPages())
            <div class="px-6 py-4 border-t border-[#F0DAD6] bg-[#FFF8F5]">
                {{ $orders->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
