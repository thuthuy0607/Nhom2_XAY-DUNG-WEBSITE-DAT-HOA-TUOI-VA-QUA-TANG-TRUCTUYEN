@extends('layouts.admin', ['title' => 'Thùng rác sản phẩm'])

@section('page_title', 'Sản phẩm đã xóa tạm thời (Soft Delete)')

@section('content')
<div class="bg-white rounded-2xl border shadow-sm p-4 sm:p-6 space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-sm font-bold text-gray-900">Danh sách sản phẩm trong thùng rác</h2>
            <p class="text-xs text-gray-500 mt-0.5">Sản phẩm bị xóa mềm không hiển thị trên cửa hàng nhưng vẫn bảo toàn lịch sử đơn hàng.</p>
        </div>
        <a href="{{ route('admin.products.index') }}" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-xl text-xs font-bold">
            &larr; Quay lại danh sách sản phẩm
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-xs text-left">
            <thead class="bg-gray-50 border-b text-gray-500 uppercase font-semibold">
                <tr>
                    <th class="p-3">Sản phẩm</th>
                    <th class="p-3">SKU</th>
                    <th class="p-3">Danh mục</th>
                    <th class="p-3">Giá bán</th>
                    <th class="p-3">Ngày xóa</th>
                    <th class="p-3 text-right">Thao tác</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse($products as $p)
                    <tr>
                        <td class="p-3">
                            <div class="flex items-center space-x-3">
                                @if($p->image)
                                    <img src="{{ $p->image }}" alt="{{ $p->name }}" class="w-10 h-10 object-cover rounded-lg border opacity-70">
                                @endif
                                <span class="font-bold text-gray-600 line-through">{{ $p->name }}</span>
                            </div>
                        </td>
                        <td class="p-3 font-mono text-gray-600">{{ $p->sku }}</td>
                        <td class="p-3 text-gray-500">{{ $p->category?->name ?? 'N/A' }}</td>
                        <td class="p-3 font-semibold">{{ number_format($p->price, 0, ',', '.') }} đ</td>
                        <td class="p-3 text-gray-500">{{ $p->deleted_at?->format('d/m/Y H:i') }}</td>
                        <td class="p-3 text-right">
                            <div class="inline-flex items-center gap-2">
                                <form action="{{ route('admin.products.restore', $p->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="px-3 py-1.5 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 rounded-lg font-bold border border-emerald-200">
                                        <i class="fa-solid fa-rotate-left mr-1"></i> Khôi phục
                                    </button>
                                </form>
                                <form action="{{ route('admin.products.forceDelete', $p->id) }}" method="POST"
                                      onsubmit="return confirm('Xóa vĩnh viễn sản phẩm này? Dữ liệu đơn hàng lịch sử vẫn được giữ nguyên.');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-3 py-1.5 bg-rose-50 hover:bg-rose-100 text-rose-700 rounded-lg font-bold border border-rose-200">
                                        <i class="fa-solid fa-fire mr-1"></i> Xóa vĩnh viễn
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="p-8 text-center text-gray-400">Thùng rác hiện đang trống.</td>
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
