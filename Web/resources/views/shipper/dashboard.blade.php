@extends('layouts.shipper', ['title' => 'Tổng quan Giao hoa'])

@section('page_title', 'Bảng điều khiển Nhân viên Giao hoa')

@section('content')
<div class="space-y-6">
    <!-- Stat Cards -->
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4">
        <div class="bg-white p-5 rounded-2xl border shadow-sm">
            <p class="text-[11px] font-bold text-slate-500 uppercase">Tổng đơn phân công</p>
            <p class="text-2xl font-black text-slate-900 mt-1">{{ $totalAssignedCount }}</p>
            <p class="text-[11px] text-sky-600 mt-1">Hôm nay: <strong>{{ $todayOrdersCount }}</strong></p>
        </div>

        <div class="bg-white p-5 rounded-2xl border shadow-sm">
            <p class="text-[11px] font-bold text-amber-600 uppercase">Chờ nhận đơn</p>
            <p class="text-2xl font-black text-amber-600 mt-1">{{ $waitingPickupCount }}</p>
        </div>

        <div class="bg-white p-5 rounded-2xl border shadow-sm">
            <p class="text-[11px] font-bold text-blue-600 uppercase">Đã nhận đơn</p>
            <p class="text-2xl font-black text-blue-600 mt-1">{{ $pickedUpCount }}</p>
        </div>

        <div class="bg-white p-5 rounded-2xl border shadow-sm">
            <p class="text-[11px] font-bold text-indigo-600 uppercase">Đang giao hàng</p>
            <p class="text-2xl font-black text-indigo-700 mt-1">{{ $deliveringCount }}</p>
        </div>

        <div class="bg-white p-5 rounded-2xl border shadow-sm">
            <p class="text-[11px] font-bold text-emerald-600 uppercase">Giao thành công</p>
            <p class="text-2xl font-black text-emerald-600 mt-1">{{ $deliveredCount }}</p>
        </div>

        <div class="bg-white p-5 rounded-2xl border shadow-sm">
            <p class="text-[11px] font-bold text-rose-600 uppercase">Giao thất bại</p>
            <p class="text-2xl font-black text-rose-600 mt-1">{{ $failedCount }}</p>
        </div>
    </div>

    <!-- Active Orders -->
    <div class="bg-white rounded-2xl border shadow-sm overflow-hidden">
        <div class="p-5 border-b bg-sky-50/40 flex items-center justify-between">
            <div>
                <h3 class="font-bold text-slate-900 text-sm">Đơn hoa được phân công đang xử lý ({{ $activeOrders->count() }})</h3>
                <p class="text-xs text-slate-500">Xác nhận nhận hàng tại kho và cập nhật trạng thái giao hàng thực tế</p>
            </div>
            <a href="{{ route('shipper.orders.index') }}" class="text-xs font-bold text-sky-700 hover:underline">Xem tất cả &rarr;</a>
        </div>

        <div class="divide-y">
            @forelse($activeOrders as $order)
                <div class="p-5 flex flex-col md:flex-row md:items-center justify-between gap-4 hover:bg-slate-50/70">
                    <div class="space-y-1 text-xs">
                        <div class="flex items-center gap-2">
                            <a href="{{ route('shipper.orders.show', $order->order_code) }}" class="font-mono font-black text-sm text-sky-700 hover:underline">
                                #{{ $order->order_code }}
                            </a>
                            <span class="px-2.5 py-0.5 rounded-full font-bold bg-sky-100 text-sky-800">{{ $order->delivery_status }}</span>
                        </div>
                        <p class="font-bold text-slate-900">{{ $order->recipient_name }} &bull; <a href="tel:{{ $order->recipient_phone }}" class="text-sky-700">{{ $order->recipient_phone }}</a></p>
                        <p class="text-slate-600"><i class="fa-solid fa-location-dot text-rose-500 mr-1"></i> {{ $order->delivery_address }}</p>
                        <p class="text-slate-500">
                            <i class="fa-regular fa-clock mr-1"></i> {{ $order->delivery_date?->format('d/m/Y') ?? 'Hôm nay' }} ({{ $order->delivery_time ?? 'Giờ hành chính' }})
                            &bull; Thu hộ: <strong>{{ $order->payment_method === 'COD' && $order->payment_status !== 'PAID' ? number_format($order->total_amount, 0, ',', '.') . ' đ' : '0 đ (Đã TT)' }}</strong>
                        </p>
                    </div>
                    <div class="flex items-center gap-2">
                        <a href="{{ route('shipper.orders.show', $order->order_code) }}" class="px-4 py-2 bg-sky-600 hover:bg-sky-700 text-white rounded-xl text-xs font-bold">
                            Chi tiết &amp; Cập nhật
                        </a>
                    </div>
                </div>
            @empty
                <div class="p-8 text-center text-xs text-slate-400">
                    Hiện chưa có đơn giao hoa nào đang chờ xử lý.
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
