@extends('layouts.admin', ['title' => 'Chỉnh sửa sản phẩm'])

@section('page_title', 'Chỉnh sửa sản phẩm: ' . $product->name)

@section('content')
<div class="max-w-4xl bg-white rounded-2xl border shadow-sm p-6 sm:p-8">
    <div class="flex items-center justify-between pb-4 mb-6 border-b">
        <div>
            <h2 class="text-base font-bold text-gray-900">Cập nhật sản phẩm #{{ $product->sku }}</h2>
            <p class="text-xs text-gray-500">Thay đổi giá bán, tồn kho, trạng thái và hình ảnh qua Laravel Storage</p>
        </div>
        <a href="{{ route('admin.products.index') }}" class="text-xs font-bold text-gray-600 hover:text-gray-900 bg-gray-100 px-3.5 py-2 rounded-xl">
            &larr; Quay lại
        </a>
    </div>

    @if($product->trashed())
        <div class="mb-6 p-4 rounded-xl bg-amber-50 border border-amber-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="text-xs text-amber-800">
                <p class="font-bold flex items-center gap-1.5">
                    <i class="fa-solid fa-eye-slash"></i> Sản phẩm này hiện đang bị ẩn khỏi trang người dùng
                </p>
                <p class="mt-0.5 text-amber-700">Người bán và Admin vẫn có thể xem, chỉnh sửa hoặc khôi phục hiển thị lại.</p>
            </div>
            <form method="POST" action="{{ route('admin.products.restore', $product->id) }}">
                @csrf
                <input type="hidden" name="redirect_to" value="index">
                <button type="submit" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-bold transition whitespace-nowrap">
                    <i class="fa-solid fa-rotate-left mr-1"></i> Khôi phục hiển thị
                </button>
            </form>
        </div>
    @endif

    @if($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-700 rounded-xl p-4 mb-6 text-xs">
            <ul class="list-disc pl-5 space-y-0.5">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="sm:col-span-2">
                <label class="block text-xs font-bold text-gray-700 mb-1">Tên sản phẩm <span class="text-red-500">*</span></label>
                <input type="text" name="name" value="{{ old('name', $product->name) }}" required class="w-full text-xs border rounded-xl p-2.5">
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Mã SKU</label>
                <input type="text" value="{{ $product->sku }}" disabled class="w-full text-xs border rounded-xl p-2.5 bg-gray-100 text-gray-500 font-mono">
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Danh mục <span class="text-red-500">*</span></label>
                <select name="category_id" required class="w-full text-xs border rounded-xl p-2.5">
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id', $product->category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Giá bán (VNĐ) <span class="text-red-500">*</span></label>
                <input type="number" name="price" value="{{ old('price', (int)$product->price) }}" required min="0" step="1000" class="w-full text-xs border rounded-xl p-2.5 font-bold">
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Tồn kho biến thể chính <span class="text-red-500">*</span></label>
                <input type="number" name="stock" value="{{ old('stock', $product->variants->first()?->stock ?? 0) }}" required min="0" class="w-full text-xs border rounded-xl p-2.5 font-bold">
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Dịp tặng</label>
                <input type="text" name="occasion" value="{{ old('occasion', $product->occasion) }}" class="w-full text-xs border rounded-xl p-2.5">
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Tông màu</label>
                <input type="text" name="color" value="{{ old('color', $product->color) }}" class="w-full text-xs border rounded-xl p-2.5">
            </div>

            <div class="sm:col-span-2">
                <label class="block text-xs font-bold text-gray-700 mb-1">Trạng thái kinh doanh</label>
                <select name="status" class="w-full text-xs border rounded-xl p-2.5">
                    <option value="active" {{ old('status', $product->status) === 'active' ? 'selected' : '' }}>Đang mở bán (active)</option>
                    <option value="hidden" {{ old('status', $product->status) === 'hidden' ? 'selected' : '' }}>Tạm ẩn (hidden)</option>
                    <option value="out_of_stock" {{ old('status', $product->status) === 'out_of_stock' ? 'selected' : '' }}>Hết hàng (out_of_stock)</option>
                </select>
            </div>

            <div class="sm:col-span-2">
                <label class="block text-xs font-bold text-gray-700 mb-1">Mô tả sản phẩm</label>
                <textarea name="description" rows="3" class="w-full text-xs border rounded-xl p-2.5">{{ old('description', $product->description) }}</textarea>
            </div>

            <div class="sm:col-span-2 p-4 bg-gray-50 rounded-xl border space-y-3">
                <label class="block text-xs font-bold text-gray-700">Hình ảnh sản phẩm (JPG, JPEG, PNG, WEBP &le; 5MB)</label>
                <div class="flex flex-col sm:flex-row sm:items-center gap-4">
                    @if($product->image)
                        <img src="{{ $product->image }}" alt="{{ $product->name }}" class="w-20 h-20 object-cover rounded-xl border bg-white flex-shrink-0">
                    @endif
                    <div class="flex-1 space-y-2">
                        <input type="file" name="image_file" accept="image/jpeg,image/png,image/jpg,image/webp" class="w-full text-xs">
                        @if($product->image)
                            <label class="inline-flex items-center gap-1.5 text-xs text-rose-600 font-semibold cursor-pointer">
                                <input type="checkbox" name="remove_primary_image" value="1" class="rounded">
                                Xóa ảnh hiện tại (an toàn với đơn hàng lịch sử)
                            </label>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="flex justify-end gap-3 pt-4 border-t">
            <a href="{{ route('admin.products.index') }}" class="px-5 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-xl text-xs font-bold">Hủy</a>
            <button type="submit" class="px-6 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-xs font-bold shadow">Lưu thay đổi</button>
        </div>
    </form>
</div>
@endsection
