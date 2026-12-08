@extends('layouts.seller', ['title' => 'Thêm mẫu hoa mới'])

@section('page_title', 'Thêm mẫu hoa & quà tặng mới')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-2xl border border-[#F0DAD6] shadow-sm p-8">
        <div class="flex items-center justify-between pb-6 mb-6 border-b border-[#F0DAD6]">
            <div>
                <h2 class="text-lg font-bold text-[#594743]">Thông tin mẫu hoa</h2>
                <p class="text-xs text-[#9A8580]">Tải ảnh lên hệ thống Laravel Storage và nhập thông số chi tiết</p>
            </div>
            <a href="{{ route('seller.products.index') }}" class="text-xs font-bold text-[#9A8580] hover:text-[#594743] bg-[#FCEDEA] px-3.5 py-2 rounded-xl transition">
                &larr; Quay lại danh sách
            </a>
        </div>

        <form method="POST" action="{{ route('seller.products.store') }}" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <!-- Basic Info Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Name -->
                <div class="md:col-span-2">
                    <label class="block text-xs font-bold text-[#594743] uppercase tracking-wider mb-2">Tên mẫu hoa <span class="text-rose-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name') }}" required
                           placeholder="Ví dụ: Bó hồng pastel dịu dàng"
                           class="w-full px-4 py-3 bg-[#FFF8F5] border border-[#F0DAD6] rounded-xl text-sm focus:outline-none focus:border-[#DF7788] text-[#594743]">
                    @error('name') <p class="text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- SKU -->
                <div>
                    <label class="block text-xs font-bold text-[#594743] uppercase tracking-wider mb-2">Mã SKU <span class="text-rose-500">*</span></label>
                    <input type="text" name="sku" value="{{ old('sku') }}" required
                           placeholder="Ví dụ: FLW012"
                           class="w-full px-4 py-3 bg-[#FFF8F5] border border-[#F0DAD6] rounded-xl text-sm focus:outline-none focus:border-[#DF7788] text-[#594743] uppercase">
                    @error('sku') <p class="text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- Category -->
                <div>
                    <label class="block text-xs font-bold text-[#594743] uppercase tracking-wider mb-2">Danh mục <span class="text-rose-500">*</span></label>
                    <select name="category_id" required
                            class="w-full px-4 py-3 bg-[#FFF8F5] border border-[#F0DAD6] rounded-xl text-sm focus:outline-none focus:border-[#DF7788] text-[#594743]">
                        <option value="">-- Chọn danh mục --</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id') <p class="text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- Price -->
                <div>
                    <label class="block text-xs font-bold text-[#594743] uppercase tracking-wider mb-2">Giá niêm yết (VNĐ) <span class="text-rose-500">*</span></label>
                    <input type="number" name="price" value="{{ old('price') }}" required min="0" step="1000"
                           placeholder="Ví dụ: 350000"
                           class="w-full px-4 py-3 bg-[#FFF8F5] border border-[#F0DAD6] rounded-xl text-sm focus:outline-none focus:border-[#DF7788] text-[#594743]">
                    @error('price') <p class="text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- Stock -->
                <div>
                    <label class="block text-xs font-bold text-[#594743] uppercase tracking-wider mb-2">Số lượng tồn kho <span class="text-rose-500">*</span></label>
                    <input type="number" name="stock" value="{{ old('stock', 20) }}" required min="0"
                           placeholder="Ví dụ: 25"
                           class="w-full px-4 py-3 bg-[#FFF8F5] border border-[#F0DAD6] rounded-xl text-sm focus:outline-none focus:border-[#DF7788] text-[#594743]">
                    @error('stock') <p class="text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- Occasion -->
                <div>
                    <label class="block text-xs font-bold text-[#594743] uppercase tracking-wider mb-2">Dịp tặng</label>
                    <input type="text" name="occasion" value="{{ old('occasion') }}"
                           placeholder="Ví dụ: Sinh nhật, Kỷ niệm, Tình yêu, Khai trương"
                           class="w-full px-4 py-3 bg-[#FFF8F5] border border-[#F0DAD6] rounded-xl text-sm focus:outline-none focus:border-[#DF7788] text-[#594743]">
                </div>

                <!-- Color -->
                <div>
                    <label class="block text-xs font-bold text-[#594743] uppercase tracking-wider mb-2">Tông màu chủ đạo</label>
                    <input type="text" name="color" value="{{ old('color') }}"
                           placeholder="Ví dụ: Hồng pastel, Đỏ nhung, Trắng kem, Vàng nắng"
                           class="w-full px-4 py-3 bg-[#FFF8F5] border border-[#F0DAD6] rounded-xl text-sm focus:outline-none focus:border-[#DF7788] text-[#594743]">
                </div>

                <!-- Status -->
                <div class="md:col-span-2">
                    <label class="block text-xs font-bold text-[#594743] uppercase tracking-wider mb-2">Trạng thái mở bán</label>
                    <select name="status" class="w-full px-4 py-3 bg-[#FFF8F5] border border-[#F0DAD6] rounded-xl text-sm focus:outline-none focus:border-[#DF7788] text-[#594743]">
                        <option value="active" {{ old('status') === 'active' ? 'selected' : '' }}>Đang mở bán ngay</option>
                        <option value="hidden" {{ old('status') === 'hidden' ? 'selected' : '' }}>Tạm ẩn</option>
                        <option value="out_of_stock" {{ old('status') === 'out_of_stock' ? 'selected' : '' }}>Hết hàng</option>
                    </select>
                </div>
            </div>

            <!-- Description -->
            <div>
                <label class="block text-xs font-bold text-[#594743] uppercase tracking-wider mb-2">Mô tả thành phần & Ý nghĩa hoa <span class="text-rose-500">*</span></label>
                <textarea name="description" rows="4" required
                          placeholder="Mô tả các loài hoa cấu thành, thông điệp truyền tải, hướng dẫn chăm sóc..."
                          class="w-full px-4 py-3 bg-[#FFF8F5] border border-[#F0DAD6] rounded-xl text-sm focus:outline-none focus:border-[#DF7788] text-[#594743]">{{ old('description') }}</textarea>
                @error('description') <p class="text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- Image Upload Section (Laravel Storage) -->
            <div class="p-5 bg-[#FCEDEA]/40 rounded-2xl border border-[#F0DAD6] space-y-4">
                <div>
                    <label class="block text-xs font-bold text-[#594743] uppercase tracking-wider mb-1">
                        Ảnh đại diện chính (Primary Image) <span class="text-rose-500">*</span>
                    </label>
                    <p class="text-xs text-[#9A8580] mb-3">Tải file ảnh từ máy tính lưu vào Laravel Storage (JPEG, PNG, JPG, WEBP tối đa 5MB)</p>
                    <input type="file" name="image_file" accept="image/*" required
                           onchange="previewCreatePrimary(this)"
                           class="w-full text-xs text-[#594743] file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-[#DF7788] file:text-white hover:file:bg-[#D96F83] file:cursor-pointer">
                    <img id="create-primary-preview" src="" alt="Preview" class="hidden mt-3 w-24 h-24 rounded-xl object-cover border border-[#F0DAD6] shadow-2xs">
                    @error('image_file') <p class="text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="pt-3 border-t border-[#F0DAD6]">
                    <label class="block text-xs font-bold text-[#594743] uppercase tracking-wider mb-1">
                        Ảnh phụ / Bộ sưu tập góc chụp khác (Gallery Images)
                    </label>
                    <p class="text-xs text-[#9A8580] mb-3">Có thể chọn nhiều ảnh cùng lúc để khách hàng xem chi tiết cận cảnh các góc hoa</p>
                    <input type="file" name="gallery_files[]" accept="image/*" multiple
                           onchange="previewCreateGallery(this)"
                           class="w-full text-xs text-[#594743] file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-slate-700 file:text-white hover:file:bg-slate-800 file:cursor-pointer">
                    <div id="create-gallery-preview" class="hidden flex flex-wrap gap-2 mt-3"></div>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="flex items-center justify-end gap-3 pt-4 border-t border-[#F0DAD6]">
                <a href="{{ route('seller.products.index') }}" class="px-5 py-3 rounded-xl border border-[#F0DAD6] text-xs font-bold text-[#9A8580] hover:text-[#594743] transition">
                    Hủy bỏ
                </a>
                <button type="submit" class="bg-[#DF7788] hover:bg-[#D96F83] text-white text-xs font-bold px-6 py-3 rounded-xl shadow-md shadow-pink-200 transition flex items-center gap-2">
                    <i class="fa-solid fa-cloud-arrow-up"></i> Lưu & Đăng Mẫu Hoa
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    function previewCreatePrimary(input) {
        const img = document.getElementById('create-primary-preview');
        if (input.files && input.files[0]) {
            img.src = URL.createObjectURL(input.files[0]);
            img.classList.remove('hidden');
        }
    }
    function previewCreateGallery(input) {
        const box = document.getElementById('create-gallery-preview');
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
