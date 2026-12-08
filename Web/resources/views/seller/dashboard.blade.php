@extends('layouts.seller', ['title' => 'Tổng quan Kênh Người bán'])

@section('page_title', 'Bảng điều khiển kinh doanh')

@section('content')
<div class="space-y-8">
    <!-- Stat Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-4">
        <div class="bg-white p-5 rounded-2xl border border-[#F0DAD6] shadow-sm flex items-center justify-between">
            <div>
                <p class="text-[11px] font-bold text-[#9A8580] uppercase tracking-wider">Doanh thu</p>
                <p class="text-lg font-black text-[#DF7788] mt-1">{{ number_format($totalRevenue, 0, ',', '.') }} đ</p>
            </div>
            <div class="w-10 h-10 rounded-xl bg-[#FCEDEA] text-[#DF7788] flex items-center justify-center">
                <i class="fa-solid fa-coins"></i>
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-[#F0DAD6] shadow-sm flex items-center justify-between">
            <div>
                <p class="text-[11px] font-bold text-[#9A8580] uppercase tracking-wider">Đơn mới hôm nay</p>
                <p class="text-2xl font-black text-[#594743] mt-1">{{ $newOrdersToday }}</p>
                <p class="text-[11px] text-[#9A8580]">Tổng: {{ $totalOrders }}</p>
            </div>
            <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                <i class="fa-solid fa-clipboard-check"></i>
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-[#F0DAD6] shadow-sm flex items-center justify-between">
            <div>
                <p class="text-[11px] font-bold text-[#9A8580] uppercase tracking-wider">Chờ xác nhận</p>
                <p class="text-2xl font-black text-rose-600 mt-1">{{ $pendingOrders }}</p>
            </div>
            <div class="w-10 h-10 rounded-xl bg-rose-50 text-rose-500 flex items-center justify-center">
                <i class="fa-solid fa-hourglass-half"></i>
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-[#F0DAD6] shadow-sm flex items-center justify-between">
            <div>
                <p class="text-[11px] font-bold text-[#9A8580] uppercase tracking-wider">Đang xử lý / Giao</p>
                <p class="text-2xl font-black text-sky-600 mt-1">{{ $shippingOrders }}</p>
            </div>
            <div class="w-10 h-10 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center">
                <i class="fa-solid fa-truck-fast"></i>
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-[#F0DAD6] shadow-sm flex items-center justify-between">
            <div>
                <p class="text-[11px] font-bold text-[#9A8580] uppercase tracking-wider">Tin nhắn khách</p>
                <p class="text-2xl font-black text-emerald-600 mt-1">{{ $unreadMessages }}</p>
            </div>
            <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                <i class="fa-solid fa-envelope-open-text"></i>
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-[#F0DAD6] shadow-sm flex items-center justify-between">
            <div>
                <p class="text-[11px] font-bold text-[#9A8580] uppercase tracking-wider">SP đang kinh doanh</p>
                <p class="text-2xl font-black text-[#DF7788] mt-1">{{ $activeProductsCount }}</p>
            </div>
            <div class="w-10 h-10 rounded-xl bg-[#FCEDEA] text-[#DF7788] flex items-center justify-center">
                <i class="fa-solid fa-seedling"></i>
            </div>
        </div>
    </div>

    <!-- Chart & Low Stock Section -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Revenue Chart (7 Days) -->
        <div class="lg:col-span-2 bg-white p-6 rounded-2xl border border-[#F0DAD6] shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="font-bold text-[#594743] text-base">Biểu đồ doanh thu 7 ngày qua</h3>
                    <p class="text-xs text-[#9A8580]">Thống kê biến động doanh thu bán hoa & quà</p>
                </div>
                <span class="text-xs font-bold text-[#DF7788] bg-[#FCEDEA] px-3 py-1 rounded-full border border-[#F0DAD6]">
                    Thời gian thực
                </span>
            </div>
            <div class="h-64">
                <canvas id="revenueChart"></canvas>
            </div>
        </div>

        <!-- Low Stock Alert -->
        <div class="bg-white p-6 rounded-2xl border border-[#F0DAD6] shadow-sm flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-4">
                    <h3 class="font-bold text-[#594743] text-base flex items-center gap-2">
                        <i class="fa-solid fa-triangle-exclamation text-amber-500"></i> Cảnh báo sắp hết hàng
                    </h3>
                    <span class="text-xs text-amber-600 font-bold bg-amber-50 px-2 py-0.5 rounded-lg">&lt; 10 bó</span>
                </div>
                <div class="divide-y divide-[#F0DAD6]">
                    @forelse($lowStockVariants as $variant)
                        <div class="py-3 flex items-center justify-between">
                            <div>
                                <p class="text-sm font-bold text-[#594743]">
                                    {{ $variant->product?->name }}
                                    @if($variant->product?->trashed())
                                        <span class="ml-1 text-[10px] font-semibold px-1.5 py-0.5 rounded bg-amber-50 text-amber-700 border border-amber-200">Đã ẩn với khách</span>
                                    @endif
                                </p>
                                <p class="text-xs text-[#9A8580]">Size: {{ $variant->size }} | SKU: {{ $variant->sku }}</p>
                            </div>
                            <span class="text-xs font-black px-2.5 py-1 rounded-lg {{ $variant->stock == 0 ? 'bg-red-100 text-red-700' : 'bg-amber-100 text-amber-800' }}">
                                Còn {{ $variant->stock }}
                            </span>
                        </div>
                    @empty
                        <div class="py-8 text-center text-xs text-[#9A8580]">
                            <i class="fa-solid fa-circle-check text-emerald-500 text-2xl mb-2 block"></i>
                            Tất cả mẫu hoa đều đảm bảo số lượng tồn kho tốt!
                        </div>
                    @endforelse
                </div>
            </div>
            <a href="{{ route('seller.products.index') }}" class="mt-4 block w-full text-center text-xs font-bold text-[#DF7788] hover:text-[#D96F83] bg-[#FCEDEA] hover:bg-[#F0DAD6] py-2.5 rounded-xl border border-[#F0DAD6] transition">
                Xem toàn bộ sản phẩm & tồn kho &rarr;
            </a>
        </div>
    </div>

    <!-- Recent Orders Table -->
    <div class="bg-white rounded-2xl border border-[#F0DAD6] shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-[#F0DAD6] flex items-center justify-between bg-[#FCEDEA]/30">
            <div>
                <h3 class="font-bold text-[#594743] text-base">Đơn hàng mới tiếp nhận</h3>
                <p class="text-xs text-[#9A8580]">5 đơn hàng gần nhất cần xử lý</p>
            </div>
            <a href="{{ route('seller.orders.index') }}" class="text-xs font-bold text-[#DF7788] hover:underline">
                Xem tất cả đơn hàng &rarr;
            </a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-[#594743]">
                <thead class="bg-[#FCEDEA]/50 text-xs font-bold text-[#9A8580] uppercase tracking-wider">
                    <tr>
                        <th class="px-6 py-3.5">Mã đơn</th>
                        <th class="px-6 py-3.5">Người nhận</th>
                        <th class="px-6 py-3.5">Thời gian giao</th>
                        <th class="px-6 py-3.5">Tổng tiền</th>
                        <th class="px-6 py-3.5">Trạng thái</th>
                        <th class="px-6 py-3.5 text-right">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#F0DAD6]">
                    @forelse($recentOrders as $order)
                        <tr class="hover:bg-[#FCEDEA]/20 transition">
                            <td class="px-6 py-4 font-bold text-[#DF7788]">
                                <a href="{{ route('seller.orders.show', $order->order_code) }}" class="hover:underline">
                                    #{{ $order->order_code }}
                                </a>
                            </td>
                            <td class="px-6 py-4">
                                <p class="font-bold">{{ $order->recipient_name }}</p>
                                <p class="text-xs text-[#9A8580]">{{ $order->recipient_phone }}</p>
                            </td>
                            <td class="px-6 py-4 text-xs">
                                <span class="font-semibold">{{ $order->delivery_date?->format('d/m/Y') ?? 'Trong ngày' }}</span>
                                <span class="text-[#9A8580] block">{{ $order->delivery_time ?? 'Giờ hành chính' }}</span>
                            </td>
                            <td class="px-6 py-4 font-bold text-[#594743]">
                                {{ number_format($order->total_amount, 0, ',', '.') }} đ
                            </td>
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
                                <span class="text-xs font-bold px-2.5 py-1 rounded-full border {{ $badgeColors[$order->status] ?? 'bg-gray-100 text-gray-800 border-gray-200' }}">
                                    {{ $order->status }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <a href="{{ route('seller.orders.show', $order->order_code) }}" class="text-xs font-bold bg-[#FCEDEA] hover:bg-[#E99AA5] text-[#DF7788] hover:text-white px-3 py-1.5 rounded-lg border border-[#F0DAD6] transition">
                                    Chi tiết & Bản đồ
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-xs text-[#9A8580]">
                                Hiện chưa có đơn hàng nào phát sinh.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const ctx = document.getElementById('revenueChart').getContext('2d');
        const chartData = @json($revenueLast7Days);

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: chartData.map(item => item.date),
                datasets: [{
                    label: 'Doanh thu (VNĐ)',
                    data: chartData.map(item => item.amount),
                    borderColor: '#DF7788',
                    backgroundColor: 'rgba(223, 119, 136, 0.15)',
                    tension: 0.35,
                    fill: true,
                    pointBackgroundColor: '#DF7788',
                    pointRadius: 5,
                    pointHoverRadius: 7
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return value.toLocaleString('vi-VN') + ' đ';
                            }
                        }
                    }
                }
            }
        });
    });
</script>
@endpush
@endsection
