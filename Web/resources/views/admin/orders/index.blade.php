@extends('layouts.admin', ['title' => 'Quản lý đơn hàng'])

@section('page_title', 'Quản lý đơn hàng (SCOPE-09 & BR-010)')

@section('content')
<div class="bg-white rounded-2xl border shadow-sm p-6 space-y-6">
    <!-- Filters -->
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <form action="{{ route('admin.orders.index') }}" method="GET" class="flex flex-wrap items-center gap-2">
            <input type="text" name="keyword" value="{{ request('keyword') }}" placeholder="Mã đơn, Tên, Số điện thoại..."
                   class="text-xs border rounded-xl p-2.5 w-60 focus:ring-indigo-500">

            <select name="status" class="text-xs border rounded-xl p-2.5 focus:ring-indigo-500">
                <option value="">-- Tất cả trạng thái đơn --</option>
                @foreach($statuses as $st)
                    <option value="{{ $st }}" {{ request('status') === $st ? 'selected' : '' }}>{{ $st }}</option>
                @endforeach
            </select>

            <select name="payment_status" class="text-xs border rounded-xl p-2.5 focus:ring-indigo-500">
                <option value="">-- Trạng thái thanh toán --</option>
                <option value="UNPAID" {{ request('payment_status') === 'UNPAID' ? 'selected' : '' }}>UNPAID</option>
                <option value="PENDING" {{ request('payment_status') === 'PENDING' ? 'selected' : '' }}>PENDING</option>
                <option value="PAID" {{ request('payment_status') === 'PAID' ? 'selected' : '' }}>PAID</option>
                <option value="FAILED" {{ request('payment_status') === 'FAILED' ? 'selected' : '' }}>FAILED</option>
                <option value="REFUNDED" {{ request('payment_status') === 'REFUNDED' ? 'selected' : '' }}>REFUNDED</option>
            </select>

            <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-xl text-xs font-bold hover:bg-indigo-700">
                Lọc đơn
            </button>
            <a href="{{ route('admin.orders.index') }}" class="px-3 py-2 bg-gray-100 text-gray-700 rounded-xl text-xs hover:bg-gray-200">
                Đặt lại
            </a>
        </form>
    </div>

    <!-- Orders Table -->
    <div class="overflow-x-auto">
        <table class="w-full text-xs text-left">
            <thead class="bg-gray-50 border-b uppercase font-semibold text-gray-500">
                <tr>
                    <th class="p-3">Mã đơn</th>
                    <th class="p-3">Khách hàng</th>
                    <th class="p-3">Sản phẩm</th>
                    <th class="p-3">Thời gian đặt</th>
                    <th class="p-3">Tổng tiền</th>
                    <th class="p-3">Thanh toán</th>
                    <th class="p-3">Trạng thái đơn</th>
                    <th class="p-3 text-right">Chi tiết</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse($orders as $o)
                    <tr>
                        <td class="p-3 font-mono font-bold text-indigo-600">
                            <a href="{{ route('admin.orders.show', $o->order_code) }}" class="hover:underline">
                                {{ $o->order_code }}
                            </a>
                        </td>
                        <td class="p-3">
                            <span class="font-bold text-gray-900 block">{{ $o->recipient_name }}</span>
                            <span class="text-[11px] text-gray-500">{{ $o->recipient_phone }}</span>
                        </td>
                        <td class="p-3">
                            <span class="font-semibold text-gray-800 block">{{ $o->items->count() }} món</span>
                            @if($o->items->isNotEmpty())
                                @php $firstItem = $o->items->first(); @endphp
                                <span class="text-[11px] text-gray-500 truncate max-w-[180px] block">
                                    {{ $firstItem->product_name }}
                                    @if($firstItem->product && $firstItem->product->trashed())
                                        <span class="ml-1 px-1.5 py-0.5 rounded text-[10px] font-bold bg-amber-100 text-amber-800">Đã ẩn với khách</span>
                                    @endif
                                </span>
                            @endif
                        </td>
                        <td class="p-3 text-gray-500 whitespace-nowrap">{{ $o->created_at->format('d/m/Y H:i:s') }}</td>
                        <td class="p-3 font-extrabold text-gray-900">{{ number_format($o->total_amount, 0, ',', '.') }} đ</td>
                        <td class="p-3">
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold {{ $o->payment_status === 'PAID' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                {{ $o->payment_status }} ({{ $o->payment_method }})
                            </span>
                        </td>
                        <td class="p-3">
                            <span class="px-2.5 py-1 rounded-full text-[11px] font-bold
                                @if($o->status === 'PENDING') bg-amber-100 text-amber-800
                                @elseif($o->status === 'CONFIRMED') bg-blue-100 text-blue-800
                                @elseif($o->status === 'PREPARING') bg-purple-100 text-purple-800
                                @elseif($o->status === 'READY_TO_SHIP') bg-indigo-100 text-indigo-800
                                @elseif($o->status === 'SHIPPING') bg-sky-100 text-sky-800
                                @elseif($o->status === 'COMPLETED' || $o->status === 'DELIVERED') bg-emerald-100 text-emerald-800
                                @elseif(in_array($o->status, ['CANCELLED', 'DELIVERY_FAILED'])) bg-red-100 text-red-800
                                @else bg-gray-100 text-gray-800 @endif">
                                {{ $o->status }}
                            </span>
                        </td>
                        <td class="p-3 text-right">
                            <a href="{{ route('admin.orders.show', $o->order_code) }}"
                               class="px-3 py-1.5 bg-gray-100 hover:bg-indigo-600 hover:text-white rounded-lg font-bold text-xs transition">
                                Xử lý <i class="fa-solid fa-arrow-right text-[10px] ml-1"></i>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="p-8 text-center text-gray-400">Không tìm thấy đơn hàng nào phù hợp điều kiện lọc.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div>
        {{ $orders->links() }}
    </div>
</div>
@endsection
