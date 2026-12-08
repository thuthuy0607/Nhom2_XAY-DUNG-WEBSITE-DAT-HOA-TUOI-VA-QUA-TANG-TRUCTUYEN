@extends('layouts.seller', ['title' => 'Tạo đơn hàng trực tiếp'])

@section('page_title', 'Tạo đơn hàng trực tiếp')

@section('content')
@php
    $inputCls = 'w-full px-4 py-3 bg-[#FFF8F5] border border-[#F0DAD6] rounded-xl text-sm focus:outline-none focus:border-[#DF7788] text-[#594743]';
    $labelCls = 'block text-xs font-bold text-[#594743] uppercase tracking-wider mb-2';
    $oldItems = old('items', [['variant_id' => '', 'quantity' => 1]]);
@endphp

<div class="max-w-5xl mx-auto">
    <form method="POST" action="{{ route('seller.orders.store') }}" class="space-y-6" id="orderForm">
        @csrf

        @if ($errors->any())
            <div class="bg-rose-50 border border-rose-200 text-rose-600 text-sm rounded-xl p-4">
                <ul class="list-disc pl-5 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Khách hàng & người gửi / nhận --}}
        <div class="bg-white rounded-2xl border border-[#F0DAD6] shadow-sm p-8">
            <div class="flex items-center justify-between pb-6 mb-6 border-b border-[#F0DAD6]">
                <div>
                    <h2 class="text-lg font-bold text-[#594743]">Thông tin khách hàng</h2>
                    <p class="text-xs text-[#9A8580]">Tạo đơn trực tiếp cho khách tại cửa hàng hoặc qua điện thoại</p>
                </div>
                <a href="{{ route('seller.orders.index') }}"
                   class="text-xs font-bold text-[#9A8580] hover:text-[#594743] bg-[#FCEDEA] px-3.5 py-2 rounded-xl transition">
                    &larr; Quay lại danh sách
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="md:col-span-2">
                    <label class="{{ $labelCls }}">Tài khoản khách hàng (không bắt buộc)</label>
                    <select name="customer_id" class="{{ $inputCls }}">
                        <option value="">-- Khách vãng lai --</option>
                        @foreach ($customers as $c)
                            <option value="{{ $c->id }}" {{ old('customer_id') == $c->id ? 'selected' : '' }}>
                                {{ $c->full_name }}{{ $c->phone ? ' - '.$c->phone : '' }}
                            </option>
                        @endforeach
                    </select>
                    @error('customer_id') <p class="text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="{{ $labelCls }}">Tên người gửi <span class="text-rose-500">*</span></label>
                    <input type="text" name="sender_name" value="{{ old('sender_name') }}" required class="{{ $inputCls }}">
                    @error('sender_name') <p class="text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="{{ $labelCls }}">SĐT người gửi <span class="text-rose-500">*</span></label>
                    <input type="text" name="sender_phone" value="{{ old('sender_phone') }}" required placeholder="0912345678" class="{{ $inputCls }}">
                    @error('sender_phone') <p class="text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="{{ $labelCls }}">Tên người nhận <span class="text-rose-500">*</span></label>
                    <input type="text" name="recipient_name" value="{{ old('recipient_name') }}" required class="{{ $inputCls }}">
                    @error('recipient_name') <p class="text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="{{ $labelCls }}">SĐT người nhận <span class="text-rose-500">*</span></label>
                    <input type="text" name="recipient_phone" value="{{ old('recipient_phone') }}" required placeholder="0912345678" class="{{ $inputCls }}">
                    @error('recipient_phone') <p class="text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror
                </div>
                <div class="md:col-span-2">
                    <label class="{{ $labelCls }}">Địa chỉ giao hàng <span class="text-rose-500">*</span></label>
                    <input type="text" name="delivery_address" value="{{ old('delivery_address') }}" required placeholder="Số nhà, tên đường, phường/xã, quận/huyện, tỉnh/thành phố" class="{{ $inputCls }}">
                    @error('delivery_address') <p class="text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror
                    <div class="mt-4">
                        @include('partials.delivery-map-picker', [
                            'mapId' => 'sellerCreateOrderMap',
                        ])
                    </div>
                </div>
                <div>
                    <label class="{{ $labelCls }}">Ngày giao <span class="text-rose-500">*</span></label>
                    <input type="date" name="delivery_date" value="{{ old('delivery_date', now()->toDateString()) }}" min="{{ now()->toDateString() }}" required class="{{ $inputCls }}">
                    @error('delivery_date') <p class="text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="{{ $labelCls }}">Khung giờ giao <span class="text-rose-500">*</span></label>
                    @php $slots = ['08:00 - 10:00', '10:00 - 12:00', '13:00 - 15:00', '15:00 - 17:00', '17:00 - 19:00', '19:00 - 21:00']; @endphp
                    <select name="delivery_time" required class="{{ $inputCls }}">
                        @foreach ($slots as $s)
                            <option value="{{ $s }}" {{ old('delivery_time') === $s ? 'selected' : '' }}>{{ $s }}</option>
                        @endforeach
                    </select>
                    @error('delivery_time') <p class="text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror
                </div>
                <div class="md:col-span-2">
                    <label class="{{ $labelCls }}">Lời nhắn trên thiệp</label>
                    <textarea name="card_message" rows="2" maxlength="500" class="{{ $inputCls }}">{{ old('card_message') }}</textarea>
                    @error('card_message') <p class="text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror
                </div>
                <div class="md:col-span-2">
                    <label class="{{ $labelCls }}">Ghi chú đơn hàng</label>
                    <textarea name="note" rows="2" maxlength="500" class="{{ $inputCls }}">{{ old('note') }}</textarea>
                    @error('note') <p class="text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror
                </div>
            </div>
        </div>

        {{-- Sản phẩm --}}
        <div class="bg-white rounded-2xl border border-[#F0DAD6] shadow-sm p-8">
            <div class="flex items-center justify-between pb-6 mb-6 border-b border-[#F0DAD6]">
                <div>
                    <h2 class="text-lg font-bold text-[#594743]">Sản phẩm trong đơn</h2>
                    <p class="text-xs text-[#9A8580]">Chỉ hiển thị các mẫu đang mở bán và còn tồn kho</p>
                </div>
                <button type="button" id="addRow"
                        class="text-xs font-bold text-white bg-[#DF7788] hover:bg-[#d4667a] px-4 py-2 rounded-xl transition">
                    + Thêm sản phẩm
                </button>
            </div>

            <div id="itemRows" class="space-y-3"></div>
            @error('items') <p class="text-xs text-rose-500 mt-2">{{ $message }}</p> @enderror

            <div class="mt-6 pt-6 border-t border-[#F0DAD6] space-y-1 text-sm text-[#594743] text-right">
                <div>Tạm tính: <span id="subtotal" class="font-bold">0đ</span></div>
                <div>Phí giao hàng: <span id="shipping" class="font-bold">0đ</span>
                    <span class="text-xs text-[#9A8580]">(miễn phí cho đơn từ 300.000đ)</span></div>
                <div class="text-base">Tổng cộng: <span id="total" class="font-black text-[#DF7788]">0đ</span></div>
            </div>
        </div>

        {{-- Thanh toán --}}
        <div class="bg-white rounded-2xl border border-[#F0DAD6] shadow-sm p-8">
            <div class="pb-6 mb-6 border-b border-[#F0DAD6]">
                <h2 class="text-lg font-bold text-[#594743]">Thanh toán & xử lý</h2>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="{{ $labelCls }}">Phương thức thanh toán <span class="text-rose-500">*</span></label>
                    <select name="payment_method" required class="{{ $inputCls }}">
                        <option value="COD" {{ old('payment_method') === 'COD' ? 'selected' : '' }}>Thanh toán khi nhận hàng (COD)</option>
                        <option value="Bank Transfer" {{ old('payment_method') === 'Bank Transfer' ? 'selected' : '' }}>Chuyển khoản ngân hàng</option>
                        <option value="Payment Gateway" {{ old('payment_method') === 'Payment Gateway' ? 'selected' : '' }}>Cổng thanh toán</option>
                    </select>
                    @error('payment_method') <p class="text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="{{ $labelCls }}">Trạng thái thanh toán <span class="text-rose-500">*</span></label>
                    <select name="payment_status" required class="{{ $inputCls }}">
                        <option value="UNPAID" {{ old('payment_status') === 'UNPAID' ? 'selected' : '' }}>Chưa thanh toán</option>
                        <option value="PAID" {{ old('payment_status') === 'PAID' ? 'selected' : '' }}>Đã thanh toán</option>
                    </select>
                    @error('payment_status') <p class="text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror
                </div>
                <div class="md:col-span-2">
                    <input type="hidden" name="request_export_now" value="0">
                    <label class="flex items-center gap-3 text-sm text-[#594743] cursor-pointer">
                        <input type="checkbox" name="request_export_now" value="1"
                               {{ old('request_export_now') ? 'checked' : '' }}
                               class="w-4 h-4 rounded border-[#F0DAD6] text-[#DF7788] focus:ring-[#DF7788]">
                        Yêu cầu kho xuất hàng ngay sau khi tạo đơn
                    </label>
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 mt-8">
                <a href="{{ route('seller.orders.index') }}"
                   class="text-sm font-bold text-[#9A8580] bg-[#FCEDEA] hover:text-[#594743] px-5 py-3 rounded-xl transition">Hủy</a>
                <button type="submit"
                        class="text-sm font-bold text-white bg-[#DF7788] hover:bg-[#d4667a] px-6 py-3 rounded-xl shadow-sm transition">
                    Tạo đơn hàng
                </button>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
@php
    $variantData = [];
    foreach ($variants as $v) {
        $variantData[] = [
            'id' => $v->id,
            'label' => trim(($v->product->name ?? 'Sản phẩm') . ($v->size ? ' - ' . $v->size : '') . ' [' . $v->sku . ']'),
            'price' => (float) $v->price,
            'stock' => (int) $v->stock,
        ];
    }
    $initialItems = array_values($oldItems);
@endphp
<script>
(function () {
    const variants = {!! json_encode($variantData, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) !!};
    const initial = {!! json_encode($initialItems, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) !!};

    const rows = document.getElementById('itemRows');
    const fmt = n => new Intl.NumberFormat('vi-VN').format(Math.round(n)) + 'đ';
    const cls = 'w-full px-4 py-3 bg-[#FFF8F5] border border-[#F0DAD6] rounded-xl text-sm focus:outline-none focus:border-[#DF7788] text-[#594743]';

    function addRow(data) {
        const i = rows.children.length ? Math.max(...[...rows.children].map(r => +r.dataset.idx)) + 1 : 0;
        const div = document.createElement('div');
        div.className = 'grid grid-cols-12 gap-3 items-center';
        div.dataset.idx = i;
        const opts = variants.map(v =>
            `<option value="${v.id}" data-price="${v.price}" data-stock="${v.stock}"
              ${String(data.variant_id) === String(v.id) ? 'selected' : ''}>
              ${v.label} - ${fmt(v.price)} (tồn ${v.stock})</option>`).join('');
        div.innerHTML = `
            <div class="col-span-12 md:col-span-7">
                <select name="items[${i}][variant_id]" required class="${cls} js-variant">
                    <option value="">-- Chọn sản phẩm --</option>${opts}
                </select>
            </div>
            <div class="col-span-6 md:col-span-2">
                <input type="number" name="items[${i}][quantity]" min="1" value="${data.quantity || 1}" required class="${cls} js-qty">
            </div>
            <div class="col-span-4 md:col-span-2 text-sm font-bold text-[#594743] text-right js-line">0đ</div>
            <div class="col-span-2 md:col-span-1 text-right">
                <button type="button" class="js-remove text-rose-500 hover:text-rose-700 font-bold text-lg">&times;</button>
            </div>`;
        rows.appendChild(div);
        recalc();
    }

    function recalc() {
        let subtotal = 0;
        rows.querySelectorAll('.grid').forEach(r => {
            const sel = r.querySelector('.js-variant');
            const opt = sel.selectedOptions[0];
            const qtyEl = r.querySelector('.js-qty');
            const price = opt && opt.dataset.price ? +opt.dataset.price : 0;
            const stock = opt && opt.dataset.stock ? +opt.dataset.stock : null;
            if (stock !== null) qtyEl.max = stock;
            const line = price * (+qtyEl.value || 0);
            r.querySelector('.js-line').textContent = fmt(line);
            subtotal += line;
        });
        const ship = subtotal === 0 ? 0 : (subtotal >= 300000 ? 0 : 35000);
        document.getElementById('subtotal').textContent = fmt(subtotal);
        document.getElementById('shipping').textContent = fmt(ship);
        document.getElementById('total').textContent = fmt(subtotal + ship);
    }

    rows.addEventListener('input', recalc);
    rows.addEventListener('change', recalc);
    rows.addEventListener('click', e => {
        if (e.target.closest('.js-remove') && rows.children.length > 1) {
            e.target.closest('.grid').remove();
            recalc();
        }
    });
    document.getElementById('addRow').addEventListener('click', () => addRow({ variant_id: '', quantity: 1 }));

    initial.forEach(addRow);

    const serverToday = '{{ now("Asia/Ho_Chi_Minh")->toDateString() }}';
    const serverTime = '{{ now("Asia/Ho_Chi_Minh")->format("H:i") }}';
    const dateEl = document.querySelector('input[name="delivery_date"]');
    const timeEl = document.querySelector('select[name="delivery_time"]');
    function syncSellerSlots() {
        if (!dateEl || !timeEl) return;
        const isToday = dateEl.value === serverToday;
        let firstValid = null;
        Array.from(timeEl.options).forEach(opt => {
            const m = opt.value.match(/(\d{1,2}:\d{2})\s*-\s*(\d{1,2}:\d{2})/);
            if (isToday && m) {
                const expired = serverTime >= m[2].padStart(5, '0');
                opt.disabled = expired;
                if (!expired && !firstValid) firstValid = opt.value;
            } else {
                opt.disabled = false;
                if (!firstValid) firstValid = opt.value;
            }
        });
        if (timeEl.selectedOptions[0]?.disabled && firstValid) {
            timeEl.value = firstValid;
        }
    }
    if (dateEl && timeEl) {
        dateEl.addEventListener('change', syncSellerSlots);
        syncSellerSlots();
    }
})();
</script>
@endpush