@extends('layouts.app', ['title' => 'Đặt hoa thành công - ' . $order->order_code])

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <!-- Success Banner -->
    <div class="bg-white rounded-2xl border border-[#F0DAD6] shadow-xs p-6 sm:p-10 text-center mb-8">
        <div class="w-20 h-20 bg-[#FCEDEA] text-[#DF7788] rounded-full flex items-center justify-center mx-auto mb-4 text-3xl shadow-xs">
            <i class="fa-solid fa-spa"></i>
        </div>
        <h1 class="text-2xl font-black text-[#594743] mb-2 font-serif-title">ĐẶT HOA THÀNH CÔNG!</h1>
        <p class="text-xs text-[#9A8580] mb-6 max-w-lg mx-auto">
            Cảm ơn bạn đã tin tưởng dịch vụ hoa tươi của MayFlower. Đơn hàng của bạn đã được chuyển đến bộ phận cắm hoa và chuẩn bị giao hàng đúng hẹn.
        </p>

        <div class="inline-flex items-center gap-3 bg-[#FCEDEA] px-5 py-3 rounded-full border border-[#F0DAD6] text-xs">
            <span class="text-[#594743]">Mã đơn hoa:</span>
            <span class="font-black text-[#D96F83] text-base font-mono tracking-wider">{{ $order->order_code }}</span>
        </div>
    </div>

    <!-- Order Summary Details -->
    <div class="bg-white rounded-2xl border border-[#F0DAD6] shadow-xs p-6 sm:p-8 mb-8 space-y-6">
        <div class="flex justify-between items-center pb-4 border-b border-[#F0DAD6]">
            <h2 class="font-bold text-[#594743] text-sm">Thông tin lịch giao & Người nhận hoa</h2>
            <div class="flex items-center gap-2">
                <span class="px-3 py-1 rounded-full text-xs font-bold bg-[#FCEDEA] text-[#D96F83] border border-[#F0DAD6]">
                    {{ $order->status }}
                </span>
                <span class="px-3 py-1 rounded-full text-xs font-bold {{ $order->payment_status === 'PAID' ? 'bg-[#FCEDEA] text-[#D96F83] border border-[#F0DAD6]' : 'bg-[#FFF8F5] text-[#9A8580] border border-[#F0DAD6]' }}">
                    {{ $order->payment_status }}
                </span>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-xs text-[#594743]">
            <!-- Recipient & Schedule Info -->
            <div class="p-4 bg-[#FFF8F5] rounded-2xl border border-[#F0DAD6] space-y-2">
                <h4 class="font-bold text-[#D96F83] uppercase tracking-wider mb-2">Người nhận hoa</h4>
                <p><strong>Người nhận:</strong> {{ $order->recipient_name }} ({{ $order->recipient_phone }})</p>
                <p><strong>Người đặt hoa:</strong> {{ $order->sender_name }} ({{ $order->sender_phone }})</p>
                <p><strong>Địa chỉ giao:</strong> {{ $order->delivery_address }}</p>
                <p class="text-[#D96F83] font-bold">
                    <i class="fa-solid fa-clock mr-1"></i> Giao ngày: {{ $order->delivery_date?->format('d/m/Y') }} lúc {{ $order->delivery_time }}
                </p>
            </div>

            <!-- Greeting Card & Note -->
            <div class="p-4 bg-[#FFF8F5] rounded-2xl border border-[#F0DAD6] space-y-2">
                <h4 class="font-bold text-[#D96F83] uppercase tracking-wider mb-2">Lời chúc thiệp & Thanh toán</h4>
                <div class="p-2.5 bg-white rounded-xl border border-[#F0DAD6]">
                    <span class="text-[11px] text-[#9A8580] block mb-0.5">💌 Lời chúc in trên thiệp:</span>
                    <p class="font-serif italic text-[#594743]">"{{ $order->card_message ?: 'Chúc mừng vui vẻ!' }}"</p>
                </div>
                <p><strong>Hình thức thanh toán:</strong> {{ $order->payment_method }}</p>
                @if($order->payment_method === 'Payment Gateway' && $order->payment_status !== 'PAID')
                    <a href="{{ route('payment.gateway', $order->order_code) }}"
                       class="inline-block px-4 py-2 bg-[#DF7788] hover:bg-[#D96F83] text-white rounded-full font-bold text-xs mt-1 shadow-xs transition">
                        <i class="fa-solid fa-credit-card mr-1"></i> Thanh toán trực tuyến ngay
                    </a>
                @elseif($order->payment_method === 'Bank Transfer' && $order->payment_status !== 'PAID')
                    <a href="{{ route('payment.bank', $order->order_code) }}"
                       class="inline-block px-4 py-2 bg-[#DF7788] hover:bg-[#D96F83] text-white rounded-full font-bold text-xs mt-1 shadow-xs transition">
                        <i class="fa-solid fa-qrcode mr-1"></i> Quét mã VietQR chuyển khoản
                    </a>
                @endif
            </div>
        </div>

        <!-- Order Items Table -->
        <div class="border border-[#F0DAD6] rounded-2xl overflow-hidden mt-6">
            <div class="p-3 bg-[#FCEDEA] text-xs font-bold text-[#594743] flex justify-between uppercase">
                <span>Mẫu hoa / Sản phẩm</span>
                <span>Thành tiền</span>
            </div>
            <div class="divide-y divide-[#F0DAD6]">
                @foreach($order->items as $item)
                    <div class="p-3.5 flex justify-between items-center gap-3 text-xs">
                        <div class="flex items-center gap-3">
                            @if($item->product_image)
                                <img src="{{ $item->product_image }}" alt="{{ $item->product_name }}" class="w-12 h-12 rounded-xl object-cover border border-[#F0DAD6] flex-shrink-0">
                            @else
                                <div class="w-12 h-12 rounded-xl border border-[#F0DAD6] bg-[#FCEDEA] text-[#DF7788] flex items-center justify-center flex-shrink-0">
                                    <i class="fa-solid fa-spa"></i>
                                </div>
                            @endif
                            <div>
                                <span class="font-bold text-[#594743]">{{ $item->product_name }}</span>
                                <span class="text-[11px] text-[#9A8580] block">
                                    @if($item->sku) SKU: {{ $item->sku }} | @endif
                                    {{ $item->size ? 'Size: ' . $item->size . ' | ' : '' }}
                                    {{ number_format($item->unit_price, 0, ',', '.') }} đ &times; {{ $item->quantity }}
                                </span>
                            </div>
                        </div>
                        <span class="font-bold text-[#594743] whitespace-nowrap">{{ number_format($item->subtotal, 0, ',', '.') }} đ</span>
                    </div>
                @endforeach
            </div>
            <div class="p-4 bg-[#FFF8F5] border-t border-[#F0DAD6] space-y-1.5 text-xs text-[#594743]">
                <div class="flex justify-between">
                    <span class="text-[#9A8580]">Tiền hoa:</span>
                    <span>{{ number_format($order->subtotal, 0, ',', '.') }} đ</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-[#9A8580]">Phí giao hoa:</span>
                    <span>+{{ number_format($order->shipping_fee, 0, ',', '.') }} đ</span>
                </div>
                @if($order->discount_amount > 0)
                    <div class="flex justify-between text-[#D96F83]">
                        <span>Giảm giá khuyến mãi:</span>
                        <span>-{{ number_format($order->discount_amount, 0, ',', '.') }} đ</span>
                    </div>
                @endif
                <div class="flex justify-between pt-2 border-t border-[#F0DAD6] font-bold text-sm">
                    <span>Tổng tiền thanh toán:</span>
                    <span class="text-base text-[#D96F83] font-black">{{ number_format($order->total_amount, 0, ',', '.') }} VNĐ</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Actions -->
    <div class="flex flex-wrap items-center justify-center gap-4">
        <a href="{{ route('home') }}" class="px-6 py-3 bg-[#DF7788] hover:bg-[#D96F83] text-white rounded-full font-bold text-xs shadow-xs transition">
            <i class="fa-solid fa-spa mr-1"></i> Tiếp tục xem mẫu hoa
        </a>
        @auth
            <a href="{{ route('orders.index') }}" class="px-6 py-3 bg-white border border-[#F0DAD6] hover:border-[#DF7788] text-[#594743] hover:text-[#DF7788] rounded-full font-bold text-xs transition">
                <i class="fa-solid fa-receipt mr-1"></i> Quản lý đơn hoa của tôi
            </a>
        @endauth
    </div>
</div>
@endsection
