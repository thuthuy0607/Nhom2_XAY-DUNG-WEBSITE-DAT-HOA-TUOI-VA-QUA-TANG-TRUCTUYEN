@extends('layouts.app', ['title' => $product->name . ' - Bloom & Gift'])

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Breadcrumb -->
    <nav class="flex items-center text-xs text-[#9A8580] mb-6 space-x-2">
        <a href="{{ route('home') }}" class="hover:text-[#DF7788] transition">Trang chủ</a>
        <span>/</span>
        <a href="{{ route('home', ['category' => $product->category->slug]) }}" class="hover:text-[#DF7788] transition">{{ $product->category->name }}</a>
        <span>/</span>
        <span class="text-[#594743] font-semibold truncate">{{ $product->name }}</span>
    </nav>

    <!-- Product Detail Container (Section 4.4 FR-004) -->
    <div class="bg-white rounded-3xl border border-[#F0DAD6] shadow-xs p-6 lg:p-10 mb-16">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-10">
            <!-- Left: Gallery with Main Image & Thumbnails -->
            <div>
                <div class="rounded-3xl overflow-hidden bg-[#FCEDEA] border border-[#F0DAD6] h-96 sm:h-[480px] relative shadow-2xs group">
                    <img id="main-product-img"
                         src="{{ $product->image ?: 'https://images.unsplash.com/photo-1561181286-d3fee7d55364?w=800&auto=format&fit=crop&q=80' }}"
                         alt="{{ $product->name }}"
                         class="w-full h-full object-cover transition duration-500 group-hover:scale-105">

                    <!-- Wishlist button on detail -->
                    <button type="button"
                            onclick="toggleWishlist({id: {{ $product->id }}, name: '{{ addslashes($product->name) }}', price: {{ $product->price }}, image: '{{ $product->image }}', slug: '{{ $product->slug }}'})"
                            data-product-id="{{ $product->id }}"
                            class="btn-wishlist-toggle absolute top-4 right-4 w-10 h-10 rounded-full bg-white/90 backdrop-blur-xs flex items-center justify-center shadow-xs transition hover:scale-110">
                        <i class="fa-regular fa-heart text-[#9A8580] text-base"></i>
                    </button>
                </div>

                <!-- Gallery Thumbnails (if multiple images or variations) -->
                <div class="flex items-center gap-3 mt-4 overflow-x-auto pb-2">
                    <button type="button" onclick="changeImage('{{ $product->image }}')"
                            class="w-16 h-16 rounded-xl overflow-hidden border-2 border-[#DF7788] flex-shrink-0 focus:outline-none">
                        <img src="{{ $product->image }}" class="w-full h-full object-cover">
                    </button>
                    @foreach($product->images as $img)
                        <button type="button" onclick="changeImage('{{ $img->image_url }}')"
                                class="w-16 h-16 rounded-xl overflow-hidden border border-[#F0DAD6] hover:border-[#DF7788] flex-shrink-0 focus:outline-none transition">
                            <img src="{{ $img->image_url }}" class="w-full h-full object-cover">
                        </button>
                    @endforeach
                </div>
            </div>

            <!-- Right: Flower Ordering Details -->
            <div class="flex flex-col justify-between">
                <div>
                    <!-- Badges -->
                    <div class="flex flex-wrap items-center gap-2 mb-3">
                        <span class="bg-[#FCEDEA] text-[#D96F83] border border-[#F0DAD6] text-xs font-bold px-3 py-1 rounded-full">
                            Mã: {{ $product->sku }}
                        </span>
                        @if($product->occasion)
                            <span class="bg-[#FFF8F5] text-[#594743] border border-[#F0DAD6] text-xs font-semibold px-3 py-1 rounded-full">
                                Dịp: {{ $product->occasion }}
                            </span>
                        @endif
                        @if($product->color)
                            <span class="bg-[#FFF8F5] text-[#9A8580] border border-[#F0DAD6] text-xs font-semibold px-3 py-1 rounded-full">
                                Tông màu: {{ $product->color }}
                            </span>
                        @endif
                    </div>

                    <!-- Title -->
                    <h1 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-[#594743] mb-2 font-serif-luxury leading-tight">
                        {{ $product->name }}
                    </h1>

                    <!-- Rating & Reviews -->
                    <div class="flex items-center gap-2 mb-4 text-xs">
                        <div class="flex text-[#DF7788]">
                            <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                        </div>
                        <span class="font-bold text-[#594743]">5.0</span>
                        <span class="text-[#9A8580]">(128 đánh giá từ khách hàng)</span>
                    </div>

                    <!-- Price Box (Pastel Pink Highlight) -->
                    <div class="bg-[#FCEDEA]/80 border border-[#F0DAD6] p-4 sm:p-5 rounded-2xl mb-6 flex items-center justify-between">
                        <div>
                            <span class="text-xs text-[#9A8580] block mb-0.5">Giá bán niêm yết</span>
                            <div class="flex items-baseline gap-2">
                                <span id="display-price" class="text-3xl font-black text-[#D96F83]">
                                    {{ number_format($product->price, 0, ',', '.') }}
                                </span>
                                <span class="text-sm font-bold text-[#D96F83]">VNĐ</span>
                            </div>
                        </div>
                        <div class="text-right text-[11px] text-[#9A8580]">
                            <span>Đã bao gồm VAT</span><br>
                            <span class="text-emerald-700 font-bold"><i class="fa-solid fa-truck-fast"></i> Miễn phí giao đơn từ 300k</span>
                        </div>
                    </div>

                    <!-- Add to Cart Form -->
                    <form action="{{ route('cart.store') }}" method="POST" class="space-y-5 ajax-add-to-cart">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <input type="hidden" name="variant_id" id="selected-variant-id" value="{{ $product->variants->first()?->id }}">

                        <!-- Flower Size Selection (S, M, L) -->
                        @if($product->variants->count() > 1 || ($product->variants->first() && $product->variants->first()->size !== 'Tiêu chuẩn'))
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-[#9A8580] mb-2">
                                    Chọn kích thước bó hoa:
                                </label>
                                <div class="grid grid-cols-3 gap-3">
                                    @foreach($product->variants as $variant)
                                        <button type="button"
                                                onclick="selectVariant({{ $variant->id }}, {{ $variant->price }}, {{ $variant->stock }})"
                                                data-id="{{ $variant->id }}"
                                                class="variant-btn p-3 rounded-2xl border text-center transition {{ $loop->first ? 'border-[#DF7788] bg-[#FCEDEA] font-bold text-[#D96F83]' : 'border-[#F0DAD6] bg-white text-[#594743] hover:border-[#E99AA5]' }}">
                                            <span class="block text-xs font-extrabold">Size {{ $variant->size }}</span>
                                            <span class="block text-[11px] text-[#9A8580]">{{ number_format($variant->price, 0, ',', '.') }} đ</span>
                                        </button>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <!-- Stock Status -->
                        <div class="p-3 bg-[#FFF8F5] rounded-xl border border-[#F0DAD6] text-xs flex items-center justify-between">
                            <span class="text-[#594743]">Tình trạng hoa tại xưởng:</span>
                            <span id="stock-status" class="font-bold text-[#D96F83]">
                                <i class="fa-solid fa-circle-check mr-1 text-[#DF7788]"></i> Còn hoa tươi nhập mới trong ngày
                            </span>
                        </div>

                        <!-- Quantity Selector -->
                        <div class="flex items-center space-x-4">
                            <span class="text-xs font-bold text-[#594743]">Số lượng bó:</span>
                            <div class="flex items-center border border-[#F0DAD6] rounded-full bg-white overflow-hidden shadow-2xs">
                                <button type="button" onclick="decrementQty()" class="px-3.5 py-2 text-[#594743] hover:bg-[#FCEDEA] font-bold">-</button>
                                <input type="number" name="quantity" id="quantity-input" value="1" min="1" max="50"
                                       class="w-14 text-center text-xs font-bold border-none focus:ring-0 p-0 text-[#594743]">
                                <button type="button" onclick="incrementQty()" class="px-3.5 py-2 text-[#594743] hover:bg-[#FCEDEA] font-bold">+</button>
                            </div>
                        </div>

                        <!-- Submit Button (CTA Pastel Pink) -->
                        <div class="flex gap-3 pt-2">
                            <button type="submit"
                                    class="flex-1 py-4 px-6 rounded-full font-extrabold text-sm text-white bg-[#DF7788] hover:bg-[#D96F83] transition shadow-sm flex items-center justify-center gap-2">
                                <i class="fa-solid fa-cart-shopping"></i> Thêm vào giỏ hoa
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Flower Shop Perks -->
                <div class="grid grid-cols-3 gap-3 pt-6 border-t border-[#F0DAD6] mt-6 text-center text-[11px] text-[#594743]">
                    <div class="p-3 bg-[#FCEDEA] rounded-2xl border border-[#F0DAD6]">
                        <i class="fa-solid fa-camera text-[#DF7788] text-base mb-1 block"></i>
                        <span class="font-medium">Chụp ảnh duyệt trước</span>
                    </div>
                    <div class="p-3 bg-[#FCEDEA] rounded-2xl border border-[#F0DAD6]">
                        <i class="fa-solid fa-envelope-open-text text-[#DF7788] text-base mb-1 block"></i>
                        <span class="font-medium">Tặng thiệp viết tay</span>
                    </div>
                    <div class="p-3 bg-[#FCEDEA] rounded-2xl border border-[#F0DAD6]">
                        <i class="fa-solid fa-truck-fast text-[#DF7788] text-base mb-1 block"></i>
                        <span class="font-medium">Giao hoa đúng 2H</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Description Section -->
        <div class="mt-12 pt-8 border-t border-[#F0DAD6]">
            <h3 class="text-lg font-bold text-[#594743] mb-3 font-serif-luxury">Ý nghĩa & Thành phần mẫu hoa</h3>
            <div class="text-xs text-[#594743] leading-relaxed space-y-2">
                <p>{{ $product->description }}</p>
                <p class="text-[#9A8580] italic">• Hoa tươi cắm mẫu có thể xê dịch tone màu nhẹ tùy theo mùa hoa tự nhiên, đảm bảo form dáng và giá trị thẩm mỹ cao nhất.</p>
            </div>
        </div>

        <!-- Suggested Gifts Addons (Section 4.5: Thiệp chúc mừng 20k, Gấu bông...) -->
        @if($giftAddons->isNotEmpty())
            <div class="mt-12 pt-8 border-t border-[#F0DAD6]">
                <h3 class="text-lg font-bold text-[#594743] mb-4 flex items-center gap-2 font-serif-luxury">
                    <i class="fa-solid fa-gift text-[#DF7788]"></i> Quà tặng kèm hoàn hảo (Gợi ý mua kèm)
                </h3>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    @foreach($giftAddons as $gift)
                        <div class="p-4 rounded-2xl border border-[#F0DAD6] flex items-center justify-between bg-[#FFF8F5]">
                            <div class="flex items-center space-x-3">
                                <img src="{{ $gift->image }}" class="w-12 h-12 object-cover rounded-xl border border-[#F0DAD6] flex-shrink-0">
                                <div>
                                    <p class="font-bold text-xs text-[#594743]">{{ $gift->name }}</p>
                                    <p class="text-[#D96F83] font-extrabold text-xs">{{ number_format($gift->price, 0, ',', '.') }} đ</p>
                                </div>
                            </div>
                            <form action="{{ route('cart.store') }}" method="POST" class="ajax-add-to-cart">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $gift->id }}">
                                <input type="hidden" name="quantity" value="1">
                                <button type="submit" class="px-3.5 py-1.5 bg-[#DF7788] hover:bg-[#D96F83] text-white rounded-full text-xs font-bold shadow-2xs transition">
                                    + Thêm
                                </button>
                            </form>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- Customer Reviews & Ratings Section (Cap-stone Highlight: 1-5 Stars + Photo Storage + Seller Reply) -->
        <div class="mt-12 pt-8 border-t border-[#F0DAD6]" id="reviews-section">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
                <div>
                    <h3 class="text-xl font-bold text-[#594743] font-serif-luxury flex items-center gap-2">
                        <i class="fa-solid fa-star-half-stroke text-[#DF7788]"></i> Đánh giá từ khách hàng
                    </h3>
                    <p class="text-xs text-[#9A8580] mt-0.5">Trải nghiệm thực tế về độ tươi, hương thơm và chất lượng phục vụ</p>
                </div>
                <div class="flex items-center gap-2 bg-[#FCEDEA] px-4 py-2 rounded-2xl border border-[#F0DAD6]">
                    <div class="flex text-[#DF7788] text-sm">
                        <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                    </div>
                    <span id="review-avg-rating" class="text-xs font-black text-[#594743]">
                        {{ $product->reviews->count() > 0 ? number_format($product->reviews->avg('rating'), 1) : '5.0' }} / 5.0
                    </span>
                    <span id="review-total-count" class="text-xs text-[#9A8580]">({{ $product->reviews->count() }} lượt đánh giá)</span>
                </div>
            </div>

            <!-- Review Submission Form -->
            <div class="bg-[#FFF8F5] p-6 rounded-2xl border border-[#F0DAD6] mb-8">
                @auth
                    <h4 class="text-xs font-bold text-[#594743] uppercase tracking-wider mb-2">
                        Gửi nhận xét của bạn về mẫu hoa này:
                    </h4>
                    <form id="review-form" method="POST" action="{{ route('reviews.store', $product->id) }}" enctype="multipart/form-data" class="space-y-4">
                        @csrf
                        <div class="flex flex-wrap items-center gap-6">
                            <!-- Rating selector (1-5 stars) -->
                            <div>
                                <label class="block text-xs font-semibold text-[#594743] mb-1">Mức độ hài lòng:</label>
                                <div class="flex items-center space-x-2 text-sm text-amber-400">
                                    <label class="cursor-pointer flex items-center gap-1 text-xs text-[#594743]">
                                        <input type="radio" name="rating" value="5" checked class="text-[#DF7788]"> 5 <i class="fa-solid fa-star text-amber-400"></i>
                                    </label>
                                    <label class="cursor-pointer flex items-center gap-1 text-xs text-[#594743]">
                                        <input type="radio" name="rating" value="4" class="text-[#DF7788]"> 4 <i class="fa-solid fa-star text-amber-400"></i>
                                    </label>
                                    <label class="cursor-pointer flex items-center gap-1 text-xs text-[#594743]">
                                        <input type="radio" name="rating" value="3" class="text-[#DF7788]"> 3 <i class="fa-solid fa-star text-amber-400"></i>
                                    </label>
                                    <label class="cursor-pointer flex items-center gap-1 text-xs text-[#594743]">
                                        <input type="radio" name="rating" value="2" class="text-[#DF7788]"> 2 <i class="fa-solid fa-star text-amber-400"></i>
                                    </label>
                                    <label class="cursor-pointer flex items-center gap-1 text-xs text-[#594743]">
                                        <input type="radio" name="rating" value="1" class="text-[#DF7788]"> 1 <i class="fa-solid fa-star text-amber-400"></i>
                                    </label>
                                </div>
                            </div>

                            <!-- Upload Photo (Laravel Storage) -->
                            <div class="flex-1 min-w-[240px]">
                                <label class="block text-xs font-semibold text-[#594743] mb-1">
                                    <i class="fa-solid fa-camera text-[#DF7788] mr-1"></i> Đính kèm ảnh thực tế hoa nhận được (tùy chọn):
                                </label>
                                <input type="file" name="image" accept="image/*"
                                       class="w-full text-xs text-[#594743] file:mr-3 file:py-1.5 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-[#DF7788] file:text-white hover:file:bg-[#D96F83] file:cursor-pointer">
                            </div>
                        </div>

                        <div>
                            <textarea name="comment" rows="2" required placeholder="Chia sẻ cảm nhận về hoa tươi, thiệp chúc mừng, đóng gói..."
                                      class="w-full p-3 bg-white border border-[#F0DAD6] rounded-xl text-xs text-[#594743] focus:outline-none focus:border-[#DF7788]"></textarea>
                        </div>

                        <div class="text-right">
                            <button type="submit" class="bg-[#DF7788] hover:bg-[#D96F83] text-white text-xs font-bold px-6 py-2.5 rounded-full shadow-md shadow-pink-200 transition">
                                Gửi Đánh Giá Của Bạn
                            </button>
                        </div>
                    </form>
                @else
                    <div class="flex items-center justify-between text-xs text-[#9A8580]">
                        <span>Bạn đã mua mẫu hoa này? Hãy đăng nhập để chia sẻ cảm nhận và hình ảnh thực tế nhé!</span>
                        <a href="{{ route('login') }}" class="font-bold text-[#DF7788] hover:underline bg-white px-4 py-2 rounded-full border border-[#F0DAD6] transition">
                            Đăng nhập để đánh giá &rarr;
                        </a>
                    </div>
                @endauth
            </div>

            <!-- Reviews Stream -->
            <div id="reviews-stream" class="space-y-4">
                @forelse($product->reviews as $rev)
                    <div id="review-card-{{ $rev->id }}" class="p-5 bg-white rounded-2xl border border-[#F0DAD6] shadow-2xs space-y-3">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center space-x-3">
                                <div class="w-8 h-8 rounded-full bg-[#FCEDEA] text-[#D96F83] flex items-center justify-center font-bold text-xs border border-[#F0DAD6]">
                                    {{ strtoupper(substr($rev->user?->full_name ?? 'K', 0, 1)) }}
                                </div>
                                <div>
                                    <p class="font-bold text-xs text-[#594743]">{{ $rev->user?->full_name ?? 'Khách hàng MayFlower' }}</p>
                                    <p class="text-[10px] text-[#9A8580]">{{ $rev->created_at->format('d/m/Y') }} &bull; Đã mua hàng</p>
                                </div>
                            </div>
                            <!-- Stars -->
                            <div class="flex text-amber-400 text-xs">
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="fa-{{ $i <= $rev->rating ? 'solid' : 'regular' }} fa-star"></i>
                                @endfor
                            </div>
                        </div>

                        <!-- Comment -->
                        <p class="text-xs text-[#594743] leading-relaxed">
                            {{ $rev->comment }}
                        </p>

                        <!-- Attached Photo if uploaded via Storage -->
                        @if($rev->image)
                            <div class="pt-2">
                                <a href="{{ $rev->image }}" target="_blank" class="inline-block">
                                    <img src="{{ $rev->image }}" alt="Ảnh đánh giá" class="w-20 h-20 rounded-xl object-cover border border-[#F0DAD6] shadow-2xs hover:opacity-90 transition">
                                </a>
                            </div>
                        @endif

                        <!-- Seller Reply if shop replied -->
                        @if($rev->seller_reply)
                            <div class="bg-[#FCEDEA]/60 p-3.5 rounded-xl border border-[#F0DAD6] text-xs">
                                <span class="font-bold text-[#DF7788] block text-[11px] mb-0.5">
                                    <i class="fa-solid fa-reply mr-1"></i> Phản hồi từ Tiệm hoa MayFlower:
                                </span>
                                <p class="text-[#594743] leading-relaxed">{{ $rev->seller_reply }}</p>
                            </div>
                        @endif
                    </div>
                @empty
                    <div class="text-center py-8 text-xs text-[#9A8580]">
                        Chưa có đánh giá nào cho mẫu hoa này. Hãy là người đầu tiên để lại nhận xét!
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Related Products ("Mẫu hoa cùng chủ đề") -->
    @if(isset($relatedProducts) && $relatedProducts->isNotEmpty())
        <section class="mb-12">
            <div class="flex items-center justify-between mb-6 pb-2 border-b border-[#F0DAD6]">
                <h2 class="text-xl sm:text-2xl font-bold text-[#594743] font-serif-luxury flex items-center gap-2">
                    <i class="fa-solid fa-heart text-[#DF7788]"></i> Mẫu hoa cùng chủ đề
                </h2>
                <a href="{{ route('home', ['category' => $product->category->slug]) }}" class="text-xs font-bold text-[#DF7788] hover:underline">
                    Xem tất cả <i class="fa-solid fa-arrow-right text-[10px]"></i>
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($relatedProducts as $rel)
                    <div class="card-premium overflow-hidden flex flex-col group">
                        <div class="relative h-56 bg-[#FCEDEA] overflow-hidden">
                            <img src="{{ $rel->image }}" alt="{{ $rel->name }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                            <!-- Wishlist button -->
                            <button type="button"
                                    onclick="toggleWishlist({id: {{ $rel->id }}, name: '{{ addslashes($rel->name) }}', price: {{ $rel->price }}, image: '{{ $rel->image }}', slug: '{{ $rel->slug }}'})"
                                    data-product-id="{{ $rel->id }}"
                                    class="btn-wishlist-toggle absolute top-3 right-3 w-8 h-8 rounded-full bg-white/90 backdrop-blur-xs flex items-center justify-center shadow-xs transition hover:scale-110">
                                <i class="fa-regular fa-heart text-[#9A8580]"></i>
                            </button>
                        </div>
                        <div class="p-4 flex-1 flex flex-col justify-between text-center">
                            <div>
                                <h3 class="font-bold text-[#594743] text-sm mb-1 hover:text-[#DF7788] transition line-clamp-1">
                                    <a href="{{ route('products.show', $rel->slug) }}">{{ $rel->name }}</a>
                                </h3>
                                <p class="text-sm font-black text-[#D96F83] mb-3">
                                    {{ number_format($rel->price, 0, ',', '.') }}đ
                                </p>
                            </div>
                            <div class="grid grid-cols-2 gap-2 pt-2 border-t border-[#F0DAD6]">
                                <a href="{{ route('products.show', $rel->slug) }}" class="btn-luxury-outline text-[11px] py-1.5 block">
                                    Xem chi tiết
                                </a>
                                <form action="{{ route('cart.store') }}" method="POST" class="ajax-add-to-cart">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $rel->id }}">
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
    @endif
</div>

<script>
    function changeImage(url) {
        if (!url) return;
        document.getElementById('main-product-img').src = url;
    }

    function selectVariant(id, price, stock) {
        document.getElementById('selected-variant-id').value = id;
        document.getElementById('display-price').innerText = new Intl.NumberFormat('vi-VN').format(price);
        document.querySelectorAll('.variant-btn').forEach(btn => {
            if (parseInt(btn.getAttribute('data-id')) === id) {
                btn.className = "variant-btn p-3 rounded-2xl border text-center transition border-[#DF7788] bg-[#FCEDEA] font-bold text-[#D96F83]";
            } else {
                btn.className = "variant-btn p-3 rounded-2xl border text-center transition border-[#F0DAD6] bg-white text-[#594743] hover:border-[#E99AA5]";
            }
        });
    }

    function incrementQty() {
        const input = document.getElementById('quantity-input');
        input.value = (parseInt(input.value) || 1) + 1;
    }

    function decrementQty() {
        const input = document.getElementById('quantity-input');
        let val = parseInt(input.value) || 1;
        if (val > 1) input.value = val - 1;
    }

    document.addEventListener('DOMContentLoaded', function () {
        const reviewForm = document.getElementById('review-form');
        if (!reviewForm) return;

        reviewForm.addEventListener('submit', async function (e) {
            e.preventDefault();
            const submitBtn = reviewForm.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin mr-1"></i> Đang gửi...';

            try {
                const res = await fetch(reviewForm.action, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: new FormData(reviewForm)
                });
                const data = await res.json();

                if (!res.ok || !data.success) {
                    const firstErr = data.errors ? Object.values(data.errors)[0][0] : (data.message || 'Không thể gửi đánh giá.');
                    if (window.showToast) window.showToast(firstErr);
                    return;
                }

                const r = data.review;
                let starsHtml = '';
                for (let i = 1; i <= 5; i++) {
                    starsHtml += `<i class="fa-${i <= r.rating ? 'solid' : 'regular'} fa-star"></i>`;
                }
                const imgHtml = r.image
                    ? `<div class="pt-2"><a href="${r.image}" target="_blank" class="inline-block"><img src="${r.image}" alt="Ảnh đánh giá" class="w-20 h-20 rounded-xl object-cover border border-[#F0DAD6] shadow-2xs hover:opacity-90 transition"></a></div>`
                    : '';
                const replyHtml = r.seller_reply
                    ? `<div class="bg-[#FCEDEA]/60 p-3.5 rounded-xl border border-[#F0DAD6] text-xs"><span class="font-bold text-[#DF7788] block text-[11px] mb-0.5"><i class="fa-solid fa-reply mr-1"></i> Phản hồi từ Tiệm hoa MayFlower:</span><p class="text-[#594743] leading-relaxed">${escapeHtml(r.seller_reply)}</p></div>`
                    : '';

                const cardHtml = `
                    <div id="review-card-${r.id}" class="p-5 bg-white rounded-2xl border border-[#F0DAD6] shadow-2xs space-y-3">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center space-x-3">
                                <div class="w-8 h-8 rounded-full bg-[#FCEDEA] text-[#D96F83] flex items-center justify-center font-bold text-xs border border-[#F0DAD6]">${escapeHtml(r.user_initial)}</div>
                                <div>
                                    <p class="font-bold text-xs text-[#594743]">${escapeHtml(r.user_name)}</p>
                                    <p class="text-[10px] text-[#9A8580]">${r.created_at} &bull; Đã mua hàng</p>
                                </div>
                            </div>
                            <div class="flex text-amber-400 text-xs">${starsHtml}</div>
                        </div>
                        <p class="text-xs text-[#594743] leading-relaxed">${escapeHtml(r.comment)}</p>
                        ${imgHtml}
                        ${replyHtml}
                    </div>
                `;

                const stream = document.getElementById('reviews-stream');
                if (stream) {
                    const existing = document.getElementById('review-card-' + r.id);
                    if (existing) {
                        existing.outerHTML = cardHtml;
                    } else {
                        const emptyMsg = stream.querySelector('.text-center');
                        if (emptyMsg && stream.children.length === 1) stream.innerHTML = '';
                        stream.insertAdjacentHTML('afterbegin', cardHtml);
                    }
                }

                const avgEl = document.getElementById('review-avg-rating');
                const cntEl = document.getElementById('review-total-count');
                if (avgEl) avgEl.textContent = data.avg_rating + ' / 5.0';
                if (cntEl) cntEl.textContent = `(${data.review_count} lượt đánh giá)`;

                reviewForm.reset();
                if (window.showToast) window.showToast(data.message);
            } catch (err) {
                reviewForm.submit();
            } finally {
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalText;
            }
        });
    });
</script>
@endsection
