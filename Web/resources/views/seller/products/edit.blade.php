@extends('layouts.seller', ['title' => 'Chỉnh sửa mẫu hoa'])

@section('page_title', 'Chỉnh sửa mẫu hoa: ' . $product->name)

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-2xl border border-[#F0DAD6] shadow-sm p-8">
        <div class="flex items-center justify-between pb-6 mb-6 border-b border-[#F0DAD6]">
            <div>
                <h2 class="text-lg font-bold text-[#594743]">Cập nhật thông tin mẫu hoa #{{ $product->sku }}</h2>
                <p class="text-xs text-[#9A8580]">Chỉnh sửa giá, mô tả, tồn kho và thay ảnh mới</p>
            </div>
            <a href="{{ route('seller.products.index') }}" class="text-xs font-bold text-[#9A8580] hover:text-[#594743] bg-[#FCEDEA] px-3.5 py-2 rounded-xl transition">
                &larr; Quay lại danh sách
            </a>
        </div>

        @if($product->trashed())
            <div class="mb-6 p-4 rounded-2xl bg-amber-50 border border-amber-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="text-xs text-amber-800">
                    <p class="font-bold flex items-center gap-1.5">
                        <i class="fa-solid fa-eye-slash"></i> Sản phẩm này hiện đang bị ẩn khỏi trang người dùng
                    </p>
                    <p class="mt-0.5 text-amber-700">Người bán và Admin vẫn có thể xem, chỉnh sửa hoặc khôi phục lại bất cứ lúc nào.</p>
                </div>
                <form method="POST" action="{{ route('seller.products.restore', $product->id) }}">
                    @csrf
                    <input type="hidden" name="redirect_to" value="index">
                    <button type="submit" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-bold transition whitespace-nowrap">
                        <i class="fa-solid fa-arrow-rotate-left mr-1"></i> Khôi phục hiển thị
                    </button>
                </form>
            </div>
        @endif

        <form method="POST" action="{{ route('seller.products.update', $product->id) }}" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Basic Info Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Name -->
                <div class="md:col-span-2">
                    <label class="block text-xs font-bold text-[#594743] uppercase tracking-wider mb-2">Tên mẫu hoa <span class="text-rose-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $product->name) }}" required
                           class="w-full px-4 py-3 bg-[#FFF8F5] border border-[#F0DAD6] rounded-xl text-sm focus:outline-none focus:border-[#DF7788] text-[#594743]">
                    @error('name') <p class="text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- SKU (Read only) -->
                <div>
                    <label class="block text-xs font-bold text-[#594743] uppercase tracking-wider mb-2">Mã SKU</label>
                    <input type="text" value="{{ $product->sku }}" disabled
                           class="w-full px-4 py-3 bg-gray-100 border border-gray-200 rounded-xl text-sm text-gray-500 cursor-not-allowed">
                </div>

                <!-- Category -->
                <div>
                    <label class="block text-xs font-bold text-[#594743] uppercase tracking-wider mb-2">Danh mục <span class="text-rose-500">*</span></label>
                    <select name="category_id" required
                            class="w-full px-4 py-3 bg-[#FFF8F5] border border-[#F0DAD6] rounded-xl text-sm focus:outline-none focus:border-[#DF7788] text-[#594743]">
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id', $product->category_id) == $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Price -->
                <div>
                    <label class="block text-xs font-bold text-[#594743] uppercase tracking-wider mb-2">Giá niêm yết (VNĐ) <span class="text-rose-500">*</span></label>
                    <input type="number" name="price" value="{{ old('price', (int)$product->price) }}" required min="0" step="1000"
                           class="w-full px-4 py-3 bg-[#FFF8F5] border border-[#F0DAD6] rounded-xl text-sm focus:outline-none focus:border-[#DF7788] text-[#594743]">
                    @error('price') <p class="text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- Stock -->
                <div>
                    <label class="block text-xs font-bold text-[#594743] uppercase tracking-wider mb-2">Số lượng tồn kho <span class="text-rose-500">*</span></label>
                    <input type="number" name="stock" value="{{ old('stock', $product->variants->first()?->stock ?? 0) }}" required min="0"
                           class="w-full px-4 py-3 bg-[#FFF8F5] border border-[#F0DAD6] rounded-xl text-sm focus:outline-none focus:border-[#DF7788] text-[#594743]">
                </div>

                <!-- Occasion -->
                <div>
                    <label class="block text-xs font-bold text-[#594743] uppercase tracking-wider mb-2">Dịp tặng</label>
                    <input type="text" name="occasion" value="{{ old('occasion', $product->occasion) }}"
                           class="w-full px-4 py-3 bg-[#FFF8F5] border border-[#F0DAD6] rounded-xl text-sm focus:outline-none focus:border-[#DF7788] text-[#594743]">
                </div>

                <!-- Color -->
                <div>
                    <label class="block text-xs font-bold text-[#594743] uppercase tracking-wider mb-2">Tông màu chủ đạo</label>
                    <input type="text" name="color" value="{{ old('color', $product->color) }}"
                           class="w-full px-4 py-3 bg-[#FFF8F5] border border-[#F0DAD6] rounded-xl text-sm focus:outline-none focus:border-[#DF7788] text-[#594743]">
                </div>

                <!-- Status -->
                <div class="md:col-span-2">
                    <label class="block text-xs font-bold text-[#594743] uppercase tracking-wider mb-2">Trạng thái mở bán</label>
                    <select name="status" class="w-full px-4 py-3 bg-[#FFF8F5] border border-[#F0DAD6] rounded-xl text-sm focus:outline-none focus:border-[#DF7788] text-[#594743]">
                        <option value="active" {{ old('status', $product->status) === 'active' ? 'selected' : '' }}>Đang mở bán</option>
                        <option value="hidden" {{ old('status', $product->status) === 'hidden' ? 'selected' : '' }}>Tạm ẩn</option>
                        <option value="out_of_stock" {{ old('status', $product->status) === 'out_of_stock' ? 'selected' : '' }}>Hết hàng</option>
                    </select>
                </div>
            </div>

            <!-- Description -->
            <div>
                <label class="block text-xs font-bold text-[#594743] uppercase tracking-wider mb-2">Mô tả thành phần & Ý nghĩa hoa</label>
                <textarea name="description" rows="4" required
                          class="w-full px-4 py-3 bg-[#FFF8F5] border border-[#F0DAD6] rounded-xl text-sm focus:outline-none focus:border-[#DF7788] text-[#594743]">{{ old('description', $product->description) }}</textarea>
            </div>

            <!-- Image Upload & Preview -->
            <div class="p-5 bg-[#FCEDEA]/40 rounded-2xl border border-[#F0DAD6] space-y-4">
                <div>
                    <label class="block text-xs font-bold text-[#594743] uppercase tracking-wider mb-2">Ảnh đại diện hiện tại</label>
                    <div class="flex flex-col sm:flex-row sm:items-center gap-4 mb-3">
                        <img id="edit-primary-preview"
                             src="{{ $product->image ?: '/storage/flowers/hoa-sinh-nhat/bo-hong-pastel-cuc-hoa-mi.jpg' }}"
                             alt="{{ $product->name }}"
                             class="w-24 h-24 rounded-xl object-cover border border-[#F0DAD6] shadow-sm flex-shrink-0 bg-white">
                        <div class="flex-1 space-y-2">
                            <p class="text-xs text-[#9A8580]">Chọn file mới để thay thế ảnh đại diện (lưu vào Laravel Storage):</p>
                            <input type="file" name="image_file" accept="image/*"
                                   onchange="previewSellerSingle(this, 'edit-primary-preview')"
                                   class="w-full text-xs text-[#594743] file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-[#DF7788] file:text-white hover:file:bg-[#D96F83] file:cursor-pointer">
                            @if($product->image)
                                <label class="inline-flex items-center gap-2 text-xs text-rose-600 font-semibold cursor-pointer">
                                    <input type="checkbox" name="remove_primary_image" value="1" class="rounded border-[#F0DAD6] text-rose-500">
                                    Xóa ảnh đại diện hiện tại (tự động lấy ảnh bộ sưu tập tiếp theo nếu có)
                                </label>
                            @endif
                        </div>
                    </div>
                </div>

                @if($product->images->isNotEmpty())
                    <div class="pt-3 border-t border-[#F0DAD6]">
                        <label class="block text-xs font-bold text-[#594743] uppercase tracking-wider mb-2">
                            Ảnh bộ sưu tập hiện tại ({{ $product->images->count() }} ảnh)
                        </label>
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                            @foreach($product->images as $img)
                                <div class="bg-white rounded-xl border border-[#F0DAD6] p-2 space-y-2 shadow-2xs">
                                    <img src="{{ $img->image_url }}" alt="{{ $product->name }}" class="w-full h-24 object-cover rounded-lg">
                                    <div class="flex items-center justify-between gap-1">
                                        <button type="submit" form="set-primary-{{ $img->id }}"
                                                class="flex-1 text-[10px] font-bold bg-[#FCEDEA] hover:bg-[#DF7788] hover:text-white text-[#D96F83] px-2 py-1 rounded-lg transition">
                                            Đặt làm chính
                                        </button>
                                        <button type="submit" form="delete-gallery-{{ $img->id }}"
                                                onclick="return confirm('Xóa ảnh này khỏi bộ sưu tập?');"
                                                class="text-[10px] font-bold bg-rose-50 hover:bg-rose-500 hover:text-white text-rose-600 px-2 py-1 rounded-lg transition" title="Xóa ảnh">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <div class="pt-3 border-t border-[#F0DAD6]">
                    <label class="block text-xs font-bold text-[#594743] uppercase tracking-wider mb-2">Thêm ảnh mới vào bộ sưu tập</label>
                    <input type="file" name="gallery_files[]" accept="image/*" multiple
                           onchange="previewSellerMulti(this, 'edit-gallery-preview')"
                           class="w-full text-xs text-[#594743] file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-slate-700 file:text-white hover:file:bg-slate-800 file:cursor-pointer">
                    <div id="edit-gallery-preview" class="flex flex-wrap gap-2 mt-3 hidden"></div>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="flex items-center justify-end gap-3 pt-4 border-t border-[#F0DAD6]">
                <a href="{{ route('seller.products.index') }}" class="px-5 py-3 rounded-xl border border-[#F0DAD6] text-xs font-bold text-[#9A8580] hover:text-[#594743] transition">
                    Hủy bỏ
                </a>
                <button type="submit" class="bg-[#DF7788] hover:bg-[#D96F83] text-white text-xs font-bold px-6 py-3 rounded-xl shadow-md shadow-pink-200 transition flex items-center gap-2">
                    <i class="fa-solid fa-floppy-disk"></i> Cập Nhật Mẫu Hoa
                </button>
            </div>
        </form>

        @foreach($product->images as $img)
            <form id="set-primary-{{ $img->id }}" method="POST" action="{{ route('seller.products.images.primary', [$product->id, $img->id]) }}" class="hidden">
                @csrf
            </form>
            <form id="delete-gallery-{{ $img->id }}" method="POST" action="{{ route('seller.products.images.destroy', [$product->id, $img->id]) }}" class="hidden">
                @csrf
                @method('DELETE')
            </form>
        @endforeach
    </div>
</div>

@push('scripts')
<script>
    function previewSellerSingle(input, targetId) {
        const img = document.getElementById(targetId);
        if (input.files && input.files[0] && img) {
            img.src = URL.createObjectURL(input.files[0]);
            img.classList.remove('hidden');
        }
    }
    function previewSellerMulti(input, containerId) {
        const box = document.getElementById(containerId);
        if (!box) return;
        box.innerHTML = '';
        if (input.files && input.files.length > 0) {
            box.classList.remove('hidden');
            Array.from(input.files).forEach(file => {
                const img = document.createElement('img');
                img.src = URL.createObjectURL(file);
                img.className = 'w-16 h-16 rounded-xl object-cover border border-[#F0DAD6] shadow-2xs';
                box.appendChild(img);
            });
        } else {
            box.classList.add('hidden');
        }
    }
</script>
@endpush
@endsection
