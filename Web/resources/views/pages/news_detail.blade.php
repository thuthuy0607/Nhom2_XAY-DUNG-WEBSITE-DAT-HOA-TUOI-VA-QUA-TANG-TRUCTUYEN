@extends('layouts.app', ['title' => $article['title'] . ' - Bloom & Gift'])

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <!-- Breadcrumb -->
    <nav class="flex items-center text-xs text-[#9A8580] mb-6 space-x-2">
        <a href="{{ route('home') }}" class="hover:text-[#DF7788] transition">Trang chủ</a>
        <span>/</span>
        <a href="{{ route('news') }}" class="hover:text-[#DF7788] transition">Tin tức</a>
        <span>/</span>
        <span class="text-[#594743] font-semibold truncate">{{ $article['title'] }}</span>
    </nav>

    <!-- Article Header -->
    <header class="mb-8 text-center max-w-2xl mx-auto">
        <div class="inline-flex items-center gap-2 text-xs text-[#9A8580] mb-3">
            <span>📅 {{ $article['date'] }}</span>
            <span>•</span>
            <span class="text-[#D96F83] font-bold">{{ $article['author'] }}</span>
        </div>
        <h1 class="text-2xl sm:text-3xl lg:text-4xl font-black text-[#594743] font-serif-luxury mb-4 leading-tight">
            {{ $article['title'] }}
        </h1>
        <p class="text-xs sm:text-sm text-[#9A8580] leading-relaxed">
            {{ $article['summary'] }}
        </p>
    </header>

    <!-- Featured Image -->
    <div class="rounded-3xl overflow-hidden border border-[#F0DAD6] shadow-sm mb-10 h-72 sm:h-96">
        <img src="{{ $article['image'] }}" alt="{{ $article['title'] }}" class="w-full h-full object-cover">
    </div>

    <!-- Article Content -->
    <div class="bg-white rounded-3xl border border-[#F0DAD6] p-8 sm:p-12 shadow-xs mb-12">
        <div class="prose max-w-none text-[#594743] text-sm leading-loose space-y-4">
            <p class="font-medium text-base text-[#D96F83] italic border-l-4 border-[#DF7788] pl-4 py-1">
                "{{ $article['summary'] }}"
            </p>
            <p>{{ $article['content'] }}</p>
            <p>
                Hoa tươi là ngôn ngữ không lời của thiên nhiên, mang đến niềm vui, hy vọng và sự tươi mới cho mọi không gian sống. Khi dành tặng một bó hoa tươi, người nhận không chỉ cảm kích vẻ đẹp bên ngoài mà còn trân trọng sự chu đáo và tấm chân tình của người gửi.
            </p>
            <p>
                Tại Bloom & Gift, chúng tôi luôn hỗ trợ khách hàng gói dưỡng hoa chuyên dụng miễn phí kèm hướng dẫn chi tiết cho từng loại hoa cụ thể như hoa hồng, hoa tulip, cẩm tú cầu hay hoa baby.
            </p>
        </div>

        <!-- Share & Back -->
        <div class="mt-8 pt-6 border-t border-[#F0DAD6] flex flex-col sm:flex-row items-center justify-between gap-4">
            <a href="{{ route('news') }}" class="btn-luxury-outline text-xs px-5 py-2.5">
                <i class="fa-solid fa-arrow-left mr-1"></i> Quay lại cẩm nang tin tức
            </a>
            <div class="flex items-center space-x-2 text-xs text-[#9A8580]">
                <span>Chia sẻ:</span>
                <a href="#" class="w-8 h-8 rounded-full bg-[#FCEDEA] text-[#DF7788] flex items-center justify-center hover:scale-110 transition"><i class="fa-brands fa-facebook-f"></i></a>
                <a href="#" class="w-8 h-8 rounded-full bg-[#FCEDEA] text-[#DF7788] flex items-center justify-center hover:scale-110 transition"><i class="fa-brands fa-twitter"></i></a>
            </div>
        </div>
    </div>

    <!-- Related Articles -->
    @if(isset($related) && $related->isNotEmpty())
        <div>
            <h3 class="text-xl font-bold text-[#594743] font-serif-luxury mb-6">Bài viết liên quan</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                @foreach($related as $rel)
                    <div class="card-premium overflow-hidden flex flex-col group">
                        <div class="h-40 overflow-hidden">
                            <img src="{{ $rel['image'] }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                        </div>
                        <div class="p-4 flex-1 flex flex-col justify-between">
                            <h4 class="font-bold text-xs text-[#594743] group-hover:text-[#DF7788] transition mb-2">
                                <a href="{{ route('news.show', $rel['slug']) }}">{{ $rel['title'] }}</a>
                            </h4>
                            <span class="text-[10px] text-[#9A8580]">📅 {{ $rel['date'] }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection
