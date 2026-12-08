@extends('layouts.app', ['title' => 'Tin tức & Cẩm nang hoa tươi - Bloom & Gift'])

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="text-center max-w-2xl mx-auto mb-12">
        <span class="inline-block bg-[#FCEDEA] text-[#D96F83] border border-[#F0DAD6] font-bold text-xs px-4 py-1.5 rounded-full uppercase tracking-widest mb-3">
            Cẩm nang hoa & Quà tặng
        </span>
        <h1 class="text-3xl sm:text-4xl font-black text-[#594743] font-serif-luxury mb-3">
            Tin Tức & Tư Vấn Cắm Hoa
        </h1>
        <p class="text-xs text-[#9A8580]">Khám phá bí quyết chăm sóc hoa tươi lâu, ý nghĩa loài hoa và gợi ý quà tặng tinh tế</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        @foreach($articles as $art)
            <article class="card-premium overflow-hidden flex flex-col group">
                <div class="h-52 overflow-hidden bg-[#FCEDEA]">
                    <img src="{{ $art['image'] }}" alt="{{ $art['title'] }}"
                         class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                </div>
                <div class="p-6 flex-1 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center gap-2 text-[11px] text-[#9A8580] mb-2">
                            <span>📅 {{ $art['date'] }}</span>
                            <span>•</span>
                            <span class="text-[#D96F83] font-bold">{{ $art['author'] }}</span>
                        </div>
                        <h2 class="font-bold text-base text-[#594743] group-hover:text-[#DF7788] transition mb-3 leading-snug">
                            <a href="{{ route('news.show', $art['slug']) }}">
                                {{ $art['title'] }}
                            </a>
                        </h2>
                        <p class="text-xs text-[#9A8580] leading-relaxed line-clamp-3 mb-4">
                            {{ $art['summary'] }}
                        </p>
                    </div>
                    <div class="pt-3 border-t border-[#F0DAD6]">
                        <a href="{{ route('news.show', $art['slug']) }}" class="text-xs font-bold text-[#DF7788] hover:text-[#D96F83] flex items-center gap-1.5">
                            Đọc bài viết <i class="fa-solid fa-arrow-right text-[10px]"></i>
                        </a>
                    </div>
                </div>
            </article>
        @endforeach
    </div>
</div>
@endsection
