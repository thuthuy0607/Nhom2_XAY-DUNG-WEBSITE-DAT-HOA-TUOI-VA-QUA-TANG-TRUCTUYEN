@extends('layouts.admin', ['title' => 'Thêm sản phẩm mới'])

@section('page_title', 'Thêm mới sản phẩm & Biến thể')

@section('content')
<div class="max-w-4xl bg-white rounded-2xl border shadow-sm p-6 sm:p-8">
    @if($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-700 rounded-xl p-4 mb-6 text-xs">
            <p class="font-bold mb-1">Vui lòng kiểm tra lại dữ liệu:</p>
            <ul class="list-disc pl-5 space-y-0.5">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf

        <div class="border-b pb-4 mb-4">
            <h3 class="font-bold text-gray-900 text-sm">1. Thông tin chung sản phẩm</h3>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Mã sản phẩm SKU (VD: FLW050) <span class="text-red-500">*</span></label>
                <input type="text" name="sku" value="{{ old('sku') }}" required
                       class="w-full text-xs border rounded-xl p-2.5 uppercase font-mono">
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Tên sản phẩm <span class="text-red-500">*</span></label>
                <input type="text" name="name" value="{{ old('name') }}" required
                       class="w-full text-xs border rounded-xl p-2.5">
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Danh mục <span class="text-red-500">*</span></label>
                <select name="category_id" required class="w-full text-xs border rounded-xl p-2.5">
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Dịp tặng (Occasion)</label>
                <input type="text" name="occasion" value="{{ old('occasion') }}" placeholder="Sinh nhật, Khai trương, Tình yêu..."
                       class="w-full text-xs border rounded-xl p-2.5">
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Tông màu</label>
                <input type="text" name="color" value="{{ old('color') }}" placeholder="Hồng pastel, Đỏ, Trắng..."
                       class="w-full text-xs border rounded-xl p-2.5">
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Giá bán cơ sở (VNĐ) <span class="text-red-500">*</span></label>
                <input type="number" name="price" value="{{ old('price', 250000) }}" required min="0" step="1000"
                       class="w-full text-xs border rounded-xl p-2.5 font-bold">
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Tải ảnh sản phẩm (JPG, PNG, WEBP &le; 5MB)</label>
                <input type="file" name="image_file" accept="image/jpeg,image/png,image/jpg,image/webp"
                       class="w-full text-xs border rounded-xl p-2 bg-gray-50">
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Hoặc Link hình ảnh sản phẩm</label>
                <input type="url" name="image" value="{{ old('image') }}" placeholder="https://..."
                       class="w-full text-xs border rounded-xl p-2.5">
            </div>

            <div class="sm:col-span-2">
                <label class="block text-xs font-bold text-gray-700 mb-1">Mô tả sản phẩm</label>
                <textarea name="description" rows="3" class="w-full text-xs border rounded-xl p-2.5">{{ old('description') }}</textarea>
            </div>
        </div>

        <div class="border-b pb-4 pt-4 mb-4">
            <h3 class="font-bold text-gray-900 text-sm">2. Khởi tạo các biến thể (Size, SKU, Giá, Tồn kho)</h3>
        </div>

        <div class="overflow-x-auto border rounded-xl">
            <table class="w-full text-xs text-left" id="variants-table">
                <thead class="bg-gray-50 border-b uppercase font-semibold text-gray-500">
                    <tr>
                        <th class="p-2.5">Size</th>
                        <th class="p-2.5">Mã SKU biến thể</th>
                        <th class="p-2.5">Giá bán</th>
                        <th class="p-2.5">Số lượng kho</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    <tr>
                        <td class="p-2">
                            <input type="text" name="variants[0][size]" value="{{ old('variants.0.size', 'M') }}" required class="w-full text-xs border rounded p-1.5">
                        </td>
                        <td class="p-2">
                            <input type="text" name="variants[0][sku]" value="{{ old('variants.0.sku', 'FLW-NEW-M') }}" required class="w-full text-xs border rounded p-1.5 font-mono uppercase">
                        </td>
                        <td class="p-2">
                            <input type="number" name="variants[0][price]" value="{{ old('variants.0.price', 250000) }}" required min="0" class="w-full text-xs border rounded p-1.5">
                        </td>
                        <td class="p-2">
                            <input type="number" name="variants[0][stock]" value="{{ old('variants.0.stock', 30) }}" required min="0" class="w-full text-xs border rounded p-1.5">
                        </td>
                    </tr>
                    <tr>
                        <td class="p-2">
                            <input type="text" name="variants[1][size]" value="{{ old('variants.1.size', 'L') }}" required class="w-full text-xs border rounded p-1.5">
                        </td>
                        <td class="p-2">
                            <input type="text" name="variants[1][sku]" value="{{ old('variants.1.sku', 'FLW-NEW-L') }}" required class="w-full text-xs border rounded p-1.5 font-mono uppercase">
                        </td>
                        <td class="p-2">
                            <input type="number" name="variants[1][price]" value="{{ old('variants.1.price', 320000) }}" required min="0" class="w-full text-xs border rounded p-1.5">
                        </td>
                        <td class="p-2">
                            <input type="number" name="variants[1][stock]" value="{{ old('variants.1.stock', 20) }}" required min="0" class="w-full text-xs border rounded p-1.5">
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="flex justify-end space-x-3 pt-4">
            <a href="{{ route('admin.products.index') }}" class="px-5 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-xl text-xs font-bold">
                Hủy
            </a>
            <button type="submit" class="px-6 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-xs font-bold shadow">
                Lưu sản phẩm
            </button>
        </div>
    </form>
</div>
@endsection
