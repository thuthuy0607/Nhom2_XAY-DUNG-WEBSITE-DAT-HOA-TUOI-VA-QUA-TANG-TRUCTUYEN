
@extends('layouts.app', ['title' => 'Xác nhận thông tin giao hoa'])

@section('content')

@php
    // Giá trị mặc định
    $freeShipCode = $freeShipCode ?? 'FREESHIP';
    $freeShipThreshold = $freeShipThreshold ?? 300000;
    $shippingFee = $shippingFee ?? 35000;
    $subtotal = $subtotal ?? 0;

    $isEligibleFreeShip = $isEligibleFreeShip
        ?? ($subtotal >= $freeShipThreshold);

    $deliveryTimeSlots = $deliveryTimeSlots ?? [
        '08:00 - 10:00',
        '10:00 - 12:00',
        '13:00 - 15:00',
        '15:00 - 17:00',
        '17:00 - 19:00',
    ];

    $discountAmount = $discountAmount ?? 0;
    $promotion = $promotion ?? null;
    $availablePromotions = $availablePromotions ?? collect();

    $actualShippingFee = $isEligibleFreeShip ? 0 : $shippingFee;
    $total = max(0, $subtotal + $actualShippingFee - $discountAmount);
@endphp

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    <!-- HEADER -->
    <div class="mb-6">
        <h1 class="text-2xl font-extrabold text-[#594743] flex items-center gap-2 font-serif-title">
            <i class="fa-solid fa-gift text-[#DF7788]"></i>
            Đặt hoa & Gửi lời chúc (FR-006)
        </h1>
        <p class="text-xs text-[#9A8580] mt-1">
            Vui lòng cung cấp thông tin người nhận, thời gian giao và lời chúc thiệp.
        </p>
    </div>

    <!-- FREESHIP -->
    @if($isEligibleFreeShip)
        <div class="bg-[#E8F5E9] border border-[#A5D6A7] text-[#2E7D32] rounded-xl p-4 mb-6">
            <p class="text-sm font-bold">
                🎉 Đơn hàng đủ điều kiện MIỄN PHÍ GIAO HÀNG!
            </p>
            <p class="text-xs mt-1">
                Mã <strong>{{ $freeShipCode }}</strong> đã đủ điều kiện áp dụng.
            </p>
        </div>
    @else
        <div class="bg-[#FFF8E1] border border-[#FFE082] text-[#8D6D63] rounded-xl p-4 mb-6">
            <p class="text-sm font-bold">
                🛒 Thêm
                <strong>
                    {{ number_format(max(0, $freeShipThreshold - $subtotal), 0, ',', '.') }}đ
                </strong>
                để được miễn phí giao hàng!
            </p>
            <p class="text-xs mt-1">
                Đơn từ {{ number_format($freeShipThreshold, 0, ',', '.') }}đ.
                Mã <strong>{{ $freeShipCode }}</strong>
            </p>
        </div>
    @endif

    <!-- VALIDATION ERRORS -->
    @if($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-600 rounded-xl p-4 mb-6">
            <p class="font-bold text-sm mb-2">Vui lòng kiểm tra lại thông tin:</p>
            <ul class="list-disc pl-5 text-xs space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('checkout.placeOrder') }}"
          method="POST"
          id="checkout-form">

        @csrf

        <input type="hidden"
               name="idempotency_key"
               value="{{ old('idempotency_key', (string) \Illuminate\Support\Str::uuid()) }}">

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

            <!-- LEFT: CUSTOMER INFORMATION -->
            <div class="lg:col-span-2 space-y-6">

                <!-- 1. SENDER -->
                <div class="bg-white rounded-2xl border border-[#F0DAD6] shadow-sm p-6 sm:p-8">

                    <h2 class="text-sm font-bold text-[#594743] mb-5 flex items-center gap-2">
                        <i class="fa-solid fa-user text-[#DF7788]"></i>
                        1. Thông tin người đặt hoa
                    </h2>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                        <div>
                            <label class="block text-xs font-bold text-[#594743] mb-2">
                                Họ tên người đặt *
                            </label>
                            <input type="text"
                                   name="sender_name"
                                   required
                                   maxlength="150"
                                   value="{{ old('sender_name', auth()->user()?->full_name ?? '') }}"
                                   placeholder="Nhập họ tên người đặt"
                                   class="w-full text-xs border border-[#F0DAD6] rounded-xl p-3 bg-[#FFF8F5] text-[#594743] focus:border-[#E99AA5] focus:ring-[#FCEDEA]">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-[#594743] mb-2">
                                Số điện thoại người đặt *
                            </label>
                            <input type="tel"
                                   name="sender_phone"
                                   required
                                   maxlength="20"
                                   value="{{ old('sender_phone', auth()->user()?->phone ?? '') }}"
                                   placeholder="VD: 0901234567"
                                   class="w-full text-xs border border-[#F0DAD6] rounded-xl p-3 bg-[#FFF8F5] text-[#594743] focus:border-[#E99AA5]">
                        </div>

                    </div>
                </div>

                <!-- 2. RECIPIENT -->
                <div class="bg-white rounded-2xl border border-[#F0DAD6] shadow-sm p-6 sm:p-8">

                    <h2 class="text-sm font-bold text-[#594743] mb-5 flex items-center gap-2">
                        <i class="fa-solid fa-location-dot text-[#DF7788]"></i>
                        2. Thông tin người nhận hoa
                    </h2>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                        <div>
                            <label class="block text-xs font-bold text-[#594743] mb-2">
                                Tên người nhận *
                            </label>
                            <input type="text"
                                   name="recipient_name"
                                   required
                                   maxlength="150"
                                   value="{{ old('recipient_name', $defaultAddress?->recipient_name ?? '') }}"
                                   placeholder="Tên người nhận"
                                   class="w-full text-xs border border-[#F0DAD6] rounded-xl p-3 bg-[#FFF8F5] text-[#594743]">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-[#594743] mb-2">
                                SĐT người nhận *
                            </label>
                            <input type="tel"
                                   name="recipient_phone"
                                   required
                                   maxlength="20"
                                   value="{{ old('recipient_phone', $defaultAddress?->phone ?? '') }}"
                                   placeholder="Số điện thoại người nhận"
                                   class="w-full text-xs border border-[#F0DAD6] rounded-xl p-3 bg-[#FFF8F5] text-[#594743]">
                        </div>

                        <div class="sm:col-span-2">
                            <label class="block text-xs font-bold text-[#594743] mb-2">
                                Địa chỉ giao hoa chi tiết *
                            </label>
                            <input type="text"
                                   name="delivery_address"
                                   required
                                   maxlength="500"
                                   value="{{ old('delivery_address', $defaultAddress?->address ?? '') }}"
                                   placeholder="Số nhà, đường, phường/xã, tỉnh/thành phố"
                                   class="w-full text-xs border border-[#F0DAD6] rounded-xl p-3 bg-[#FFF8F5] text-[#594743]">
                        </div>

                        <!-- MAP -->
                        <div class="sm:col-span-2 pt-3">
                            @include('partials.delivery-map-picker', [
                                'mapId' => 'checkoutPickerMap',
                                'initialLat' => $defaultAddress?->latitude,
                                'initialLng' => $defaultAddress?->longitude,
                                'prefillAddress' => $defaultAddress?->address,
                            ])
                        </div>
                    </div>
                </div>

                <!-- 3. DELIVERY TIME AND CARD -->
                <div class="bg-white rounded-2xl border border-[#F0DAD6] shadow-sm p-6 sm:p-8">

                    <h2 class="text-sm font-bold text-[#594743] mb-5 flex items-center gap-2">
                        <i class="fa-solid fa-calendar-day text-[#DF7788]"></i>
                        3. Thời gian giao & Lời chúc
                    </h2>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-5">

                        <div>
                            <label class="block text-xs font-bold text-[#594743] mb-2">
                                Ngày giao hoa *
                            </label>

                            <input type="date"
                                   name="delivery_date"
                                   required
                                   min="{{ date('Y-m-d') }}"
                                   value="{{ old('delivery_date', date('Y-m-d', strtotime('+1 day'))) }}"
                                   class="w-full text-xs border border-[#F0DAD6] rounded-xl p-3 bg-[#FFF8F5] text-[#594743]">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-[#594743] mb-2">
                                Khung giờ giao *
                            </label>

                            <select name="delivery_time"
                                    required
                                    class="w-full text-xs border border-[#F0DAD6] rounded-xl p-3 bg-[#FFF8F5] text-[#594743]">

                                @foreach($deliveryTimeSlots as $slot)
                                    <option value="{{ $slot }}"
                                        {{ old('delivery_time', '17:00 - 19:00') == $slot ? 'selected' : '' }}>
                                        {{ $slot }}
                                    </option>
                                @endforeach

                            </select>
                        </div>

                    </div>

                    <div class="space-y-4">

                        <div>
                            <label class="block text-xs font-bold text-[#594743] mb-2">
                                💌 Lời chúc in trên thiệp (Miễn phí)
                            </label>

                            <textarea name="card_message"
                                      rows="4"
                                      maxlength="1000"
                                      placeholder="Viết lời chúc dành tặng người nhận..."
                                      class="w-full text-xs border border-[#F0DAD6] rounded-xl p-3 bg-[#FFF8F5] text-[#594743]">{{ old('card_message') }}</textarea>

                            <p class="text-[10px] text-[#9A8580] mt-1">
                                Lời chúc sẽ được in kèm thiệp cùng bó hoa.
                            </p>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-[#594743] mb-2">
                                Ghi chú cho shipper
                            </label>

                            <input type="text"
                                   name="note"
                                   maxlength="500"
                                   value="{{ old('note') }}"
                                   placeholder="VD: Gọi trước khi giao, giao tại quầy lễ tân..."
                                   class="w-full text-xs border border-[#F0DAD6] rounded-xl p-3 bg-[#FFF8F5] text-[#594743]">
                        </div>

                    </div>
                </div>

                <!-- 4. PAYMENT -->
                <div class="bg-white rounded-2xl border border-[#F0DAD6] shadow-sm p-6 sm:p-8">

                    <h2 class="text-sm font-bold text-[#594743] mb-5 flex items-center gap-2">
                        <i class="fa-solid fa-credit-card text-[#DF7788]"></i>
                        4. Phương thức thanh toán
                    </h2>

                    <div class="space-y-3">

                        <label class="border-2 border-[#DF7788] rounded-2xl p-4 cursor-pointer flex items-center justify-between bg-[#FCEDEA]/60">
                            <div class="flex items-center gap-3">
                                <input type="radio"
                                       name="payment_method"
                                       value="COD"
                                       {{ old('payment_method', 'COD') == 'COD' ? 'checked' : '' }}
                                       required>
                                <div>
                                    <span class="block text-xs font-bold text-[#594743]">
                                        COD - Thanh toán khi nhận hoa
                                    </span>
                                    <span class="block text-[11px] text-[#9A8580]">
                                        Thanh toán tiền mặt khi nhận hàng.
                                    </span>
                                </div>
                            </div>
                            <i class="fa-solid fa-money-bill-wave text-[#DF7788] text-xl"></i>
                        </label>

                        <label class="border-2 border-[#F0DAD6] rounded-2xl p-4 cursor-pointer flex items-center justify-between hover:border-[#E99AA5]">
                            <div class="flex items-center gap-3">
                                <input type="radio"
                                       name="payment_method"
                                       value="Bank Transfer"
                                       {{ old('payment_method') == 'Bank Transfer' ? 'checked' : '' }}>
                                <div>
                                    <span class="block text-xs font-bold text-[#594743]">
                                        Chuyển khoản ngân hàng
                                    </span>
                                    <span class="block text-[11px] text-[#9A8580]">
                                        Thanh toán qua tài khoản ngân hàng.
                                    </span>
                                </div>
                            </div>
                            <i class="fa-solid fa-qrcode text-[#D96F83] text-xl"></i>
                        </label>

                        <label class="border-2 border-[#F0DAD6] rounded-2xl p-4 cursor-pointer flex items-center justify-between hover:border-[#E99AA5]">
                            <div class="flex items-center gap-3">
                                <input type="radio"
                                       name="payment_method"
                                       value="Payment Gateway"
                                       {{ old('payment_method') == 'Payment Gateway' ? 'checked' : '' }}>
                                <div>
                                    <span class="block text-xs font-bold text-[#594743]">
                                        Cổng thanh toán trực tuyến
                                    </span>
                                    <span class="block text-[11px] text-[#9A8580]">
                                        VNPay / Ví điện tử nếu được tích hợp.
                                    </span>
                                </div>
                            </div>
                            <i class="fa-solid fa-credit-card text-[#E99AA5] text-xl"></i>
                        </label>

                    </div>
                </div>

            </div>

            <!-- RIGHT: ORDER SUMMARY -->
            <div class="lg:col-span-1">

                <div class="bg-white rounded-2xl border border-[#F0DAD6] shadow-sm p-6 sticky top-24">

                    <h2 class="font-bold text-[#594743] text-sm pb-4 border-b border-[#F0DAD6] mb-4">
                        <i class="fa-solid fa-receipt text-[#DF7788]"></i>
                        Tóm tắt đơn hàng
                    </h2>

                    @if(isset($cart) && $cart && $cart->items->isNotEmpty())

                        <div class="space-y-4 mb-5">

                            @foreach($cart->items as $item)

                                <div class="flex items-center gap-3">

                                    <img src="{{ $item->product?->image ?: 'https://images.unsplash.com/photo-1561181286-d3fee7d55364?w=100' }}"
                                         alt="{{ $item->product?->name ?? 'Sản phẩm' }}"
                                         class="w-14 h-14 rounded-xl object-cover border border-[#F0DAD6]">

                                    <div class="flex-1 min-w-0">
                                        <p class="text-xs font-bold text-[#594743] truncate">
                                            {{ $item->product?->name ?? 'Sản phẩm đã ngừng kinh doanh' }}
                                        </p>
                                        <p class="text-[11px] text-[#9A8580]">
                                            Số lượng: {{ $item->quantity }}
                                        </p>
                                    </div>

                                    <span class="text-xs font-bold text-[#D96F83] whitespace-nowrap">
                                        {{ number_format($item->subtotal, 0, ',', '.') }}đ
                                    </span>

                                </div>

                            @endforeach

                        </div>

                    @endif

                    <!-- MÃ GIẢM GIÁ (form nằm ngoài #checkout-form, liên kết qua thuộc tính form="") -->
                    <div class="mb-5 pb-5 border-b border-[#F0DAD6]"
                         id="coupon-live"
                         data-url="{{ route('checkout.coupons') }}"
                         data-applied="{{ $promotion && $discountAmount > 0 ? $promotion->code . ':' . (int) round($discountAmount) : '' }}">
                        <label for="coupon_code" class="block text-xs font-bold text-[#594743] mb-2">
                            <i class="fa-solid fa-ticket text-[#DF7788]"></i>
                            Mã giảm giá
                        </label>

                        @if($promotion && $discountAmount > 0)
                            <div class="flex items-center justify-between gap-2 bg-green-50 border border-green-200 rounded-xl px-3 py-2">
                                <div class="min-w-0">
                                    <p class="text-xs font-extrabold text-green-700 truncate">{{ $promotion->code }}</p>
                                    <p class="text-[11px] text-green-600">
                                        Giảm {{ number_format($discountAmount, 0, ',', '.') }}đ
                                    </p>
                                </div>
                                <button type="submit"
                                        form="coupon-remove-form"
                                        class="text-[11px] font-bold text-[#D96F83] hover:underline whitespace-nowrap">
                                    Gỡ mã
                                </button>
                            </div>
                        @else
                            <div class="flex gap-2">
                                <input type="text"
                                       id="coupon_code"
                                       name="coupon_code"
                                       form="coupon-apply-form"
                                       maxlength="50"
                                       autocomplete="off"
                                       placeholder="Nhập mã của cửa hàng"
                                       class="flex-1 min-w-0 px-3 py-2 text-xs uppercase rounded-xl border border-[#F0DAD6] focus:outline-none focus:ring-2 focus:ring-[#DF7788]/40">
                                <button type="submit"
                                        form="coupon-apply-form"
                                        class="px-4 py-2 bg-[#DF7788] hover:bg-[#D96F83] text-white rounded-xl text-xs font-bold transition whitespace-nowrap">
                                    Áp dụng
                                </button>
                            </div>

                            <div id="coupon-list">
                                @include('checkout._coupon_list')
                            </div>
                        @endif
                    </div>

                    <div class="space-y-3 text-xs text-[#594743] border-t border-[#F0DAD6] pt-4">

                        <div class="flex justify-between">
                            <span class="text-[#9A8580]">Tạm tính sản phẩm</span>
                            <strong>
                                {{ number_format($subtotal, 0, ',', '.') }}đ
                            </strong>
                        </div>

                        <div class="flex justify-between">
                            <span class="text-[#9A8580]">Phí giao hàng</span>

                            @if($isEligibleFreeShip)
                                <strong class="text-green-600">MIỄN PHÍ</strong>
                            @else
                                <strong>
                                    {{ number_format($shippingFee, 0, ',', '.') }}đ
                                </strong>
                            @endif
                        </div>

                        @if($isEligibleFreeShip)
                            <div class="flex justify-between">
                                <span class="text-[#9A8580]">Mã miễn phí vận chuyển</span>
                                <strong class="text-green-600">{{ $freeShipCode }}</strong>
                            </div>
                        @endif

                        @if($promotion && $discountAmount > 0)
                            <div class="flex justify-between">
                                <span class="text-[#9A8580]">Giảm giá ({{ $promotion->code }})</span>
                                <strong class="text-green-600">
                                    -{{ number_format($discountAmount, 0, ',', '.') }}đ
                                </strong>
                            </div>
                        @endif

                    </div>

                    <div class="border-t border-[#F0DAD6] mt-5 pt-5">

                        <div class="flex justify-between items-center">
                            <span class="font-bold text-[#594743] text-sm">
                                Tổng thanh toán
                            </span>

                            <span class="text-xl font-black text-[#D96F83]">
                                {{ number_format($total, 0, ',', '.') }}đ
                            </span>
                        </div>

                        <p class="text-[10px] text-[#9A8580] mt-2">
                            Đã bao gồm phí giao hàng nếu có.
                        </p>

                    </div>

                    <button type="submit"
                            id="submit-order"
                            class="w-full mt-6 py-4 bg-[#DF7788] hover:bg-[#D96F83] text-white rounded-full font-extrabold text-xs shadow-sm transition flex items-center justify-center gap-2">

                        <i class="fa-solid fa-heart"></i>
                        XÁC NHẬN ĐẶT HOA

                    </button>

                    <p class="text-center text-[10px] text-[#9A8580] mt-3">
                        <i class="fa-solid fa-shield-heart text-[#DF7788]"></i>
                        Thông tin đơn hàng được bảo mật.
                    </p>

                    <a href="{{ route('cart.index') }}"
                       class="block text-center text-xs font-bold text-[#DF7788] hover:text-[#D96F83] mt-4">
                        <i class="fa-solid fa-arrow-left"></i>
                        Quay lại giỏ hàng
                    </a>

                </div>
            </div>

        </div>

    </form>

    {{-- Form mã giảm giá: đặt NGOÀI form đặt hàng để tránh lồng form --}}
    <form id="coupon-apply-form" action="{{ route('checkout.applyCoupon') }}" method="POST" class="hidden">
        @csrf
    </form>
    <form id="coupon-remove-form" action="{{ route('checkout.removeCoupon') }}" method="POST" class="hidden">
        @csrf
        @method('DELETE')
    </form>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    // Bấm vào mã của shop -> điền vào ô nhập và áp dụng luôn (delegation vì danh sách được làm mới tự động)
    document.addEventListener('click', function (e) {
        const btn = e.target.closest('.coupon-pick');
        if (!btn || btn.disabled) return;
        const input = document.getElementById('coupon_code');
        const applyForm = document.getElementById('coupon-apply-form');
        if (!input || !applyForm) return;
        input.value = btn.dataset.code;
        applyForm.requestSubmit();
    });

    // Giữ lại thông tin đã nhập khi khách bấm Áp dụng/Gỡ mã (trang sẽ tải lại)
    (function keepFormData() {
        const mainForm = document.getElementById('checkout-form');
        if (!mainForm) return;
        const KEY = 'checkout_form_draft';
        const fields = () => Array.from(mainForm.elements).filter(el =>
            el.name && !['_token', 'idempotency_key'].includes(el.name) && el.type !== 'submit' && el.type !== 'file');

        try {
            const saved = JSON.parse(sessionStorage.getItem(KEY) || 'null');
            if (saved) {
                fields().forEach(el => {
                    if (!(el.name in saved)) return;
                    if (el.type === 'radio') el.checked = (el.value === saved[el.name]);
                    else if (el.type === 'checkbox') el.checked = !!saved[el.name];
                    else el.value = saved[el.name];
                });
                sessionStorage.removeItem(KEY);
            }
        } catch (e) {}

        function saveDraft() {
            const data = {};
            fields().forEach(el => {
                if (el.type === 'radio') { if (el.checked) data[el.name] = el.value; }
                else if (el.type === 'checkbox') data[el.name] = el.checked;
                else data[el.name] = el.value;
            });
            try { sessionStorage.setItem(KEY, JSON.stringify(data)); } catch (e) {}
        }
        window.saveCheckoutDraft = saveDraft;

        ['coupon-apply-form', 'coupon-remove-form'].forEach(id => {
            const f = document.getElementById(id);
            if (f) f.addEventListener('submit', saveDraft);
        });
    })();

    // Tự cập nhật mã giảm giá khi shop thêm/sửa/tắt mã (không cần khách tải lại trang)
    (function liveCoupons() {
        const wrap = document.getElementById('coupon-live');
        if (!wrap) return;
        const INTERVAL = 15000; // 15 giây
        let busy = false;

        async function refresh() {
            if (busy || document.hidden) return;
            busy = true;
            try {
                const res = await fetch(wrap.dataset.url, {
                    headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                    credentials: 'same-origin',
                    cache: 'no-store',
                });
                if (!res.ok) return;
                const data = await res.json();

                // Mã đang áp dụng bị đổi/tắt/hết hạn -> tải lại để cập nhật giá (giữ nguyên thông tin đã nhập)
                if ((data.applied || '') !== (wrap.dataset.applied || '')) {
                    if (window.saveCheckoutDraft) window.saveCheckoutDraft();
                    window.location.reload();
                    return;
                }

                const list = document.getElementById('coupon-list');
                if (list && list.innerHTML.trim() !== data.html.trim()) {
                    list.innerHTML = data.html;
                }
            } catch (e) {
                /* mất mạng tạm thời: bỏ qua, lần sau thử lại */
            } finally {
                busy = false;
            }
        }

        setInterval(refresh, INTERVAL);
        document.addEventListener('visibilitychange', refresh);
    })();

    // Khóa khung giờ giao đã qua nếu khách chọn giao trong ngày hôm nay (theo giờ Việt Nam trên server)
    const serverToday = '{{ now("Asia/Ho_Chi_Minh")->toDateString() }}';
    const serverTime = '{{ now("Asia/Ho_Chi_Minh")->format("H:i") }}';
    const dateInput = document.querySelector('input[name="delivery_date"]');
    const timeSelect = document.querySelector('select[name="delivery_time"]');

    function syncCheckoutTimeSlots() {
        if (!dateInput || !timeSelect) return;
        const isToday = dateInput.value === serverToday;
        let firstAvailable = null;
        Array.from(timeSelect.options).forEach(opt => {
            const match = opt.value.match(/(\d{1,2}:\d{2})\s*-\s*(\d{1,2}:\d{2})/);
            if (isToday && match) {
                const slotEnd = match[2].padStart(5, '0');
                const expired = serverTime >= slotEnd;
                opt.disabled = expired;
                if (!expired && !firstAvailable) firstAvailable = opt.value;
            } else {
                opt.disabled = false;
                if (!firstAvailable) firstAvailable = opt.value;
            }
        });
        if (timeSelect.selectedOptions[0]?.disabled && firstAvailable) {
            timeSelect.value = firstAvailable;
        }
    }

    if (dateInput && timeSelect) {
        dateInput.addEventListener('change', syncCheckoutTimeSlots);
        syncCheckoutTimeSlots();
    }

    // Chống bấm nút đặt hàng nhiều lần trong cùng một lần gửi
    document.getElementById('checkout-form').addEventListener('submit', function () {
        const button = document.getElementById('submit-order');

        if (this.dataset.submitted === 'true') return;

        this.dataset.submitted = 'true';
        button.disabled = true;
        button.innerHTML =
            '<i class="fa-solid fa-spinner fa-spin"></i> ĐANG XỬ LÝ...';
    });

});
</script>

@endsection
