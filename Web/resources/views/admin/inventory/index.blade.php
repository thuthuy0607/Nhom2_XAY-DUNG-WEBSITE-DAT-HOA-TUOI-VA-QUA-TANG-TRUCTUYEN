@extends('layouts.admin', ['title' => 'Quản lý tồn kho hoa tươi'])

@section('page_title', 'Quản lý Tồn kho Sản phẩm Hoa & Quà tặng')

@section('content')
<div class="space-y-6">
    <!-- Summary Cards -->
    <div class="grid grid-cols-2 md:grid-cols-5 gap-4 text-xs">
        <div class="bg-white p-4 rounded-2xl border shadow-sm">
            <span class="text-gray-500 font-semibold">Tổng mã SP</span>
            <p class="text-xl font-black text-gray-900 mt-1">{{ number_format($summary['total_skus']) }}</p>
        </div>
        <div class="bg-white p-4 rounded-2xl border shadow-sm">
            <span class="text-gray-500 font-semibold">Tổng tồn kho</span>
            <p class="text-xl font-black text-indigo-700 mt-1">{{ number_format($summary['total_physical']) }}</p>
        </div>
        <div class="bg-white p-4 rounded-2xl border shadow-sm">
            <span class="text-gray-500 font-semibold">Đã đặt / Chờ xuất</span>
            <p class="text-xl font-black text-blue-600 mt-1">{{ number_format($summary['total_reserved']) }}</p>
        </div>
        <div class="bg-white p-4 rounded-2xl border shadow-sm">
            <span class="text-gray-500 font-semibold">Có thể bán</span>
            <p class="text-xl font-black text-emerald-600 mt-1">{{ number_format($summary['total_available']) }}</p>
        </div>
        <div class="bg-white p-4 rounded-2xl border shadow-sm">
            <span class="text-gray-500 font-semibold">Sắp hết / Hết hàng</span>
            <p class="text-xl font-black text-rose-600 mt-1">{{ $summary['low_stock_count'] }} / {{ $summary['out_of_stock_count'] }}</p>
        </div>
    </div>

    <div class="bg-amber-50 border border-amber-200 rounded-2xl p-4 text-xs text-amber-900 flex flex-wrap items-center justify-between gap-3">
        <span><i class="fa-solid fa-lock mr-1.5"></i> <strong>Kiểm soát chứng từ kho:</strong> Tồn kho chỉ thay đổi qua Phiếu nhập, Phiếu xuất hoặc Phiếu kiểm kê/điều chỉnh đã được xác nhận.</span>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.warehouse.receipts.index') }}" class="px-3 py-1.5 bg-indigo-600 text-white rounded-lg font-bold">Duyệt phiếu kho</a>
            <a href="{{ route('warehouse.audits.create') }}" class="px-3 py-1.5 bg-amber-600 text-white rounded-lg font-bold">Lập phiếu điều chỉnh</a>
            <a href="{{ route('admin.inventory.transactions') }}" class="px-3 py-1.5 bg-slate-800 text-white rounded-lg font-bold">Lịch sử giao dịch kho</a>
            <a href="{{ route('admin.inventory.export', request()->query()) }}" class="px-3 py-1.5 bg-emerald-700 text-white rounded-lg font-bold">
                <i class="fa-solid fa-file-excel mr-1"></i> Xuất Excel/CSV
            </a>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-2xl border shadow-sm p-5">
        <form action="{{ route('admin.inventory.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 text-xs">
            <input type="text" name="keyword" value="{{ request('keyword') }}" placeholder="Tìm mã SP (SKU) hoặc tên..."
                   class="border rounded-xl p-2.5 focus:ring-indigo-500">
            <select name="category_id" class="border rounded-xl p-2.5">
                <option value="">-- Tất cả danh mục --</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                @endforeach
            </select>
            <select name="stock_status" class="border rounded-xl p-2.5">
                <option value="">-- Trạng thái tồn kho --</option>
                <option value="in_stock" {{ request('stock_status') === 'in_stock' ? 'selected' : '' }}>Còn hàng (&ge; 10)</option>
                <option value="low_stock" {{ request('stock_status') === 'low_stock' ? 'selected' : '' }}>Sắp hết (1 - 9)</option>
                <option value="out_of_stock" {{ request('stock_status') === 'out_of_stock' ? 'selected' : '' }}>Hết hàng (0)</option>
            </select>
            <select name="quality_status" class="border rounded-xl p-2.5">
                <option value="">-- Tình trạng chất lượng --</option>
                <option value="good" {{ request('quality_status') === 'good' ? 'selected' : '' }}>Tốt</option>
                <option value="near_expiry" {{ request('quality_status') === 'near_expiry' ? 'selected' : '' }}>Sắp héo</option>
                <option value="damaged" {{ request('quality_status') === 'damaged' ? 'selected' : '' }}>Hư hỏng/Dập</option>
                <option value="expired" {{ request('quality_status') === 'expired' ? 'selected' : '' }}>Hết hạn</option>
            </select>
            <div class="flex gap-2">
                <button type="submit" class="flex-1 px-4 py-2 bg-indigo-600 text-white rounded-xl font-bold hover:bg-indigo-700">Lọc</button>
                <a href="{{ route('admin.inventory.index') }}" class="px-3 py-2 bg-gray-100 text-gray-700 rounded-xl font-bold">Reset</a>
            </div>
        </form>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-2xl border shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-xs text-left">
                <thead class="bg-gray-50 border-b uppercase font-semibold text-gray-500">
                    <tr>
                        <th class="p-3">Mã SP</th>
                        <th class="p-3">Tên sản phẩm</th>
                        <th class="p-3 text-center">Tồn kho</th>
                        <th class="p-3 text-center">Đã đặt/chờ xuất</th>
                        <th class="p-3 text-center">Có thể bán</th>
                        <th class="p-3 text-center">Hư hỏng</th>
                        <th class="p-3 text-center">Trạng thái</th>
                        <th class="p-3 text-right">Giá vốn</th>
                        <th class="p-3 text-right">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse($variants as $var)
                        @php
                            $stockBadge = $var->stock <= 0
                                ? ['Hết hàng', 'bg-rose-100 text-rose-800']
                                : ($var->stock < 10 ? ['Sắp hết', 'bg-amber-100 text-amber-800'] : ['Còn hàng', 'bg-emerald-100 text-emerald-800']);
                        @endphp
                        <tr class="hover:bg-gray-50/70">
                            <td class="p-3 font-mono font-bold text-rose-600">{{ $var->sku }}</td>
                            <td class="p-3 font-semibold text-gray-900">
                                {{ $var->product?->name }} ({{ $var->size }})
                                @if($var->product?->trashed())
                                    <span class="ml-1 px-1.5 py-0.5 rounded text-[10px] font-bold bg-amber-100 text-amber-800">Đã ẩn với khách</span>
                                @endif
                                <span class="block text-[11px] text-gray-400 font-normal">{{ $var->product?->category?->name }}</span>
                            </td>
                            <td class="p-3 text-center font-bold text-gray-800">{{ $var->physical_stock }}</td>
                            <td class="p-3 text-center font-bold text-blue-600">{{ $var->reserved_stock }}</td>
                            <td class="p-3 text-center font-extrabold {{ $var->stock <= 0 ? 'text-rose-600' : ($var->stock < 10 ? 'text-amber-600' : 'text-emerald-600') }}">
                                {{ $var->stock }}
                            </td>
                            <td class="p-3 text-center font-bold text-rose-500">{{ $var->damaged_stock }}</td>
                            <td class="p-3 text-center">
                                <span class="px-2.5 py-1 rounded-full font-bold {{ $stockBadge[1] }}">{{ $stockBadge[0] }}</span>
                            </td>
                            <td class="p-3 text-right">
                                <form action="{{ route('admin.inventory.update', $var->id) }}" method="POST" class="inline-flex items-center gap-1">
                                    @csrf
                                    <input type="number" name="cost_price" value="{{ (int) $var->cost_price }}" min="0" class="w-24 text-xs border rounded-lg p-1 text-right">
                                    <button type="submit" class="px-2 py-1 bg-slate-800 text-white rounded-lg text-[10px] font-bold" title="Lưu giá vốn">Lưu GV</button>
                                </form>
                            </td>
                            <td class="p-3 text-right whitespace-nowrap space-x-1">
                                <a href="{{ route('admin.inventory.transactions', ['sku' => $var->sku]) }}" class="px-2.5 py-1 bg-indigo-50 text-indigo-700 rounded-lg font-bold">Lịch sử NX</a>
                                <a href="{{ route('warehouse.audits.create', ['variant_id' => $var->id]) }}" class="px-2.5 py-1 bg-amber-50 text-amber-700 rounded-lg font-bold">Điều chỉnh</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="9" class="p-8 text-center text-gray-400">Không tìm thấy sản phẩm nào.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t">{{ $variants->links() }}</div>
    </div>
</div>
@endsection
