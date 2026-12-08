@extends('layouts.warehouse', ['title' => 'Danh sách Phiếu nhập kho'])

@section('page_title', 'Quản lý Phiếu Nhập Kho')

@section('content')
<div class="space-y-6">
    <div class="bg-white rounded-2xl border shadow-sm p-5 flex flex-wrap items-center justify-between gap-4">
        <form method="GET" action="{{ route('warehouse.imports.index') }}" class="flex flex-wrap items-center gap-2 text-xs">
            <input type="text" name="keyword" value="{{ request('keyword') }}" placeholder="Tìm mã phiếu nhập..." class="border rounded-xl p-2.5 w-48">
            <select name="import_type" class="border rounded-xl p-2.5">
                <option value="">-- Tất cả loại --</option>
                <option value="supplier" {{ request('import_type') === 'supplier' ? 'selected' : '' }}>Nhập nhà cung cấp</option>
                <option value="order_return" {{ request('import_type') === 'order_return' ? 'selected' : '' }}>Nhập hoàn đơn</option>
            </select>
            <select name="status" class="border rounded-xl p-2.5">
                <option value="">-- Tất cả trạng thái --</option>
                <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Nháp</option>
                <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Chờ xác nhận</option>
                <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Đã duyệt (Chờ nhập)</option>
                <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Đã hoàn thành</option>
                <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Từ chối</option>
                <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Đã hủy</option>
            </select>
            <button type="submit" class="px-4 py-2.5 bg-amber-600 text-white rounded-xl font-bold">Lọc</button>
        </form>

        <a href="{{ route('warehouse.imports.create') }}" class="px-4 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-bold">
            <i class="fa-solid fa-plus mr-1"></i> Lập phiếu nhập kho
        </a>
    </div>

    <div class="bg-white rounded-2xl border shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 border-b text-slate-500 uppercase font-bold">
                    <tr>
                        <th class="p-3">Mã phiếu</th>
                        <th class="p-3">Nguồn / Nhà cung cấp</th>
                        <th class="p-3">Sản phẩm</th>
                        <th class="p-3 text-right">Tổng tiền</th>
                        <th class="p-3">Người lập / Duyệt / Nhập</th>
                        <th class="p-3">Trạng thái</th>
                        <th class="p-3 text-right">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse($imports as $imp)
                        <tr class="hover:bg-slate-50/70">
                            <td class="p-3">
                                <a href="{{ route('warehouse.imports.show', $imp->id) }}" class="font-mono font-bold text-indigo-700 hover:underline">{{ $imp->code }}</a>
                                <span class="block text-[11px] text-slate-400">{{ $imp->imported_at?->format('d/m/Y H:i') }}</span>
                            </td>
                            <td class="p-3">
                                @if($imp->import_type === 'order_return')
                                    <span class="px-2 py-0.5 rounded bg-amber-100 text-amber-800 font-bold">Hoàn đơn #{{ $imp->order?->order_code }}</span>
                                @else
                                    <span class="font-bold text-slate-800">{{ $imp->supplier?->name ?? 'Nhà cung cấp' }}</span>
                                @endif
                            </td>
                            <td class="p-3">
                                @foreach($imp->items as $it)
                                    <div>{{ $it->product_name ?: $it->product?->name }} &times; <strong>{{ $it->quantity }}</strong></div>
                                @endforeach
                            </td>
                            <td class="p-3 text-right font-bold">{{ number_format($imp->total_amount, 0, ',', '.') }} đ</td>
                            <td class="p-3 text-[11px] text-slate-600">
                                Lập: <strong>{{ $imp->creator?->full_name }}</strong><br>
                                Duyệt: {{ $imp->approver?->full_name ?? '-' }}<br>
                                Nhập: {{ $imp->receiver?->full_name ?? '-' }}
                            </td>
                            <td class="p-3">
                                <span class="px-2.5 py-1 rounded-full font-bold {{ $imp->status === 'completed' ? 'bg-emerald-100 text-emerald-800' : ($imp->status === 'approved' ? 'bg-blue-100 text-blue-800' : ($imp->status === 'rejected' || $imp->status === 'cancelled' ? 'bg-rose-100 text-rose-800' : 'bg-amber-100 text-amber-800')) }}">
                                    {{ $imp->statusLabel() }}
                                </span>
                            </td>
                            <td class="p-3 text-right whitespace-nowrap space-x-1">
                                <a href="{{ route('warehouse.imports.show', $imp->id) }}" class="px-2.5 py-1.5 bg-indigo-50 text-indigo-700 rounded-lg font-bold">Xem &amp; In</a>
                                @if($imp->status === 'approved')
                                    <form method="POST" action="{{ route('warehouse.imports.complete', $imp->id) }}" class="inline">
                                        @csrf
                                        <button type="submit" class="px-2.5 py-1.5 bg-emerald-600 text-white rounded-lg font-bold">Xác nhận nhập kho</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="p-8 text-center text-slate-400">Chưa có phiếu nhập kho nào.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t">{{ $imports->links() }}</div>
    </div>
</div>
@endsection
