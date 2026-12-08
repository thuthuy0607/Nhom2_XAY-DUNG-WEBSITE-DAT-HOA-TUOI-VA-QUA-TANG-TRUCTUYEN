@extends('layouts.warehouse', ['title' => 'Tổng quan Kho hàng'])

@section('page_title', 'Bảng điều khiển Nhân viên Kho')

@section('content')
<div class="space-y-6">
    <!-- Stat Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-4">
        <div class="bg-white p-5 rounded-2xl border shadow-sm">
            <p class="text-[11px] font-bold text-slate-500 uppercase">Tổng mẫu trong kho</p>
            <p class="text-2xl font-black text-slate-900 mt-1">{{ $totalVariants }}</p>
            <p class="text-[11px] text-slate-500 mt-1">Khả dụng: <strong>{{ number_format($totalSellableStock) }}</strong> | Giữ đơn: <strong>{{ number_format($totalReservedStock) }}</strong></p>
        </div>

        <div class="bg-white p-5 rounded-2xl border shadow-sm">
            <p class="text-[11px] font-bold text-amber-600 uppercase">Sản phẩm sắp hết</p>
            <p class="text-2xl font-black text-amber-600 mt-1">{{ $lowStockCount }}</p>
            <a href="{{ route('warehouse.inventory.index', ['stock_status' => 'low_stock']) }}" class="text-[11px] text-amber-700 hover:underline font-semibold">Xem danh sách &rarr;</a>
        </div>

        <div class="bg-white p-5 rounded-2xl border shadow-sm">
            <p class="text-[11px] font-bold text-rose-600 uppercase">Sản phẩm hết hàng</p>
            <p class="text-2xl font-black text-rose-600 mt-1">{{ $outOfStockCount }}</p>
            <a href="{{ route('warehouse.inventory.index', ['stock_status' => 'out_of_stock']) }}" class="text-[11px] text-rose-700 hover:underline font-semibold">Xem danh sách &rarr;</a>
        </div>

        <div class="bg-white p-5 rounded-2xl border shadow-sm">
            <p class="text-[11px] font-bold text-indigo-600 uppercase">Phiếu nhập chờ duyệt</p>
            <p class="text-2xl font-black text-indigo-700 mt-1">{{ $pendingImportsCount }}</p>
            <p class="text-[11px] text-blue-600 mt-1">Chờ nhận thực tế: <strong>{{ $approvedImportsCount }}</strong></p>
        </div>

        <div class="bg-white p-5 rounded-2xl border shadow-sm">
            <p class="text-[11px] font-bold text-emerald-600 uppercase">Phiếu xuất chờ duyệt</p>
            <p class="text-2xl font-black text-emerald-700 mt-1">{{ $pendingExportsCount }}</p>
            <p class="text-[11px] text-blue-600 mt-1">Chờ xuất thực tế: <strong>{{ $approvedExportsCount }}</strong></p>
        </div>

        <div class="bg-white p-5 rounded-2xl border shadow-sm">
            <p class="text-[11px] font-bold text-slate-500 uppercase">Hàng hư hỏng / Kiểm kê</p>
            <p class="text-2xl font-black text-rose-600 mt-1">{{ $totalDamagedStock }}</p>
            <p class="text-[11px] text-slate-500 mt-1">Phiếu kiểm kê chờ: <strong>{{ $pendingAuditsCount }}</strong></p>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="flex flex-wrap gap-3 text-xs">
        <a href="{{ route('warehouse.imports.create') }}" class="px-4 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl font-bold shadow-sm">
            <i class="fa-solid fa-plus mr-1"></i> Lập phiếu nhập kho
        </a>
        <a href="{{ route('warehouse.exports.create') }}" class="px-4 py-2.5 bg-amber-600 hover:bg-amber-700 text-white rounded-xl font-bold shadow-sm">
            <i class="fa-solid fa-dolly mr-1"></i> Lập phiếu xuất kho
        </a>
        <a href="{{ route('warehouse.audits.create') }}" class="px-4 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl font-bold shadow-sm">
            <i class="fa-solid fa-clipboard-check mr-1"></i> Lập phiếu kiểm kê / điều chỉnh
        </a>
        <a href="{{ route('warehouse.transactions.index') }}" class="px-4 py-2.5 bg-slate-800 hover:bg-black text-white rounded-xl font-bold shadow-sm">
            <i class="fa-solid fa-clock-rotate-left mr-1"></i> Xem lịch sử giao dịch kho
        </a>
    </div>

    <!-- Orders Awaiting Export & Return -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-2xl border shadow-sm p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-bold text-sm text-slate-900 flex items-center gap-2">
                    <i class="fa-solid fa-box-open text-amber-600"></i> Đơn hàng Sales yêu cầu chuẩn bị xuất ({{ $exportRequestOrders->count() }})
                </h3>
                <a href="{{ route('warehouse.exports.index') }}" class="text-xs text-indigo-600 font-bold hover:underline">Xem tất cả</a>
            </div>
            <div class="space-y-3">
                @forelse($exportRequestOrders as $order)
                    <div class="p-3 rounded-xl bg-amber-50/50 border border-amber-200 flex items-center justify-between gap-3 text-xs">
                        <div>
                            <p class="font-mono font-bold text-indigo-700">#{{ $order->order_code }}</p>
                            <p class="text-slate-600">{{ $order->recipient_name }} &bull; {{ $order->items->sum('quantity') }} sản phẩm</p>
                            <p class="text-[11px] text-slate-400">Sales: {{ $order->salesUser?->full_name ?? '-' }} &bull; {{ $order->export_requested_at?->format('H:i d/m') }}</p>
                        </div>
                        <a href="{{ route('warehouse.exports.create', ['order_id' => $order->id]) }}" class="px-3 py-1.5 bg-amber-600 hover:bg-amber-700 text-white rounded-lg font-bold whitespace-nowrap">
                            Lập phiếu xuất
                        </a>
                    </div>
                @empty
                    <p class="text-xs text-slate-400 py-4 text-center">Không có đơn hàng nào đang chờ xuất kho.</p>
                @endforelse
            </div>
        </div>

        <div class="bg-white rounded-2xl border shadow-sm p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-bold text-sm text-slate-900 flex items-center gap-2">
                    <i class="fa-solid fa-rotate-left text-rose-600"></i> Đơn hoàn về chờ kiểm tra nhập kho ({{ $pendingReturnOrders->count() }})
                </h3>
                <a href="{{ route('warehouse.imports.index') }}" class="text-xs text-indigo-600 font-bold hover:underline">Xem phiếu nhập</a>
            </div>
            <div class="space-y-3">
                @forelse($pendingReturnOrders as $order)
                    <div class="p-3 rounded-xl bg-rose-50/50 border border-rose-200 flex items-center justify-between gap-3 text-xs">
                        <div>
                            <p class="font-mono font-bold text-rose-700">#{{ $order->order_code }}</p>
                            <p class="text-slate-600">Shipper: {{ $order->shipper?->full_name ?? '-' }} &bull; {{ $order->delivery_failed_reason ?: 'Khách hủy/hoàn' }}</p>
                        </div>
                        <a href="{{ route('warehouse.imports.create', ['order_id' => $order->id, 'import_type' => 'order_return']) }}" class="px-3 py-1.5 bg-rose-600 hover:bg-rose-700 text-white rounded-lg font-bold whitespace-nowrap">
                            Nhập hoàn kho
                        </a>
                    </div>
                @empty
                    <p class="text-xs text-slate-400 py-4 text-center">Không có đơn hoàn nào đang chờ kiểm tra.</p>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Low Stock & Recent Transactions -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-2xl border shadow-sm p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-bold text-sm text-slate-900">Cảnh báo hàng sắp hết / hết hàng</h3>
                <a href="{{ route('warehouse.inventory.index') }}" class="text-xs text-indigo-600 font-bold hover:underline">Tồn kho chi tiết</a>
            </div>
            <div class="divide-y text-xs">
                @forelse($lowStockVariants as $v)
                    <div class="py-2.5 flex items-center justify-between">
                        <div>
                            <p class="font-bold text-slate-800">{{ $v->product?->name }} ({{ $v->size }})</p>
                            <p class="text-[11px] font-mono text-slate-500">{{ $v->sku }}</p>
                        </div>
                        <span class="px-2.5 py-1 rounded-lg font-extrabold {{ $v->stock <= 0 ? 'bg-rose-100 text-rose-700' : 'bg-amber-100 text-amber-800' }}">
                            Có thể bán: {{ $v->stock }}
                        </span>
                    </div>
                @empty
                    <p class="text-xs text-slate-400 py-4 text-center">Tất cả sản phẩm đều đủ tồn kho.</p>
                @endforelse
            </div>
        </div>

        <div class="bg-white rounded-2xl border shadow-sm p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-bold text-sm text-slate-900">Lịch sử nhập / xuất / điều chỉnh gần đây</h3>
                <a href="{{ route('warehouse.transactions.index') }}" class="text-xs text-indigo-600 font-bold hover:underline">Xem toàn bộ</a>
            </div>
            <div class="divide-y text-xs">
                @forelse($recentTransactions as $tx)
                    <div class="py-2.5 flex items-center justify-between gap-2">
                        <div>
                            <p class="font-bold text-slate-800">{{ $tx->product_name }} <span class="font-mono text-slate-500">({{ $tx->product_sku }})</span></p>
                            <p class="text-[11px] text-slate-500">{{ $tx->typeLabel() }} &bull; {{ $tx->reference_code }} &bull; {{ $tx->actor_name }}</p>
                        </div>
                        <span class="font-black {{ $tx->quantity_change > 0 ? 'text-emerald-600' : 'text-rose-600' }}">
                            {{ $tx->quantity_change > 0 ? '+' . $tx->quantity_change : $tx->quantity_change }}
                        </span>
                    </div>
                @empty
                    <p class="text-xs text-slate-400 py-4 text-center">Chưa có giao dịch kho nào.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
