@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">

    @if(!request('keyword') && !request('category') && !request('occasion') && !request('min_price') && !request('max_price') && !request('color'))
        <!-- ============================================================ -->
        <!-- 4. HERO BANNER (Reference: Trao hoa tươi – Gửi yêu thương)   -->
        <!-- ============================================================ -->
        <div class="relative rounded-3xl overflow-hidden border border-[#F0DAD6] bg-gradient-to-r from-[#FCEDEA] via-[#FFF8F5] to-[#FCEDEA] p-8 sm:p-12 md:p-16 mb-12 shadow-xs">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-center relative z-10">
                <div>
                    <span class="inline-block bg-white text-[#D96F83] border border-[#F0DAD6] font-bold text-xs px-4 py-1.5 rounded-full uppercase tracking-widest mb-4 shadow-2xs">
                        🌸 Bloom & Gift Floral Atelier
                    </span>
                    <h1 class="text-3xl sm:text-4xl lg:text-5xl font-black text-[#594743] leading-tight mb-4 font-serif-luxury">
                        Trao hoa tươi – <br>
                        <span class="italic font-normal text-[#D96F83]">Gửi yêu thương</span>
                    </h1>
                    <p class="text-[#9A8580] text-xs sm:text-sm leading-relaxed mb-6 max-w-md">
                        Những đóa hoa xinh đẹp nhất, cho những khoảnh khắc ý nghĩa nhất. Thiết kế thủ công tinh tế, trao gửi trọn vẹn cảm xúc chân thành.
                    </p>
                    <div class="flex flex-wrap items-center gap-3">
                        <a href="#flower-featured" class="px-7 py-3.5 bg-[#DF7788] hover:bg-[#D96F83] text-white rounded-full font-bold text-xs tracking-wider uppercase transition shadow-sm flex items-center gap-2">
                            Khám phá ngay <i class="fa-solid fa-arrow-right text-[10px]"></i>
                        </a>
                        <a href="#all-flowers" class="px-6 py-3.5 bg-white border border-[#F0DAD6] text-[#594743] hover:text-[#DF7788] hover:border-[#DF7788] rounded-full font-bold text-xs transition">
                            Tất cả sản phẩm
                        </a>
                    </div>
                </div>
                <div class="relative hidden md:block">
                    <div class="w-full h-80 rounded-3xl overflow-hidden border border-[#F0DAD6] shadow-sm transform hover:scale-[1.02] transition duration-500">
                        <img src="https://images.unsplash.com/photo-1561181286-d3fee7d55364?w=800&auto=format&fit=crop&q=80"
                             alt="Luxury Flower Bouquet" class="w-full h-full object-cover">
                    </div>
                </div>
            </div>
            <!-- Decorative Floral Watermark -->
            <div class="absolute -right-8 -bottom-10 text-[#E99AA5]/10 text-[200px] pointer-events-none">
                <i class="fa-solid fa-spa"></i>
            </div>
        </div>

        <!-- ============================================================ -->
        <!-- 5. CATEGORY SECTION (4 Highlight Categories from Reference)  -->
        <!-- ============================================================ -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 sm:gap-6 mb-16">
            <a href="{{ route('home', ['category' => 'hoa-sinh-nhat']) }}"
               class="group relative h-36 rounded-2xl overflow-hidden border border-[#F0DAD6] shadow-xs flex items-end justify-center p-4 transition transform hover:-translate-y-1">
                <img src="https://images.unsplash.com/photo-1526047932273-341f2a7631f9?w=400&auto=format&fit=crop&q=80"
                     class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition duration-500">
                <div class="absolute inset-0 bg-gradient-to-t from-black/40 via-transparent to-transparent"></div>
                <span class="relative z-10 px-4 py-1.5 bg-white/95 backdrop-blur-xs rounded-full text-xs font-bold text-[#594743] group-hover:text-[#DF7788] transition shadow-xs">
                    Hoa sinh nhật
                </span>
            </a>
            <a href="{{ route('home', ['category' => 'hoa-khai-truong']) }}"
               class="group relative h-36 rounded-2xl overflow-hidden border border-[#F0DAD6] shadow-xs flex items-end justify-center p-4 transition transform hover:-translate-y-1">
                <img src="https://images.unsplash.com/photo-1597848212624-a19eb35e2651?w=400&auto=format&fit=crop&q=80"
                     class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition duration-500">
                <div class="absolute inset-0 bg-gradient-to-t from-black/40 via-transparent to-transparent"></div>
                <span class="relative z-10 px-4 py-1.5 bg-white/95 backdrop-blur-xs rounded-full text-xs font-bold text-[#594743] group-hover:text-[#DF7788] transition shadow-xs">
                    Hoa khai trương
                </span>
            </a>
            <a href="{{ route('home', ['category' => 'hoa-tinh-yeu']) }}"
               class="group relative h-36 rounded-2xl overflow-hidden border border-[#F0DAD6] shadow-xs flex items-end justify-center p-4 transition transform hover:-translate-y-1">
                <img src="https://images.unsplash.com/photo-1520763185298-1b434c919102?w=400&auto=format&fit=crop&q=80"
                     class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition duration-500">
                <div class="absolute inset-0 bg-gradient-to-t from-black/40 via-transparent to-transparent"></div>
                <span class="relative z-10 px-4 py-1.5 bg-white/95 backdrop-blur-xs rounded-full text-xs font-bold text-[#594743] group-hover:text-[#DF7788] transition shadow-xs">
                    Hoa kỷ niệm
                </span>
            </a>
            <a href="{{ route('home', ['category' => 'qua-tang']) }}"
               class="group relative h-36 rounded-2xl overflow-hidden border border-[#F0DAD6] shadow-xs flex items-end justify-center p-4 transition transform hover:-translate-y-1">
                <img src="https://images.unsplash.com/photo-1549465220-1a8b9238cd48?w=400&auto=format&fit=crop&q=80"
                     class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition duration-500">
                <div class="absolute inset-0 bg-gradient-to-t from-black/40 via-transparent to-transparent"></div>
                <span class="relative z-10 px-4 py-1.5 bg-white/95 backdrop-blur-xs rounded-full text-xs font-bold text-[#594743] group-hover:text-[#DF7788] transition shadow-xs">
                    Quà tặng
                </span>
            </a>
        </div>

        <!-- ============================================================ -->
        <!-- 6. FEATURED PRODUCTS (Hoa tươi nổi bật)                      -->
        <!-- ============================================================ -->
        <section id="flower-featured" class="mb-16">
            <div class="flex items-center justify-between mb-6 pb-2 border-b border-[#F0DAD6]">
                <h2 class="text-xl sm:text-2xl font-bold text-[#594743] flex items-center gap-2 font-serif-luxury">
                    <i class="fa-solid fa-spa text-[#DF7788]"></i> Hoa tươi nổi bật
                </h2>
                <a href="#all-flowers" class="text-xs font-bold text-[#DF7788] hover:text-[#D96F83] flex items-center gap-1 transition">
                    Xem tất cả <i class="fa-solid fa-arrow-right text-[10px]"></i>
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @php
                    $featuredList = $products->filter(fn($p) => $p->category?->slug !== 'qua-tang')->take(4);
                @endphp
                @foreach($featuredList as $p)
                    <div class="card-premium overflow-hidden flex flex-col group">
                        <div class="relative h-60 bg-[#FCEDEA] overflow-hidden">
                            <img src="{{ $p->image ?: 'https://images.unsplash.com/photo-1561181286-d3fee7d55364?w=600&auto=format&fit=crop&q=80' }}"
                                 alt="{{ $p->name }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                            <span class="absolute top-3 left-3 bg-[#DF7788] text-white text-[10px] font-bold px-2.5 py-0.5 rounded-full shadow-2xs">
                                Best Seller
                            </span>
                            <!-- Wishlist button -->
                            <button type="button"
                                    onclick="toggleWishlist({id: {{ $p->id }}, name: '{{ addslashes($p->name) }}', price: {{ $p->price }}, image: '{{ $p->image }}', slug: '{{ $p->slug }}'})"
                                    data-product-id="{{ $p->id }}"
                                    class="btn-wishlist-toggle absolute top-3 right-3 w-8 h-8 rounded-full bg-white/90 backdrop-blur-xs flex items-center justify-center shadow-xs transition hover:scale-110">
                                <i class="fa-regular fa-heart text-[#9A8580]"></i>
                            </button>
                        </div>
                        <div class="p-4 flex-1 flex flex-col justify-between text-center">
                            <div>
                                <h3 class="font-bold text-[#594743] text-sm mb-1 hover:text-[#DF7788] transition line-clamp-1">
                                    <a href="{{ route('products.show', $p->slug) }}">{{ $p->name }}</a>
                                </h3>
                                <p class="text-sm font-black text-[#D96F83] mb-3">
                                    {{ number_format($p->price, 0, ',', '.') }}đ
                                </p>
                            </div>
                            <div class="grid grid-cols-2 gap-2 pt-2 border-t border-[#F0DAD6]">
                                <a href="{{ route('products.show', $p->slug) }}" class="btn-luxury-outline text-[11px] py-1.5 block">
                                    Xem chi tiết
                                </a>
                                <form action="{{ route('cart.store') }}" method="POST" class="ajax-add-to-cart">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $p->id }}">
                                    <input type="hidden" name="quantity" value="1">
                                    <button type="submit" class="w-full btn-luxury-cta text-[11px] py-1.5 block">
                                        Thêm vào giỏ
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        <!-- ============================================================ -->
        <!-- 7. GIFT COLLECTION (Quà tặng ý nghĩa)                        -->
        <!-- ============================================================ -->
        <section class="mb-16">
            <div class="flex items-center justify-between mb-6 pb-2 border-b border-[#F0DAD6]">
                <h2 class="text-xl sm:text-2xl font-bold text-[#594743] flex items-center gap-2 font-serif-luxury">
                    <i class="fa-solid fa-gift text-[#DF7788]"></i> Quà tặng ý nghĩa
                </h2>
                <a href="{{ route('home', ['category' => 'qua-tang']) }}" class="text-xs font-bold text-[#DF7788] hover:text-[#D96F83] flex items-center gap-1 transition">
                    Xem tất cả <i class="fa-solid fa-arrow-right text-[10px]"></i>
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @php
                    $giftProducts = \App\Models\Product::active()->whereHas('category', fn($q) => $q->where('slug', 'qua-tang'))->take(4)->get();
                @endphp
                @foreach($giftProducts as $g)
                    <div class="card-premium overflow-hidden flex flex-col group">
                        <div class="relative h-60 bg-[#FCEDEA] overflow-hidden">
                            <img src="{{ $g->image }}" alt="{{ $g->name }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                            <!-- Wishlist button -->
                            <button type="button"
                                    onclick="toggleWishlist({id: {{ $g->id }}, name: '{{ addslashes($g->name) }}', price: {{ $g->price }}, image: '{{ $g->image }}', slug: '{{ $g->slug }}'})"
                                    data-product-id="{{ $g->id }}"
                                    class="btn-wishlist-toggle absolute top-3 right-3 w-8 h-8 rounded-full bg-white/90 backdrop-blur-xs flex items-center justify-center shadow-xs transition hover:scale-110">
                                <i class="fa-regular fa-heart text-[#9A8580]"></i>
                            </button>
                        </div>
                        <div class="p-4 flex-1 flex flex-col justify-between text-center">
                            <div>
                                <h3 class="font-bold text-[#594743] text-sm mb-1 hover:text-[#DF7788] transition line-clamp-1">
                                    <a href="{{ route('products.show', $g->slug) }}">{{ $g->name }}</a>
                                </h3>
                                <p class="text-sm font-black text-[#D96F83] mb-3">
                                    {{ number_format($g->price, 0, ',', '.') }}đ
                                </p>
                            </div>
                            <div class="grid grid-cols-2 gap-2 pt-2 border-t border-[#F0DAD6]">
                                <a href="{{ route('products.show', $g->slug) }}" class="btn-luxury-outline text-[11px] py-1.5 block">
                                    Xem chi tiết
                                </a>
                                <form action="{{ route('cart.store') }}" method="POST" class="ajax-add-to-cart">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $g->id }}">
                                    <input type="hidden" name="quantity" value="1">
                                    <button type="submit" class="w-full btn-luxury-cta text-[11px] py-1.5 block">
                                        Thêm vào giỏ
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        <!-- ============================================================ -->
        <!-- 8. SHOP BY OCCASION (Chọn hoa theo dịp)                      -->
        <!-- ============================================================ -->
        <section class="mb-16">
            <div class="flex items-center justify-between mb-6 pb-2 border-b border-[#F0DAD6]">
                <h2 class="text-xl sm:text-2xl font-bold text-[#594743] flex items-center gap-2 font-serif-luxury">
                    <i class="fa-solid fa-calendar-heart text-[#DF7788]"></i> Chọn hoa theo dịp
                </h2>
                <a href="#all-flowers" class="text-xs font-bold text-[#DF7788] hover:text-[#D96F83] flex items-center gap-1 transition">
                    Xem tất cả <i class="fa-solid fa-arrow-right text-[10px]"></i>
                </a>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 sm:gap-6">
                <a href="{{ route('home', ['occasion' => 'Sinh nhật']) }}" class="group relative h-48 rounded-2xl overflow-hidden border border-[#F0DAD6] shadow-xs flex items-end justify-center p-4">
                    <img src="https://images.unsplash.com/photo-1526047932273-341f2a7631f9?w=500&auto=format&fit=crop&q=80" class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/40 via-transparent to-transparent"></div>
                    <span class="relative z-10 px-5 py-1.5 bg-white/95 rounded-full text-xs font-bold text-[#594743] group-hover:text-[#DF7788] transition shadow-xs">
                        Sinh nhật
                    </span>
                </a>
                <a href="{{ route('home', ['occasion' => 'Khai trương']) }}" class="group relative h-48 rounded-2xl overflow-hidden border border-[#F0DAD6] shadow-xs flex items-end justify-center p-4">
                    <img src="https://images.unsplash.com/photo-1597848212624-a19eb35e2651?w=500&auto=format&fit=crop&q=80" class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/40 via-transparent to-transparent"></div>
                    <span class="relative z-10 px-5 py-1.5 bg-white/95 rounded-full text-xs font-bold text-[#594743] group-hover:text-[#DF7788] transition shadow-xs">
                        Khai trương
                    </span>
                </a>
                <a href="{{ route('home', ['occasion' => 'Kỷ niệm']) }}" class="group relative h-48 rounded-2xl overflow-hidden border border-[#F0DAD6] shadow-xs flex items-end justify-center p-4">
                    <img src="https://images.unsplash.com/photo-1520763185298-1b434c919102?w=500&auto=format&fit=crop&q=80" class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/40 via-transparent to-transparent"></div>
                    <span class="relative z-10 px-5 py-1.5 bg-white/95 rounded-full text-xs font-bold text-[#594743] group-hover:text-[#DF7788] transition shadow-xs">
                        Tốt nghiệp
                    </span>
                </a>
                <a href="{{ route('home', ['occasion' => 'Tình yêu']) }}" class="group relative h-48 rounded-2xl overflow-hidden border border-[#F0DAD6] shadow-xs flex items-end justify-center p-4">
                    <img src="https://images.unsplash.com/photo-1518709268805-4e9042af9f23?w=500&auto=format&fit=crop&q=80" class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/40 via-transparent to-transparent"></div>
                    <span class="relative z-10 px-5 py-1.5 bg-white/95 rounded-full text-xs font-bold text-[#594743] group-hover:text-[#DF7788] transition shadow-xs">
                        Valentine & Kỷ niệm
                    </span>
                </a>
            </div>
        </section>

        <!-- ============================================================ -->
        <!-- 9. BEST SELLERS (Sản phẩm bán chạy)                          -->
        <!-- ============================================================ -->
        <section class="mb-16">
            <div class="flex items-center justify-between mb-6 pb-2 border-b border-[#F0DAD6]">
                <h2 class="text-xl sm:text-2xl font-bold text-[#594743] flex items-center gap-2 font-serif-luxury">
                    <i class="fa-solid fa-star text-[#DF7788]"></i> Sản phẩm bán chạy
                </h2>
                <a href="#all-flowers" class="text-xs font-bold text-[#DF7788] hover:text-[#D96F83] flex items-center gap-1 transition">
                    Xem tất cả <i class="fa-solid fa-arrow-right text-[10px]"></i>
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @php
                    $bestSellers = \App\Models\Product::active()->whereIn('sku', ['FLW008', 'FLW009', 'FLW010', 'FLW011'])->get();
                    if ($bestSellers->isEmpty()) $bestSellers = $products->take(4);
                @endphp
                @foreach($bestSellers as $b)
                    <div class="card-premium overflow-hidden flex flex-col group">
                        <div class="relative h-60 bg-[#FCEDEA] overflow-hidden">
                            <img src="{{ $b->image }}" alt="{{ $b->name }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                            <span class="absolute top-3 left-3 bg-[#E99AA5] text-white text-[10px] font-bold px-2.5 py-0.5 rounded-full shadow-2xs">
                                Bán chạy
                            </span>
                            <!-- Wishlist button -->
                            <button type="button"
                                    onclick="toggleWishlist({id: {{ $b->id }}, name: '{{ addslashes($b->name) }}', price: {{ $b->price }}, image: '{{ $b->image }}', slug: '{{ $b->slug }}'})"
                                    data-product-id="{{ $b->id }}"
                                    class="btn-wishlist-toggle absolute top-3 right-3 w-8 h-8 rounded-full bg-white/90 backdrop-blur-xs flex items-center justify-center shadow-xs transition hover:scale-110">
                                <i class="fa-regular fa-heart text-[#9A8580]"></i>
                            </button>
                        </div>
                        <div class="p-4 flex-1 flex flex-col justify-between text-center">
                            <div>
                                <h3 class="font-bold text-[#594743] text-sm mb-1 hover:text-[#DF7788] transition line-clamp-1">
                                    <a href="{{ route('products.show', $b->slug) }}">{{ $b->name }}</a>
                                </h3>
                                <div class="flex items-center justify-center gap-2 mb-3">
                                    <span class="text-sm font-black text-[#D96F83]">
                                        {{ number_format($b->price, 0, ',', '.') }}đ
                                    </span>
                                    <span class="text-xs text-[#9A8580] line-through">
                                        {{ number_format($b->price * 1.15, 0, ',', '.') }}đ
                                    </span>
                                </div>
                            </div>
                            <div class="grid grid-cols-2 gap-2 pt-2 border-t border-[#F0DAD6]">
                                <a href="{{ route('products.show', $b->slug) }}" class="btn-luxury-outline text-[11px] py-1.5 block">
                                    Xem chi tiết
                                </a>
                                <form action="{{ route('cart.store') }}" method="POST" class="ajax-add-to-cart">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $b->id }}">
                                    <input type="hidden" name="quantity" value="1">
                                    <button type="submit" class="w-full btn-luxury-cta text-[11px] py-1.5 block">
                                        Thêm vào giỏ
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        <!-- ============================================================ -->
        <!-- 10. PROMOTIONAL BANNER (Combo hoa & quà tặng)                 -->
        <!-- ============================================================ -->
        <div class="relative rounded-3xl overflow-hidden border border-[#F0DAD6] bg-gradient-to-r from-[#FCEDEA] via-[#FFF8F5] to-[#FCEDEA] p-8 sm:p-12 mb-16 text-center shadow-xs">
            <h3 class="text-2xl sm:text-3xl font-extrabold text-[#594743] mb-2 font-serif-luxury">
                Combo hoa & quà tặng
            </h3>
            <p class="text-xs sm:text-sm text-[#9A8580] mb-6 max-w-md mx-auto">
                Gửi trọn yêu thương trong từng món quà được chuẩn bị tinh tế và sang trọng nhất
            </p>
            <a href="{{ route('home', ['category' => 'combo-hoa-qua']) }}"
               class="inline-block px-8 py-3 bg-[#DF7788] hover:bg-[#D96F83] text-white rounded-full font-bold text-xs uppercase tracking-wider transition shadow-sm">
                Xem combo <i class="fa-solid fa-arrow-right ml-1"></i>
            </a>
        </div>

        <!-- ============================================================ -->
        <!-- 11. BRAND STORY SECTION                                      -->
        <!-- ============================================================ -->
        <section class="mb-16 bg-white border border-[#F0DAD6] rounded-3xl p-8 sm:p-12 shadow-xs">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-center">
                <div class="space-y-4">
                    <span class="text-xs font-bold text-[#D96F83] uppercase tracking-widest block">Về Bloom & Gift</span>
                    <h3 class="text-2xl sm:text-3xl font-bold text-[#594743] font-serif-luxury">
                        Nghệ thuật trao hoa – Lưu giữ khoảnh khắc
                    </h3>
                    <p class="text-xs text-[#594743] leading-relaxed">
                        Bloom & Gift ra đời với sứ mệnh mang vẻ đẹp tinh tế của hoa tươi tự nhiên đến với từng mái ấm và những dịp đặc biệt. Mỗi tác phẩm hoa là sự hòa quyện giữa đôi bàn tay khéo léo của các nghệ nhân cắm hoa và nguồn hoa tuyển chọn kỹ lưỡng mỗi sớm mai.
                    </p>
                    <div class="pt-2">
                        <a href="{{ route('about') }}" class="text-xs font-bold text-[#DF7788] hover:underline flex items-center gap-1">
                            Tìm hiểu câu chuyện của chúng tôi <i class="fa-solid fa-arrow-right text-[10px]"></i>
                        </a>
                    </div>
                </div>
                <div class="rounded-2xl overflow-hidden border border-[#F0DAD6] h-64 sm:h-72">
                    <img src="https://images.unsplash.com/photo-1582794543139-8ac9cb0f7b11?w=800&auto=format&fit=crop&q=80"
                         alt="Floral Atelier" class="w-full h-full object-cover">
                </div>
            </div>
        </section>

        <!-- ============================================================ -->
        <!-- 12. CUSTOMER REVIEWS                                         -->
        <!-- ============================================================ -->
        <section class="mb-16">
            <div class="text-center mb-8">
                <h2 class="text-2xl font-bold text-[#594743] font-serif-luxury mb-2">Đánh giá từ khách hàng</h2>
                <p class="text-xs text-[#9A8580]">Hơn 10.000+ khách hàng tin tưởng lựa chọn dịch vụ đặt hoa tươi của chúng tôi</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-white border border-[#F0DAD6] rounded-2xl p-6 shadow-xs space-y-3">
                    <div class="flex text-[#DF7788] text-xs space-x-1">
                        <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                    </div>
                    <p class="text-xs text-[#594743] leading-relaxed italic">
                        "Hoa giao đúng giờ hẹn, hoa tươi hơn cả trong ảnh chụp mẫu. Bạn gái mình rất thích tấm thiệp viết tay nắn nót rất đẹp."
                    </p>
                    <div class="pt-2 border-t border-[#F0DAD6] flex items-center gap-3">
                        <div class="w-8 h-8 rounded-full bg-[#FCEDEA] text-[#D96F83] font-bold flex items-center justify-center text-xs">M</div>
                        <div>
                            <p class="text-xs font-bold text-[#594743]">Minh Hoàng</p>
                            <span class="text-[10px] text-[#9A8580]">Khách hàng tại Q.1, TP.HCM</span>
                        </div>
                    </div>
                </div>

                <div class="bg-white border border-[#F0DAD6] rounded-2xl p-6 shadow-xs space-y-3">
                    <div class="flex text-[#DF7788] text-xs space-x-1">
                        <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                    </div>
                    <p class="text-xs text-[#594743] leading-relaxed italic">
                        "Lẵng hoa khai trương rất sang trọng và nổi bật. Đội ngũ cắm hoa chụp ảnh gửi duyệt trước khi shipper xuất phát, rất an tâm."
                    </p>
                    <div class="pt-2 border-t border-[#F0DAD6] flex items-center gap-3">
                        <div class="w-8 h-8 rounded-full bg-[#FCEDEA] text-[#D96F83] font-bold flex items-center justify-center text-xs">T</div>
                        <div>
                            <p class="text-xs font-bold text-[#594743]">Thanh Thảo</p>
                            <span class="text-[10px] text-[#9A8580]">Chủ doanh nghiệp tại Hà Nội</span>
                        </div>
                    </div>
                </div>

                <div class="bg-white border border-[#F0DAD6] rounded-2xl p-6 shadow-xs space-y-3">
                    <div class="flex text-[#DF7788] text-xs space-x-1">
                        <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                    </div>
                    <p class="text-xs text-[#594743] leading-relaxed italic">
                        "Website mua hàng rất tiện lợi, chọn ngày giờ giao và nhập lời chúc thiệp rất rõ ràng. Sẽ tiếp tục ủng hộ Bloom & Gift!"
                    </p>
                    <div class="pt-2 border-t border-[#F0DAD6] flex items-center gap-3">
                        <div class="w-8 h-8 rounded-full bg-[#FCEDEA] text-[#D96F83] font-bold flex items-center justify-center text-xs">H</div>
                        <div>
                            <p class="text-xs font-bold text-[#594743]">Hồng Ánh</p>
                            <span class="text-[10px] text-[#9A8580]">Khách hàng thân thiết</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ============================================================ -->
        <!-- 13. BLOG & INSPIRATION (Tin tức & tư vấn)                     -->
        <!-- ============================================================ -->
        <section class="mb-16">
            <div class="flex items-center justify-between mb-6 pb-2 border-b border-[#F0DAD6]">
                <h2 class="text-xl sm:text-2xl font-bold text-[#594743] flex items-center gap-2 font-serif-luxury">
                    <i class="fa-solid fa-newspaper text-[#DF7788]"></i> Tin tức & tư vấn
                </h2>
                <a href="{{ route('news') }}" class="text-xs font-bold text-[#DF7788] hover:text-[#D96F83] flex items-center gap-1 transition">
                    Xem tất cả <i class="fa-solid fa-arrow-right text-[10px]"></i>
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="card-premium overflow-hidden flex flex-col group">
                    <div class="h-44 overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1561181286-d3fee7d55364?w=600&auto=format&fit=crop&q=80"
                             class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    </div>
                    <div class="p-5 flex-1 flex flex-col justify-between">
                        <div>
                            <span class="text-[10px] text-[#9A8580] block mb-1">📅 17/11/2026</span>
                            <h3 class="font-bold text-[#594743] text-xs sm:text-sm hover:text-[#DF7788] transition mb-2">
                                <a href="{{ route('news.show', 'cach-cham-soc-hoa-tuoi-de-luon-ruc-ro-lau-hon') }}">
                                    Cách chăm sóc hoa tươi để luôn rực rỡ lâu hơn
                                </a>
                            </h3>
                        </div>
                        <a href="{{ route('news.show', 'cach-cham-soc-hoa-tuoi-de-luon-ruc-ro-lau-hon') }}" class="text-xs font-bold text-[#DF7788] hover:underline flex items-center gap-1">
                            Đọc thêm <i class="fa-solid fa-arrow-right text-[10px]"></i>
                        </a>
                    </div>
                </div>

                <div class="card-premium overflow-hidden flex flex-col group">
                    <div class="h-44 overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1526047932273-341f2a7631f9?w=600&auto=format&fit=crop&q=80"
                             class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    </div>
                    <div class="p-5 flex-1 flex flex-col justify-between">
                        <div>
                            <span class="text-[10px] text-[#9A8580] block mb-1">📅 15/11/2026</span>
                            <h3 class="font-bold text-[#594743] text-xs sm:text-sm hover:text-[#DF7788] transition mb-2">
                                <a href="{{ route('news.show', 'bi-quyet-chon-hoa-phu-hop-cho-tung-dip-dac-biet') }}">
                                    Bí quyết chọn hoa phù hợp cho từng dịp đặc biệt
                                </a>
                            </h3>
                        </div>
                        <a href="{{ route('news.show', 'bi-quyet-chon-hoa-phu-hop-cho-tung-dip-dac-biet') }}" class="text-xs font-bold text-[#DF7788] hover:underline flex items-center gap-1">
                            Đọc thêm <i class="fa-solid fa-arrow-right text-[10px]"></i>
                        </a>
                    </div>
                </div>

                <div class="card-premium overflow-hidden flex flex-col group">
                    <div class="h-44 overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1549465220-1a8b9238cd48?w=600&auto=format&fit=crop&q=80"
                             class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    </div>
                    <div class="p-5 flex-1 flex flex-col justify-between">
                        <div>
                            <span class="text-[10px] text-[#9A8580] block mb-1">📅 13/11/2026</span>
                            <h3 class="font-bold text-[#594743] text-xs sm:text-sm hover:text-[#DF7788] transition mb-2">
                                <a href="{{ route('news.show', 'goi-y-qua-tang-y-nghia-cho-nguoi-than-yeu') }}">
                                    Gợi ý quà tặng ý nghĩa cho người thân yêu
                                </a>
                            </h3>
                        </div>
                        <a href="{{ route('news.show', 'goi-y-qua-tang-y-nghia-cho-nguoi-than-yeu') }}" class="text-xs font-bold text-[#DF7788] hover:underline flex items-center gap-1">
                            Đọc thêm <i class="fa-solid fa-arrow-right text-[10px]"></i>
                        </a>
                    </div>
                </div>
            </div>
        </section>
    @endif

    <!-- ============================================================ -->
    <!-- COMPLETE PRODUCT CATALOG & FILTER GRID (#all-flowers)        -->
    <!-- ============================================================ -->
    <div class="pt-6" id="all-flowers">
        <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
            <!-- Sidebar Filters (Section 4.3 FR-003) -->
            <div class="lg:col-span-1">
                <div class="bg-white p-5 rounded-2xl border border-[#F0DAD6] shadow-xs sticky top-24 space-y-5">
                    <div class="flex items-center justify-between pb-3 border-b border-[#F0DAD6]">
                        <h3 class="font-bold text-[#594743] text-sm flex items-center gap-2">
                            <i class="fa-solid fa-filter text-[#DF7788]"></i> Bộ lọc sản phẩm
                        </h3>
                        <a href="{{ route('home') }}" class="text-xs text-[#DF7788] hover:text-[#D96F83] font-medium">Xóa lọc</a>
                    </div>

                    <form action="{{ route('home') }}" method="GET" class="space-y-4">
                        @if(request('keyword'))
                            <input type="hidden" name="keyword" value="{{ request('keyword') }}">
                        @endif

                        <!-- Category -->
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-[#9A8580] mb-2">Danh mục hoa</label>
                            <select name="category" onchange="this.form.submit()" class="w-full text-xs border border-[#F0DAD6] rounded-xl p-2.5 bg-[#FFF8F5] text-[#594743] focus:border-[#E99AA5]">
                                <option value="">Tất cả danh mục</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->slug }}" {{ request('category') === $cat->slug ? 'selected' : '' }}>
                                        {{ $cat->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Occasion (Dịp tặng hoa) -->
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-[#9A8580] mb-2">Dịp tặng hoa</label>
                            <div class="flex flex-wrap gap-1.5">
                                @foreach($occasions as $occ)
                                    <label class="cursor-pointer text-[11px] px-2.5 py-1 rounded-full border transition {{ request('occasion') === $occ ? 'bg-[#DF7788] text-white border-[#DF7788] font-bold shadow-2xs' : 'bg-[#FFF8F5] text-[#594743] border-[#F0DAD6] hover:bg-[#FCEDEA]' }}">
                                        <input type="radio" name="occasion" value="{{ $occ }}" onchange="this.form.submit()" class="hidden" {{ request('occasion') === $occ ? 'checked' : '' }}>
                                        {{ $occ }}
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <!-- Price Filter -->
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-[#9A8580] mb-2">Khoảng giá (VNĐ)</label>
                            <div class="grid grid-cols-2 gap-2 mb-2">
                                <input type="number" name="min_price" value="{{ request('min_price') }}" placeholder="Từ"
                                       class="text-xs border border-[#F0DAD6] rounded-xl p-2 bg-[#FFF8F5] text-[#594743]">
                                <input type="number" name="max_price" value="{{ request('max_price') }}" placeholder="Đến"
                                       class="text-xs border border-[#F0DAD6] rounded-xl p-2 bg-[#FFF8F5] text-[#594743]">
                            </div>
                            <div class="space-y-1 text-[11px]">
                                <a href="{{ route('home', ['max_price' => 300000]) }}" class="block text-[#DF7788] hover:text-[#D96F83]">
                                    • Dưới 300.000đ
                                </a>
                                <a href="{{ route('home', ['min_price' => 300000, 'max_price' => 600000]) }}" class="block text-[#DF7788] hover:text-[#D96F83]">
                                    • Từ 300.000đ - 600.000đ
                                </a>
                                <a href="{{ route('home', ['min_price' => 600000]) }}" class="block text-[#DF7788] hover:text-[#D96F83]">
                                    • Cao cấp trên 600.000đ
                                </a>
                            </div>
                        </div>

                        <!-- Color Filter -->
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-[#9A8580] mb-2">Màu sắc hoa</label>
                            <div class="flex flex-wrap gap-1.5">
                                @foreach($colors as $col)
                                    <label class="cursor-pointer text-[11px] px-2.5 py-1 rounded-full border transition {{ request('color') === $col ? 'bg-[#DF7788] text-white border-[#DF7788] font-bold shadow-2xs' : 'bg-[#FFF8F5] text-[#594743] border-[#F0DAD6] hover:bg-[#FCEDEA]' }}">
                                        <input type="radio" name="color" value="{{ $col }}" onchange="this.form.submit()" class="hidden" {{ request('color') === $col ? 'checked' : '' }}>
                                        {{ $col }}
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <button type="submit" class="w-full py-2.5 bg-[#DF7788] hover:bg-[#D96F83] text-white rounded-full text-xs font-bold shadow-2xs transition">
                            Áp dụng bộ lọc
                        </button>
                    </form>
                </div>
            </div>

            <!-- Product Grid Listing -->
            <div class="lg:col-span-3">
                <div class="bg-white p-4 rounded-2xl border border-[#F0DAD6] shadow-xs flex flex-col sm:flex-row justify-between items-center mb-6 gap-4">
                    <div>
                        <h2 class="font-bold text-[#594743] text-sm">
                            @if(request('keyword'))
                                Kết quả tìm kiếm cho: "<span class="text-[#D96F83]">{{ request('keyword') }}</span>"
                            @elseif(request('category'))
                                Mẫu hoa theo chủ đề: <span class="text-[#D96F83]">{{ $categories->firstWhere('slug', request('category'))?->name ?? request('category') }}</span>
                            @else
                                Tất cả mẫu hoa tươi & quà tặng nghệ thuật
                            @endif
                        </h2>
                        <p class="text-xs text-[#9A8580]">Tìm thấy <strong>{{ $products->total() }}</strong> sản phẩm phù hợp</p>
                    </div>

                    <!-- Sort -->
                    <form action="{{ route('home') }}" method="GET" class="flex items-center space-x-2">
                        @foreach(request()->except('sort', 'page') as $key => $val)
                            <input type="hidden" name="{{ $key }}" value="{{ $val }}">
                        @endforeach
                        <span class="text-xs text-[#9A8580]">Sắp xếp:</span>
                        <select name="sort" onchange="this.form.submit()" class="text-xs border border-[#F0DAD6] rounded-xl p-2 bg-[#FFF8F5] text-[#594743] focus:border-[#E99AA5]">
                            <option value="relevance" {{ $sort === 'relevance' ? 'selected' : '' }}>Liên quan nhất</option>
                            <option value="price_asc" {{ $sort === 'price_asc' ? 'selected' : '' }}>Giá: Thấp đến cao</option>
                            <option value="price_desc" {{ $sort === 'price_desc' ? 'selected' : '' }}>Giá: Cao đến thấp</option>
                            <option value="newest" {{ $sort === 'newest' ? 'selected' : '' }}>Mới nhất</option>
                        </select>
                    </form>
                </div>

                @if($products->isEmpty())
                    <div class="bg-white rounded-2xl border border-[#F0DAD6] p-12 text-center shadow-xs">
                        <div class="w-16 h-16 bg-[#FCEDEA] text-[#DF7788] rounded-full flex items-center justify-center mx-auto mb-4 text-2xl">
                            <i class="fa-solid fa-magnifying-glass"></i>
                        </div>
                        <h3 class="text-base font-bold text-[#594743] mb-1">Không tìm thấy mẫu hoa phù hợp</h3>
                        <p class="text-xs text-[#9A8580] mb-4">Vui lòng thử tìm với từ khóa khác hoặc điều chỉnh lại bộ lọc giá.</p>
                        <a href="{{ route('home') }}" class="inline-block px-5 py-2.5 bg-[#DF7788] text-white rounded-full text-xs font-bold hover:bg-[#D96F83] transition shadow-2xs">
                            Xem tất cả mẫu hoa
                        </a>
                    </div>
                @else
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach($products as $product)
                            <div class="card-premium overflow-hidden flex flex-col group">
                                <!-- Image -->
                                <div class="relative h-64 bg-[#FCEDEA] overflow-hidden">
                                    <img src="{{ $product->image ?: 'https://images.unsplash.com/photo-1561181286-d3fee7d55364?w=600&auto=format&fit=crop&q=80' }}"
                                         alt="{{ $product->name }}"
                                         class="w-full h-full object-cover group-hover:scale-105 transition duration-500">

                                    <span class="absolute top-3 left-3 bg-white/95 backdrop-blur-2xs text-[#594743] text-[10px] font-black px-2 py-0.5 rounded-md shadow-2xs border border-[#F0DAD6]">
                                        {{ $product->sku }}
                                    </span>

                                    @if($product->occasion)
                                        <span class="absolute top-3 right-12 bg-[#FCEDEA] text-[#D96F83] border border-[#F0DAD6] text-[10px] font-bold px-2.5 py-0.5 rounded-full shadow-2xs">
                                            {{ $product->occasion }}
                                        </span>
                                    @endif

                                    <!-- Wishlist button -->
                                    <button type="button"
                                            onclick="toggleWishlist({id: {{ $product->id }}, name: '{{ addslashes($product->name) }}', price: {{ $product->price }}, image: '{{ $product->image }}', slug: '{{ $product->slug }}'})"
                                            data-product-id="{{ $product->id }}"
                                            class="btn-wishlist-toggle absolute top-3 right-3 w-7 h-7 rounded-full bg-white/90 backdrop-blur-xs flex items-center justify-center shadow-xs transition hover:scale-110">
                                        <i class="fa-regular fa-heart text-[#9A8580] text-xs"></i>
                                    </button>
                                </div>

                                <!-- Details -->
                                <div class="p-5 flex-1 flex flex-col justify-between">
                                    <div>
                                        <span class="text-[10px] text-[#D96F83] font-bold uppercase tracking-wider block mb-1">
                                            {{ $product->category->name }}
                                        </span>
                                        <h3 class="font-extrabold text-[#594743] text-sm mb-1 line-clamp-1 group-hover:text-[#DF7788] transition">
                                            <a href="{{ route('products.show', $product->slug) }}">
                                                {{ $product->name }}
                                            </a>
                                        </h3>
                                        <p class="text-xs text-[#9A8580] line-clamp-2 mb-3">
                                            {{ $product->description }}
                                        </p>
                                    </div>

                                    <div class="pt-3 border-t border-[#F0DAD6] flex items-center justify-between">
                                        <div>
                                            <span class="text-[11px] text-[#9A8580] block">Giá từ</span>
                                            <span class="text-base font-black text-[#D96F83]">
                                                {{ number_format($product->price, 0, ',', '.') }} đ
                                            </span>
                                        </div>

                                        <div class="flex items-center space-x-1.5">
                                            <a href="{{ route('products.show', $product->slug) }}"
                                               class="px-3.5 py-1.5 rounded-full bg-[#DF7788] hover:bg-[#D96F83] text-white text-xs font-bold transition shadow-2xs flex items-center gap-1">
                                                Đặt hoa <i class="fa-solid fa-arrow-right text-[9px]"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-8">
                        {{ $products->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
