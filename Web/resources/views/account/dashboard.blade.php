@extends('layouts.app', ['title' => 'Tổng quan Tài khoản'])

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-black text-[#594743] font-serif-luxury">Xin chào, {{ $user->full_name }}</h1>
            <p class="text-xs text-[#9A8580] mt-1">Bảng điều khiển tài khoản khách hàng Bloom &amp; Gift</p>
        </div>
        <div class="flex flex-wrap gap-2 text-xs">
            <a href="{{ route('orders.index') }}" class="px-4 py-2 rounded-full bg-[#DF7788] text-white font-bold">Đơn hàng của tôi</a>
            <a href="{{ route('profile.index') }}" class="px-4 py-2 rounded-full bg-white border border-[#F0DAD6] text-[#594743] font-bold">Thông tin cá nhân</a>
            <a href="{{ route('wishlist') }}" class="px-4 py-2 rounded-full bg-white border border-[#F0DAD6] text-[#594743] font-bold">Sản phẩm yêu thích</a>
        </div>
    </div>

    <!-- Stats -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 text-xs">
        <div class="bg-white p-5 rounded-2xl border border-[#F0DAD6] shadow-2xs">
            <span class="text-[#9A8580] font-semibold">Tổng đơn đã đặt</span>
            <p class="text-2xl font-black text-[#594743] mt-1">{{ $totalOrders }}</p>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-[#F0DAD6] shadow-2xs">
            <span class="text-[#9A8580] font-semibold">Đang xử lý</span>
            <p class="text-2xl font-black text-amber-600 mt-1">{{ $pendingOrders }}</p>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-[#F0DAD6] shadow-2xs">
            <span class="text-[#9A8580] font-semibold">Đang giao hoa</span>
            <p class="text-2xl font-black text-sky-600 mt-1">{{ $shippingOrders }}</p>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-[#F0DAD6] shadow-2xs">
            <span class="text-[#9A8580] font-semibold">Hoàn thành / Chi tiêu</span>
            <p class="text-lg font-black text-[#DF7788] mt-1">{{ $completedOrders }} đơn &bull; {{ number_format($totalSpent, 0, ',', '.') }} đ</p>
        </div>
    </div>

    <!-- Recent Orders & Quick Support -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-white rounded-2xl border border-[#F0DAD6] shadow-2xs overflow-hidden">
            <div class="p-5 border-b border-[#F0DAD6] flex items-center justify-between">
                <h2 class="font-bold text-sm text-[#594743]">Lịch sử mua hàng gần đây</h2>
                <a href="{{ route('orders.index') }}" class="text-xs font-bold text-[#DF7788] hover:underline">Xem tất cả &rarr;</a>
            </div>
            <div class="divide-y divide-[#F0DAD6] text-xs">
                @forelse($recentOrders as $order)
                    <div class="p-4 flex items-center justify-between gap-4 hover:bg-[#FFF8F5]">
                        <div>
                            <a href="{{ route('orders.show', $order->order_code) }}" class="font-mono font-bold text-[#DF7788] hover:underline">#{{ $order->order_code }}</a>
                            <p class="text-[#9A8580] mt-0.5">{{ $order->created_at->format('d/m/Y H:i:s') }} &bull; {{ $order->items->count() }} sản phẩm</p>
                        </div>
                        <div class="text-right">
                            <p class="font-bold text-[#594743]">{{ number_format($order->total_amount, 0, ',', '.') }} đ</p>
                            <span class="inline-block mt-1 px-2.5 py-0.5 rounded-full bg-[#FCEDEA] text-[#D96F83] font-bold">{{ $order->status }}</span>
                        </div>
                    </div>
                @empty
                    <div class="p-8 text-center text-[#9A8580]">
                        Bạn chưa có đơn hàng nào. <a href="{{ route('home') }}" class="text-[#DF7788] font-bold hover:underline">Khám phá hoa tươi ngay!</a>
                    </div>
                @endforelse
            </div>
        </div>

        <div class="space-y-6 text-xs">
            <div class="bg-white rounded-2xl border border-[#F0DAD6] shadow-2xs p-5 space-y-2">
                <h3 class="font-bold text-sm text-[#594743] border-b border-[#F0DAD6] pb-2">Thông tin cá nhân</h3>
                <p><strong>Họ tên:</strong> {{ $user->full_name }}</p>
                <p><strong>Email:</strong> {{ $user->email }}</p>
                <p><strong>Số điện thoại:</strong> {{ $user->phone }}</p>
                <a href="{{ route('profile.index') }}" class="inline-block mt-2 text-[#DF7788] font-bold hover:underline">Chỉnh sửa thông tin &amp; sổ địa chỉ &rarr;</a>
            </div>

            <div class="bg-[#FCEDEA] rounded-2xl border border-[#F0DAD6] p-5 space-y-2">
                <h3 class="font-bold text-sm text-[#594743]">Tin nhắn hỗ trợ</h3>
                <p class="text-[#9A8580]">Cần tư vấn chọn hoa, đổi lời chúc hoặc kiểm tra đơn hàng? Nhắn tin trực tiếp với nhân viên bán hàng ngay!</p>
                <button type="button" onclick="if (typeof toggleChatWidget === 'function') { toggleChatWidget(); } else { window.location.href='{{ route('contact') }}'; }"
                        class="mt-2 px-4 py-2 bg-[#DF7788] text-white rounded-full font-bold">
                    <i class="fa-solid fa-comments mr-1"></i> Mở chat hỗ trợ
                </button>
            </div>
        </div>
    </div>
</div>
@endsection
