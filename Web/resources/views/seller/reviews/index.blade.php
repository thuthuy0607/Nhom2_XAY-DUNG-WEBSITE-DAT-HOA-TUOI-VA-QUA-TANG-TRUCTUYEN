@extends('layouts.seller', ['title' => 'Đánh giá & Phản hồi'])

@section('page_title', 'Quản lý đánh giá & Phản hồi khách hàng')

@section('content')
<div class="space-y-6">
    <!-- Filter bar -->
    <div class="bg-white p-6 rounded-2xl border border-[#F0DAD6] shadow-sm flex flex-wrap items-center justify-between gap-4">
        <form method="GET" action="{{ route('seller.reviews.index') }}" class="flex flex-wrap items-center gap-3">
            <select name="rating" class="px-3.5 py-2.5 bg-[#FFF8F5] border border-[#F0DAD6] rounded-xl text-xs text-[#594743] focus:outline-none focus:border-[#DF7788]">
                <option value="">-- Tất cả số sao --</option>
                <option value="5" {{ request('rating') == '5' ? 'selected' : '' }}>5 sao (Rất hài lòng)</option>
                <option value="4" {{ request('rating') == '4' ? 'selected' : '' }}>4 sao (Hài lòng)</option>
                <option value="3" {{ request('rating') == '3' ? 'selected' : '' }}>3 sao (Bình thường)</option>
                <option value="2" {{ request('rating') == '2' ? 'selected' : '' }}>2 sao (Chưa hài lòng)</option>
                <option value="1" {{ request('rating') == '1' ? 'selected' : '' }}>1 sao (Thất vọng)</option>
            </select>

            <select name="has_reply" class="px-3.5 py-2.5 bg-[#FFF8F5] border border-[#F0DAD6] rounded-xl text-xs text-[#594743] focus:outline-none focus:border-[#DF7788]">
                <option value="">-- Trạng thái phản hồi --</option>
                <option value="no" {{ request('has_reply') === 'no' ? 'selected' : '' }}>Chưa phản hồi</option>
                <option value="yes" {{ request('has_reply') === 'yes' ? 'selected' : '' }}>Đã phản hồi</option>
            </select>

            <button type="submit" class="bg-[#DF7788] hover:bg-[#D96F83] text-white text-xs font-bold px-4 py-2.5 rounded-xl transition">
                <i class="fa-solid fa-filter mr-1"></i> Lọc
            </button>
            @if(request()->hasAny(['rating', 'has_reply']))
                <a href="{{ route('seller.reviews.index') }}" class="text-xs text-[#9A8580] hover:text-[#594743] font-bold px-2 py-2">
                    Xóa lọc
                </a>
            @endif
        </form>

        <span class="text-xs text-[#9A8580]">
            Tổng số đánh giá: <strong>{{ $reviews->total() }}</strong> lượt
        </span>
    </div>

    <!-- Reviews List -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @forelse($reviews as $rev)
            <div class="bg-white rounded-2xl border border-[#F0DAD6] shadow-sm p-6 flex flex-col justify-between space-y-4">
                <div>
                    <!-- Product & Customer Header -->
                    <div class="flex items-start justify-between pb-3 border-b border-[#F0DAD6]">
                        <div class="flex items-center space-x-3">
                            <img src="{{ $rev->product?->image }}" alt="{{ $rev->product?->name }}"
                                 class="w-12 h-12 rounded-xl object-cover border border-[#F0DAD6] flex-shrink-0">
                            <div>
                                @if($rev->product?->trashed())
                                    <a href="{{ route('seller.products.edit', $rev->product->id) }}"
                                       class="text-xs font-bold text-[#594743] hover:text-[#DF7788] line-clamp-1">
                                        {{ $rev->product->name }}
                                    </a>
                                    <span class="inline-block text-[10px] font-semibold px-1.5 py-0.5 rounded bg-amber-50 text-amber-700 border border-amber-200">Đã ẩn với khách</span>
                                @elseif($rev->product)
                                    <a href="{{ route('products.show', $rev->product->slug) }}" target="_blank"
                                       class="text-xs font-bold text-[#594743] hover:text-[#DF7788] line-clamp-1">
                                        {{ $rev->product->name }}
                                    </a>
                                @else
                                    <span class="text-xs font-bold text-gray-500">Sản phẩm đã xóa vĩnh viễn</span>
                                @endif
                                <p class="text-[11px] text-[#9A8580] mt-0.5">
                                    Khách: <strong>{{ $rev->user?->full_name }}</strong> &bull; {{ $rev->created_at->format('d/m/Y') }}
                                </p>
                            </div>
                        </div>

                        <!-- Stars -->
                        <div class="flex text-amber-400 text-xs">
                            @for($i = 1; $i <= 5; $i++)
                                <i class="fa-{{ $i <= $rev->rating ? 'solid' : 'regular' }} fa-star"></i>
                            @endfor
                        </div>
                    </div>

                    <!-- Customer Comment -->
                    <p class="text-xs text-[#594743] mt-3 leading-relaxed italic bg-[#FFF8F5] p-3 rounded-xl border border-[#F0DAD6]">
                        "{{ $rev->comment }}"
                    </p>

                    <!-- Customer Photo if uploaded -->
                    @if($rev->image)
                        <div class="mt-3">
                            <span class="text-[10px] text-[#9A8580] block mb-1">Ảnh thực tế khách chụp:</span>
                            <a href="{{ $rev->image }}" target="_blank">
                                <img src="{{ $rev->image }}" alt="Ảnh đánh giá"
                                     class="w-20 h-20 rounded-xl object-cover border border-[#F0DAD6] shadow-sm hover:opacity-90 transition">
                            </a>
                        </div>
                    @endif
                </div>

                <!-- Seller Reply Section -->
                <div class="pt-3 border-t border-[#F0DAD6]">
                    @if($rev->seller_reply)
                        <div class="bg-[#FCEDEA]/60 p-3.5 rounded-xl border border-[#F0DAD6] text-xs">
                            <div class="flex items-center justify-between mb-1">
                                <span class="font-bold text-[#DF7788] flex items-center gap-1.5">
                                    <i class="fa-solid fa-reply"></i> Phản hồi của Shop:
                                </span>
                            </div>
                            <p class="text-[#594743] leading-relaxed">{{ $rev->seller_reply }}</p>
                        </div>
                    @endif

                    <!-- Reply Form (or Edit Reply) -->
                    <form method="POST" action="{{ route('seller.reviews.reply', $rev->id) }}" class="mt-3">
                        @csrf
                        <div class="flex items-center gap-2">
                            <input type="text" name="seller_reply" value="{{ $rev->seller_reply }}" required
                                   placeholder="{{ $rev->seller_reply ? 'Chỉnh sửa phản hồi...' : 'Nhập phản hồi cảm ơn khách hàng...' }}"
                                   class="flex-1 px-3 py-2 bg-[#FFF8F5] border border-[#F0DAD6] rounded-xl text-xs text-[#594743] focus:outline-none focus:border-[#DF7788]">
                            <button type="submit" class="bg-[#DF7788] hover:bg-[#D96F83] text-white text-xs font-bold px-3.5 py-2 rounded-xl transition flex-shrink-0">
                                {{ $rev->seller_reply ? 'Lưu' : 'Phản hồi' }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        @empty
            <div class="md:col-span-2 bg-white rounded-2xl border border-[#F0DAD6] p-12 text-center text-[#9A8580]">
                <i class="fa-solid fa-star-half-stroke text-3xl mb-3 text-[#DF7788] block"></i>
                Chưa có đánh giá nào từ khách hàng phù hợp bộ lọc.
            </div>
        @endforelse
    </div>

    @if($reviews->hasPages())
        <div class="bg-white p-4 rounded-2xl border border-[#F0DAD6]">
            {{ $reviews->links() }}
        </div>
    @endif
</div>
@endsection
