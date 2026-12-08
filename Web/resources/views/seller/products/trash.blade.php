@extends('layouts.seller', ['title' => 'Thùng rác sản phẩm'])

@section('page_title', 'Thùng rác mẫu hoa & quà tặng (Soft Deletes)')

@section('content')
<div class="space-y-6">
    <div class="bg-white p-6 rounded-2xl border border-[#F0DAD6] shadow-sm flex items-center justify-between">
        <div>
            <h2 class="text-base font-bold text-[#594743] flex items-center gap-2">
                <i class="fa-solid fa-trash-can text-rose-500"></i> Các mẫu hoa đã xóa tạm thời (Soft Deleted)
            </h2>
            <p class="text-xs text-[#9A8580] mt-1">Dữ liệu vẫn được lưu an toàn trong cơ sở dữ liệu. Bạn có thể khôi phục lại hoặc xóa vĩnh viễn.</p>
        </div>
        <a href="{{ route('seller.products.index') }}" class="text-xs font-bold text-[#DF7788] hover:text-[#D96F83] bg-[#FCEDEA] px-4 py-2.5 rounded-xl border border-[#F0DAD6] transition">
            &larr; Về danh sách sản phẩm
        </a>
    </div>

    <!-- Trash Table -->
    <div class="bg-white rounded-2xl border border-[#F0DAD6] shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-[#594743]">
                <thead class="bg-[#FCEDEA]/50 text-xs font-bold text-[#9A8580] uppercase tracking-wider">
                    <tr>
                        <th class="px-6 py-4">Hình ảnh & Tên mẫu hoa</th>
                        <th class="px-6 py-4">SKU / Danh mục</th>
                        <th class="px-6 py-4">Giá bán</th>
                        <th class="px-6 py-4">Thời gian xóa</th>
                        <th class="px-6 py-4 text-right">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#F0DAD6]">
                    @forelse($products as $product)
                        <tr class="hover:bg-[#FCEDEA]/10 transition">
                            <td class="px-6 py-4">
                                <div class="flex items-center space-x-3">
                                    <img src="{{ $product->image }}" alt="{{ $product->name }}"
                                         class="w-14 h-14 rounded-xl object-cover border border-[#F0DAD6] shadow-sm opacity-60">
                                    <div>
                                        <p class="font-bold text-gray-500 line-through">{{ $product->name }}</p>
                                        <p class="text-xs text-[#9A8580]">{{ $product->occasion ?? 'Hoa tươi' }}</p>
                                    </div>
                                </div>
                            </td>

                            <td class="px-6 py-4">
                                <span class="font-bold text-xs bg-gray-100 text-gray-600 px-2 py-0.5 rounded">{{ $product->sku }}</span>
                                <p class="text-xs text-[#9A8580] mt-1">{{ $product->category?->name }}</p>
                            </td>

                            <td class="px-6 py-4 font-bold text-gray-600">
                                {{ number_format($product->price, 0, ',', '.') }} đ
                            </td>

                            <td class="px-6 py-4 text-xs text-[#9A8580]">
                                {{ $product->deleted_at ? $product->deleted_at->format('H:i - d/m/Y') : '' }}
                            </td>

                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end space-x-2">
                                    <!-- Restore Form -->
                                    <form method="POST" action="{{ route('seller.products.restore', $product->id) }}">
                                        @csrf
                                        <button type="submit" class="text-xs font-bold bg-emerald-50 hover:bg-emerald-100 text-emerald-700 px-3 py-1.5 rounded-lg border border-emerald-200 transition flex items-center gap-1.5" title="Khôi phục lại sản phẩm">
                                            <i class="fa-solid fa-arrow-rotate-left"></i> Khôi phục
                                        </button>
                                    </form>

                                    <!-- Force Delete Form -->
                                    <form method="POST" action="{{ route('seller.products.forceDelete', $product->id) }}"
                                          onsubmit="return confirm('CẢNH BÁO: Hành động này sẽ xóa vĩnh viễn sản phẩm và tệp tin ảnh khỏi máy chủ! Bạn có chắc chắn không?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-xs font-bold bg-rose-50 hover:bg-rose-100 text-rose-700 px-3 py-1.5 rounded-lg border border-rose-200 transition flex items-center gap-1.5" title="Xóa vĩnh viễn">
                                            <i class="fa-solid fa-fire"></i> Xóa vĩnh viễn
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-[#9A8580]">
                                <i class="fa-solid fa-trash-arrow-up text-3xl mb-3 text-emerald-500 block"></i>
                                Thùng rác rỗng. Không có sản phẩm nào bị xóa.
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
