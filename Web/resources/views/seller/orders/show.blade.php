@extends('layouts.seller', ['title' => 'Chi tiết đơn hàng #' . $order->order_code])

@section('page_title', 'Chi tiết đơn hàng #' . $order->order_code)

@section('content')
<div class="space-y-6 max-w-6xl mx-auto">
    <!-- Header bar -->
    <div class="bg-white p-6 rounded-2xl border border-[#F0DAD6] shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-3">
                <h2 class="text-xl font-black text-[#594743]">Đơn hàng #{{ $order->order_code }}</h2>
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
                <span class="text-xs font-bold px-3 py-1 rounded-full border {{ $badgeColors[$order->status] ?? 'bg-gray-100' }}">
                    {{ $order->status }}
                </span>
            </div>
            <p class="text-xs text-[#9A8580] mt-1">
                Đặt lúc: <strong>{{ $order->created_at->format('d/m/Y H:i:s') }}</strong>
                @if($order->confirmed_at) &bull; Xác nhận: <strong>{{ $order->confirmed_at->format('d/m/Y H:i:s') }}</strong> @endif
                @if($order->delivered_at) &bull; Giao lúc: <strong>{{ $order->delivered_at->format('d/m/Y H:i:s') }}</strong> @endif
                &bull; Thanh toán: <strong>{{ $order->payment_method }}</strong> ({{ $order->payment_status }})
            </p>
        </div>

        <a href="{{ route('seller.orders.index') }}" class="text-xs font-bold text-[#9A8580] hover:text-[#594743] bg-[#FCEDEA] px-4 py-2.5 rounded-xl transition">
            &larr; Về danh sách đơn
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Left 2 Cols: Order Items & Delivery Map -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Items Card -->
            <div class="bg-white rounded-2xl border border-[#F0DAD6] shadow-sm overflow-hidden p-6">
                <h3 class="font-bold text-[#594743] text-base mb-4 flex items-center gap-2">
                    <i class="fa-solid fa-basket-shopping text-[#DF7788]"></i> Danh sách sản phẩm hoa & quà
                </h3>
                <div class="divide-y divide-[#F0DAD6]">
                    @foreach($order->items as $item)
                        @php $itemImage = $item->product_image ?: $item->product?->image; @endphp
                        <div class="py-4 flex items-center justify-between gap-4">
                            <div class="flex items-center space-x-4">
                                @if($itemImage)
                                    <img src="{{ $itemImage }}" alt="{{ $item->product_name }}"
                                         class="w-16 h-16 rounded-xl object-cover border border-[#F0DAD6] flex-shrink-0">
                                @else
                                    <div class="w-16 h-16 rounded-xl border border-[#F0DAD6] bg-[#FCEDEA] text-[#DF7788] flex items-center justify-center flex-shrink-0">
                                        <i class="fa-solid fa-spa text-lg"></i>
                                    </div>
                                @endif
                                <div>
                                    <h4 class="font-bold text-[#594743]">
                                        @if($item->product)
                                            <a href="{{ route('seller.products.edit', $item->product->id) }}" class="hover:text-[#DF7788] transition">
                                                {{ $item->product_name }}
                                            </a>
                                        @else
                                            {{ $item->product_name }}
                                        @endif
                                        @if($item->product && $item->product->trashed())
                                            <span class="ml-1 text-[10px] font-semibold px-2 py-0.5 rounded-full bg-amber-50 text-amber-700 border border-amber-200">Đã ẩn với khách</span>
                                        @elseif(!$item->product)
                                            <span class="ml-1 text-[10px] font-semibold px-2 py-0.5 rounded-full bg-gray-100 text-gray-500">Đã xóa vĩnh viễn</span>
                                        @elseif($item->product->status !== 'active')
                                            <span class="ml-1 text-[10px] font-semibold px-2 py-0.5 rounded-full bg-gray-100 text-gray-600">Tạm ẩn</span>
                                        @endif
                                    </h4>
                                    <p class="text-xs text-[#9A8580]">
                                        @if($item->sku) Mã SKU: {{ $item->sku }} @endif
                                        @if($item->size) {{ $item->sku ? '| ' : '' }}Size: {{ $item->size }} @endif
                                    </p>
                                    <p class="text-xs text-[#DF7788] font-bold mt-1">
                                        {{ number_format($item->unit_price, 0, ',', '.') }} đ &times; {{ $item->quantity }}
                                    </p>
                                </div>
                            </div>
                            <span class="font-black text-[#594743] whitespace-nowrap">
                                {{ number_format($item->subtotal, 0, ',', '.') }} đ
                            </span>
                        </div>
                    @endforeach
                </div>

                <!-- Price Summary -->
                <div class="pt-4 border-t border-[#F0DAD6] space-y-2 text-sm text-[#594743]">
                    <div class="flex justify-between text-xs">
                        <span class="text-[#9A8580]">Tạm tính:</span>
                        <span class="font-bold">{{ number_format($order->subtotal, 0, ',', '.') }} đ</span>
                    </div>
                    <div class="flex justify-between text-xs">
                        <span class="text-[#9A8580]">Phí giao hoa (Ship):</span>
                        <span class="font-bold">{{ number_format($order->shipping_fee, 0, ',', '.') }} đ</span>
                    </div>
                    @if($order->discount_amount > 0)
                        <div class="flex justify-between text-xs text-rose-600">
                            <span>Giảm giá (Mã: {{ $order->promotion_code }}):</span>
                            <span class="font-bold">-{{ number_format($order->discount_amount, 0, ',', '.') }} đ</span>
                        </div>
                    @endif
                    <div class="flex justify-between text-base font-black pt-2 border-t border-[#F0DAD6] text-[#DF7788]">
                        <span>Tổng tiền thanh toán:</span>
                        <span>{{ number_format($order->total_amount, 0, ',', '.') }} đ</span>
                    </div>
                </div>
            </div>

            <!-- Delivery Map & Recipient Location (Google Maps / Leaflet Coordinates) -->
            <div class="bg-white rounded-2xl border border-[#F0DAD6] shadow-sm p-6">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h3 class="font-bold text-[#594743] text-base flex items-center gap-2">
                            <i class="fa-solid fa-map-location-dot text-[#DF7788]"></i> Vị trí giao hàng trên bản đồ
                        </h3>
                        <p class="text-xs text-[#9A8580] mt-0.5">Tọa độ GPS định vị chính xác điểm nhận hoa cho Shipper</p>
                    </div>
                    @php
                        $lat = $order->orderAddress?->latitude ?? 10.776889;
                        $lng = $order->orderAddress?->longitude ?? 106.700806;
                        $hasCustomCoords = $order->orderAddress?->latitude && $order->orderAddress?->longitude;
                    @endphp
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="text-xs font-bold px-3 py-1 rounded-full {{ $hasCustomCoords ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-amber-50 text-amber-700 border border-amber-200' }}">
                            {{ $hasCustomCoords ? 'Tọa độ GPS xác nhận' : 'Địa chỉ chuẩn' }}
                        </span>
                        <a href="https://www.google.com/maps/dir/?api=1&destination={{ $lat }},{{ $lng }}"
                           target="_blank" rel="noopener"
                           class="text-xs font-bold px-3 py-1 rounded-full bg-[#FCEDEA] text-[#DF7788] border border-[#F0DAD6] hover:bg-[#F0DAD6] transition">
                            <i class="fa-solid fa-diamond-turn-right mr-1"></i> Google Maps
                        </a>
                    </div>
                </div>

                <!-- Map Container -->
                <div id="orderDeliveryMap" class="w-full h-72 rounded-xl border border-[#F0DAD6] shadow-inner mb-3"></div>
                <div class="flex items-center justify-between text-xs text-[#9A8580] bg-[#FCEDEA]/40 p-3 rounded-xl border border-[#F0DAD6]">
                    <div>
                        <strong class="text-[#594743]">Địa chỉ nhận:</strong> {{ $order->delivery_address }}
                    </div>
                    <div class="font-mono text-[11px]">
                        Tọa độ: {{ number_format($lat, 6) }}, {{ number_format($lng, 6) }}
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Col: Recipient Info & Status Update Form -->
        <div class="space-y-6">
            <!-- Recipient Information -->
            <div class="bg-white rounded-2xl border border-[#F0DAD6] shadow-sm p-6 space-y-4">
                <h3 class="font-bold text-[#594743] text-base pb-3 border-b border-[#F0DAD6] flex items-center gap-2">
                    <i class="fa-solid fa-user text-[#DF7788]"></i> Thông tin giao nhận
                </h3>

                <div class="space-y-3 text-xs">
                    <div>
                        <span class="text-[#9A8580] block">Người nhận hoa:</span>
                        <p class="font-bold text-sm text-[#594743] mt-0.5">{{ $order->recipient_name }}</p>
                    </div>

                    <div>
                        <span class="text-[#9A8580] block">Số điện thoại:</span>
                        <p class="font-bold text-[#594743] mt-0.5">
                            <a href="tel:{{ $order->recipient_phone }}" class="text-[#DF7788] hover:underline">
                                <i class="fa-solid fa-phone mr-1"></i>{{ $order->recipient_phone }}
                            </a>
                        </p>
                    </div>

                    <div>
                        <span class="text-[#9A8580] block">Thời gian giao mong muốn:</span>
                        <p class="font-bold text-[#594743] mt-0.5">
                            <i class="fa-solid fa-calendar-check text-[#DF7788] mr-1"></i>
                            {{ $order->delivery_date?->format('d/m/Y') ?? 'Giao hôm nay' }} ({{ $order->delivery_time ?? 'Giờ hành chính' }})
                        </p>
                    </div>

                    @if($order->sender_name)
                        <div class="pt-3 border-t border-[#F0DAD6]">
                            <span class="text-[#9A8580] block">Người gửi / Đặt hàng:</span>
                            <p class="font-semibold text-[#594743]">{{ $order->sender_name }} ({{ $order->sender_phone }})</p>
                        </div>
                    @endif

                    @if($order->card_message || $order->message)
                        <div class="pt-3 border-t border-[#F0DAD6] bg-[#FFF8F5] p-3 rounded-xl border border-[#F0DAD6]">
                            <span class="text-[#DF7788] font-bold block mb-1">
                                <i class="fa-solid fa-envelope-open-text mr-1"></i> Lời nhắn thiệp gửi kèm:
                            </span>
                            <p class="italic text-[#594743]">"{{ $order->card_message ?: $order->message }}"</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Warehouse Export Request & Payment Check -->
            <div class="bg-white rounded-2xl border border-[#F0DAD6] shadow-sm p-6 space-y-4 text-xs">
                <h3 class="font-bold text-[#594743] text-sm pb-2 border-b border-[#F0DAD6] flex items-center gap-2">
                    <i class="fa-solid fa-warehouse text-[#DF7788]"></i> Chuyển Kho &amp; Thanh Toán
                </h3>

                @if(!$order->stock_exported && !$order->export_requested_at && !in_array($order->status, ['CANCELLED', 'DELIVERY_FAILED', 'DELIVERED', 'COMPLETED']))
                    <form method="POST" action="{{ route('seller.orders.requestExport', $order->order_code) }}">
                        @csrf
                        <button type="submit" class="w-full py-2.5 bg-amber-600 hover:bg-amber-700 text-white rounded-xl font-bold transition">
                            <i class="fa-solid fa-paper-plane mr-1"></i> Xác nhận &amp; Chuyển Kho chuẩn bị hàng
                        </button>
                    </form>
                @elseif($order->export_requested_at && !$order->stock_exported)
                    <div class="p-2.5 rounded-xl bg-amber-50 border border-amber-200 text-amber-800 font-semibold">
                        Đã gửi yêu cầu xuất kho lúc {{ $order->export_requested_at->format('H:i d/m') }}
                    </div>
                @elseif($order->stock_exported)
                    <div class="p-2.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 font-semibold">
                        Bộ phận Kho đã xuất hàng cho đơn này.
                    </div>
                @endif

                <form method="POST" action="{{ route('seller.orders.updatePaymentStatus', $order->order_code) }}" class="space-y-2 pt-3 border-t border-[#F0DAD6]">
                    @csrf
                    <label class="font-bold text-[#594743] block">Kiểm tra / Cập nhật thanh toán</label>
                    <div class="flex gap-2">
                        <select name="payment_status" class="flex-1 border border-[#F0DAD6] rounded-xl p-2 bg-[#FFF8F5]">
                            @foreach(['UNPAID', 'PENDING', 'PAID', 'FAILED', 'REFUNDED'] as $ps)
                                <option value="{{ $ps }}" {{ $order->payment_status === $ps ? 'selected' : '' }}>{{ $ps }}</option>
                            @endforeach
                        </select>
                        <button type="submit" class="px-3 py-2 bg-[#594743] text-white rounded-xl font-bold">Lưu TT</button>
                    </div>
                </form>
            </div>

            <!-- Status Transition Form -->
            <div class="bg-white rounded-2xl border border-[#F0DAD6] shadow-sm p-6">
                <h3 class="font-bold text-[#594743] text-base pb-3 border-b border-[#F0DAD6] flex items-center gap-2">
                    <i class="fa-solid fa-sliders text-[#DF7788]"></i> Cập nhật tiến độ đơn
                </h3>

                <form method="POST" action="{{ route('seller.orders.updateStatus', $order->order_code) }}" class="mt-4 space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold text-[#594743] uppercase tracking-wider mb-2">Trạng thái mới</label>
                        <select name="status" class="w-full px-4 py-2.5 bg-[#FFF8F5] border border-[#F0DAD6] rounded-xl text-sm font-semibold focus:outline-none focus:border-[#DF7788] text-[#594743]">
                            @foreach($statuses as $st)
                                <option value="{{ $st }}" {{ $order->status === $st ? 'selected' : '' }}>
                                    {{ $st }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-[#594743] uppercase tracking-wider mb-2">Ghi chú tiến trình</label>
                        <input type="text" name="note" placeholder="Ví dụ: Đã cắm xong hoa, shipper đang giao..."
                               class="w-full px-4 py-2.5 bg-[#FFF8F5] border border-[#F0DAD6] rounded-xl text-xs focus:outline-none focus:border-[#DF7788] text-[#594743]">
                    </div>

                    <button type="submit" class="w-full bg-[#DF7788] hover:bg-[#D96F83] text-white text-xs font-bold py-3 rounded-xl shadow-md shadow-pink-200 transition">
                        Cập Nhật Trạng Thái
                    </button>
                </form>
            </div>

            <!-- Status History Log -->
            <div class="bg-white rounded-2xl border border-[#F0DAD6] shadow-sm p-6">
                <h3 class="font-bold text-[#594743] text-sm pb-3 border-b border-[#F0DAD6] flex items-center gap-2">
                    <i class="fa-solid fa-clock-rotate-left text-[#DF7788]"></i> Lịch sử thay đổi trạng thái
                </h3>
                <div class="mt-4 space-y-3">
                    @forelse($order->statusHistories as $history)
                        <div class="text-xs border-l-2 border-[#DF7788] pl-3 py-1">
                            <div class="flex items-center justify-between">
                                <span class="font-bold text-[#594743]">{{ $history->new_status }}</span>
                                <span class="text-[10px] text-[#9A8580]">{{ $history->created_at->format('d/m/Y H:i:s') }}</span>
                            </div>
                            @if($history->note)
                                <p class="text-[#9A8580] mt-0.5">{{ $history->note }}</p>
                            @endif
                        </div>
                    @empty
                        <p class="text-xs text-[#9A8580] text-center py-2">Chưa có bản ghi lịch sử nào.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const lat = {{ $lat }};
        const lng = {{ $lng }};

        const map = L.map('orderDeliveryMap').setView([lat, lng], 15);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        const marker = L.marker([lat, lng]).addTo(map)
            .bindPopup('<b>Điểm nhận hoa:</b><br>{{ addslashes($order->recipient_name) }}<br>{{ addslashes($order->delivery_address) }}')
            .openPopup();
        setTimeout(() => map.invalidateSize(), 250);
    });
</script>
@endpush
@endsection
