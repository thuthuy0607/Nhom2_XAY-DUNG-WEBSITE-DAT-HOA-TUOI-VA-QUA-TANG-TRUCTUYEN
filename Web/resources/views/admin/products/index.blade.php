@extends('layouts.admin', ['title' => 'Quản lý sản phẩm hoa'])

@section('page_title', 'Quản lý danh sách hoa tươi & quà tặng')

@section('content')
<div class="bg-white rounded-2xl border shadow-sm p-4 sm:p-6 space-y-6">
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <form action="{{ route('admin.products.index') }}" method="GET" class="flex flex-wrap flex-1 gap-2">
            <input type="text" name="keyword" value="{{ request('keyword') }}" placeholder="Tìm theo tên hoặc mã SKU hoa..."
                   class="text-xs border rounded-xl p-2.5 flex-1 min-w-[180px] focus:ring-indigo-500">
            <select name="category_id" class="text-xs border rounded-xl p-2.5 focus:ring-indigo-500">
                <option value="">Tất cả danh mục</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                @endforeach
            </select>
            <select name="status" class="text-xs border rounded-xl p-2.5 focus:ring-indigo-500">
                <option value="">Tất cả trạng thái</option>
                <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Đang mở bán</option>
                <option value="hidden" {{ request('status') === 'hidden' ? 'selected' : '' }}>Tạm ẩn</option>
                <option value="out_of_stock" {{ request('status') === 'out_of_stock' ? 'selected' : '' }}>Hết hàng</option>
                <option value="trashed" {{ request('status') === 'trashed' ? 'selected' : '' }}>Đã ẩn với khách (Đã xóa)</option>
            </select>
            <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-xl text-xs font-bold hover:bg-indigo-700">
                Lọc
            </button>
            @if(request()->hasAny(['keyword', 'category_id', 'status']))
                <a href="{{ route('admin.products.index') }}" class="px-3 py-2 bg-gray-100 text-gray-700 rounded-xl text-xs font-semibold hover:bg-gray-200">
                    Đặt lại
                </a>
            @endif
        </form>

        <div class="flex flex-wrap items-center gap-2.5">
            <a href="{{ route('admin.products.trash') }}" class="px-4 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-xl text-xs font-bold flex items-center gap-1.5 border">
                <i class="fa-solid fa-trash-can text-rose-500"></i> Thùng rác
                @if(($trashedCount ?? 0) > 0)
                    <span class="bg-rose-600 text-white text-[10px] px-1.5 py-0.5 rounded-full">{{ $trashedCount }}</span>
                @endif
            </a>
            <a href="{{ route('admin.products.create') }}" class="px-4 py-2.5 bg-rose-600 hover:bg-rose-700 text-white rounded-xl text-xs font-bold flex items-center gap-1.5 shadow">
                <i class="fa-solid fa-plus"></i> Thêm mẫu hoa mới
            </a>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-xs text-left">
            <thead class="bg-gray-50 border-b text-gray-500 uppercase font-semibold">
                <tr>
                    <th class="p-3">Mẫu hoa</th>
                    <th class="p-3">Mã SKU</th>
                    <th class="p-3">Danh mục</th>
                    <th class="p-3">Giá bán từ</th>
                    <th class="p-3">Biến thể size</th>
                    <th class="p-3">Tổng tồn</th>
                    <th class="p-3">Trạng thái</th>
                    <th class="p-3 text-right">Thao tác</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse($products as $p)
                    <tr class="hover:bg-gray-50/60 {{ $p->trashed() ? 'bg-amber-50/40' : '' }}">
                        <td class="p-3">
                            <div class="flex items-center space-x-3">
                                @if($p->image)
                                    <img src="{{ $p->image }}" alt="{{ $p->name }}" class="w-10 h-10 object-cover rounded-lg border flex-shrink-0 {{ $p->trashed() ? 'opacity-70' : '' }}">
                                @else
                                    <div class="w-10 h-10 rounded-lg border bg-gray-100 text-gray-400 flex items-center justify-center flex-shrink-0">
                                        <i class="fa-solid fa-spa"></i>
                                    </div>
                                @endif
                                <div>
                                    <span class="font-bold text-gray-900">{{ $p->name }}</span>
                                    @if($p->trashed())
                                        <span class="ml-1 inline-block px-1.5 py-0.5 rounded text-[10px] font-bold bg-amber-100 text-amber-800">Đã ẩn với khách</span>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td class="p-3 font-mono font-bold text-rose-600">{{ $p->sku }}</td>
                        <td class="p-3 text-gray-600">{{ $p->category?->name ?? 'Chưa phân loại' }}</td>
                        <td class="p-3 font-semibold">{{ number_format($p->price, 0, ',', '.') }} đ</td>
                        <td class="p-3">{{ $p->variants->count() }} kích thước</td>
                        <td class="p-3 font-bold {{ $p->total_stock > 0 ? 'text-emerald-600' : 'text-red-600' }}">{{ $p->total_stock }}</td>
                        <td class="p-3">
                            @if($p->trashed())
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-amber-100 text-amber-800">
                                    Đã ẩn với khách
                                </span>
                            @else
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold {{ $p->status === 'active' ? 'bg-emerald-100 text-emerald-800' : 'bg-gray-100 text-gray-600' }}">
                                    {{ $p->status }}
                                </span>
                            @endif
                        </td>
                        <td class="p-3 text-right">
                            <div class="inline-flex items-center justify-end gap-2">
                                <a href="{{ route('admin.products.edit', $p->id) }}"
                                   class="px-2.5 py-1 bg-indigo-50 hover:bg-indigo-100 text-indigo-700 rounded-lg font-semibold">
                                    Sửa
                                </a>
                                @if($p->trashed())
                                    <form action="{{ route('admin.products.restore', $p->id) }}" method="POST" class="inline">
                                        @csrf
                                        <input type="hidden" name="redirect_to" value="index">
                                        <button type="submit" class="px-2.5 py-1 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 rounded-lg font-semibold">
                                            Khôi phục
                                        </button>
                                    </form>
                                    <form action="{{ route('admin.products.forceDelete', $p->id) }}" method="POST" class="inline"
                                          onsubmit="return confirm('Xóa vĩnh viễn sản phẩm này? Dữ liệu đơn hàng lịch sử vẫn được giữ nguyên.');">
                                        @csrf
                                        @method('DELETE')
                                        <input type="hidden" name="redirect_to" value="index">
                                        <button type="submit" class="px-2.5 py-1 bg-rose-50 hover:bg-rose-100 text-rose-700 rounded-lg font-semibold">
                                            Xóa vĩnh viễn
                                        </button>
                                    </form>
                                @else
                                    <form action="{{ route('admin.products.toggle', $p->id) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="px-2.5 py-1 rounded-lg font-semibold {{ $p->status === 'active' ? 'bg-amber-50 text-amber-700 hover:bg-amber-100' : 'bg-emerald-50 text-emerald-700 hover:bg-emerald-100' }}">
                                            {{ $p->status === 'active' ? 'Tạm ẩn' : 'Kích hoạt' }}
                                        </button>
                                    </form>
                                    <form action="{{ route('admin.products.destroy', $p->id) }}" method="POST" class="inline"
                                          onsubmit="return confirm('Ẩn sản phẩm này khỏi người dùng? (Vẫn hiển thị với Người bán và Admin)');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-2.5 py-1 bg-rose-50 hover:bg-rose-100 text-rose-700 rounded-lg font-semibold">
                                            Xóa
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="p-8 text-center text-gray-400">Không tìm thấy sản phẩm phù hợp.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div>
        {{ $products->links() }}
    </div>
</div>
@endsection
