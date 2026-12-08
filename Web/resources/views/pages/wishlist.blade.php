@extends('layouts.app', ['title' => 'Sản phẩm yêu thích - Bloom & Gift'])

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="mb-8">
        <h1 class="text-2xl sm:text-3xl font-extrabold text-[#594743] font-serif-luxury flex items-center gap-2">
            <i class="fa-solid fa-heart text-[#DF7788]"></i> Danh sách sản phẩm yêu thích (Wishlist)
        </h1>
        <p class="text-xs text-[#9A8580]">Các mẫu hoa và quà tặng bạn đã lưu lại để tham khảo hoặc mua sau</p>
    </div>

    <!-- Wishlist items container -->
    <div id="wishlist-empty" class="bg-white rounded-3xl border border-[#F0DAD6] shadow-xs p-12 text-center hidden">
        <div class="w-20 h-20 bg-[#FCEDEA] text-[#DF7788] rounded-full flex items-center justify-center mx-auto mb-4 text-3xl">
            <i class="fa-regular fa-heart"></i>
        </div>
        <h3 class="text-base font-bold text-[#594743] mb-1">Chưa có sản phẩm nào trong danh sách yêu thích</h3>
        <p class="text-xs text-[#9A8580] mb-6">Hãy bấm vào biểu tượng trái tim ở góc các mẫu hoa bạn yêu thích để lưu lại nhé!</p>
        <a href="{{ route('home') }}" class="btn-luxury-cta px-6 py-3 text-xs inline-block">
            Khám phá các mẫu hoa tươi
        </a>
    </div>

    <div id="wishlist-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6"></div>
</div>

<script>
    function renderWishlistPage() {
        const list = getWishlist();
        const emptyDiv = document.getElementById('wishlist-empty');
        const gridDiv = document.getElementById('wishlist-grid');

        if (list.length === 0) {
            emptyDiv.classList.remove('hidden');
            gridDiv.innerHTML = '';
            return;
        }

        emptyDiv.classList.add('hidden');
        gridDiv.innerHTML = list.map(item => `
            <div class="card-premium overflow-hidden flex flex-col group" id="wishlist-item-${item.id}">
                <div class="relative h-60 bg-[#FCEDEA] overflow-hidden">
                    <img src="${item.image}" alt="${item.name}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    <button type="button" onclick="removeFromWishlist(${item.id})"
                            class="absolute top-3 right-3 w-8 h-8 rounded-full bg-white/90 shadow-xs flex items-center justify-center text-red-500 hover:scale-110 transition"
                            title="Xóa khỏi yêu thích">
                        <i class="fa-solid fa-trash-can text-xs"></i>
                    </button>
                </div>
                <div class="p-4 flex-1 flex flex-col justify-between text-center">
                    <div>
                        <h3 class="font-bold text-[#594743] text-sm mb-1 hover:text-[#DF7788] transition line-clamp-1">
                            <a href="/products/${item.slug}">${item.name}</a>
                        </h3>
                        <p class="text-sm font-black text-[#D96F83] mb-3">
                            ${new Intl.NumberFormat('vi-VN').format(item.price)}đ
                        </p>
                    </div>
                    <div class="grid grid-cols-2 gap-2 pt-2 border-t border-[#F0DAD6]">
                        <a href="/products/${item.slug}" class="btn-luxury-outline text-[11px] py-1.5 block">
                            Chi tiết
                        </a>
                        <form action="{{ route('cart.store') }}" method="POST">
                            @csrf
                            <input type="hidden" name="product_id" value="${item.id}">
                            <input type="hidden" name="quantity" value="1">
                            <button type="submit" class="w-full btn-luxury-cta text-[11px] py-1.5 block">
                                Mua ngay
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        `).join('');
    }

    function removeFromWishlist(id) {
        let list = getWishlist();
        list = list.filter(item => item.id !== id);
        localStorage.setItem('bloom_wishlist', JSON.stringify(list));
        updateWishlistBadge();
        renderWishlistPage();
        showToast('Đã xóa sản phẩm khỏi danh sách yêu thích.');
    }

    document.addEventListener('DOMContentLoaded', renderWishlistPage);
</script>
@endsection
