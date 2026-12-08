@extends('layouts.seller', ['title' => 'Quản lý sản phẩm'])

@section('page_title', 'Danh sách mẫu hoa & quà tặng')

@section('content')
<div class="space-y-6">
    <!-- Header Actions & Filters -->
    <div class="bg-white p-6 rounded-2xl border border-[#F0DAD6] shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-4">
        <!-- Search and Filter Form -->
        <form method="GET" action="{{ route('seller.products.index') }}" class="flex-1 flex flex-wrap items-center gap-3">
            <div class="relative flex-1 min-w-[200px]">
                <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-[#9A8580]">
                    <i class="fa-solid fa-magnifying-glass text-xs"></i>
                </span>
                <input type="text" name="keyword" value="{{ request('keyword') }}"
                       placeholder="Tìm theo tên, mã SKU, dịp tặng..."
                       class="w-full pl-9 pr-4 py-2.5 bg-[#FFF8F5] border border-[#F0DAD6] rounded-xl text-sm focus:outline-none focus:border-[#DF7788] text-[#594743]">
            </div>

            <select name="category_id" class="px-3.5 py-2.5 bg-[#FFF8F5] border border-[#F0DAD6] rounded-xl text-sm text-[#594743] focus:outline-none focus:border-[#DF7788]">
                <option value="">-- Tất cả danh mục --</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>
                        {{ $cat->name }}
                    </option>
                @endforeach
            </select>

            <select name="status" class="px-3.5 py-2.5 bg-[#FFF8F5] border border-[#F0DAD6] rounded-xl text-sm text-[#594743] focus:outline-none focus:border-[#DF7788]">
                <option value="">-- Trạng thái --</option>
                <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Đang mở bán</option>
                <option value="hidden" {{ request('status') === 'hidden' ? 'selected' : '' }}>Tạm ẩn</option>
                <option value="out_of_stock" {{ request('status') === 'out_of_stock' ? 'selected' : '' }}>Hết hàng</option>
                <option value="trashed" {{ request('status') === 'trashed' ? 'selected' : '' }}>Đã ẩn với khách (Đã xóa)</option>
            </select>

            <button type="submit" class="bg-[#DF7788] hover:bg-[#D96F83] text-white text-xs font-bold px-4 py-2.5 rounded-xl shadow-sm transition">
                <i class="fa-solid fa-filter mr-1"></i> Lọc
            </button>
            @if(request()->hasAny(['keyword', 'category_id', 'status']))
                <a href="{{ route('seller.products.index') }}" class="text-xs text-[#9A8580] hover:text-[#594743] font-bold px-2 py-2">
                    Xóa lọc
                </a>
            @endif
        </form>

        <!-- Right Side: Trash & Add Button -->
        @if(auth()->user()->hasPermission('products.manage'))
            <div class="flex items-center gap-3">
                <a href="{{ route('seller.products.trash') }}" class="text-xs font-bold bg-[#FCEDEA] hover:bg-[#F0DAD6] text-[#594743] px-4 py-2.5 rounded-xl border border-[#F0DAD6] flex items-center gap-2 transition">
                    <i class="fa-solid fa-trash-can text-rose-500"></i> Thùng rác
                    @if($trashedCount > 0)
                        <span class="bg-rose-500 text-white text-[10px] px-1.5 py-0.5 rounded-full font-bold">{{ $trashedCount }}</span>
                    @endif
                </a>

                <a href="{{ route('seller.products.create') }}" class="text-xs font-bold bg-[#DF7788] hover:bg-[#D96F83] text-white px-4 py-2.5 rounded-xl shadow-md shadow-pink-200 flex items-center gap-2 transition">
                    <i class="fa-solid fa-plus"></i> Thêm Mẫu Hoa Mới
                </a>
            </div>
        @endif
    </div>

    <!-- Products Table -->
    <div class="bg-white rounded-2xl border border-[#F0DAD6] shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-[#594743]">
                <thead class="bg-[#FCEDEA]/50 text-xs font-bold text-[#9A8580] uppercase tracking-wider">
                    <tr>
                        <th class="px-6 py-4">Hình ảnh & Tên mẫu hoa</th>
                        <th class="px-6 py-4">SKU / Danh mục</th>
                        <th class="px-6 py-4">Giá niêm yết</th>
                        <th class="px-6 py-4">Tồn kho</th>
                        <th class="px-6 py-4">Trạng thái</th>
                        <th class="px-6 py-4 text-right">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#F0DAD6]">
                    @forelse($products as $product)
                        <tr class="hover:bg-[#FCEDEA]/10 transition {{ $product->trashed() ? 'bg-amber-50/30' : '' }}">
                            <!-- Image & Name -->
                            <td class="px-6 py-4">
                                <div class="flex items-center space-x-3">
                                    <img src="{{ $product->image }}" alt="{{ $product->name }}"
                                         class="w-14 h-14 rounded-xl object-cover border border-[#F0DAD6] shadow-sm flex-shrink-0 {{ $product->trashed() ? 'opacity-70' : '' }}">
                                    <div>
                                        @if($product->trashed())
                                            <a href="{{ route('seller.products.edit', $product->id) }}"
                                               class="font-bold text-[#594743] hover:text-[#DF7788] transition line-clamp-1">
                                                {{ $product->name }}
                                            </a>
                                        @else
                                            <a href="{{ route('products.show', $product->slug) }}" target="_blank"
                                               class="font-bold text-[#594743] hover:text-[#DF7788] transition line-clamp-1">
                                                {{ $product->name }}
                                            </a>
                                        @endif
                                        <p class="text-xs text-[#9A8580] mt-0.5">{{ $product->occasion ?? 'Hoa tươi' }} &bull; {{ $product->color ?? 'Pastel' }}</p>
                                    </div>
                                </div>
                            </td>

                            <!-- SKU & Category -->
                            <td class="px-6 py-4">
                                <span class="font-bold text-xs bg-[#FCEDEA] text-[#594743] px-2 py-0.5 rounded border border-[#F0DAD6]">{{ $product->sku }}</span>
                                <p class="text-xs text-[#9A8580] mt-1">{{ $product->category?->name }}</p>
                            </td>

                            <!-- Price -->
                            <td class="px-6 py-4 font-black text-[#DF7788]">
                                {{ number_format($product->price, 0, ',', '.') }} đ
                            </td>

                            <!-- Stock -->
                            <td class="px-6 py-4">
                                @php
                                    $totalStock = $product->variants->sum('stock');
                                @endphp
                                @if($totalStock == 0)
                                    <span class="text-xs font-bold text-red-600 bg-red-50 px-2.5 py-1 rounded-lg">Hết hàng</span>
                                @elseif($totalStock < 10)
                                    <span class="text-xs font-bold text-amber-600 bg-amber-50 px-2.5 py-1 rounded-lg">Còn {{ $totalStock }}</span>
                                @else
                                    <span class="text-xs font-bold text-emerald-600 bg-emerald-50 px-2.5 py-1 rounded-lg">Còn {{ $totalStock }}</span>
                                @endif
                            </td>

                            <!-- Status -->
                            <td class="px-6 py-4">
                                @if($product->trashed())
                                    <span class="inline-flex items-center gap-1 text-xs font-bold px-3 py-1 rounded-full border bg-amber-50 text-amber-700 border-amber-200" title="Đã ẩn khỏi trang người dùng, vẫn hiển thị với Người bán & Admin">
                                        <i class="fa-solid fa-eye-slash text-[10px]"></i> Đã ẩn với khách
                                    </span>
                                @else
                                    <form method="POST" action="{{ route('seller.products.toggle', $product->id) }}">
                                        @csrf
                                        <button type="submit" class="text-xs font-bold px-3 py-1 rounded-full border transition {{ $product->status === 'active' ? 'bg-emerald-50 text-emerald-700 border-emerald-200 hover:bg-emerald-100' : 'bg-gray-100 text-gray-700 border-gray-200 hover:bg-gray-200' }}" title="Bấm để bật/tắt hiển thị">
                                            {{ $product->status === 'active' ? 'Đang mở bán' : 'Tạm ẩn' }}
                                        </button>
                                    </form>
                                @endif
                            </td>

                            <!-- Actions -->
                            <td class="px-6 py-4 text-right">
                                @if(auth()->user()->hasPermission('products.manage'))
                                    <div class="flex items-center justify-end space-x-2">
                                        <a href="{{ route('seller.products.edit', $product->id) }}"
                                           class="p-2 text-indigo-600 hover:bg-indigo-50 rounded-lg transition" title="Chỉnh sửa sản phẩm">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </a>

                                        @if($product->trashed())
                                            <form method="POST" action="{{ route('seller.products.restore', $product->id) }}">
                                                @csrf
                                                <input type="hidden" name="redirect_to" value="index">
                                                <button type="submit" class="p-2 text-emerald-600 hover:bg-emerald-50 rounded-lg transition" title="Khôi phục hiển thị cho khách">
                                                    <i class="fa-solid fa-arrow-rotate-left"></i>
                                                </button>
                                            </form>

                                            <form method="POST" action="{{ route('seller.products.forceDelete', $product->id) }}"
                                                  onsubmit="return confirm('CẢNH BÁO: Xóa vĩnh viễn sản phẩm này khỏi hệ thống? Dữ liệu đơn hàng lịch sử vẫn được giữ nguyên.');">
                                                @csrf
                                                @method('DELETE')
                                                <input type="hidden" name="redirect_to" value="index">
                                                <button type="submit" class="p-2 text-rose-600 hover:bg-rose-50 rounded-lg transition" title="Xóa vĩnh viễn">
                                                    <i class="fa-solid fa-fire"></i>
                                                </button>
                                            </form>
                                        @else
                                            <form method="POST" action="{{ route('seller.products.destroy', $product->id) }}"
                                                  onsubmit="return confirm('Ẩn mẫu hoa này khỏi người dùng? (Sản phẩm vẫn hiển thị với Người bán và Admin)');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="p-2 text-rose-500 hover:bg-rose-50 rounded-lg transition" title="Ẩn sản phẩm khỏi người dùng">
                                                    <i class="fa-solid fa-trash"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                @else
                                    <span class="text-xs text-[#9A8580]">Chỉ xem tồn bán</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-[#9A8580]">
                                <i class="fa-solid fa-seedling text-3xl mb-3 text-[#DF7788] block"></i>
                                Không tìm thấy sản phẩm nào phù hợp với bộ lọc.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($products->hasPages())
            <div class="px-6 py-4 border-t border-[#F0DAD6] bg-[#FFF8F5]">
                {{ $products->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
