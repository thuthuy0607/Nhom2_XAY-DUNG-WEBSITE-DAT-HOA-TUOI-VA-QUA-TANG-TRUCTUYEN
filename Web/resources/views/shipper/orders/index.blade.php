@extends('layouts.shipper', ['title' => 'Đơn giao hoa được phân công'])

@section('page_title', 'Danh sách Đơn giao hoa được phân công')

@section('content')
<div class="space-y-6">
    <div class="bg-white rounded-2xl border shadow-sm p-5">
        <form method="GET" action="{{ route('shipper.orders.index') }}" class="flex flex-wrap items-center gap-3 text-xs">
            <input type="text" name="keyword" value="{{ request('keyword') }}" placeholder="Mã đơn, tên người nhận, SĐT..." class="border rounded-xl p-2.5 flex-1 min-w-[200px]">
            <select name="delivery_status" class="border rounded-xl p-2.5">
                <option value="">-- Đang hoạt động --</option>
                <option value="WAITING_PICKUP" {{ request('delivery_status') === 'WAITING_PICKUP' ? 'selected' : '' }}>Chờ nhận hàng tại kho</option>
                <option value="PICKED_UP" {{ request('delivery_status') === 'PICKED_UP' ? 'selected' : '' }}>Đã nhận hàng</option>
                <option value="DELIVERING" {{ request('delivery_status') === 'DELIVERING' ? 'selected' : '' }}>Đang giao hàng</option>
                <option value="DELIVERED" {{ request('delivery_status') === 'DELIVERED' ? 'selected' : '' }}>Giao thành công</option>
                <option value="FAILED" {{ request('delivery_status') === 'FAILED' ? 'selected' : '' }}>Giao thất bại</option>
            </select>
            <button type="submit" class="px-4 py-2.5 bg-sky-600 text-white rounded-xl font-bold">Lọc</button>
            <a href="{{ route('shipper.orders.index') }}" class="px-3 py-2.5 bg-slate-100 text-slate-700 rounded-xl font-bold">Reset</a>
        </form>
    </div>

    <div class="bg-white rounded-2xl border shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 border-b text-slate-500 uppercase font-bold">
                    <tr>
                        <th class="p-3">Mã đơn</th>
                        <th class="p-3">Người nhận &amp; Địa chỉ</th>
                        <th class="p-3">Thời gian giao</th>
                        <th class="p-3">Thu hộ COD</th>
                        <th class="p-3">Trạng thái giao</th>
                        <th class="p-3 text-right">Xử lý</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse($orders as $order)
                        <tr class="hover:bg-slate-50/70">
                            <td class="p-3 font-mono font-bold text-sky-700">
                                <a href="{{ route('shipper.orders.show', $order->order_code) }}" class="hover:underline">#{{ $order->order_code }}</a>
                            </td>
                            <td class="p-3">
                                <p class="font-bold text-slate-900">{{ $order->recipient_name }} ({{ $order->recipient_phone }})</p>
                                <p class="text-slate-600">{{ $order->delivery_address }}</p>
                            </td>
                            <td class="p-3 text-slate-600">
                                {{ $order->delivery_date?->format('d/m/Y') ?? 'Trong ngày' }}<br>
                                <span class="text-[11px] text-slate-400">{{ $order->delivery_time ?? 'Giờ hành chính' }}</span>
                            </td>
                            <td class="p-3 font-bold">
                                {{ $order->payment_method === 'COD' && $order->payment_status !== 'PAID' ? number_format($order->total_amount, 0, ',', '.') . ' đ' : 'Đã thanh toán' }}
                            </td>
                            <td class="p-3">
                                <span class="px-2.5 py-1 rounded-full font-bold bg-sky-100 text-sky-800">{{ $order->delivery_status }}</span>
                            </td>
                            <td class="p-3 text-right">
                                <a href="{{ route('shipper.orders.show', $order->order_code) }}" class="px-3 py-1.5 bg-sky-600 text-white rounded-lg font-bold">Mở đơn</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="p-8 text-center text-slate-400">Không có đơn hàng nào được phân công.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t">{{ $orders->links() }}</div>
    </div>
</div>
@endsection
