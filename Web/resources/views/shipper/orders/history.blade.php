@extends('layouts.shipper', ['title' => 'Lịch sử giao hàng'])

@section('page_title', 'Lịch sử Giao hoa đã hoàn tất / thất bại')

@section('content')
<div class="bg-white rounded-2xl border shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-xs">
            <thead class="bg-slate-50 border-b text-slate-500 uppercase font-bold">
                <tr>
                    <th class="p-3">Mã đơn</th>
                    <th class="p-3">Người nhận</th>
                    <th class="p-3">Thời gian hoàn tất</th>
                    <th class="p-3">Kết quả giao</th>
                    <th class="p-3">Ghi chú / Lý do</th>
                    <th class="p-3 text-right">Chi tiết</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse($orders as $order)
                    <tr class="hover:bg-slate-50/70">
                        <td class="p-3 font-mono font-bold text-sky-700">#{{ $order->order_code }}</td>
                        <td class="p-3">
                            <p class="font-bold text-slate-900">{{ $order->recipient_name }}</p>
                            <p class="text-slate-500">{{ $order->delivery_address }}</p>
                        </td>
                        <td class="p-3 text-slate-600">{{ ($order->delivered_at ?? $order->updated_at)?->format('d/m/Y H:i:s') }}</td>
                        <td class="p-3">
                            <span class="px-2.5 py-1 rounded-full font-bold {{ $order->delivery_status === 'DELIVERED' ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800' }}">
                                {{ $order->delivery_status }}
                            </span>
                        </td>
                        <td class="p-3 text-slate-600">
                            @if($order->delivery_receiver_name)
                                Người nhận ký: <strong>{{ $order->delivery_receiver_name }}</strong>
                                @if($order->delivery_proof_image)
                                    <a href="{{ $order->delivery_proof_image }}" target="_blank" class="inline-block ml-2 text-sky-700 font-bold hover:underline">
                                        <i class="fa-solid fa-image"></i> Xem ảnh
                                    </a>
                                @endif
                            @elseif($order->delivery_failed_reason)
                                Lý do thất bại: <span class="text-rose-600">{{ $order->delivery_failed_reason }}</span>
                            @endif
                        </td>
                        <td class="p-3 text-right">
                            <a href="{{ route('shipper.orders.show', $order->order_code) }}" class="px-3 py-1.5 bg-slate-100 text-slate-700 rounded-lg font-bold">Xem</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="p-8 text-center text-slate-400">Chưa có lịch sử giao hàng nào.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-4 border-t">{{ $orders->links() }}</div>
</div>
@endsection
