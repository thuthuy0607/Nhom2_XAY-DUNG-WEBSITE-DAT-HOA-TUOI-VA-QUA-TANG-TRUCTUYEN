@extends('layouts.app', ['title' => 'Chuyển khoản ngân hàng VietQR'])

@section('content')
<div class="max-w-xl mx-auto px-4 py-12">
    <div class="bg-white rounded-2xl border border-[#F0DAD6] shadow-xs overflow-hidden">
        <div class="bg-gradient-to-r from-[#E99AA5] via-[#DF7788] to-[#D96F83] p-6 text-white text-center">
            <div class="w-12 h-12 bg-white/20 backdrop-blur rounded-2xl flex items-center justify-center mx-auto mb-2 text-2xl">
                <i class="fa-solid fa-building-columns"></i>
            </div>
            <h1 class="text-xl font-extrabold tracking-tight font-serif-title">HƯỚNG DẪN CHUYỂN KHOẢN NGÂN HÀNG</h1>
            <p class="text-xs text-white/90 mt-1">Hệ thống thanh toán tự động qua mã VietQR</p>
        </div>

        <div class="p-6 sm:p-8 text-center">
            <!-- Simulated QR Code -->
            <div class="inline-block p-4 bg-white border-2 border-dashed border-[#E99AA5] rounded-2xl mb-6 shadow-2xs">
                <img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=2a99ba08-payment-{{ $order->order_code }}-{{ $order->total_amount }}"
                     alt="VietQR Code" class="w-48 h-48 mx-auto rounded-lg">
                <p class="text-[10px] text-[#9A8580] mt-2 font-medium">Quét mã QR bằng App Ngân Hàng bất kỳ</p>
            </div>

            <!-- Transfer syntax & account info -->
            <div class="bg-[#FCEDEA]/60 p-4 rounded-2xl border border-[#F0DAD6] text-left text-xs space-y-2 mb-6 text-[#594743]">
                <div class="flex justify-between">
                    <span class="text-[#9A8580]">Ngân hàng thụ hưởng:</span>
                    <span class="font-bold text-[#594743]">MB Bank (Quân Đội)</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-[#9A8580]">Số tài khoản:</span>
                    <span class="font-extrabold text-[#D96F83] font-mono text-sm">999988886666</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-[#9A8580]">Chủ tài khoản:</span>
                    <span class="font-bold text-[#594743]">MAYFLOWER FLORAL & GIFTS</span>
                </div>
                <div class="flex justify-between pt-2 border-t border-[#F0DAD6]">
                    <span class="text-[#9A8580]">Số tiền:</span>
                    <span class="font-black text-[#D96F83] text-sm">{{ number_format($order->total_amount, 0, ',', '.') }} VNĐ</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-[#9A8580]">Nội dung chuyển khoản (bắt buộc):</span>
                    <span class="font-extrabold text-[#D96F83] bg-white px-2 py-0.5 rounded border border-[#F0DAD6] font-mono">{{ $order->order_code }}</span>
                </div>
            </div>

            <p class="text-[11px] text-[#9A8580] mb-6">
                Hệ thống sẽ tự động đối soát và cập nhật trạng thái đơn sang <strong>Đã xác nhận</strong> sau khi nhận được thông báo biến động số dư.
            </p>

            <a href="{{ route('order.confirmation', $order->order_code) }}"
               class="inline-block px-6 py-3 bg-[#DF7788] hover:bg-[#D96F83] text-white rounded-full text-xs font-bold shadow-xs transition">
                <i class="fa-solid fa-arrow-left mr-1"></i> Quay lại chi tiết đơn hoa
            </a>
        </div>
    </div>
</div>
@endsection
