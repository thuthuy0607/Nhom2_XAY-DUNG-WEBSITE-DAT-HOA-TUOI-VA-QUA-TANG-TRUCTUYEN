@extends('layouts.admin', ['title' => 'Quản lý Banner quảng cáo'])

@section('page_title', 'Quản lý Banner & Chiến dịch hiển thị')

@section('content')
<div class="space-y-6">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Add Banner Form -->
        <div class="bg-white p-6 rounded-2xl border shadow-sm">
            <h3 class="font-bold text-gray-900 text-base mb-1 flex items-center gap-2">
                <i class="fa-solid fa-image text-indigo-600"></i> Thêm banner mới
            </h3>
            <p class="text-xs text-gray-500 mb-4">Tải ảnh banner lên Laravel Storage</p>

            <form method="POST" action="{{ route('admin.banners.store') }}" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Tiêu đề Banner <span class="text-rose-500">*</span></label>
                    <input type="text" name="title" required placeholder="Ví dụ: Trao Gửi Yêu Thương..."
                           class="w-full px-3 py-2 border rounded-xl text-xs focus:outline-none focus:border-indigo-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Phụ đề (Subtitle)</label>
                    <input type="text" name="subtitle" placeholder="Ví dụ: Ưu đãi 30% cho khách hàng mới..."
                           class="w-full px-3 py-2 border rounded-xl text-xs focus:outline-none focus:border-indigo-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Liên kết khi click (Link)</label>
                    <input type="text" name="link" value="/#products-section"
                           class="w-full px-3 py-2 border rounded-xl text-xs focus:outline-none focus:border-indigo-500">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Vị trí</label>
                        <select name="position" class="w-full px-3 py-2 border rounded-xl text-xs focus:outline-none focus:border-indigo-500">
                            <option value="hero">Hero Slider (Đầu trang)</option>
                            <option value="promo">Khuyến mãi giữa trang</option>
                            <option value="popup">Popup thông báo</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Thứ tự hiển thị</label>
                        <input type="number" name="sort_order" value="1" min="0"
                               class="w-full px-3 py-2 border rounded-xl text-xs focus:outline-none focus:border-indigo-500">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Ảnh Banner <span class="text-rose-500">*</span></label>
                    <input type="file" name="image_file" accept="image/*" required
                           class="w-full text-xs text-gray-500 file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-indigo-600 file:text-white hover:file:bg-indigo-700 file:cursor-pointer">
                </div>

                <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold py-2.5 rounded-xl shadow transition">
                    Tải Lên & Kích Hoạt Banner
                </button>
            </form>
        </div>

        <!-- Banners List -->
        <div class="lg:col-span-2 bg-white rounded-2xl border shadow-sm overflow-hidden flex flex-col justify-between">
            <div>
                <div class="p-6 pb-4 border-b flex items-center justify-between">
                    <div>
                        <h3 class="font-bold text-gray-900 text-base">Danh sách Banners</h3>
                        <p class="text-xs text-gray-500">Quản lý các banner đang hiển thị trên trang chủ</p>
                    </div>
                    <span class="text-xs text-gray-500 font-bold">Tổng: {{ $banners->total() }}</span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs text-gray-700">
                        <thead class="bg-gray-50 font-bold text-gray-500 uppercase tracking-wider">
                            <tr>
                                <th class="px-5 py-3.5">Hình ảnh</th>
                                <th class="px-5 py-3.5">Tiêu đề & Link</th>
                                <th class="px-5 py-3.5">Vị trí & Thứ tự</th>
                                <th class="px-5 py-3.5">Trạng thái</th>
                                <th class="px-5 py-3.5 text-right">Xóa</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($banners as $banner)
                                <tr class="hover:bg-gray-50/60 transition">
                                    <td class="px-5 py-4">
                                        <img src="{{ $banner->image }}" alt="{{ $banner->title }}"
                                             class="w-24 h-14 rounded-lg object-cover border shadow-sm">
                                    </td>
                                    <td class="px-5 py-4">
                                        <p class="font-bold text-gray-900 text-sm">{{ $banner->title }}</p>
                                        <p class="text-gray-500 mt-0.5">{{ $banner->subtitle }}</p>
                                        <a href="{{ $banner->link }}" target="_blank" class="text-indigo-600 hover:underline text-[11px] block mt-1">
                                            {{ $banner->link }}
                                        </a>
                                    </td>
                                    <td class="px-5 py-4">
                                        <span class="font-semibold bg-gray-100 px-2 py-0.5 rounded text-gray-700">{{ $banner->position }}</span>
                                        <span class="text-gray-500 block mt-1">Thứ tự: #{{ $banner->sort_order }}</span>
                                    </td>
                                    <td class="px-5 py-4">
                                        <form method="POST" action="{{ route('admin.banners.toggle', $banner->id) }}">
                                            @csrf
                                            <button type="submit" class="font-bold px-2.5 py-1 rounded-full border text-[11px] transition {{ $banner->is_active ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-gray-100 text-gray-700 border-gray-200' }}">
                                                {{ $banner->is_active ? 'Hiển thị' : 'Đã ẩn' }}
                                            </button>
                                        </form>
                                    </td>
                                    <td class="px-5 py-4 text-right">
                                        <form method="POST" action="{{ route('admin.banners.destroy', $banner->id) }}"
                                              onsubmit="return confirm('Bạn có chắc muốn xóa banner này?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-rose-500 hover:bg-rose-50 p-2 rounded-lg transition">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-5 py-8 text-center text-gray-500">
                                        Chưa có banner nào được tạo.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            @if($banners->hasPages())
                <div class="p-4 border-t bg-gray-50">
                    {{ $banners->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
