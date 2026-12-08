@extends('layouts.admin', ['title' => 'Xử lý đơn hoa - ' . $order->order_code])

@section('page_title', 'Xử lý đơn đặt hoa tươi: ' . $order->order_code)

@section('content')
<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-2">
        <a href="{{ route('admin.orders.index') }}" class="text-xs text-rose-600 hover:underline flex items-center gap-1">
            <i class="fa-solid fa-arrow-left"></i> Quay lại danh sách đơn hoa
        </a>
        <div class="text-xs text-gray-500 flex flex-wrap gap-3">
            <span>Tạo đơn: <strong>{{ $order->created_at->format('d/m/Y H:i:s') }}</strong></span>
            @if($order->confirmed_at)<span>Xác nhận: <strong>{{ $order->confirmed_at->format('d/m/Y H:i:s') }}</strong></span>@endif
            @if($order->shipped_at)<span>Bắt đầu giao: <strong>{{ $order->shipped_at->format('d/m/Y H:i:s') }}</strong></span>@endif
            @if($order->delivered_at)<span>Hoàn tất giao: <strong>{{ $order->delivered_at->format('d/m/Y H:i:s') }}</strong></span>@endif
        </div>
    </div>

    <!-- Status Transition Action Box (Section 4.8) -->
    <div class="bg-white rounded-2xl border shadow-sm p-6">
        <h3 class="font-bold text-gray-900 text-sm mb-4 flex items-center gap-2">
            <i class="fa-solid fa-sliders text-rose-600"></i> Cập nhật trạng thái xử lý đơn hoa tươi
        </h3>

        <form action="{{ route('admin.orders.updateStatus', $order->order_code) }}" method="POST" class="space-y-4">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Chuyển sang trạng thái:</label>
                    <select name="new_status" class="w-full text-xs border rounded-xl p-2.5 font-bold focus:ring-rose-500">
                        <option value="CONFIRMED" {{ $order->status === 'PENDING' ? 'selected' : '' }}>CONFIRMED (Xác nhận đơn hợp lệ)</option>
                        <option value="PREPARING" {{ $order->status === 'CONFIRMED' ? 'selected' : '' }}>PREPARING (Xưởng đang cắm hoa)</option>
                        <option value="READY_TO_SHIP" {{ $order->status === 'PREPARING' ? 'selected' : '' }}>READY_TO_SHIP (Đã cắm xong, sẵn sàng giao)</option>
                        <option value="SHIPPING" {{ $order->status === 'READY_TO_SHIP' ? 'selected' : '' }}>SHIPPING (Shipper đang đi giao hoa)</option>
                        <option value="DELIVERED" {{ $order->status === 'SHIPPING' ? 'selected' : '' }}>DELIVERED (Người nhận đã nhận hoa)</option>
                        <option value="COMPLETED" {{ $order->status === 'DELIVERED' ? 'selected' : '' }}>COMPLETED (Đơn hoàn tất & Thu tiền)</option>
                        <option value="CANCELLED" {{ $order->status === 'CANCELLED' ? 'selected' : '' }}>CANCELLED (Hủy đơn & Hoàn tồn kho)</option>
                        <option value="DELIVERY_FAILED" {{ $order->status === 'DELIVERY_FAILED' ? 'selected' : '' }}>DELIVERY_FAILED (Giao thất bại)</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Ghi chú xử lý</label>
                    <input type="text" name="note" placeholder="VD: Thợ cắm hoa xong, hoa tươi đúng mẫu pastel..."
                           class="w-full text-xs border rounded-xl p-2.5">
                </div>
            </div>

            <button type="submit" class="px-6 py-2.5 bg-rose-600 hover:bg-rose-700 text-white rounded-xl text-xs font-bold shadow">
                Lưu trạng thái & Ghi log
            </button>
        </form>
    </div>

    <!-- Details -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <!-- Items -->
            <div class="bg-white rounded-2xl border shadow-sm overflow-hidden">
                <div class="p-4 bg-gray-50 border-b font-bold text-xs uppercase text-gray-600">
                    Sản phẩm hoa tươi & quà tặng
                </div>
                <table class="w-full text-xs text-left">
                    <thead class="bg-gray-50/50 border-b text-gray-500">
                        <tr>
                            <th class="p-3">Mẫu hoa</th>
                            <th class="p-3">SKU</th>
                            <th class="p-3 text-center">Đơn giá</th>
                            <th class="p-3 text-center">SL</th>
                            <th class="p-3 text-right">Thành tiền</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @foreach($order->items as $item)
                            @php $itemImage = $item->product_image ?: $item->product?->image; @endphp
                            <tr>
                                <td class="p-3 font-bold text-gray-900">
                                    <div class="flex items-center gap-3">
                                        @if($itemImage)
                                            <img src="{{ $itemImage }}" alt="{{ $item->product_name }}"
                                                 class="w-12 h-12 rounded-lg object-cover border flex-shrink-0">
                                        @else
                                            <div class="w-12 h-12 rounded-lg border bg-gray-100 text-gray-400 flex items-center justify-center flex-shrink-0">
                                                <i class="fa-solid fa-spa"></i>
                                            </div>
                                        @endif
                                        <div>
                                            @if($item->product)
                                                <a href="{{ route('admin.products.edit', $item->product->id) }}" class="hover:text-indigo-600 transition">
                                                    {{ $item->product_name }}
                                                </a>
                                            @else
                                                <span>{{ $item->product_name }}</span>
                                            @endif
                                            @if($item->product && $item->product->trashed())
                                                <span class="ml-1 text-[10px] font-semibold px-2 py-0.5 rounded-full bg-amber-100 text-amber-800">Đã ẩn với khách</span>
                                            @elseif(!$item->product)
                                                <span class="ml-1 text-[10px] font-semibold px-2 py-0.5 rounded-full bg-gray-100 text-gray-500">Đã xóa vĩnh viễn</span>
                                            @elseif($item->product->status !== 'active')
                                                <span class="ml-1 text-[10px] font-semibold px-2 py-0.5 rounded-full bg-gray-100 text-gray-600">Tạm ẩn</span>
                                            @endif
                                            <span class="block text-[11px] text-gray-500 font-normal">Kích thước: {{ $item->size ?: 'Tiêu chuẩn' }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td class="p-3 font-mono text-gray-600">{{ $item->sku ?: 'N/A' }}</td>
                                <td class="p-3 text-center">{{ number_format($item->unit_price, 0, ',', '.') }} đ</td>
                                <td class="p-3 text-center font-bold">{{ $item->quantity }}</td>
                                <td class="p-3 text-right font-bold text-gray-900">{{ number_format($item->subtotal, 0, ',', '.') }} đ</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Saved Delivery Location Map (Read-only saved coordinates, never uses Admin's GPS) -->
            @php
                $orderLat = $order->orderAddress?->latitude ?? \App\Services\GeocodingService::DEFAULT_LAT;
                $orderLng = $order->orderAddress?->longitude ?? \App\Services\GeocodingService::DEFAULT_LNG;
                $hasSavedCoords = $order->orderAddress?->latitude !== null && $order->orderAddress?->longitude !== null;
            @endphp
            <div class="bg-white rounded-2xl border shadow-sm p-6">
                <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                    <div>
                        <h3 class="font-bold text-gray-900 text-sm flex items-center gap-2">
                            <i class="fa-solid fa-map-location-dot text-rose-600"></i> Vị trí giao hàng đã lưu
                        </h3>
                        <p class="text-[11px] text-gray-500">Hiển thị tọa độ giao nhận gắn với đơn hàng (không sử dụng GPS người xem).</p>
                    </div>
                    <a href="https://www.google.com/maps/dir/?api=1&destination={{ $orderLat }},{{ $orderLng }}"
                       target="_blank"
                       rel="noopener"
                       class="px-3 py-1.5 bg-rose-50 hover:bg-rose-100 text-rose-700 rounded-xl text-xs font-bold border border-rose-200 transition">
                        <i class="fa-solid fa-diamond-turn-right mr-1"></i> Mở Google Maps
                    </a>
                </div>
                <div id="adminOrderDeliveryMap" class="w-full h-64 rounded-xl border mb-3 z-0"></div>
                <div class="flex flex-wrap items-center justify-between gap-2 text-xs text-gray-600 bg-gray-50 p-3 rounded-xl border">
                    <span><strong>Địa chỉ:</strong> {{ $order->delivery_address }}</span>
                    <span class="font-mono text-[11px] {{ $hasSavedCoords ? 'text-emerald-700 font-bold' : 'text-amber-700' }}">
                        Tọa độ: {{ number_format((float) $orderLat, 6, '.', '') }}, {{ number_format((float) $orderLng, 6, '.', '') }}
                    </span>
                </div>
            </div>

            <!-- History -->
            <div class="bg-white rounded-2xl border shadow-sm p-6">
                <h3 class="font-bold text-gray-900 text-sm mb-4">Lịch sử thay đổi trạng thái &amp; Giao hàng (Audit Trail)</h3>
                <div class="space-y-3">
                    @foreach($order->statusHistories as $h)
                        <div class="p-3 bg-gray-50 rounded-xl border text-xs">
                            <div class="flex justify-between items-center mb-1">
                                <span class="font-bold text-rose-700">{{ $h->old_status ? $h->old_status . ' → ' : '' }}{{ $h->new_status }}</span>
                                <span class="text-gray-400 text-[11px]">{{ $h->created_at->format('d/m/Y H:i:s') }}</span>
                            </div>
                            <p class="text-gray-600">{{ $h->note }}</p>
                            <p class="text-[11px] text-gray-400 mt-1">Người thực hiện: <strong>{{ $h->changedByUser?->full_name ?? 'Hệ thống' }}</strong></p>
                            @if($h->failed_reason)
                                <p class="text-[11px] text-rose-600 mt-1">Lý do thất bại: {{ $h->failed_reason }}</p>
                            @endif
                            @if($h->proof_image)
                                <a href="{{ $h->proof_image }}" target="_blank" class="inline-block mt-2">
                                    <img src="{{ $h->proof_image }}" alt="Minh chứng giao hàng" class="max-h-28 rounded-lg border">
                                </a>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="lg:col-span-1 space-y-6">
            <!-- Shipper Assignment Box -->
            <div class="bg-white rounded-2xl border shadow-sm p-6 space-y-3 text-xs">
                <h3 class="font-bold text-gray-900 text-sm pb-2 border-b flex items-center gap-2">
                    <i class="fa-solid fa-motorcycle text-sky-600"></i> Điều phối Nhân viên Giao hoa
                </h3>
                <p>Shipper phụ trách: <strong class="text-sky-700">{{ $order->shipper?->full_name ?? 'Chưa phân công' }}</strong></p>
                @if($order->delivery_status)
                    <p>Trạng thái giao: <span class="px-2 py-0.5 rounded bg-sky-100 text-sky-800 font-bold">{{ $order->delivery_status }}</span></p>
                @endif
                @if($order->delivered_at)
                    <p>Giao lúc: <strong>{{ $order->delivered_at->format('d/m/Y H:i') }}</strong> (Người nhận: {{ $order->delivery_receiver_name }})</p>
                @endif
                @if($order->delivery_failed_reason)
                    <p class="text-rose-600">Lý do thất bại: <strong>{{ $order->delivery_failed_reason }}</strong></p>
                @endif
                @if($order->delivery_proof_image)
                    <div>
                        <p class="text-gray-500 mb-1">Ảnh minh chứng giao hàng:</p>
                        <a href="{{ $order->delivery_proof_image }}" target="_blank">
                            <img src="{{ $order->delivery_proof_image }}" alt="Minh chứng" class="max-h-36 rounded-lg border">
                        </a>
                    </div>
                @endif
                <form action="{{ route('admin.orders.assignShipper', $order->order_code) }}" method="POST" class="space-y-2 pt-2 border-t">
                    @csrf
                    <select name="shipper_id" required class="w-full border rounded-xl p-2 text-xs">
                        <option value="">-- Chọn nhân viên giao hoa --</option>
                        @foreach($shippers as $sp)
                            <option value="{{ $sp->id }}" {{ $order->shipper_id == $sp->id ? 'selected' : '' }}>
                                {{ $sp->full_name }} ({{ $sp->phone }})
                            </option>
                        @endforeach
                    </select>
                    <button type="submit" class="w-full py-2 bg-sky-600 hover:bg-sky-700 text-white rounded-xl font-bold">
                        Phân công Shipper
                    </button>
                </form>
            </div>
            <div class="bg-white rounded-2xl border shadow-sm p-6 space-y-3 text-xs">
                <h3 class="font-bold text-gray-900 text-sm pb-2 border-b">Thông tin giao nhận</h3>
                <p><strong>Người nhận:</strong> {{ $order->recipient_name }} ({{ $order->recipient_phone }})</p>
                <p><strong>Người đặt:</strong> {{ $order->sender_name }} ({{ $order->sender_phone }})</p>
                <p><strong>Địa chỉ:</strong> {{ $order->delivery_address }}</p>
                <p class="text-rose-700 font-bold">
                    <i class="fa-solid fa-clock mr-1"></i> Ngày: {{ $order->delivery_date?->format('d/m/Y') }} ({{ $order->delivery_time }})
                </p>
                <div class="p-3 bg-rose-50/50 rounded-xl border border-rose-100">
                    <span class="text-[10px] text-gray-400 block mb-0.5">💌 Lời chúc ghi thiệp:</span>
                    <p class="font-serif italic text-gray-800">"{{ $order->card_message }}"</p>
                </div>
            </div>

            <div class="bg-white rounded-2xl border shadow-sm p-6 space-y-2 text-xs">
                <h3 class="font-bold text-gray-900 text-sm pb-2 border-b">Thanh toán</h3>
                <div class="flex justify-between">
                    <span>Tạm tính hoa:</span>
                    <span class="font-bold text-gray-900">{{ number_format($order->subtotal, 0, ',', '.') }} đ</span>
                </div>
                <div class="flex justify-between">
                    <span>Phí giao hàng:</span>
                    <span class="font-bold text-gray-900">+{{ number_format($order->shipping_fee, 0, ',', '.') }} đ</span>
                </div>
                @if($order->discount_amount > 0)
                    <div class="flex justify-between text-emerald-600">
                        <span>Giảm giá:</span>
                        <span class="font-bold">-{{ number_format($order->discount_amount, 0, ',', '.') }} đ</span>
                    </div>
                @endif
                <div class="flex justify-between pt-2 border-t text-sm font-black text-rose-600">
                    <span>Tổng tiền:</span>
                    <span>{{ number_format($order->total_amount, 0, ',', '.') }} VNĐ</span>
                </div>
                <p class="pt-2">Trạng thái: <strong class="uppercase {{ $order->payment_status === 'PAID' ? 'text-emerald-600' : 'text-rose-600' }}">{{ $order->payment_status }}</strong></p>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        if (typeof L === 'undefined') return;
        const lat = {{ (float) $orderLat }};
        const lng = {{ (float) $orderLng }};
        const map = L.map('adminOrderDeliveryMap').setView([lat, lng], 15);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);
        L.marker([lat, lng]).addTo(map)
            .bindPopup('<b>{{ addslashes($order->recipient_name) }}</b><br>{{ addslashes($order->delivery_address) }}')
            .openPopup();
        setTimeout(() => map.invalidateSize(), 250);
    });
</script>
@endpush
@endsection
