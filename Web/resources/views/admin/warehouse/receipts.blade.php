@extends('layouts.admin', ['title' => 'Quản lý & Phê duyệt Phiếu kho'])

@section('page_title', 'Phê duyệt Phiếu Nhập – Xuất – Kiểm kê kho')

@section('content')
<div class="space-y-6">
    <!-- Tabs & Status Filter -->
    <div class="bg-white rounded-2xl border shadow-sm p-4 flex flex-wrap items-center justify-between gap-4">
        <div class="flex flex-wrap gap-2 text-xs font-bold">
            <a href="{{ route('admin.warehouse.receipts.index', ['tab' => 'imports']) }}"
               class="px-4 py-2 rounded-xl {{ $tab === 'imports' ? 'bg-indigo-600 text-white' : 'bg-gray-100 text-gray-700' }}">
                Phiếu nhập kho ({{ $pendingCounts['imports'] }} chờ duyệt)
            </a>
            <a href="{{ route('admin.warehouse.receipts.index', ['tab' => 'exports']) }}"
               class="px-4 py-2 rounded-xl {{ $tab === 'exports' ? 'bg-indigo-600 text-white' : 'bg-gray-100 text-gray-700' }}">
                Phiếu xuất kho ({{ $pendingCounts['exports'] }} chờ duyệt)
            </a>
            <a href="{{ route('admin.warehouse.receipts.index', ['tab' => 'audits']) }}"
               class="px-4 py-2 rounded-xl {{ $tab === 'audits' ? 'bg-indigo-600 text-white' : 'bg-gray-100 text-gray-700' }}">
                Phiếu kiểm kê ({{ $pendingCounts['audits'] }} chờ duyệt)
            </a>
        </div>

        <form method="GET" action="{{ route('admin.warehouse.receipts.index') }}" class="flex items-center gap-2 text-xs">
            <input type="hidden" name="tab" value="{{ $tab }}">
            <select name="status" class="border rounded-xl p-2" onchange="this.form.submit()">
                <option value="">-- Tất cả trạng thái --</option>
                <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Chờ duyệt (pending)</option>
                <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Đã duyệt (approved)</option>
                <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Hoàn tất (completed)</option>
                <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Từ chối (rejected)</option>
            </select>
        </form>
    </div>

    @if($tab === 'imports')
        <div class="bg-white rounded-2xl border shadow-sm overflow-hidden">
            <table class="w-full text-left text-xs">
                <thead class="bg-gray-50 border-b text-gray-500 uppercase font-semibold">
                    <tr>
                        <th class="p-3">Mã phiếu</th>
                        <th class="p-3">Loại / Nguồn</th>
                        <th class="p-3">Sản phẩm nhập</th>
                        <th class="p-3">Tổng tiền</th>
                        <th class="p-3">Người lập / Duyệt / Nhận</th>
                        <th class="p-3">Trạng thái</th>
                        <th class="p-3 text-right">Phê duyệt</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse($imports as $imp)
                        <tr>
                            <td class="p-3 font-mono font-bold text-indigo-600">
                                <a href="{{ route('admin.warehouse.imports.show', $imp->id) }}" class="hover:underline">{{ $imp->code }}</a>
                                <span class="block text-[10px] text-gray-400 font-sans">{{ $imp->imported_at?->format('d/m/Y H:i') }}</span>
                            </td>
                            <td class="p-3">
                                @if($imp->import_type === 'order_return')
                                    <span class="px-2 py-0.5 rounded bg-amber-100 text-amber-800 font-bold">Hoàn đơn #{{ $imp->order?->order_code }}</span>
                                @else
                                    <span class="font-bold text-gray-800">{{ $imp->supplier?->name ?? 'NCC' }}</span>
                                    @if($imp->document_ref)<span class="block text-[10px] text-gray-500">CT: {{ $imp->document_ref }}</span>@endif
                                @endif
                            </td>
                            <td class="p-3">
                                @foreach($imp->items as $it)
                                    <div>{{ $it->product?->name }} ({{ $it->variant?->size }}) &times; <strong>{{ $it->quantity }}</strong> [{{ $it->condition_status }}]</div>
                                @endforeach
                            </td>
                            <td class="p-3 font-bold">{{ number_format($imp->total_amount, 0, ',', '.') }} đ</td>
                            <td class="p-3 text-[11px] text-gray-600">
                                Lập: <strong>{{ $imp->creator?->full_name }}</strong><br>
                                Duyệt: {{ $imp->approver?->full_name ?? '-' }}<br>
                                Nhận: {{ $imp->receiver?->full_name ?? '-' }}
                            </td>
                            <td class="p-3">
                                <span class="px-2 py-0.5 rounded font-bold {{ $imp->status === 'completed' ? 'bg-emerald-100 text-emerald-800' : ($imp->status === 'approved' ? 'bg-blue-100 text-blue-800' : ($imp->status === 'rejected' ? 'bg-rose-100 text-rose-800' : 'bg-amber-100 text-amber-800')) }}">
                                    {{ $imp->status }}
                                </span>
                            </td>
                            <td class="p-3 text-right space-y-1">
                                <a href="{{ route('admin.warehouse.imports.show', $imp->id) }}" class="inline-block px-2.5 py-1 bg-indigo-50 text-indigo-700 rounded-lg font-bold">Xem &amp; In</a>
                                @if($imp->status === 'pending')
                                    <form method="POST" action="{{ route('admin.warehouse.imports.approve', $imp->id) }}" class="inline">
                                        @csrf
                                        <button type="submit" class="px-3 py-1 bg-emerald-600 text-white rounded-lg font-bold">Duyệt phiếu</button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.warehouse.imports.reject', $imp->id) }}" class="inline-flex gap-1 mt-1">
                                        @csrf
                                        <input type="text" name="reason" required placeholder="Lý do từ chối" class="border rounded-lg px-2 py-1 text-[11px] w-28">
                                        <button type="submit" class="px-2.5 py-1 bg-rose-600 text-white rounded-lg font-bold">Từ chối</button>
                                    </form>
                                @elseif($imp->status === 'approved')
                                    <form method="POST" action="{{ route('admin.warehouse.imports.complete', $imp->id) }}" class="inline">
                                        @csrf
                                        <button type="submit" class="px-2.5 py-1 bg-blue-600 text-white rounded-lg font-bold">Hoàn tất nhập</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="p-8 text-center text-gray-400">Chưa có phiếu nhập kho nào.</td></tr>
                    @endforelse
                </tbody>
            </table>
            <div class="p-4 border-t">{{ $imports->links() }}</div>
        </div>
    @elseif($tab === 'exports')
        <div class="bg-white rounded-2xl border shadow-sm overflow-hidden">
            <table class="w-full text-left text-xs">
                <thead class="bg-gray-50 border-b text-gray-500 uppercase font-semibold">
                    <tr>
                        <th class="p-3">Mã phiếu</th>
                        <th class="p-3">Loại / Đơn hàng</th>
                        <th class="p-3">Sản phẩm xuất</th>
                        <th class="p-3">Nhân sự kho & Giao hoa</th>
                        <th class="p-3">Trạng thái</th>
                        <th class="p-3 text-right">Phê duyệt</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse($exports as $exp)
                        <tr>
                            <td class="p-3 font-mono font-bold text-indigo-600">
                                <a href="{{ route('admin.warehouse.exports.show', $exp->id) }}" class="hover:underline">{{ $exp->code }}</a>
                                <span class="block text-[10px] text-gray-400 font-sans">{{ $exp->created_at?->format('d/m/Y H:i') }}</span>
                            </td>
                            <td class="p-3">
                                @if($exp->order)
                                    <a href="{{ route('admin.orders.show', $exp->order->order_code) }}" class="font-bold text-indigo-600 hover:underline">
                                        Đơn #{{ $exp->order->order_code }}
                                    </a>
                                @else
                                    <span class="font-semibold">{{ $exp->export_type }}</span>
                                @endif
                            </td>
                            <td class="p-3">
                                @foreach($exp->items as $it)
                                    <div>{{ $it->product?->name }} ({{ $it->variant?->size }}) &times; <strong>{{ $it->quantity }}</strong></div>
                                @endforeach
                            </td>
                            <td class="p-3 text-[11px] text-gray-600">
                                Lập: <strong>{{ $exp->creator?->full_name }}</strong><br>
                                Duyệt: {{ $exp->approver?->full_name ?? '-' }}<br>
                                Xuất: {{ $exp->exporter?->full_name ?? '-' }}<br>
                                Giao hoa: <strong>{{ $exp->shipper?->full_name ?? 'Chưa gán' }}</strong>
                            </td>
                            <td class="p-3">
                                <span class="px-2 py-0.5 rounded font-bold {{ $exp->status === 'completed' ? 'bg-emerald-100 text-emerald-800' : ($exp->status === 'approved' ? 'bg-blue-100 text-blue-800' : ($exp->status === 'rejected' ? 'bg-rose-100 text-rose-800' : 'bg-amber-100 text-amber-800')) }}">
                                    {{ $exp->status }}
                                </span>
                            </td>
                            <td class="p-3 text-right space-y-1">
                                <a href="{{ route('admin.warehouse.exports.show', $exp->id) }}" class="inline-block px-2.5 py-1 bg-indigo-50 text-indigo-700 rounded-lg font-bold">Xem &amp; In</a>
                                @if($exp->status === 'pending')
                                    <form method="POST" action="{{ route('admin.warehouse.exports.approve', $exp->id) }}" class="inline-flex items-center gap-1">
                                        @csrf
                                        <select name="shipper_id" class="border rounded-lg px-2 py-1 text-[11px]">
                                            <option value="">-- Giữ / Chọn Shipper --</option>
                                            @foreach($shippers as $sp)
                                                <option value="{{ $sp->id }}" {{ $exp->shipper_id == $sp->id ? 'selected' : '' }}>{{ $sp->full_name }}</option>
                                            @endforeach
                                        </select>
                                        <button type="submit" class="px-3 py-1 bg-emerald-600 text-white rounded-lg font-bold">Duyệt xuất</button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.warehouse.exports.reject', $exp->id) }}" class="inline-flex gap-1 mt-1">
                                        @csrf
                                        <input type="text" name="reason" required placeholder="Lý do từ chối" class="border rounded-lg px-2 py-1 text-[11px] w-28">
                                        <button type="submit" class="px-2.5 py-1 bg-rose-600 text-white rounded-lg font-bold">Từ chối</button>
                                    </form>
                                @elseif($exp->status === 'approved')
                                    <form method="POST" action="{{ route('admin.warehouse.exports.complete', $exp->id) }}" class="inline">
                                        @csrf
                                        <button type="submit" class="px-2.5 py-1 bg-blue-600 text-white rounded-lg font-bold">Hoàn tất xuất</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="p-8 text-center text-gray-400">Chưa có phiếu xuất kho nào.</td></tr>
                    @endforelse
                </tbody>
            </table>
            <div class="p-4 border-t">{{ $exports->links() }}</div>
        </div>
    @else
        <div class="bg-white rounded-2xl border shadow-sm overflow-hidden">
            <table class="w-full text-left text-xs">
                <thead class="bg-gray-50 border-b text-gray-500 uppercase font-semibold">
                    <tr>
                        <th class="p-3">Mã phiếu</th>
                        <th class="p-3">Chi tiết kiểm kê (Hệ thống vs Thực tế)</th>
                        <th class="p-3">Nguyên nhân</th>
                        <th class="p-3">Người thực hiện / Duyệt</th>
                        <th class="p-3">Trạng thái</th>
                        <th class="p-3 text-right">Phê duyệt</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse($audits as $aud)
                        <tr>
                            <td class="p-3 font-mono font-bold text-indigo-600">
                                <a href="{{ route('admin.warehouse.audits.show', $aud->id) }}" class="hover:underline">{{ $aud->code }}</a>
                                <span class="block text-[10px] text-gray-400 font-sans">{{ $aud->audited_at?->format('d/m/Y H:i') }}</span>
                            </td>
                            <td class="p-3">
                                @foreach($aud->items as $it)
                                    <div>
                                        {{ $it->product?->name }} ({{ $it->variant?->size }}):
                                        HT <strong>{{ $it->system_quantity }}</strong> &rarr;
                                        TT <strong>{{ $it->actual_quantity }}</strong>
                                        <span class="{{ $it->difference < 0 ? 'text-rose-600' : 'text-emerald-600' }} font-bold">
                                            ({{ $it->difference >= 0 ? '+' . $it->difference : $it->difference }})
                                        </span>
                                    </div>
                                @endforeach
                            </td>
                            <td class="p-3 text-gray-600">{{ $aud->reason }}</td>
                            <td class="p-3 text-[11px] text-gray-600">
                                Lập: <strong>{{ $aud->creator?->full_name }}</strong><br>
                                Duyệt: {{ $aud->approver?->full_name ?? '-' }}
                            </td>
                            <td class="p-3">
                                <span class="px-2 py-0.5 rounded font-bold {{ $aud->status === 'approved' ? 'bg-emerald-100 text-emerald-800' : ($aud->status === 'rejected' ? 'bg-rose-100 text-rose-800' : 'bg-amber-100 text-amber-800') }}">
                                    {{ $aud->status }}
                                </span>
                            </td>
                            <td class="p-3 text-right space-y-1">
                                <a href="{{ route('admin.warehouse.audits.show', $aud->id) }}" class="inline-block px-2.5 py-1 bg-indigo-50 text-indigo-700 rounded-lg font-bold">Xem &amp; In</a>
                                @if($aud->status === 'pending')
                                    <form method="POST" action="{{ route('admin.warehouse.audits.approve', $aud->id) }}" class="inline">
                                        @csrf
                                        <button type="submit" class="px-3 py-1 bg-emerald-600 text-white rounded-lg font-bold">Duyệt điều chỉnh</button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.warehouse.audits.reject', $aud->id) }}" class="inline-flex gap-1 mt-1">
                                        @csrf
                                        <input type="text" name="reason" required placeholder="Lý do từ chối" class="border rounded-lg px-2 py-1 text-[11px] w-28">
                                        <button type="submit" class="px-2.5 py-1 bg-rose-600 text-white rounded-lg font-bold">Từ chối</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="p-8 text-center text-gray-400">Chưa có phiếu kiểm kê nào.</td></tr>
                    @endforelse
                </tbody>
            </table>
            <div class="p-4 border-t">{{ $audits->links() }}</div>
        </div>
    @endif
</div>
@endsection
