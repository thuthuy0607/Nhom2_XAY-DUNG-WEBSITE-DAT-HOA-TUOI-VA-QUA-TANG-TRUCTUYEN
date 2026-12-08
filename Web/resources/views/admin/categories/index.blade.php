@extends('layouts.admin', ['title' => 'Quản lý danh mục hoa'])

@section('page_title', 'Quản lý danh mục hoa & quà tặng')

@section('content')
<div class="space-y-6">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Add Category Form -->
        <div class="bg-white p-6 rounded-2xl border shadow-sm">
            <h3 class="font-bold text-gray-900 text-base mb-1 flex items-center gap-2">
                <i class="fa-solid fa-folder-plus text-indigo-600"></i> Thêm danh mục mới
            </h3>
            <p class="text-xs text-gray-500 mb-4">Tạo nhóm sản phẩm hoa mới</p>

            <form method="POST" action="{{ route('admin.categories.store') }}" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Mã danh mục <span class="text-rose-500">*</span></label>
                    <input type="text" name="category_code" required placeholder="Ví dụ: CAT009"
                           class="w-full px-3 py-2 border rounded-xl text-xs uppercase font-bold focus:outline-none focus:border-indigo-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Tên danh mục <span class="text-rose-500">*</span></label>
                    <input type="text" name="name" required placeholder="Ví dụ: Hoa Lan Hồ Điệp..."
                           class="w-full px-3 py-2 border rounded-xl text-xs focus:outline-none focus:border-indigo-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Mô tả danh mục</label>
                    <textarea name="description" rows="3" placeholder="Mô tả ý nghĩa và mẫu hoa trong danh mục..."
                              class="w-full px-3 py-2 border rounded-xl text-xs focus:outline-none focus:border-indigo-500"></textarea>
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Ảnh đại diện danh mục</label>
                    <input type="file" name="image_file" accept="image/*"
                           class="w-full text-xs text-gray-500 file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-indigo-600 file:text-white hover:file:bg-indigo-700 file:cursor-pointer">
                </div>

                <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold py-2.5 rounded-xl shadow transition">
                    Thêm Danh Mục
                </button>
            </form>
        </div>

        <!-- Categories List -->
        <div class="lg:col-span-2 bg-white rounded-2xl border shadow-sm overflow-hidden">
            <div class="p-6 pb-4 border-b flex items-center justify-between">
                <div>
                    <h3 class="font-bold text-gray-900 text-base">Danh sách danh mục</h3>
                    <p class="text-xs text-gray-500">Các danh mục hoa hiện có trên hệ thống</p>
                </div>
                <span class="text-xs text-gray-500 font-bold">Tổng: {{ count($categories) }}</span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-gray-700">
                    <thead class="bg-gray-50 font-bold text-gray-500 uppercase tracking-wider">
                        <tr>
                            <th class="px-5 py-3.5">Mã & Tên danh mục</th>
                            <th class="px-5 py-3.5">Slug</th>
                            <th class="px-5 py-3.5">Số sản phẩm</th>
                            <th class="px-5 py-3.5">Trạng thái</th>
                            <th class="px-5 py-3.5 text-right">Xóa</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($categories as $cat)
                            <tr class="hover:bg-gray-50/60 transition">
                                <td class="px-5 py-4">
                                    <div class="flex items-start gap-3">
                                        <img src="{{ $cat->image ?: '/storage/categories/' . $cat->slug . '.jpg' }}"
                                             onerror="this.src='/storage/flowers/hoa-sinh-nhat/bo-hong-pastel-cuc-hoa-mi.jpg'"
                                             alt="{{ $cat->name }}"
                                             class="w-12 h-12 rounded-xl object-cover border flex-shrink-0">
                                        <div>
                                            <span class="font-bold text-xs bg-gray-100 px-2 py-0.5 rounded text-gray-700 mr-1">{{ $cat->category_code }}</span>
                                            <span class="font-bold text-gray-900 text-sm">{{ $cat->name }}</span>
                                            <p class="text-gray-500 text-[11px] mt-0.5">{{ $cat->description }}</p>
                                            <form method="POST" action="{{ route('admin.categories.image', $cat->id) }}" enctype="multipart/form-data" class="mt-1.5 flex items-center gap-2">
                                                @csrf
                                                <input type="file" name="image_file" accept="image/*" required class="text-[10px] text-gray-500 w-36">
                                                <button type="submit" class="text-[10px] font-bold bg-indigo-50 hover:bg-indigo-100 text-indigo-700 px-2 py-1 rounded">Đổi ảnh</button>
                                            </form>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-5 py-4 font-mono text-gray-500">
                                    {{ $cat->slug }}
                                </td>
                                <td class="px-5 py-4 font-bold text-indigo-600">
                                    {{ $cat->products_count }} mẫu hoa
                                </td>
                                <td class="px-5 py-4">
                                    <span class="font-bold px-2.5 py-1 rounded-full border text-[11px] bg-emerald-50 text-emerald-700 border-emerald-200">
                                        {{ $cat->status }}
                                    </span>
                                </td>
                                <td class="px-5 py-4 text-right">
                                    <form method="POST" action="{{ route('admin.categories.destroy', $cat->id) }}"
                                          onsubmit="return confirm('Bạn có chắc muốn xóa mềm danh mục này?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-rose-500 hover:bg-rose-50 p-2 rounded-lg transition" title="Xóa tạm thời">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-5 py-8 text-center text-gray-500">
                                    Chưa có danh mục nào.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
