@extends('layouts.warehouse', ['title' => 'Danh sách Phiếu kiểm kê / điều chỉnh kho'])

@section('page_title', 'Quản lý Phiếu Kiểm kê & Điều chỉnh Kho')

@section('content')
<div class="space-y-6">
    <div class="bg-white rounded-2xl border shadow-sm p-5 flex flex-wrap items-center justify-between gap-4">
        <form method="GET" action="{{ route('warehouse.audits.index') }}" class="flex flex-wrap items-center gap-2 text-xs">
            <select name="status" class="border rounded-xl p-2.5">
                <option value="">-- Tất cả trạng thái --</option>
                <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Nháp</option>
                <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Chờ xác nhận</option>
                <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Đã xác nhận điều chỉnh</option>
                <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Từ chối</option>
                <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Đã hủy</option>
            </select>
            <button type="submit" class="px-4 py-2.5 bg-indigo-600 text-white rounded-xl font-bold">Lọc</button>
        </form>

        <a href="{{ route('warehouse.audits.create') }}" class="px-4 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-xs font-bold">
            <i class="fa-solid fa-plus mr-1"></i> Lập phiếu kiểm kê / điều chỉnh
        </a>
    </div>

    <div class="bg-white rounded-2xl border shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 border-b text-slate-500 uppercase font-bold">
                    <tr>
                        <th class="p-3">Mã phiếu</th>
                        <th class="p-3">Chi tiết chênh lệch</th>
                        <th class="p-3">Lý do điều chỉnh</th>
                        <th class="p-3">Người lập / Xác nhận</th>
                        <th class="p-3">Trạng thái</th>
                        <th class="p-3 text-right">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse($audits as $aud)
                        <tr class="hover:bg-slate-50/70">
                            <td class="p-3">
                                <a href="{{ route('warehouse.audits.show', $aud->id) }}" class="font-mono font-bold text-indigo-700 hover:underline">{{ $aud->code }}</a>
                                <span class="block text-[11px] text-slate-400">{{ $aud->audited_at?->format('d/m/Y H:i') }}</span>
                            </td>
                            <td class="p-3">
                                @foreach($aud->items as $it)
                                    <div>
                                        {{ $it->product_name ?: $it->product?->name }}:
                                        HT <strong>{{ $it->system_quantity }}</strong> &rarr; TT <strong>{{ $it->actual_quantity }}</strong>
                                        <span class="font-bold {{ $it->difference < 0 ? 'text-rose-600' : 'text-emerald-600' }}">({{ $it->difference >= 0 ? '+' . $it->difference : $it->difference }})</span>
                                    </div>
                                @endforeach
                            </td>
                            <td class="p-3 text-slate-600">{{ $aud->reason }}</td>
                            <td class="p-3 text-[11px] text-slate-600">
                                Lập: <strong>{{ $aud->creator?->full_name }}</strong><br>
                                Duyệt: {{ $aud->approver?->full_name ?? '-' }}
                            </td>
                            <td class="p-3">
                                <span class="px-2.5 py-1 rounded-full font-bold {{ $aud->status === 'approved' ? 'bg-emerald-100 text-emerald-800' : ($aud->status === 'rejected' || $aud->status === 'cancelled' ? 'bg-rose-100 text-rose-800' : 'bg-amber-100 text-amber-800') }}">
                                    {{ $aud->statusLabel() }}
                                </span>
                            </td>
                            <td class="p-3 text-right">
                                <a href="{{ route('warehouse.audits.show', $aud->id) }}" class="px-2.5 py-1.5 bg-indigo-50 text-indigo-700 rounded-lg font-bold">Xem &amp; In</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="p-8 text-center text-slate-400">Chưa có phiếu kiểm kê / điều chỉnh nào.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t">{{ $audits->links() }}</div>
    </div>
</div>
@endsection
