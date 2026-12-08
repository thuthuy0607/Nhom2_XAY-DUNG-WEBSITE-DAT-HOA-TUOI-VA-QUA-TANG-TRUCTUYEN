@extends('layouts.app', ['title' => 'Cổng thanh toán trực tuyến'])

@section('content')
<div class="max-w-xl mx-auto px-4 py-12">
    <div class="bg-white rounded-2xl border border-[#F0DAD6] shadow-xs overflow-hidden">
        <!-- Gateway Header -->
        <div class="bg-gradient-to-r from-[#E99AA5] via-[#DF7788] to-[#D96F83] p-6 text-white text-center">
            <div class="w-12 h-12 bg-white/20 backdrop-blur rounded-2xl flex items-center justify-center mx-auto mb-2 text-2xl">
                <i class="fa-solid fa-credit-card"></i>
            </div>
            <h1 class="text-xl font-extrabold tracking-tight font-serif-title">CỔNG THANH TOÁN TRỰC TUYẾN</h1>
            <p class="text-xs text-white/90 mt-1">Payment Gateway Simulation (Sandbox Environment)</p>
        </div>

        <div class="p-6 sm:p-8">
            <!-- Order details summary -->
            <div class="bg-[#FFF8F5] p-4 rounded-2xl border border-[#F0DAD6] mb-6 space-y-2 text-xs text-[#594743]">
                <div class="flex justify-between">
                    <span class="text-[#9A8580]">Mã đơn hoa:</span>
                    <span class="font-bold text-[#D96F83] font-mono">{{ $order->order_code }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-[#9A8580]">Khách hàng nhận:</span>
                    <span class="font-semibold text-[#594743]">{{ $order->recipient_name }}</span>
                </div>
                <div class="flex justify-between pt-2 border-t border-[#F0DAD6] text-sm font-bold text-[#D96F83]">
                    <span>Số tiền cần thanh toán:</span>
                    <span>{{ number_format($order->total_amount, 0, ',', '.') }} VNĐ</span>
                </div>
            </div>

            <!-- Card simulation info -->
            <div class="mb-6 border border-[#F0DAD6] p-4 rounded-2xl bg-[#FCEDEA]/60">
                <h3 class="font-bold text-xs text-[#594743] mb-2 flex items-center gap-1.5">
                    <i class="fa-solid fa-circle-info text-[#DF7788]"></i> Thông tin thẻ thử nghiệm Sandbox
                </h3>
                <div class="space-y-1 text-[11px] text-[#594743]">
                    <p>• Ngân hàng phát hành: <strong>NCB / VietinBank / MB</strong></p>
                    <p>• Số thẻ test: <strong>9704 1985 2619 1432 198</strong></p>
                    <p>• Tên chủ thẻ: <strong>NGUYEN VAN AN</strong></p>
                    <p>• Ngày phát hành: <strong>07/15</strong> | OTP: <strong>123456</strong></p>
                </div>
            </div>

            <!-- Action buttons: Simulate success / fail per BA Section 6.7.6 -->
            <form action="{{ route('payment.gateway.process', $order->order_code) }}" method="POST" class="space-y-3">
                @csrf
                <button type="submit" name="action" value="success"
                        class="w-full py-3.5 bg-[#DF7788] hover:bg-[#D96F83] text-white rounded-full font-extrabold text-xs shadow-xs transition flex items-center justify-center gap-2">
                    <i class="fa-solid fa-check-circle"></i> Xác nhận thanh toán thành công (Paid)
                </button>

                <button type="submit" name="action" value="fail"
                        class="w-full py-3 bg-[#FCEDEA] hover:bg-red-50 text-red-600 border border-[#F0DAD6] rounded-full font-bold text-xs transition flex items-center justify-center gap-2">
                    <i class="fa-solid fa-times-circle"></i> Mô phỏng thất bại / Khách hủy giao dịch
                </button>
            </form>

            <div class="mt-4 text-center">
                <a href="{{ route('order.confirmation', $order->order_code) }}" class="text-xs text-[#9A8580] hover:text-[#DF7788] hover:underline">
                    Quay lại đơn hàng
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
