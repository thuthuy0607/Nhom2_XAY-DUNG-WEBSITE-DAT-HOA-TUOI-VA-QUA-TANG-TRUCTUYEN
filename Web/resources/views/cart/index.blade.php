@extends('layouts.app', ['title' => 'Giỏ hoa của bạn'])

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-6">
        <h1 class="text-2xl font-extrabold text-[#594743] flex items-center gap-2 font-serif-title">
            <i class="fa-solid fa-bag-shopping text-[#DF7788]"></i> Giỏ hàng hoa tươi & quà tặng (FR-005)
        </h1>
        <p class="text-xs text-[#9A8580]">Xem lại các bó hoa và quà tặng trước khi nhập thông tin người nhận</p>
    </div>

    @if(!$cart || $cart->items->isEmpty())
        <div class="bg-white rounded-2xl border border-[#F0DAD6] shadow-xs p-12 text-center">
            <div class="w-20 h-20 bg-[#FCEDEA] text-[#DF7788] rounded-full flex items-center justify-center mx-auto mb-4 text-3xl">
                <i class="fa-solid fa-spa"></i>
            </div>
            <h2 class="text-base font-bold text-[#594743] mb-1">Giỏ hàng hoa tươi của bạn đang trống</h2>
            <p class="text-xs text-[#9A8580] mb-6">Hãy chọn một bó hoa tươi thắm để trao gửi yêu thương đến người thân nhé!</p>
            <a href="{{ route('home') }}" class="inline-block px-6 py-3 bg-[#DF7788] text-white rounded-full text-xs font-bold hover:bg-[#D96F83] transition shadow-xs">
                Chọn mẫu hoa ngay
            </a>
        </div>
    @else
        <div id="cart-content-wrapper">
        {{-- === THÔNG BÁO FREESHIP === --}}
        <div id="freeship-banner" class="{{ ($subtotal ?? 0) >= 300000 ? 'bg-[#E8F5E9] border-[#A5D6A7] text-[#2E7D32]' : 'bg-[#FFF8E1] border-[#FFE082] text-[#8D6E63]' }} border rounded-xl p-4 mb-6 flex items-start gap-3">
            @if(($subtotal ?? 0) >= 300000)
                <i class="fa-solid fa-gift text-lg mt-0.5"></i>
                <div>
                    <p class="text-sm font-bold">🎉 Đơn hàng đủ điều kiện MIỄN PHÍ GIAO HÀNG!</p>
                    <p class="text-xs opacity-80 mt-1">Mã <strong>FREESHIP</strong> sẽ được tự động áp dụng khi thanh toán — không cần nhập thủ công</p>
                </div>
            @else
                <i class="fa-solid fa-truck text-lg mt-0.5"></i>
                <div>
                    <p class="text-sm font-bold">🛒 Thêm thêm <strong>{{ number_format(max(0, 300000 - ($subtotal ?? 0)), 0, ',', '.') }}đ</strong> để được miễn phí giao hàng!</p>
                    <p class="text-xs opacity-80 mt-1">Đơn từ {{ number_format(300000, 0, ',', '.') }}đ — sử dụng mã <strong>FREESHIP</strong></p>
                </div>
            @endif
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Items (2 cols) -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-2xl border border-[#F0DAD6] shadow-xs overflow-hidden">
                    <div class="p-4 bg-[#FCEDEA] border-b border-[#F0DAD6] flex justify-between items-center text-xs font-bold text-[#594743] uppercase tracking-wider">
                        <span>Sản phẩm</span>
                        <span>Thành tiền</span>
                    </div>

                    <div class="divide-y divide-[#F0DAD6]" id="cart-items-list">
                        @foreach($cart->items as $item)
                            @php
                                $isUnavailable = !$item->product || $item->product->trashed() || $item->product->status !== 'active';
                            @endphp
                            <div id="cart-item-{{ $item->id }}" class="p-4 sm:p-5 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 {{ $isUnavailable ? 'bg-rose-50/30' : '' }}">
                                <div class="flex items-center space-x-4">
                                    <img src="{{ $item->product?->image ?: 'https://images.unsplash.com/photo-1561181286-d3fee7d55364?w=200&auto=format&fit=crop&q=80' }}"
                                         class="w-16 h-16 object-cover rounded-xl border border-[#F0DAD6] flex-shrink-0 {{ $isUnavailable ? 'opacity-60 grayscale' : '' }}">
                                    <div>
                                        <h3 class="text-xs font-bold text-[#594743] hover:text-[#DF7788]">
                                            @if(!$isUnavailable)
                                                <a href="{{ route('products.show', $item->product->slug) }}">
                                                    {{ $item->product->name }}
                                                </a>
                                            @elseif($item->product)
                                                <span class="text-[#9A8580] line-through">{{ $item->product->name }}</span>
                                                <span class="ml-1 inline-block text-[10px] font-bold px-2 py-0.5 rounded-full bg-rose-50 text-rose-600 border border-rose-200">
                                                    Sản phẩm đã ngừng kinh doanh
                                                </span>
                                            @else
                                                <span class="text-rose-600">Sản phẩm đã ngừng kinh doanh</span>
                                            @endif
                                        </h3>
                                        @if($item->variant)
                                            <span class="text-[11px] text-[#9A8580] block">Kích thước: <strong>Size {{ $item->variant->size }}</strong></span>
                                        @endif
                                        <span class="text-xs text-[#D96F83] font-semibold mt-1 block">
                                            Đơn giá: {{ number_format($item->variant ? $item->variant->price : ($item->product?->price ?? 0), 0, ',', '.') }} đ
                                        </span>
                                    </div>
                                </div>

                                <div class="flex items-center justify-between sm:justify-end w-full sm:w-auto space-x-6">
                                    <!-- Quantity form (AJAX-enhanced) -->
                                    <form action="{{ route('cart.update', $item->id) }}" method="POST" class="ajax-cart-qty-form" data-item-id="{{ $item->id }}">
                                        @csrf
                                        @method('PATCH')
                                        <div class="flex items-center border border-[#F0DAD6] rounded-full bg-[#FFF8F5] overflow-hidden shadow-2xs">
                                            <button type="button" data-action="dec" data-item-id="{{ $item->id }}"
                                                    class="ajax-qty-btn px-3 py-1.5 text-[#594743] hover:bg-[#FCEDEA] text-xs font-bold disabled:opacity-40"
                                                    {{ $item->quantity <= 1 ? 'disabled' : '' }}>-</button>
                                            <span id="cart-qty-{{ $item->id }}" class="px-3 py-1.5 text-xs font-bold text-[#594743]">{{ $item->quantity }}</span>
                                            <button type="button" data-action="inc" data-item-id="{{ $item->id }}"
                                                    class="ajax-qty-btn px-3 py-1.5 text-[#594743] hover:bg-[#FCEDEA] text-xs font-bold">+</button>
                                        </div>
                                    </form>

                                    <!-- Subtotal & remove -->
                                    <div class="text-right">
                                        <div id="cart-item-subtotal-{{ $item->id }}" class="text-xs font-extrabold text-[#D96F83]">
                                            {{ number_format($item->subtotal, 0, ',', '.') }} đ
                                        </div>
                                        <form action="{{ route('cart.destroy', $item->id) }}" method="POST" class="inline ajax-cart-remove-form" data-item-id="{{ $item->id }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-[11px] text-red-400 hover:text-red-600 font-medium mt-1">
                                                <i class="fa-solid fa-trash-can"></i> Xóa
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="mt-4">
                    <a href="{{ route('home') }}" class="text-xs font-bold text-[#DF7788] hover:text-[#D96F83] flex items-center gap-1">
                        <i class="fa-solid fa-arrow-left"></i> Tiếp tục chọn thêm hoa & quà tặng
                    </a>
                </div>
            </div>

            <!-- Summary (1 col) -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-2xl border border-[#F0DAD6] shadow-xs p-6 sticky top-24">
                    <h3 class="font-bold text-[#594743] text-sm pb-3 border-b border-[#F0DAD6] mb-4">Tóm tắt đơn hoa</h3>

                    <div class="space-y-3 text-xs mb-6 text-[#594743]">
                        <div class="flex justify-between">
                            <span class="text-[#9A8580]">Tổng số sản phẩm:</span>
                            <span id="cart-total-qty" class="font-bold text-[#594743]">{{ $cart->total_quantity }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-[#9A8580]">Tạm tính tiền hoa:</span>
                            <span id="cart-subtotal" class="font-bold text-[#594743]">{{ number_format($subtotal, 0, ',', '.') }} đ</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-[#9A8580]">Phí giao hoa tận nơi:</span>
                            <span id="cart-shipping-status" class="text-[#9A8580] italic">
                                @if(($subtotal ?? 0) >= 300000)
                                    <span class="text-green-600 font-bold">MIỄN PHÍ ✓</span>
                                @else
                                    Tính tại bước tiếp theo (35.000đ)
                                @endif
                            </span>
                        </div>
                    </div>

                    <div class="pt-4 border-t border-[#F0DAD6] mb-6 flex justify-between items-baseline">
                        <span class="font-bold text-[#594743] text-xs">Tạm tính:</span>
                        <span id="cart-total" class="text-xl font-black text-[#D96F83]">
                            {{ number_format($subtotal, 0, ',', '.') }} VNĐ
                        </span>
                    </div>

                    <a href="{{ route('checkout.index') }}"
                       class="w-full py-4 bg-[#DF7788] hover:bg-[#D96F83] text-white rounded-full font-extrabold text-xs shadow-sm transition flex items-center justify-center gap-2">
                        Tiến hành đặt hoa <i class="fa-solid fa-arrow-right text-[10px]"></i>
                    </a>
                </div>
            </div>
        </div>
        </div>

        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '{{ csrf_token() }}';
                const formatVnd = (n) => new Intl.NumberFormat('vi-VN').format(Math.round(n));

                function updateCartSummaryUI(data) {
                    const qtyEl = document.getElementById('cart-total-qty');
                    const subEl = document.getElementById('cart-subtotal');
                    const totalEl = document.getElementById('cart-total');
                    const shipEl = document.getElementById('cart-shipping-status');
                    const bannerEl = document.getElementById('freeship-banner');
                    const badgeEl = document.getElementById('cart-badge');

                    if (qtyEl) qtyEl.textContent = data.total_quantity;
                    if (subEl) subEl.textContent = formatVnd(data.subtotal) + ' đ';
                    if (totalEl) totalEl.textContent = formatVnd(data.subtotal) + ' VNĐ';
                    if (shipEl) {
                        shipEl.innerHTML = data.is_eligible_freeship
                            ? '<span class="text-green-600 font-bold">MIỄN PHÍ ✓</span>'
                            : 'Tính tại bước tiếp theo (35.000đ)';
                    }
                    if (bannerEl) {
                        if (data.is_eligible_freeship) {
                            bannerEl.className = 'bg-[#E8F5E9] border border-[#A5D6A7] text-[#2E7D32] rounded-xl p-4 mb-6 flex items-start gap-3';
                            bannerEl.innerHTML = `<i class="fa-solid fa-gift text-lg mt-0.5"></i><div><p class="text-sm font-bold">🎉 Đơn hàng đủ điều kiện MIỄN PHÍ GIAO HÀNG!</p><p class="text-xs opacity-80 mt-1">Mã <strong>FREESHIP</strong> sẽ được tự động áp dụng khi thanh toán — không cần nhập thủ công</p></div>`;
                        } else {
                            bannerEl.className = 'bg-[#FFF8E1] border border-[#FFE082] text-[#8D6E63] rounded-xl p-4 mb-6 flex items-start gap-3';
                            bannerEl.innerHTML = `<i class="fa-solid fa-truck text-lg mt-0.5"></i><div><p class="text-sm font-bold">🛒 Thêm thêm <strong>${formatVnd(data.remaining_for_freeship)}đ</strong> để được miễn phí giao hàng!</p><p class="text-xs opacity-80 mt-1">Đơn từ 300.000đ — sử dụng mã <strong>FREESHIP</strong></p></div>`;
                        }
                    }
                    if (badgeEl) {
                        badgeEl.textContent = data.cart_count;
                        if (data.cart_count > 0) {
                            badgeEl.classList.remove('hidden');
                        } else {
                            badgeEl.classList.add('hidden');
                        }
                    }
                }

                document.querySelectorAll('.ajax-qty-btn').forEach(btn => {
                    btn.addEventListener('click', async function () {
                        const itemId = this.dataset.itemId;
                        const action = this.dataset.action;
                        const qtySpan = document.getElementById('cart-qty-' + itemId);
                        const currentQty = parseInt(qtySpan.textContent) || 1;
                        const nextQty = action === 'inc' ? currentQty + 1 : Math.max(1, currentQty - 1);
                        if (nextQty === currentQty) return;

                        const form = this.closest('form');
                        try {
                            const res = await fetch(form.action, {
                                method: 'PATCH',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'Accept': 'application/json',
                                    'X-CSRF-TOKEN': csrfToken,
                                    'X-Requested-With': 'XMLHttpRequest'
                                },
                                body: JSON.stringify({ quantity: nextQty })
                            });
                            const data = await res.json();
                            if (!res.ok || !data.success) {
                                if (window.showToast) window.showToast(data.error || 'Không thể cập nhật số lượng.');
                                return;
                            }
                            qtySpan.textContent = data.quantity;
                            const decBtn = form.querySelector('[data-action="dec"]');
                            if (decBtn) decBtn.disabled = data.quantity <= 1;
                            const itemSub = document.getElementById('cart-item-subtotal-' + itemId);
                            if (itemSub) itemSub.textContent = formatVnd(data.item_subtotal) + ' đ';
                            updateCartSummaryUI(data);
                            if (window.showToast) window.showToast(data.message);
                        } catch (e) {
                            if (window.showToast) window.showToast('Có lỗi kết nối khi cập nhật giỏ hàng.');
                        }
                    });
                });

                document.querySelectorAll('.ajax-cart-remove-form').forEach(form => {
                    form.addEventListener('submit', async function (e) {
                        e.preventDefault();
                        const itemId = this.dataset.itemId;
                        try {
                            const res = await fetch(this.action, {
                                method: 'DELETE',
                                headers: {
                                    'Accept': 'application/json',
                                    'X-CSRF-TOKEN': csrfToken,
                                    'X-Requested-With': 'XMLHttpRequest'
                                }
                            });
                            const data = await res.json();
                            if (!res.ok || !data.success) {
                                if (window.showToast) window.showToast(data.error || 'Không thể xóa sản phẩm.');
                                return;
                            }
                            const row = document.getElementById('cart-item-' + itemId);
                            if (row) row.remove();
                            updateCartSummaryUI(data);
                            if (window.showToast) window.showToast(data.message);
                            if (data.is_empty) {
                                const wrap = document.getElementById('cart-content-wrapper');
                                if (wrap) {
                                    wrap.innerHTML = `<div class="bg-white rounded-2xl border border-[#F0DAD6] shadow-xs p-12 text-center"><div class="w-20 h-20 bg-[#FCEDEA] text-[#DF7788] rounded-full flex items-center justify-center mx-auto mb-4 text-3xl"><i class="fa-solid fa-spa"></i></div><h2 class="text-base font-bold text-[#594743] mb-1">Giỏ hàng hoa tươi của bạn đang trống</h2><p class="text-xs text-[#9A8580] mb-6">Hãy chọn một bó hoa tươi thắm để trao gửi yêu thương đến người thân nhé!</p><a href="{{ route('home') }}" class="inline-block px-6 py-3 bg-[#DF7788] text-white rounded-full text-xs font-bold hover:bg-[#D96F83] transition shadow-xs">Chọn mẫu hoa ngay</a></div>`;
                                }
                            }
                        } catch (e) {
                            form.submit();
                        }
                    });
                });
            });
        </script>
    @endif
</div>
@endsection
