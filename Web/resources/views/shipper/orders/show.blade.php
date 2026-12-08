@extends('layouts.shipper', ['title' => 'Chi tiết đơn giao #' . $order->order_code])

@section('page_title', 'Chi tiết Giao hoa: #' . $order->order_code)

@section('content')
<div class="max-w-5xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <a href="{{ route('shipper.orders.index') }}" class="text-xs font-bold text-sky-700 hover:underline">&larr; Quay lại danh sách đơn giao</a>
        <span class="px-3 py-1 rounded-full text-xs font-bold bg-sky-100 text-sky-800">
            Trạng thái giao: {{ $order->delivery_status }}
        </span>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Left 2 cols: Info & Items & Map -->
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-2xl border shadow-sm p-6 space-y-4 text-xs">
                <h3 class="font-bold text-sm text-slate-900 border-b pb-3">Thông tin người nhận &amp; Lịch giao</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <p class="text-slate-500">Người nhận hoa:</p>
                        <p class="font-bold text-sm text-slate-900">{{ $order->recipient_name }}</p>
                        <p class="mt-1"><a href="tel:{{ $order->recipient_phone }}" class="font-bold text-sky-700"><i class="fa-solid fa-phone mr-1"></i> {{ $order->recipient_phone }}</a></p>
                    </div>
                    <div>
                        <p class="text-slate-500">Thời gian giao mong muốn:</p>
                        <p class="font-bold text-slate-900">{{ $order->delivery_date?->format('d/m/Y') ?? 'Hôm nay' }} ({{ $order->delivery_time ?? 'Giờ hành chính' }})</p>
                        <p class="text-slate-500 mt-1">Đặt đơn: <strong>{{ $order->created_at?->format('d/m/Y H:i:s') }}</strong></p>
                        @if($order->shipped_at)
                            <p class="text-slate-500">Bắt đầu giao: <strong>{{ $order->shipped_at->format('d/m/Y H:i:s') }}</strong></p>
                        @endif
                        <p class="text-slate-500 mt-1">Thanh toán: <strong>{{ $order->payment_method }}</strong> ({{ $order->payment_status }})</p>
                        @if($order->payment_method === 'COD' && $order->payment_status !== 'PAID')
                            <p class="text-rose-600 font-black mt-1">Số tiền cần thu hộ: {{ number_format($order->total_amount, 0, ',', '.') }} đ</p>
                        @endif
                    </div>
                </div>
                <div>
                    <p class="text-slate-500">Địa chỉ giao hàng:</p>
                    <p class="font-bold text-slate-900">{{ $order->delivery_address }}</p>
                </div>
                @if($order->note || $order->card_message)
                    <div class="p-3 bg-amber-50 border border-amber-200 rounded-xl space-y-1">
                        @if($order->note)<p><strong>Ghi chú của khách:</strong> {{ $order->note }}</p>@endif
                        @if($order->card_message)<p><strong>Lời nhắn trên thiệp:</strong> "{{ $order->card_message }}"</p>@endif
                    </div>
                @endif
            </div>

            <div class="bg-white rounded-2xl border shadow-sm p-6">
                <h3 class="font-bold text-sm text-slate-900 border-b pb-3 mb-3">Danh sách hoa &amp; quà cần giao</h3>
                <div class="divide-y text-xs">
                    @foreach($order->items as $item)
                        <div class="py-3 flex items-center justify-between">
                            <div>
                                <p class="font-bold text-slate-900">{{ $item->product_name }}</p>
                                <p class="text-slate-500">SKU: {{ $item->sku }} | Size: {{ $item->size }}</p>
                            </div>
                            <span class="font-black text-sky-700">SL: {{ $item->quantity }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Map -->
            <div class="bg-white rounded-2xl border shadow-sm p-6 space-y-3">
                @php
                    $lat = $order->orderAddress?->latitude ?? \App\Services\GeocodingService::DEFAULT_LAT;
                    $lng = $order->orderAddress?->longitude ?? \App\Services\GeocodingService::DEFAULT_LNG;
                @endphp
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div>
                        <h3 class="font-bold text-sm text-slate-900 flex items-center gap-2">
                            <i class="fa-solid fa-map-location-dot text-sky-600"></i> Bản đồ điểm giao hàng
                        </h3>
                        <p class="text-[11px] text-slate-500">Vị trí ghim cố định của người nhận đơn #{{ $order->order_code }}</p>
                    </div>
                    <a href="https://www.google.com/maps/dir/?api=1&destination={{ $lat }},{{ $lng }}"
                       target="_blank"
                       rel="noopener"
                       class="px-3.5 py-2 bg-sky-600 hover:bg-sky-700 text-white rounded-xl text-xs font-bold transition flex items-center gap-1.5">
                        <i class="fa-solid fa-diamond-turn-right"></i> Chỉ đường Google Maps
                    </a>
                </div>
                <div id="shipperDeliveryMap" class="w-full h-64 rounded-xl border z-0"></div>
                <div class="flex flex-wrap items-center justify-between gap-2 text-xs text-slate-600 bg-slate-50 p-3 rounded-xl border">
                    <span><strong>Người nhận:</strong> {{ $order->recipient_name }} ({{ $order->recipient_phone }}) &bull; {{ $order->delivery_address }}</span>
                    <span class="font-mono text-[11px] text-sky-700 font-bold">
                        Tọa độ: {{ number_format((float) $lat, 6, '.', '') }}, {{ number_format((float) $lng, 6, '.', '') }}
                    </span>
                </div>
            </div>
        </div>

        <!-- Right col: Actions & Proof & History -->
        <div class="space-y-6">
            <div class="bg-white rounded-2xl border shadow-sm p-6 space-y-4 text-xs">
                <h3 class="font-bold text-sm text-slate-900 border-b pb-3">Cập nhật trạng thái giao hàng</h3>

                @if($order->delivery_status === \App\Models\Order::DELIVERY_WAITING_PICKUP)
                    <form method="POST" action="{{ route('shipper.orders.pickup', $order->order_code) }}">
                        @csrf
                        <button type="submit" class="w-full py-3 bg-amber-600 hover:bg-amber-700 text-white rounded-xl font-bold">
                            <i class="fa-solid fa-box mr-1"></i> Xác nhận đã nhận hàng từ kho
                        </button>
                    </form>
                @endif

                @if($order->delivery_status === \App\Models\Order::DELIVERY_PICKED_UP)
                    <form method="POST" action="{{ route('shipper.orders.startDelivery', $order->order_code) }}">
                        @csrf
                        <button type="submit" class="w-full py-3 bg-sky-600 hover:bg-sky-700 text-white rounded-xl font-bold">
                            <i class="fa-solid fa-motorcycle mr-1"></i> Bắt đầu đi giao hàng
                        </button>
                    </form>
                @endif

                @if($order->delivery_status === \App\Models\Order::DELIVERY_DELIVERING)
                    <form method="POST" action="{{ route('shipper.orders.deliver', $order->order_code) }}" enctype="multipart/form-data"
                          onsubmit="return confirm('Xác nhận đã giao hoa thành công cho người nhận?');"
                          class="space-y-3 pt-3 border-t">
                        @csrf
                        <p class="font-bold text-emerald-700">Xác nhận giao thành công</p>
                        <input type="text" name="delivery_receiver_name" value="{{ $order->recipient_name }}" required placeholder="Tên người trực tiếp nhận hoa *" class="w-full border rounded-xl p-2.5">
                        <div>
                            <label class="block text-[11px] text-slate-500 mb-1">Ảnh minh chứng giao hàng (JPG, PNG, WEBP &le; 5MB)</label>
                            <input type="file" name="delivery_proof_image" accept="image/jpeg,image/png,image/webp" class="w-full border rounded-xl p-2">
                        </div>
                        <input type="text" name="note" placeholder="Ghi chú giao hàng..." class="w-full border rounded-xl p-2.5">
                        <button type="submit" class="w-full py-3 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl font-bold">
                            <i class="fa-solid fa-circle-check mr-1"></i> Giao hàng thành công
                        </button>
                    </form>

                    <form method="POST" action="{{ route('shipper.orders.fail', $order->order_code) }}"
                          onsubmit="return confirm('Xác nhận báo giao hàng thất bại?');"
                          class="space-y-3 pt-3 border-t">
                        @csrf
                        <p class="font-bold text-rose-700">Báo giao hàng thất bại</p>
                        <textarea name="delivery_failed_reason" rows="2" required minlength="5" placeholder="Nhập nguyên nhân giao thất bại (bắt buộc)..." class="w-full border rounded-xl p-2.5"></textarea>
                        <button type="submit" class="w-full py-2.5 bg-rose-600 hover:bg-rose-700 text-white rounded-xl font-bold">
                            <i class="fa-solid fa-circle-xmark mr-1"></i> Xác nhận giao thất bại
                        </button>
                    </form>
                @endif

                @if($order->delivery_status === \App\Models\Order::DELIVERY_DELIVERED)
                    <div class="p-3 bg-emerald-50 border border-emerald-200 rounded-xl text-emerald-800 space-y-1">
                        <p class="font-bold">Đã giao thành công!</p>
                        <p>Người nhận: <strong>{{ $order->delivery_receiver_name }}</strong></p>
                        <p>Thời gian: <strong>{{ $order->delivered_at?->format('d/m/Y H:i:s') }}</strong></p>
                        @if($order->delivery_proof_image)
                            <img src="{{ $order->delivery_proof_image }}" alt="Minh chứng" class="mt-2 rounded-lg border max-h-40">
                        @endif
                    </div>
                @elseif(in_array($order->delivery_status, [\App\Models\Order::DELIVERY_FAILED, \App\Models\Order::DELIVERY_RETURNED]))
                    <div class="p-3 bg-rose-50 border border-rose-200 rounded-xl text-rose-800 space-y-1">
                        <p class="font-bold">Giao thất bại</p>
                        <p>Nguyên nhân: {{ $order->delivery_failed_reason }}</p>
                    </div>
                @endif
            </div>

            <div class="bg-white rounded-2xl border shadow-sm p-6 text-xs">
                <h3 class="font-bold text-sm text-slate-900 border-b pb-2 mb-3">Lịch sử xử lý</h3>
                <div class="space-y-2.5">
                    @foreach($order->statusHistories as $h)
                        <div class="border-l-2 border-sky-500 pl-3 py-0.5">
                            <p class="font-bold text-slate-800">{{ $h->new_status }} <span class="text-[10px] font-normal text-slate-400">{{ $h->created_at?->format('d/m/Y H:i:s') }}</span></p>
                            <p class="text-slate-600">{{ $h->note }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const map = L.map('shipperDeliveryMap').setView([{{ $lat }}, {{ $lng }}], 15);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { attribution: '&copy; OpenStreetMap' }).addTo(map);
        L.marker([{{ $lat }}, {{ $lng }}]).addTo(map).bindPopup('{{ addslashes($order->recipient_name . " - " . $order->delivery_address) }}').openPopup();
        setTimeout(() => map.invalidateSize(), 250);
    });
</script>
@endpush
@endsection
