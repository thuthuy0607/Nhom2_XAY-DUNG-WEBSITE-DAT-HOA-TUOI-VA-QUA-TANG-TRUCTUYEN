@extends('layouts.app', ['title' => 'Theo dõi đơn hoa - ' . $order->order_code])

@section('content')
<!-- Leaflet Map Assets -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <a href="{{ route('orders.index') }}" class="text-xs text-[#DF7788] hover:text-[#D96F83] flex items-center gap-1 mb-2 font-medium">
                <i class="fa-solid fa-arrow-left"></i> Quay lại danh sách đơn
            </a>
            <h1 class="text-2xl font-black text-[#594743] flex items-center gap-2 font-serif-title">
                Đơn hoa: <span class="text-[#D96F83] font-mono">{{ $order->order_code }}</span>
            </h1>
            <p class="text-xs text-[#9A8580]">Ngày đặt: {{ $order->created_at->format('d/m/Y H:i:s') }}</p>
        </div>

        @if($order->canBeCancelled())
            <form action="{{ route('orders.cancel', $order->order_code) }}" method="POST"
                  onsubmit="return confirm('Bạn có chắc chắn muốn hủy đơn đặt hoa này?')">
                @csrf
                <button type="submit" class="px-4 py-2 bg-red-50 hover:bg-red-100 text-red-600 rounded-full text-xs font-bold transition">
                    <i class="fa-solid fa-xmark mr-1"></i> Hủy đơn hoa
                </button>
            </form>
        @endif
    </div>

    <!-- 9 Statuses Timeline per BA Section 4.8 -->
    @php
        $statusSteps = [
            'PENDING' => 'Chờ xác nhận',
            'CONFIRMED' => 'Đã xác nhận',
            'PREPARING' => 'Đang cắm hoa',
            'READY_TO_SHIP' => 'Sẵn sàng giao',
            'SHIPPING' => 'Đang giao',
            'DELIVERED' => 'Đã giao',
            'COMPLETED' => 'Hoàn tất',
        ];
        $isCancelled = in_array($order->status, ['CANCELLED', 'DELIVERY_FAILED']);
        $stepKeys = array_keys($statusSteps);
        $currentIdx = array_search($order->status, $stepKeys);
    @endphp

    <div class="bg-white rounded-2xl border border-[#F0DAD6] shadow-xs p-6 mb-8">
        <h3 class="font-bold text-[#594743] text-sm mb-6 flex items-center gap-2">
            <i class="fa-solid fa-route text-[#DF7788]"></i> Tiến trình xử lý & Giao hoa tươi (Section 4.8)
        </h3>

        @if($isCancelled)
            <div class="p-4 bg-red-50 rounded-2xl border border-red-200 text-red-800 text-xs flex items-center gap-2">
                <i class="fa-solid fa-ban text-lg text-red-500"></i>
                <div>
                    <p class="font-bold">Trạng thái: {{ $order->status }}</p>
                    <p class="text-[11px] text-red-600">Đơn hoa đã bị hủy hoặc giao không thành công.</p>
                </div>
            </div>
        @else
            <div class="grid grid-cols-2 sm:grid-cols-4 md:grid-cols-7 gap-2 text-center text-xs">
                @foreach($statusSteps as $k => $label)
                    @php
                        $idx = array_search($k, $stepKeys);
                        $isPassed = $currentIdx !== false && $idx <= $currentIdx;
                        $isCurrent = $k === $order->status;
                    @endphp
                    <div class="flex flex-col items-center">
                        <div class="w-8 h-8 rounded-full flex items-center justify-center font-bold text-xs mb-1 transition
                            {{ $isCurrent ? 'bg-[#DF7788] text-white ring-4 ring-[#FCEDEA] shadow-xs' : ($isPassed ? 'bg-[#E99AA5] text-white' : 'bg-[#FFF8F5] text-[#9A8580] border border-[#F0DAD6]') }}">
                            @if($isPassed)
                                <i class="fa-solid fa-check text-xs"></i>
                            @else
                                {{ $idx + 1 }}
                            @endif
                        </div>
                        <span class="text-[11px] font-semibold {{ $isCurrent ? 'text-[#D96F83] font-bold' : ($isPassed ? 'text-[#594743]' : 'text-[#9A8580]') }}">
                            {{ $label }}
                        </span>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <!-- Order Details Grid -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        <!-- Items & Totals (2 cols) -->
        <div class="md:col-span-2 space-y-6">
            <div class="bg-white rounded-2xl border border-[#F0DAD6] shadow-xs p-6">
                <h3 class="font-bold text-[#594743] text-sm pb-3 border-b border-[#F0DAD6] mb-4">Các mẫu hoa & Quà tặng</h3>
                <div class="divide-y divide-[#F0DAD6]">
                    @foreach($order->items as $item)
                        <div class="py-3 flex items-center justify-between gap-3 text-xs">
                            <div class="flex items-center space-x-3">
                                @if($item->product_image)
                                    <img src="{{ $item->product_image }}" alt="{{ $item->product_name }}" class="w-12 h-12 object-cover rounded-xl border border-[#F0DAD6] flex-shrink-0">
                                @else
                                    <div class="w-12 h-12 rounded-xl border border-[#F0DAD6] bg-[#FCEDEA] text-[#DF7788] flex items-center justify-center flex-shrink-0">
                                        <i class="fa-solid fa-spa"></i>
                                    </div>
                                @endif
                                <div>
                                    <p class="font-bold text-[#594743]">{{ $item->product_name }}</p>
                                    <p class="text-[#9A8580] text-[11px]">
                                        @if($item->sku) SKU: {{ $item->sku }} | @endif
                                        {{ $item->size ? 'Size: ' . $item->size . ' | ' : '' }}
                                        {{ number_format($item->unit_price, 0, ',', '.') }} đ &times; {{ $item->quantity }}
                                    </p>
                                </div>
                            </div>
                            <span class="font-bold text-[#594743] whitespace-nowrap">{{ number_format($item->subtotal, 0, ',', '.') }} đ</span>
                        </div>
                    @endforeach
                </div>

                <div class="pt-4 border-t border-[#F0DAD6] space-y-2 text-xs text-[#594743]">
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
                            <span>Khuyến mãi giảm giá:</span>
                            <span>-{{ number_format($order->discount_amount, 0, ',', '.') }} đ</span>
                        </div>
                    @endif
                    <div class="flex justify-between pt-2 border-t border-[#F0DAD6] text-sm font-bold">
                        <span>Tổng thanh toán:</span>
                        <span class="text-base text-[#D96F83] font-black">{{ number_format($order->total_amount, 0, ',', '.') }} VNĐ</span>
                    </div>
                </div>
            </div>

            <!-- Lịch sử trạng thái đơn hàng -->
            <div class="bg-white rounded-2xl border border-[#F0DAD6] shadow-xs p-6">
                <h3 class="font-bold text-[#594743] text-sm pb-3 border-b border-[#F0DAD6] mb-4 flex items-center gap-2">
                    <i class="fa-solid fa-clock-rotate-left text-[#DF7788]"></i> Lịch sử cập nhật trạng thái
                </h3>
                <div class="space-y-3 text-xs">
                    @forelse($order->statusHistories as $history)
                        <div class="border-l-2 border-[#DF7788] pl-3 py-1">
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-bold text-[#594743]">{{ $history->new_status }}</span>
                                <span class="text-[11px] text-[#9A8580]">{{ $history->created_at->format('d/m/Y H:i:s') }}</span>
                            </div>
                            @if($history->note)
                                <p class="text-[#9A8580] mt-0.5">{{ $history->note }}</p>
                            @endif
                        </div>
                    @empty
                        <p class="text-[#9A8580]">Chưa có cập nhật trạng thái nào.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Right: Delivery info & card message (1 col) -->
        <div class="md:col-span-1 space-y-6">
            <div class="bg-white rounded-2xl border border-[#F0DAD6] shadow-xs p-6 text-xs text-[#594743] space-y-3">
                <h3 class="font-bold text-[#594743] text-sm pb-2 border-b border-[#F0DAD6]">Thông tin nhận hoa</h3>
                <p><strong>Người nhận:</strong> {{ $order->recipient_name }}</p>
                <p><strong>Số điện thoại:</strong> {{ $order->recipient_phone }}</p>
                <p><strong>Địa chỉ:</strong> {{ $order->delivery_address }}</p>
                <p class="text-[#D96F83] font-bold">
                    <i class="fa-solid fa-calendar-day mr-1"></i> Giao ngày: {{ $order->delivery_date?->format('d/m/Y') }} lúc {{ $order->delivery_time }}
                </p>
                @if($order->note)
                    <p class="text-[#9A8580]"><strong>Ghi chú:</strong> {{ $order->note }}</p>
                @endif
            </div>

            <!-- Delivery GPS Map Card -->
            @php
                $orderLat = $order->orderAddress?->latitude ?? 10.776889;
                $orderLng = $order->orderAddress?->longitude ?? 106.700806;
            @endphp
            <div class="bg-white rounded-2xl border border-[#F0DAD6] shadow-xs p-6 text-xs text-[#594743] space-y-3">
                <h3 class="font-bold text-[#594743] text-sm pb-2 border-b border-[#F0DAD6] flex items-center gap-2">
                    <i class="fa-solid fa-map-location-dot text-[#DF7788]"></i> Bản đồ vị trí giao nhận
                </h3>
                <div id="customerOrderMap" class="w-full h-48 rounded-xl border border-[#F0DAD6] shadow-inner"></div>
                <p class="text-[11px] text-[#9A8580] flex items-center justify-between">
                    <span>Tọa độ: {{ number_format($orderLat, 4) }}, {{ number_format($orderLng, 4) }}</span>
                    <a href="https://www.google.com/maps/search/?api=1&query={{ $orderLat }},{{ $orderLng }}" target="_blank" class="text-[#DF7788] hover:underline font-bold">
                        Mở Google Maps &rarr;
                    </a>
                </p>
            </div>

            <div class="bg-white rounded-2xl border border-[#F0DAD6] shadow-xs p-6 text-xs text-[#594743] space-y-3">
                <h3 class="font-bold text-[#594743] text-sm pb-2 border-b border-[#F0DAD6]">Thiệp chúc mừng</h3>
                <div class="p-3 bg-[#FCEDEA] rounded-xl border border-[#F0DAD6] italic font-serif text-[#594743]">
                    "{{ $order->card_message ?: 'Chúc mừng vui vẻ!' }}"
                </div>
                <div class="pt-2 border-t border-[#F0DAD6]">
                    <span class="text-[#9A8580] block">Phương thức: <strong>{{ $order->payment_method }}</strong></span>
                    <span class="text-[#9A8580] block">Thanh toán: <strong class="{{ $order->payment_status === 'PAID' ? 'text-[#D96F83]' : 'text-amber-700' }}">{{ $order->payment_status }}</strong></span>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const lat = {{ $orderLat }};
        const lng = {{ $orderLng }};

        const map = L.map('customerOrderMap').setView([lat, lng], 14);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        L.marker([lat, lng]).addTo(map)
            .bindPopup('<b>Điểm giao hoa</b><br>{{ addslashes($order->recipient_name) }}')
            .openPopup();
    });
</script>
@endsection
