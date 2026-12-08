@extends('layouts.warehouse', ['title' => 'Danh sách Phiếu xuất kho'])

@section('page_title', 'Quản lý Phiếu Xuất Kho')

@section('content')
<div class="space-y-6">
    @if($pendingOrderRequests->isNotEmpty())
        <div class="bg-amber-50 border border-amber-200 rounded-2xl p-4 space-y-3">
            <h3 class="text-xs font-bold text-amber-900 uppercase flex items-center gap-1.5">
                <i class="fa-solid fa-bell"></i> Đơn hàng đã xác nhận chờ lập phiếu xuất ({{ $pendingOrderRequests->count() }})
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3">
                @foreach($pendingOrderRequests as $ord)
                    <div class="bg-white p-3 rounded-xl border border-amber-200 flex items-center justify-between gap-2 text-xs">
                        <div>
                            <p class="font-mono font-bold text-indigo-700">#{{ $ord->order_code }}</p>
                            <p class="text-slate-600">{{ $ord->recipient_name }} &bull; {{ $ord->items->sum('quantity') }} sản phẩm</p>
                        </div>
                        <a href="{{ route('warehouse.exports.create', ['order_id' => $ord->id]) }}" class="px-3 py-1.5 bg-amber-600 text-white rounded-lg font-bold whitespace-nowrap">
                            Lập phiếu xuất
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <div class="bg-white rounded-2xl border shadow-sm p-5 flex flex-wrap items-center justify-between gap-4">
        <form method="GET" action="{{ route('warehouse.exports.index') }}" class="flex flex-wrap items-center gap-2 text-xs">
            <input type="text" name="keyword" value="{{ request('keyword') }}" placeholder="Tìm mã phiếu xuất..." class="border rounded-xl p-2.5 w-48">
            <select name="export_type" class="border rounded-xl p-2.5">
                <option value="">-- Tất cả loại xuất --</option>
                <option value="order" {{ request('export_type') === 'order' ? 'selected' : '' }}>Xuất giao khách</option>
                <option value="direct_sale" {{ request('export_type') === 'direct_sale' ? 'selected' : '' }}>Xuất bán trực tiếp</option>
                <option value="transfer" {{ request('export_type') === 'transfer' ? 'selected' : '' }}>Xuất chuyển kho</option>
                <option value="disposal" {{ request('export_type') === 'disposal' ? 'selected' : '' }}>Xuất hàng hư hỏng</option>
                <option value="internal" {{ request('export_type') === 'internal' ? 'selected' : '' }}>Xuất mục đích khác</option>
            </select>
            <select name="status" class="border rounded-xl p-2.5">
                <option value="">-- Tất cả trạng thái --</option>
                <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Nháp</option>
                <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Chờ xác nhận</option>
                <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Đã duyệt (Chờ xuất)</option>
                <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Đã hoàn thành</option>
                <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Từ chối</option>
                <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Đã hủy</option>
            </select>
            <button type="submit" class="px-4 py-2.5 bg-amber-600 text-white rounded-xl font-bold">Lọc</button>
        </form>

        <a href="{{ route('warehouse.exports.create') }}" class="px-4 py-2.5 bg-amber-600 hover:bg-amber-700 text-white rounded-xl text-xs font-bold">
            <i class="fa-solid fa-plus mr-1"></i> Lập phiếu xuất kho
        </a>
    </div>

    <div class="bg-white rounded-2xl border shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 border-b text-slate-500 uppercase font-bold">
                    <tr>
                        <th class="p-3">Mã phiếu</th>
                        <th class="p-3">Loại / Đơn hàng</th>
                        <th class="p-3">Sản phẩm xuất</th>
                        <th class="p-3">Người lập / Duyệt / Xuất / Giao</th>
                        <th class="p-3">Trạng thái</th>
                        <th class="p-3 text-right">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse($exports as $exp)
                        <tr class="hover:bg-slate-50/70">
                            <td class="p-3">
                                <a href="{{ route('warehouse.exports.show', $exp->id) }}" class="font-mono font-bold text-indigo-700 hover:underline">{{ $exp->code }}</a>
                                <span class="block text-[11px] text-slate-400">{{ $exp->exported_at?->format('d/m/Y H:i') }}</span>
                            </td>
                            <td class="p-3">
                                <span class="font-bold text-slate-800 block">{{ $exp->exportTypeLabel() }}</span>
                                @if($exp->order)
                                    <span class="font-mono text-indigo-600 font-bold">#{{ $exp->order->order_code }}</span>
                                @endif
                            </td>
                            <td class="p-3">
                                @foreach($exp->items as $it)
                                    <div>{{ $it->product_name ?: $it->product?->name }} &times; <strong>{{ $it->quantity }}</strong></div>
                                @endforeach
                            </td>
                            <td class="p-3 text-[11px] text-slate-600">
                                Lập: <strong>{{ $exp->creator?->full_name }}</strong><br>
                                Duyệt: {{ $exp->approver?->full_name ?? '-' }}<br>
                                Xuất: {{ $exp->exporter?->full_name ?? '-' }}<br>
                                Nhận/Giao: <strong>{{ $exp->shipper?->full_name ?: ($exp->recipient_department ?: 'Chưa gán') }}</strong>
                            </td>
                            <td class="p-3">
                                <span class="px-2.5 py-1 rounded-full font-bold {{ $exp->status === 'completed' ? 'bg-emerald-100 text-emerald-800' : ($exp->status === 'approved' ? 'bg-blue-100 text-blue-800' : ($exp->status === 'rejected' || $exp->status === 'cancelled' ? 'bg-rose-100 text-rose-800' : 'bg-amber-100 text-amber-800')) }}">
                                    {{ $exp->statusLabel() }}
                                </span>
                            </td>
                            <td class="p-3 text-right whitespace-nowrap space-x-1">
                                <a href="{{ route('warehouse.exports.show', $exp->id) }}" class="px-2.5 py-1.5 bg-indigo-50 text-indigo-700 rounded-lg font-bold">Xem &amp; In</a>
                                @if($exp->status === 'approved')
                                    <form method="POST" action="{{ route('warehouse.exports.complete', $exp->id) }}" class="inline">
                                        @csrf
                                        <button type="submit" class="px-2.5 py-1.5 bg-emerald-600 text-white rounded-lg font-bold">Xác nhận xuất</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="p-8 text-center text-slate-400">Chưa có phiếu xuất kho nào.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t">{{ $exports->links() }}</div>
    </div>
</div>
@endsection
