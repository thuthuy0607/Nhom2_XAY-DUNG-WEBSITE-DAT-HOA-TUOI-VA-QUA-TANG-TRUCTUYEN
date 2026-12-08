@extends('layouts.app', ['title' => 'Đơn hàng của tôi'])

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-6">
        <h1 class="text-2xl font-extrabold text-[#594743] flex items-center gap-2 font-serif-title">
            <i class="fa-solid fa-receipt text-[#DF7788]"></i> Đơn hoa của tôi (SCR-009)
        </h1>
        <p class="text-xs text-[#9A8580]">Theo dõi trạng thái và lịch sử tất cả đơn đặt hoa của bạn</p>
    </div>

    @if($orders->isEmpty())
        <div class="bg-white rounded-2xl border border-[#F0DAD6] shadow-xs p-12 text-center">
            <div class="w-16 h-16 bg-[#FCEDEA] text-[#DF7788] rounded-full flex items-center justify-center mx-auto mb-4 text-2xl">
                <i class="fa-solid fa-receipt"></i>
            </div>
            <h3 class="text-base font-bold text-[#594743] mb-1">Bạn chưa có đơn hoa nào</h3>
            <p class="text-xs text-[#9A8580] mb-4">Các đơn hoa bạn đặt sẽ được hiển thị tại đây.</p>
            <a href="{{ route('home') }}" class="inline-block px-5 py-2.5 bg-[#DF7788] text-white rounded-full text-xs font-semibold hover:bg-[#D96F83] transition shadow-xs">
                Khám phá mẫu hoa
            </a>
        </div>
    @else
        <div class="space-y-4">
            @foreach($orders as $order)
                <div class="bg-white rounded-2xl border border-[#F0DAD6] shadow-xs p-6 hover:shadow-md transition">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between pb-4 border-b border-[#F0DAD6] gap-2">
                        <div>
                            <span class="text-xs text-[#9A8580] block">Mã đơn hoa</span>
                            <span class="text-sm font-extrabold text-[#D96F83] font-mono">{{ $order->order_code }}</span>
                            <span class="text-xs text-[#9A8580] ml-2">Đặt lúc: {{ $order->created_at->format('d/m/Y H:i:s') }}</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="px-3 py-1 rounded-full text-xs font-bold bg-[#FCEDEA] text-[#D96F83] border border-[#F0DAD6]">
                                {{ $order->status }}
                            </span>
                            <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $order->payment_status === 'PAID' ? 'bg-[#FCEDEA] text-[#D96F83] border border-[#F0DAD6]' : 'bg-[#FFF8F5] text-[#9A8580] border border-[#F0DAD6]' }}">
                                {{ $order->payment_status }}
                            </span>
                        </div>
                    </div>

                    <!-- Order items summary -->
                    <div class="py-4 space-y-3">
                        @foreach($order->items as $item)
                            <div class="flex items-center justify-between text-xs">
                                <div>
                                    <span class="font-bold text-[#594743]">{{ $item->product_name }}</span>
                                    <span class="text-[#9A8580] text-[11px] block">
                                        {{ $item->size ? 'Kích thước: ' . $item->size : '' }} | SL: {{ $item->quantity }}
                                    </span>
                                </div>
                                <span class="font-semibold text-[#594743]">{{ number_format($item->subtotal, 0, ',', '.') }} đ</span>
                            </div>
                        @endforeach
                    </div>

                    <div class="pt-4 border-t border-[#F0DAD6] flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div class="text-xs text-[#9A8580]">
                            Giao ngày: <strong class="text-[#594743]">{{ $order->delivery_date?->format('d/m/Y') }}</strong> | Khung giờ: <strong class="text-[#594743]">{{ $order->delivery_time }}</strong>
                        </div>
                        <div class="flex items-center space-x-4">
                            <div class="text-right">
                                <span class="text-xs text-[#9A8580] block">Tổng tiền</span>
                                <span class="text-base font-black text-[#D96F83]">{{ number_format($order->total_amount, 0, ',', '.') }} đ</span>
                            </div>
                            <a href="{{ route('orders.show', $order->order_code) }}"
                               class="px-4 py-2 bg-[#DF7788] hover:bg-[#D96F83] text-white rounded-full text-xs font-bold transition shadow-xs">
                                Xem chi tiết & Lộ trình
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-6">
            {{ $orders->links() }}
        </div>
    @endif
</div>
@endsection
