@extends('layouts.app', ['title' => 'Liên hệ - Bloom & Gift'])

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="text-center max-w-2xl mx-auto mb-12">
        <span class="inline-block bg-[#FCEDEA] text-[#D96F83] border border-[#F0DAD6] font-bold text-xs px-4 py-1.5 rounded-full uppercase tracking-widest mb-3">
            Kết nối với chúng tôi
        </span>
        <h1 class="text-3xl sm:text-4xl font-black text-[#594743] font-serif-luxury mb-3">
            Liên Hệ Bloom & Gift
        </h1>
        <p class="text-xs text-[#9A8580]">Chúng tôi luôn sẵn sàng lắng nghe và tư vấn giải pháp hoa tươi & quà tặng hoàn hảo nhất</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
        <!-- Contact Info (1 col) -->
        <div class="space-y-6">
            <div class="bg-white border border-[#F0DAD6] rounded-2xl p-6 shadow-xs space-y-4">
                <div class="flex items-start gap-4">
                    <div class="w-10 h-10 rounded-xl bg-[#FCEDEA] text-[#DF7788] flex items-center justify-center flex-shrink-0 text-base shadow-2xs">
                        <i class="fa-solid fa-location-dot"></i>
                    </div>
                    <div>
                        <h4 class="font-bold text-sm text-[#594743]">Showroom TP. Hồ Chí Minh</h4>
                        <p class="text-xs text-[#9A8580] mt-1">123 Nguyễn Văn Cừ, Phường 2, Quận 1, TP.HCM</p>
                    </div>
                </div>

                <div class="flex items-start gap-4">
                    <div class="w-10 h-10 rounded-xl bg-[#FCEDEA] text-[#DF7788] flex items-center justify-center flex-shrink-0 text-base shadow-2xs">
                        <i class="fa-solid fa-phone"></i>
                    </div>
                    <div>
                        <h4 class="font-bold text-sm text-[#594743]">Hotline Đặt Hoa</h4>
                        <p class="text-xs text-[#9A8580] mt-1">0123 456 789 (Hỗ trợ 24/7)</p>
                    </div>
                </div>

                <div class="flex items-start gap-4">
                    <div class="w-10 h-10 rounded-xl bg-[#FCEDEA] text-[#DF7788] flex items-center justify-center flex-shrink-0 text-base shadow-2xs">
                        <i class="fa-solid fa-envelope"></i>
                    </div>
                    <div>
                        <h4 class="font-bold text-sm text-[#594743]">Email Hỗ Trợ</h4>
                        <p class="text-xs text-[#9A8580] mt-1">support@bloomgift.vn</p>
                    </div>
                </div>

                <div class="flex items-start gap-4">
                    <div class="w-10 h-10 rounded-xl bg-[#FCEDEA] text-[#DF7788] flex items-center justify-center flex-shrink-0 text-base shadow-2xs">
                        <i class="fa-solid fa-clock"></i>
                    </div>
                    <div>
                        <h4 class="font-bold text-sm text-[#594743]">Giờ Mở Cửa</h4>
                        <p class="text-xs text-[#9A8580] mt-1">07:00 – 21:00 (Tất cả các ngày trong tuần)</p>
                    </div>
                </div>
            </div>

            <!-- Weather & Floral Preservation API Widget (OpenWeatherMap) -->
            <div class="bg-white border border-[#F0DAD6] rounded-2xl p-6 shadow-xs space-y-3">
                <div class="flex items-center justify-between">
                    <h4 class="font-bold text-sm text-[#594743] flex items-center gap-2">
                        <i class="fa-solid fa-cloud-sun text-[#DF7788]"></i> Thời tiết & Bảo quản hoa
                    </h4>
                    <span class="text-[10px] font-bold px-2 py-0.5 rounded-full {{ ($weather['available'] ?? false) ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-amber-50 text-amber-700 border border-amber-200' }}">
                        {{ ($weather['available'] ?? false) ? 'OpenWeather Live' : 'Chế độ mặc định' }}
                    </span>
                </div>

                @if($weather['available'] ?? false)
                    <div class="flex items-center justify-between bg-[#FFF8F5] p-3.5 rounded-xl border border-[#F0DAD6]">
                        <div class="flex items-center gap-3">
                            <img src="{{ $weather['icon_url'] }}" alt="{{ $weather['description'] }}" class="w-12 h-12 -my-2">
                            <div>
                                <p class="text-xs font-bold text-[#594743]">{{ $weather['city'] }}</p>
                                <p class="text-[11px] text-[#9A8580]">{{ $weather['description'] }} &bull; Độ ẩm {{ $weather['humidity'] }}%</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <span class="text-2xl font-black text-[#D96F83]">{{ $weather['temp'] }}°C</span>
                            <span class="block text-[10px] text-[#9A8580]">Cảm giác {{ $weather['feels_like'] }}°C</span>
                        </div>
                    </div>
                @else
                    <div class="p-3 bg-amber-50/70 border border-amber-200 rounded-xl text-[11px] text-amber-800">
                        <i class="fa-solid fa-circle-info mr-1"></i> {{ $weather['reason'] ?? 'Không có dữ liệu thời tiết trực tiếp.' }}
                    </div>
                @endif

                <p class="text-[11px] text-[#594743] bg-[#FCEDEA]/60 p-3 rounded-xl border border-[#F0DAD6] leading-relaxed">
                    <i class="fa-solid fa-spa text-[#DF7788] mr-1"></i>
                    <strong>Khuyến nghị giao hoa:</strong> {{ $weather['advisory'] ?? '' }}
                </p>
            </div>

            <!-- Social links -->
            <div class="bg-[#FCEDEA] border border-[#F0DAD6] rounded-2xl p-6 text-center space-y-3">
                <h4 class="font-bold text-sm text-[#594743]">Theo dõi Bloom & Gift</h4>
                <p class="text-xs text-[#9A8580]">Xem các mẫu hoa mới nhất mỗi ngày trên mạng xã hội</p>
                <div class="flex justify-center gap-3 pt-2">
                    <a href="#" class="w-9 h-9 rounded-full bg-white text-[#DF7788] border border-[#F0DAD6] flex items-center justify-center hover:scale-110 transition shadow-2xs"><i class="fa-brands fa-facebook-f"></i></a>
                    <a href="#" class="w-9 h-9 rounded-full bg-white text-[#DF7788] border border-[#F0DAD6] flex items-center justify-center hover:scale-110 transition shadow-2xs"><i class="fa-brands fa-instagram"></i></a>
                    <a href="#" class="w-9 h-9 rounded-full bg-white text-[#DF7788] border border-[#F0DAD6] flex items-center justify-center hover:scale-110 transition shadow-2xs"><i class="fa-brands fa-tiktok"></i></a>
                </div>
            </div>
        </div>

        <!-- Contact Form (2 cols) -->
        <div class="lg:col-span-2">
            <div class="bg-white border border-[#F0DAD6] rounded-3xl p-8 sm:p-10 shadow-xs">
                <h3 class="font-bold text-lg text-[#594743] font-serif-luxury mb-2">Gửi tin nhắn yêu cầu tư vấn</h3>
                <p class="text-xs text-[#9A8580] mb-6">Điền thông tin bên dưới và chuyên viên cắm hoa sẽ liên hệ hỗ trợ bạn trong vòng 15 phút.</p>

                <form action="{{ route('contact.submit') }}" method="POST" class="space-y-4">
                    @csrf
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-[#594743] mb-1">Họ và tên <span class="text-[#D96F83]">*</span></label>
                            <input type="text" name="name" required placeholder="Nguyễn Văn A"
                                   class="w-full text-xs border border-[#F0DAD6] rounded-xl p-3 bg-[#FFF8F5] text-[#594743] focus:border-[#E99AA5] focus:ring-[#FCEDEA]">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-[#594743] mb-1">Số điện thoại</label>
                            <input type="text" name="phone" placeholder="0901234567"
                                   class="w-full text-xs border border-[#F0DAD6] rounded-xl p-3 bg-[#FFF8F5] text-[#594743] focus:border-[#E99AA5] focus:ring-[#FCEDEA]">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-[#594743] mb-1">Địa chỉ Email <span class="text-[#D96F83]">*</span></label>
                        <input type="email" name="email" required placeholder="email@example.com"
                               class="w-full text-xs border border-[#F0DAD6] rounded-xl p-3 bg-[#FFF8F5] text-[#594743] focus:border-[#E99AA5] focus:ring-[#FCEDEA]">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-[#594743] mb-1">Nội dung yêu cầu / Mẫu hoa cần tư vấn <span class="text-[#D96F83]">*</span></label>
                        <textarea name="message" rows="4" required placeholder="Ví dụ: Tôi muốn tư vấn bó hoa sinh nhật cho mẹ, ngân sách khoảng 500.000đ tone màu hồng pastel..."
                                  class="w-full text-xs border border-[#F0DAD6] rounded-xl p-3 bg-[#FFF8F5] text-[#594743] focus:border-[#E99AA5] focus:ring-[#FCEDEA]"></textarea>
                    </div>

                    <button type="submit" class="btn-luxury-cta px-8 py-3.5 text-xs uppercase tracking-wider">
                        Gửi lời nhắn ngay
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Showroom Location Map Section -->
    <div class="mt-10 bg-white border border-[#F0DAD6] rounded-3xl p-6 sm:p-8 shadow-xs">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-4">
            <div>
                <h3 class="font-bold text-lg text-[#594743] font-serif-luxury flex items-center gap-2">
                    <i class="fa-solid fa-map-location-dot text-[#DF7788]"></i> Bản đồ Showroom Bloom & Gift
                </h3>
                <p class="text-xs text-[#9A8580]">123 Nguyễn Văn Cừ, Phường 2, Quận 1, TP. Hồ Chí Minh</p>
            </div>
            <a href="https://www.google.com/maps/search/?api=1&query=10.762622,106.682166" target="_blank"
               class="text-xs font-bold text-[#DF7788] hover:underline flex items-center gap-1">
                Chỉ đường trên Google Maps <i class="fa-solid fa-arrow-up-right-from-square text-[10px]"></i>
            </a>
        </div>

        @if(config('services.google_maps.key'))
            <iframe class="w-full h-72 rounded-2xl border border-[#F0DAD6]" loading="lazy" allowfullscreen
                    src="https://www.google.com/maps/embed/v1/place?key={{ config('services.google_maps.key') }}&q=10.762622,106.682166"></iframe>
        @else
            <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
            <div id="showroomMap" class="w-full h-72 rounded-2xl border border-[#F0DAD6] z-0"></div>
            <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
            <script>
                document.addEventListener('DOMContentLoaded', function () {
                    if (typeof L === 'undefined') return;
                    const map = L.map('showroomMap').setView([10.762622, 106.682166], 15);
                    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                        attribution: '&copy; OpenStreetMap contributors'
                    }).addTo(map);
                    L.marker([10.762622, 106.682166]).addTo(map)
                        .bindPopup('<b>Showroom Bloom & Gift</b><br>123 Nguyễn Văn Cừ, Q.1, TP.HCM')
                        .openPopup();
                });
            </script>
        @endif
    </div>
</div>
@endsection
