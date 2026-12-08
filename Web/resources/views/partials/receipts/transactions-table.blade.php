<div class="space-y-6">
    <!-- Filters -->
    <div class="bg-white rounded-2xl border shadow-sm p-5">
        <form method="GET" action="{{ route($filterRoute) }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-7 gap-3 text-xs">
            <input type="date" name="from_date" value="{{ request('from_date') }}" title="Từ ngày" class="border rounded-xl p-2.5">
            <input type="date" name="to_date" value="{{ request('to_date') }}" title="Đến ngày" class="border rounded-xl p-2.5">

            <select name="actor_id" class="border rounded-xl p-2.5">
                <option value="">-- Nhân viên thực hiện --</option>
                @foreach($actors as $actor)
                    <option value="{{ $actor->id }}" {{ request('actor_id') == $actor->id ? 'selected' : '' }}>
                        {{ $actor->full_name }} ({{ $actor->role?->name }})
                    </option>
                @endforeach
            </select>

            <select name="type" class="border rounded-xl p-2.5">
                <option value="">-- Loại giao dịch --</option>
                <option value="import" {{ request('type') === 'import' ? 'selected' : '' }}>Nhập kho</option>
                <option value="return_import" {{ request('type') === 'return_import' ? 'selected' : '' }}>Nhập hoàn</option>
                <option value="export" {{ request('type') === 'export' ? 'selected' : '' }}>Xuất kho</option>
                <option value="adjustment" {{ request('type') === 'adjustment' ? 'selected' : '' }}>Điều chỉnh</option>
            </select>

            <input type="text" name="sku" value="{{ request('sku') }}" placeholder="Mã SP / Tên SP..." class="border rounded-xl p-2.5">
            <input type="text" name="reference_code" value="{{ request('reference_code') }}" placeholder="Mã phiếu / Mã GD..." class="border rounded-xl p-2.5">

            <div class="flex gap-2">
                <button type="submit" class="flex-1 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-xl px-4 py-2">Lọc</button>
                <a href="{{ route($filterRoute) }}" class="px-3 py-2 bg-gray-100 rounded-xl font-bold text-gray-700">Reset</a>
            </div>
        </form>
    </div>

    <!-- Transactions Table -->
    <div class="bg-white rounded-2xl border shadow-sm overflow-hidden">
        <div class="p-4 border-b bg-slate-50 flex items-center justify-between text-xs">
            <span class="font-bold text-slate-700">Lịch sử biến động kho (Bất biến — Không thể xóa)</span>
            <span class="text-slate-500">Tổng: <strong>{{ $transactions->total() }}</strong> giao dịch</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-gray-50 border-b text-gray-500 uppercase font-semibold">
                    <tr>
                        <th class="p-3">Mã giao dịch</th>
                        <th class="p-3">Loại giao dịch</th>
                        <th class="p-3">Sản phẩm</th>
                        <th class="p-3 text-right">Số lượng</th>
                        <th class="p-3 text-center">Tồn trước &rarr; sau</th>
                        <th class="p-3">Người thực hiện / Duyệt</th>
                        <th class="p-3">Thời gian</th>
                        <th class="p-3 text-right">Phiếu liên quan</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse($transactions as $tx)
                        @php
                            $badgeClass = match($tx->type) {
                                'import', 'return_import' => 'bg-emerald-100 text-emerald-800',
                                'export' => 'bg-amber-100 text-amber-800',
                                'adjustment' => 'bg-indigo-100 text-indigo-800',
                                default => 'bg-slate-100 text-slate-700',
                            };
                            $receiptUrl = null;
                            if ($tx->reference_type === 'StockImport') {
                                $receiptUrl = route($receiptPrefix . '.imports.show', $tx->reference_id);
                            } elseif ($tx->reference_type === 'StockExport') {
                                $receiptUrl = route($receiptPrefix . '.exports.show', $tx->reference_id);
                            } elseif ($tx->reference_type === 'StockAudit') {
                                $receiptUrl = route($receiptPrefix . '.audits.show', $tx->reference_id);
                            }
                        @endphp
                        <tr class="hover:bg-slate-50/70">
                            <td class="p-3 font-mono font-bold text-slate-800">{{ $tx->transaction_code }}</td>
                            <td class="p-3">
                                <span class="px-2 py-0.5 rounded font-bold {{ $badgeClass }}">
                                    {{ $tx->typeLabel() }}
                                </span>
                            </td>
                            <td class="p-3">
                                <span class="font-mono text-rose-600 font-bold">{{ $tx->product_sku }}</span>
                                <p class="font-semibold text-slate-900">{{ $tx->product_name }} @if($tx->variant_size)({{ $tx->variant_size }})@endif</p>
                                @if($tx->note)
                                    <p class="text-[11px] text-slate-500">{{ $tx->note }}</p>
                                @endif
                            </td>
                            <td class="p-3 text-right font-black {{ $tx->quantity_change > 0 ? 'text-emerald-600' : ($tx->quantity_change < 0 ? 'text-rose-600' : 'text-slate-500') }}">
                                {{ $tx->quantity_change > 0 ? '+' . $tx->quantity_change : $tx->quantity_change }} {{ $tx->unit }}
                            </td>
                            <td class="p-3 text-center font-mono text-slate-600">
                                {{ $tx->before_quantity }} &rarr; <strong>{{ $tx->after_quantity }}</strong>
                            </td>
                            <td class="p-3 text-[11px]">
                                <span class="font-bold text-slate-800 block">TH: {{ $tx->actor_name }}</span>
                                @if($tx->approver_name)
                                    <span class="text-slate-500">Duyệt: {{ $tx->approver_name }}</span>
                                @endif
                            </td>
                            <td class="p-3 whitespace-nowrap text-slate-600">
                                {{ $tx->transacted_at?->format('d/m/Y H:i:s') }}
                            </td>
                            <td class="p-3 text-right whitespace-nowrap">
                                @if($receiptUrl)
                                    <a href="{{ $receiptUrl }}" class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-indigo-50 text-indigo-700 hover:bg-indigo-600 hover:text-white font-bold transition">
                                        <span class="font-mono">{{ $tx->reference_code }}</span>
                                        <i class="fa-solid fa-eye text-[10px]"></i> Xem phiếu
                                    </a>
                                @else
                                    <span class="font-mono text-slate-500">{{ $tx->reference_code }}</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="p-8 text-center text-slate-400">Chưa có giao dịch kho nào phù hợp bộ lọc.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t">{{ $transactions->links() }}</div>
    </div>
</div>
