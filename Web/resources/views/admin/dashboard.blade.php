@extends('layouts.admin', ['title' => 'Tổng quan quản trị'])

@section('page_title', 'Bảng điều khiển tổng quan')

@section('content')
<div class="space-y-6">
    <!-- Stat Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-4">
        <div class="bg-white p-5 rounded-2xl border shadow-sm flex items-center justify-between">
            <div>
                <p class="text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Tổng doanh thu</p>
                <p class="text-base font-black text-indigo-700 mt-1">{{ number_format($totalRevenue, 0, ',', '.') }} đ</p>
            </div>
            <div class="w-9 h-9 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center">
                <i class="fa-solid fa-coins"></i>
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl border shadow-sm flex items-center justify-between">
            <div>
                <p class="text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Tổng đơn hàng</p>
                <p class="text-xl font-bold text-gray-900 mt-1">{{ $totalOrders }}</p>
                <p class="text-[11px] text-amber-600">Chờ duyệt: <strong>{{ $pendingOrders }}</strong></p>
            </div>
            <div class="w-9 h-9 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                <i class="fa-solid fa-receipt"></i>
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl border shadow-sm flex items-center justify-between">
            <div>
                <p class="text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Nhân viên</p>
                <p class="text-xl font-bold text-slate-900 mt-1">{{ $totalStaff }}</p>
            </div>
            <div class="w-9 h-9 rounded-xl bg-slate-100 text-slate-700 flex items-center justify-center">
                <i class="fa-solid fa-user-tie"></i>
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl border shadow-sm flex items-center justify-between">
            <div>
                <p class="text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Khách hàng</p>
                <p class="text-xl font-bold text-gray-900 mt-1">{{ $totalCustomers }}</p>
            </div>
            <div class="w-9 h-9 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center">
                <i class="fa-solid fa-users"></i>
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl border shadow-sm flex items-center justify-between">
            <div>
                <p class="text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Sản phẩm / Tồn bán</p>
                <p class="text-xl font-bold text-emerald-700 mt-1">{{ $totalProducts }}</p>
                <p class="text-[11px] text-gray-500">Khả dụng: <strong>{{ number_format($totalAvailableStock) }}</strong></p>
            </div>
            <div class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                <i class="fa-solid fa-boxes-stacked"></i>
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl border shadow-sm flex items-center justify-between">
            <div>
                <p class="text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Phiếu kho chờ duyệt</p>
                <p class="text-xl font-bold text-rose-600 mt-1">{{ $pendingReceiptsCount }}</p>
                <p class="text-[11px] text-amber-700">Sắp hết: {{ $lowStockCount }} | Hết: {{ $outOfStockCount }}</p>
            </div>
            <div class="w-9 h-9 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                <i class="fa-solid fa-clipboard-check"></i>
            </div>
        </div>
    </div>

    <!-- Recent Orders & Low Stock Alerts -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Recent Orders (2 cols) -->
        <div class="lg:col-span-2 bg-white rounded-2xl border shadow-sm p-6">
            <div class="flex justify-between items-center mb-4">
                <h3 class="font-bold text-gray-900 text-sm">Đơn hàng mới nhất</h3>
                <a href="{{ route('admin.orders.index') }}" class="text-xs text-indigo-600 hover:underline">Xem tất cả</a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-xs text-left">
                    <thead class="bg-gray-50 border-b text-gray-500 uppercase font-semibold">
                        <tr>
                            <th class="p-3">Mã đơn</th>
                            <th class="p-3">Khách hàng</th>
                            <th class="p-3">Tổng tiền</th>
                            <th class="p-3">Trạng thái</th>
                            <th class="p-3 text-right">Chi tiết</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @forelse($recentOrders as $order)
                            <tr>
                                <td class="p-3 font-mono font-bold text-indigo-600">{{ $order->order_code }}</td>
                                <td class="p-3">{{ $order->recipient_name }}</td>
                                <td class="p-3 font-semibold">{{ number_format($order->total_amount, 0, ',', '.') }} đ</td>
                                <td class="p-3">
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold
                                        @if($order->status === 'PENDING') bg-amber-100 text-amber-800
                                        @elseif($order->status === 'CONFIRMED') bg-blue-100 text-blue-800
                                        @elseif(in_array($order->status, ['DELIVERED', 'COMPLETED'])) bg-emerald-100 text-emerald-800
                                        @elseif(in_array($order->status, ['CANCELLED', 'DELIVERY_FAILED'])) bg-red-100 text-red-800
                                        @else bg-gray-100 text-gray-800 @endif">
                                        {{ $order->status }}
                                    </span>
                                </td>
                                <td class="p-3 text-right">
                                    <a href="{{ route('admin.orders.show', $order->order_code) }}" class="text-indigo-600 hover:underline font-semibold">Xem</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="p-4 text-center text-gray-400">Chưa có đơn hàng nào.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Low Stock Warning (1 col) -->
        <div class="lg:col-span-1 bg-white rounded-2xl border shadow-sm p-6">
            <h3 class="font-bold text-gray-900 text-sm mb-4 flex items-center gap-1.5 text-amber-700">
                <i class="fa-solid fa-triangle-exclamation"></i> Cảnh báo sắp hết hàng
            </h3>

            <div class="space-y-3">
                @forelse($lowStockVariants as $variant)
                    <div class="p-3 bg-amber-50/50 rounded-xl border border-amber-200 text-xs flex justify-between items-center">
                        <div>
                            <p class="text-xs font-bold text-gray-900 truncate w-36">
                                {{ $variant->product?->name ?? 'Sản phẩm' }}
                            </p>
                            <p class="text-[10px] text-gray-500">
                                SKU: {{ $variant->sku }} ({{ $variant->size }})
                                @if($variant->product?->trashed())
                                    <span class="text-amber-700 font-semibold">&bull; Đã ẩn với khách</span>
                                @endif
                            </p>
                        </div>
                        <div class="text-right">
                            <span class="text-xs font-extrabold text-red-600 block">Còn: {{ $variant->stock }}</span>
                        </div>
                    </div>
                @empty
                    <p class="text-xs text-gray-400 text-center py-6">Tồn kho các biến thể hiện tại đều ở mức an toàn.</p>
                @endforelse
            </div>

            <div class="mt-4 pt-4 border-t">
                <a href="{{ route('admin.inventory.index') }}" class="block text-center text-xs text-indigo-600 font-semibold hover:underline">
                    Quản lý tồn kho chi tiết <i class="fa-solid fa-arrow-right text-[10px]"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- Recent Warehouse Receipts & Employee Activities -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-2xl border shadow-sm p-6">
            <div class="flex justify-between items-center mb-4">
                <h3 class="font-bold text-gray-900 text-sm">Phiếu nhập – xuất kho gần đây</h3>
                <a href="{{ route('admin.warehouse.receipts.index') }}" class="text-xs text-indigo-600 hover:underline font-semibold">Duyệt phiếu kho &rarr;</a>
            </div>
            <div class="divide-y text-xs">
                @foreach($recentImports as $imp)
                    <div class="py-2.5 flex items-center justify-between">
                        <div>
                            <a href="{{ route('admin.warehouse.imports.show', $imp->id) }}" class="font-mono font-bold text-emerald-700 hover:underline">{{ $imp->code }}</a>
                            <span class="text-gray-500 ml-1">(Nhập &bull; {{ $imp->creator?->full_name }})</span>
                        </div>
                        <span class="px-2 py-0.5 rounded font-bold bg-slate-100 text-slate-700">{{ $imp->statusLabel() }}</span>
                    </div>
                @endforeach
                @foreach($recentExports as $exp)
                    <div class="py-2.5 flex items-center justify-between">
                        <div>
                            <a href="{{ route('admin.warehouse.exports.show', $exp->id) }}" class="font-mono font-bold text-amber-700 hover:underline">{{ $exp->code }}</a>
                            <span class="text-gray-500 ml-1">(Xuất &bull; {{ $exp->creator?->full_name }})</span>
                        </div>
                        <span class="px-2 py-0.5 rounded font-bold bg-slate-100 text-slate-700">{{ $exp->statusLabel() }}</span>
                    </div>
                @endforeach
                @if($recentImports->isEmpty() && $recentExports->isEmpty())
                    <p class="text-gray-400 text-center py-4">Chưa có phiếu nhập xuất nào.</p>
                @endif
            </div>
        </div>

        <div class="bg-white rounded-2xl border shadow-sm p-6">
            <div class="flex justify-between items-center mb-4">
                <h3 class="font-bold text-gray-900 text-sm">Hoạt động nhân viên gần đây</h3>
                <a href="{{ route('admin.activityLogs.index') }}" class="text-xs text-indigo-600 hover:underline font-semibold">Nhật ký đầy đủ &rarr;</a>
            </div>
            <div class="divide-y text-xs">
                @forelse($recentLogs as $log)
                    <div class="py-2.5 flex items-start justify-between gap-2">
                        <div>
                            <span class="font-bold text-gray-900">{{ $log->user_name }}</span>
                            <span class="text-[10px] px-1.5 py-0.5 rounded bg-indigo-50 text-indigo-700 font-bold ml-1">{{ $log->role_name ?? $log->role_slug }}</span>
                            <p class="text-gray-500 mt-0.5">{{ $log->action_type }} {{ $log->reference_code ? '(' . $log->reference_code . ')' : '' }} — {{ $log->reason }}</p>
                        </div>
                        <span class="text-[11px] text-gray-400 whitespace-nowrap">{{ $log->created_at?->format('H:i d/m') }}</span>
                    </div>
                @empty
                    <p class="text-gray-400 text-center py-4">Chưa có nhật ký hoạt động nào.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
