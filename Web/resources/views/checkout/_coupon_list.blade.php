{{-- Danh sách mã giảm giá của shop. Dùng cho trang checkout và endpoint tự làm mới. Cần: $availablePromotions, $subtotal --}}
@if($availablePromotions->isNotEmpty())
    <p class="text-[11px] text-[#9A8580] mt-3 mb-2">Mã hiện có của shop (bấm để áp dụng):</p>
    <div class="space-y-2">
        @foreach($availablePromotions as $promo)
            @php
                $minAmount = (float) $promo->min_order_amount;
                $canUse = $subtotal >= $minAmount;
                $valueText = $promo->discount_type === 'percent'
                    ? 'Giảm ' . rtrim(rtrim(number_format((float) $promo->discount_value, 2, '.', ''), '0'), '.') . '%'
                    : 'Giảm ' . number_format((float) $promo->discount_value, 0, ',', '.') . 'đ';
            @endphp
            <button type="button"
                    class="coupon-pick w-full text-left rounded-xl border border-dashed px-3 py-2 transition
                           {{ $canUse ? 'border-[#DF7788] bg-[#FFF5F6] hover:bg-[#FDE9EC]' : 'border-[#F0DAD6] bg-gray-50 opacity-60 cursor-not-allowed' }}"
                    data-code="{{ $promo->code }}"
                    @disabled(!$canUse)>
                <span class="flex items-center justify-between gap-2">
                    <span class="text-xs font-extrabold text-[#D96F83]">{{ $promo->code }}</span>
                    <span class="text-[11px] font-bold text-[#594743]">{{ $valueText }}</span>
                </span>
                <span class="block text-[10px] text-[#9A8580] mt-0.5">
                    @if($minAmount > 0)
                        Đơn từ {{ number_format($minAmount, 0, ',', '.') }}đ
                        @unless($canUse)
                            · cần thêm {{ number_format($minAmount - $subtotal, 0, ',', '.') }}đ
                        @endunless
                    @else
                        Không yêu cầu đơn tối thiểu
                    @endif
                    @if($promo->expires_at)
                        · HSD {{ $promo->expires_at->format('d/m/Y') }}
                    @endif
                </span>
            </button>
        @endforeach
    </div>
@endif
