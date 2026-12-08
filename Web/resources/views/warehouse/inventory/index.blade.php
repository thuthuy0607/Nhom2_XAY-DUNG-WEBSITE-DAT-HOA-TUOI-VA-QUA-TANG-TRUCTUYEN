@extends('layouts.warehouse', ['title' => 'Quản lý Tồn kho'])

@section('page_title', 'Bảng Tồn Kho & Tình Trạng Chất Lượng')

@section('content')
<div class="space-y-6">
    <!-- Summary -->
    <div class="grid grid-cols-2 md:grid-cols-5 gap-4 text-xs">
        <div class="bg-white p-4 rounded-2xl border shadow-sm">
            <span class="text-slate-500 font-semibold">Tổng mã SKU</span>
            <p class="text-xl font-black text-slate-900 mt-1">{{ number_format($summary['total_skus']) }}</p>
        </div>
        <div class="bg-white p-4 rounded-2xl border shadow-sm">
            <span class="text-slate-500 font-semibold">Tổng tồn kho</span>
            <p class="text-xl font-black text-indigo-700 mt-1">{{ number_format($summary['total_physical']) }}</p>
        </div>
        <div class="bg-white p-4 rounded-2xl border shadow-sm">
            <span class="text-slate-500 font-semibold">Đã đặt / Chờ xuất</span>
            <p class="text-xl font-black text-blue-600 mt-1">{{ number_format($summary['total_reserved']) }}</p>
        </div>
        <div class="bg-white p-4 rounded-2xl border shadow-sm">
            <span class="text-slate-500 font-semibold">Có thể bán</span>
            <p class="text-xl font-black text-emerald-600 mt-1">{{ number_format($summary['total_available']) }}</p>
        </div>
        <div class="bg-white p-4 rounded-2xl border shadow-sm">
            <span class="text-slate-500 font-semibold">Sắp hết / Hết hàng</span>
            <p class="text-xl font-black text-rose-600 mt-1">{{ $summary['low_stock_count'] }} / {{ $summary['out_of_stock_count'] }}</p>
        </div>
    </div>

    <div class="bg-amber-50 border border-amber-200 rounded-2xl p-4 text-xs text-amber-900 flex flex-wrap items-center justify-between gap-3">
        <span><i class="fa-solid fa-shield-halved mr-1.5"></i> <strong>Nguyên tắc kiểm soát kho:</strong> Không được sửa trực tiếp số lượng tồn kho. Mọi thay đổi số lượng phải thông qua Phiếu nhập kho, Phiếu xuất kho hoặc Phiếu điều chỉnh/kiểm kê.</span>
        <div class="flex gap-2">
            <a href="{{ route('warehouse.audits.create') }}" class="px-3 py-1.5 bg-amber-600 text-white rounded-lg font-bold">Lập phiếu kiểm kê</a>
            <a href="{{ route('warehouse.inventory.export', request()->query()) }}" class="px-3 py-1.5 bg-emerald-700 text-white rounded-lg font-bold">
                <i class="fa-solid fa-file-excel mr-1"></i> Xuất báo cáo Excel/CSV
            </a>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-2xl border shadow-sm p-5">
        <form method="GET" action="{{ route('warehouse.inventory.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 text-xs">
            <input type="text" name="keyword" value="{{ request('keyword') }}" placeholder="Tìm mã SP (SKU) hoặc tên..." class="border rounded-xl p-2.5">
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
                <option value="">-- Chất lượng hoa --</option>
                <option value="good" {{ request('quality_status') === 'good' ? 'selected' : '' }}>Tươi tốt (good)</option>
                <option value="near_expiry" {{ request('quality_status') === 'near_expiry' ? 'selected' : '' }}>Sắp héo/hết hạn</option>
                <option value="damaged" {{ request('quality_status') === 'damaged' ? 'selected' : '' }}>Dập / Hư hỏng</option>
                <option value="expired" {{ request('quality_status') === 'expired' ? 'selected' : '' }}>Hết hạn</option>
            </select>
            <div class="flex gap-2">
                <button type="submit" class="flex-1 bg-amber-600 hover:bg-amber-700 text-white font-bold rounded-xl px-4 py-2">Lọc</button>
                <a href="{{ route('warehouse.inventory.index') }}" class="px-3 py-2 bg-slate-100 rounded-xl font-bold text-slate-700">Reset</a>
            </div>
        </form>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-2xl border shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 border-b text-slate-500 uppercase font-bold">
                    <tr>
                        <th class="p-3">Mã SP</th>
                        <th class="p-3">Tên sản phẩm</th>
                        <th class="p-3 text-center">Tồn kho</th>
                        <th class="p-3 text-center">Đã đặt/chờ xuất</th>
                        <th class="p-3 text-center">Có thể bán</th>
                        <th class="p-3 text-center">Hư hỏng</th>
                        <th class="p-3 text-center">Trạng thái</th>
                        <th class="p-3">Báo cáo chất lượng</th>
                        <th class="p-3 text-right">Lịch sử</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse($variants as $var)
                        @php
                            $stockBadge = $var->stock <= 0
                                ? ['Hết hàng', 'bg-rose-100 text-rose-800']
                                : ($var->stock < 10 ? ['Sắp hết', 'bg-amber-100 text-amber-800'] : ['Còn hàng', 'bg-emerald-100 text-emerald-800']);
                        @endphp
                        <tr class="hover:bg-slate-50/70">
                            <td class="p-3 font-mono font-bold text-rose-600">{{ $var->sku }}</td>
                            <td class="p-3">
                                <span class="font-bold text-slate-900 block">{{ $var->product?->name }} ({{ $var->size }})</span>
                                <span class="text-[11px] text-slate-500">{{ $var->product?->category?->name }}</span>
                            </td>
                            <td class="p-3 text-center font-bold text-slate-800">{{ $var->physical_stock }}</td>
                            <td class="p-3 text-center font-bold text-blue-600">{{ $var->reserved_stock }}</td>
                            <td class="p-3 text-center font-black {{ $var->stock <= 0 ? 'text-rose-600' : ($var->stock < 10 ? 'text-amber-600' : 'text-emerald-600') }}">
                                {{ $var->stock }}
                            </td>
                            <td class="p-3 text-center font-bold text-rose-500">{{ $var->damaged_stock }}</td>
                            <td class="p-3 text-center">
                                <span class="px-2.5 py-1 rounded-full font-bold {{ $stockBadge[1] }}">{{ $stockBadge[0] }}</span>
                            </td>
                            <td class="p-3">
                                <form method="POST" action="{{ route('warehouse.inventory.quality', $var->id) }}" class="flex flex-wrap items-center gap-1.5">
                                    @csrf
                                    <select name="quality_status" class="border rounded-lg px-2 py-1 text-[11px]">
                                        <option value="good" {{ $var->quality_status === 'good' ? 'selected' : '' }}>Tốt</option>
                                        <option value="near_expiry" {{ $var->quality_status === 'near_expiry' ? 'selected' : '' }}>Sắp héo</option>
                                        <option value="damaged" {{ $var->quality_status === 'damaged' ? 'selected' : '' }}>Hư hỏng/Dập</option>
                                        <option value="expired" {{ $var->quality_status === 'expired' ? 'selected' : '' }}>Hết hạn</option>
                                    </select>
                                    <input type="text" name="quality_note" value="{{ $var->quality_note }}" placeholder="Ghi chú..." class="border rounded-lg px-2 py-1 text-[11px] w-28">
                                    <button type="submit" class="px-2.5 py-1 bg-slate-800 text-white rounded-lg text-[11px] font-bold">Lưu</button>
                                </form>
                            </td>
                            <td class="p-3 text-right whitespace-nowrap">
                                <a href="{{ route('warehouse.transactions.index', ['sku' => $var->sku]) }}" class="px-2.5 py-1 bg-indigo-50 text-indigo-700 rounded-lg font-bold hover:bg-indigo-100">
                                    Lịch sử NX
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="9" class="p-8 text-center text-slate-400">Không có sản phẩm nào phù hợp.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t">{{ $variants->links() }}</div>
    </div>
</div>
@endsection
