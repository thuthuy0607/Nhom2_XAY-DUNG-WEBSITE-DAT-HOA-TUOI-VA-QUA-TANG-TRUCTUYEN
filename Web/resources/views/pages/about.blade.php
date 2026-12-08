@extends('layouts.app', ['title' => 'Giới thiệu thương hiệu - Bloom & Gift'])

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <!-- Header Hero -->
    <div class="text-center max-w-3xl mx-auto mb-16">
        <span class="inline-block bg-[#FCEDEA] text-[#D96F83] border border-[#F0DAD6] font-bold text-xs px-4 py-1.5 rounded-full uppercase tracking-widest mb-3">
            Về chúng tôi
        </span>
        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-black text-[#594743] font-serif-luxury mb-4">
            Bloom & Gift – Sứ Mệnh Chở Cảm Xúc
        </h1>
        <p class="text-xs sm:text-sm text-[#9A8580] leading-relaxed">
            Chúng tôi tin rằng mỗi đóa hoa tươi trao đi không chỉ đơn thuần là một món quà, mà là một thông điệp tình cảm tinh tế, là sự kết nối chân thành giữa những tâm hồn.
        </p>
    </div>

    <!-- Story Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center mb-16">
        <div class="rounded-3xl overflow-hidden border border-[#F0DAD6] shadow-sm h-80 sm:h-96">
            <img src="https://images.unsplash.com/photo-1561181286-d3fee7d55364?w=800&auto=format&fit=crop&q=80"
                 alt="Bloom & Gift Studio" class="w-full h-full object-cover">
        </div>
        <div class="space-y-4">
            <span class="text-xs font-bold text-[#D96F83] uppercase tracking-wider">Khởi nguồn từ đam mê</span>
            <h2 class="text-2xl sm:text-3xl font-bold text-[#594743] font-serif-luxury">
                Hoa tươi nhập mới mỗi sớm mai
            </h2>
            <p class="text-xs text-[#594743] leading-relaxed">
                Từng cành hoa tại Bloom & Gift đều được tuyển chọn kỹ lưỡng từ các nông trại hoa nổi tiếng tại Đà Lạt và nhập khẩu chính ngạch từ Hà Lan, Ecuador, Nam Phi. Quy trình bảo quản lạnh khép kín giúp giữ trọn vẹn màu sắc, phom dáng và hương thơm tự nhiên.
            </p>
            <p class="text-xs text-[#594743] leading-relaxed">
                Đội ngũ florist tại Bloom & Gift đều là những nghệ nhân được đào tạo bài bản về trường phái cắm hoa hiện đại Châu Âu kết hợp phong cách tinh giản Hàn Quốc, mang lại nét duyên dáng và thanh lịch nhất cho từng tác phẩm.
            </p>
        </div>
    </div>

    <!-- Core Values (3 columns) -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-16">
        <div class="bg-white border border-[#F0DAD6] rounded-2xl p-8 shadow-xs text-center space-y-3">
            <div class="w-14 h-14 rounded-2xl bg-[#FCEDEA] text-[#DF7788] flex items-center justify-center mx-auto text-2xl shadow-2xs">
                <i class="fa-solid fa-seedling"></i>
            </div>
            <h3 class="font-bold text-base text-[#594743] font-serif-luxury">100% Hoa Tươi Loại 1</h3>
            <p class="text-xs text-[#9A8580] leading-relaxed">
                Cam kết chỉ sử dụng hoa tươi nhập mới trong ngày, không sử dụng hoa đông lạnh hay hoa tồn để cắm mẫu.
            </p>
        </div>

        <div class="bg-white border border-[#F0DAD6] rounded-2xl p-8 shadow-xs text-center space-y-3">
            <div class="w-14 h-14 rounded-2xl bg-[#FCEDEA] text-[#DF7788] flex items-center justify-center mx-auto text-2xl shadow-2xs">
                <i class="fa-solid fa-camera-retro"></i>
            </div>
            <h3 class="font-bold text-base text-[#594743] font-serif-luxury">Duyệt Ảnh Trước Khi Giao</h3>
            <p class="text-xs text-[#9A8580] leading-relaxed">
                Sau khi cắm xong, nhân viên luôn chụp ảnh đa góc gửi khách hàng xác nhận hài lòng trước khi shipper bắt đầu hành trình.
            </p>
        </div>

        <div class="bg-white border border-[#F0DAD6] rounded-2xl p-8 shadow-xs text-center space-y-3">
            <div class="w-14 h-14 rounded-2xl bg-[#FCEDEA] text-[#DF7788] flex items-center justify-center mx-auto text-2xl shadow-2xs">
                <i class="fa-solid fa-bolt"></i>
            </div>
            <h3 class="font-bold text-base text-[#594743] font-serif-luxury">Giao Nhanh Hỏa Tốc 2H</h3>
            <p class="text-xs text-[#9A8580] leading-relaxed">
                Đội ngũ giao hoa chuyên nghiệp, thùng chống sốc và nước giữ ẩm bảo đảm hoa tươi nguyên vẹn khi đến tay người nhận.
            </p>
        </div>
    </div>

    <!-- CTA Bar -->
    <div class="bg-[#FCEDEA] border border-[#F0DAD6] rounded-3xl p-8 sm:p-12 text-center">
        <h2 class="text-2xl font-bold text-[#594743] font-serif-luxury mb-3">Bạn muốn trao gửi yêu thương ngay hôm nay?</h2>
        <p class="text-xs text-[#9A8580] mb-6">Hãy để Bloom & Gift đồng hành cùng bạn thiết kế nên bó hoa hoàn hảo nhất.</p>
        <a href="{{ route('home') }}" class="btn-luxury-cta px-8 py-3.5 inline-block text-xs uppercase tracking-wider">
            Khám phá bộ sưu tập hoa
        </a>
    </div>
</div>
@endsection
