@extends('layouts.admin', ['title' => 'Báo cáo doanh thu, Kho & Hiệu suất'])

@section('page_title', 'Báo cáo Doanh thu, Nhập – Xuất – Tồn & Hiệu suất nhân viên')

@section('content')
<div class="space-y-6">
    <div class="bg-white rounded-2xl border shadow-sm p-5">
        <form method="GET" action="{{ route('admin.reports.index') }}" class="flex flex-wrap items-end gap-3 text-xs">
            <div>
                <label class="block font-bold mb-1">Từ ngày</label>
                <input type="date" name="from_date" value="{{ $fromDate }}" class="border rounded-xl p-2">
            </div>
            <div>
                <label class="block font-bold mb-1">Đến ngày</label>
                <input type="date" name="to_date" value="{{ $toDate }}" class="border rounded-xl p-2">
            </div>
            <button type="submit" class="px-5 py-2.5 bg-indigo-600 text-white rounded-xl font-bold">Xem báo cáo</button>
        </form>
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
        <div class="bg-white p-5 rounded-2xl border shadow-sm">
            <p class="text-xs text-gray-500 font-semibold uppercase">Doanh thu kỳ</p>
            <p class="text-lg font-black text-indigo-700 mt-1">{{ number_format($totalRevenue, 0, ',', '.') }} đ</p>
        </div>
        <div class="bg-white p-5 rounded-2xl border shadow-sm">
            <p class="text-xs text-gray-500 font-semibold uppercase">Chi phí nhập NCC</p>
            <p class="text-lg font-black text-amber-700 mt-1">{{ number_format($totalImportCost, 0, ',', '.') }} đ</p>
        </div>
        <div class="bg-white p-5 rounded-2xl border shadow-sm">
            <p class="text-xs text-gray-500 font-semibold uppercase">Tổng đơn phát sinh</p>
            <p class="text-lg font-black text-gray-900 mt-1">{{ $totalOrdersCount }}</p>
        </div>
        <div class="bg-white p-5 rounded-2xl border shadow-sm">
            <p class="text-xs text-gray-500 font-semibold uppercase">Đơn giao thành công</p>
            <p class="text-lg font-black text-emerald-700 mt-1">{{ $completedOrdersCount }}</p>
        </div>
        <div class="bg-white p-5 rounded-2xl border shadow-sm">
            <p class="text-xs text-gray-500 font-semibold uppercase">Đơn hủy / Thất bại</p>
            <p class="text-lg font-black text-rose-700 mt-1">{{ $cancelledOrdersCount }}</p>
        </div>
    </div>

    <!-- Import - Export - Stock Table -->
    <div class="bg-white rounded-2xl border shadow-sm overflow-hidden">
        <div class="p-4 bg-gray-50 border-b font-bold text-xs uppercase text-gray-600">
            Báo cáo Nhập – Xuất – Tồn theo sản phẩm
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-gray-50 border-b text-gray-500 uppercase">
                    <tr>
                        <th class="p-3">SKU</th>
                        <th class="p-3">Sản phẩm</th>
                        <th class="p-3 text-center">Nhập trong kỳ</th>
                        <th class="p-3 text-center">Xuất trong kỳ</th>
                        <th class="p-3 text-center">Tồn bán được</th>
                        <th class="p-3 text-center">Đang giữ đơn</th>
                        <th class="p-3 text-center">Hư hỏng/Hết hạn</th>
                        <th class="p-3 text-right">Giá vốn</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @foreach($variants as $v)
                        <tr>
                            <td class="p-3 font-mono font-bold text-rose-600">{{ $v->sku }}</td>
                            <td class="p-3 font-semibold">{{ $v->product?->name }} ({{ $v->size }})</td>
                            <td class="p-3 text-center text-emerald-700 font-bold">+{{ $importTotals[$v->id] ?? 0 }}</td>
                            <td class="p-3 text-center text-amber-700 font-bold">-{{ $exportTotals[$v->id] ?? 0 }}</td>
                            <td class="p-3 text-center font-black">{{ $v->stock }}</td>
                            <td class="p-3 text-center text-blue-700">{{ $v->reserved_stock }}</td>
                            <td class="p-3 text-center text-rose-600">{{ $v->damaged_stock }}</td>
                            <td class="p-3 text-right">{{ number_format($v->cost_price, 0, ',', '.') }} đ</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Staff Performance -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="bg-white rounded-2xl border shadow-sm p-5">
            <h3 class="font-bold text-sm text-gray-900 mb-3">Hiệu suất Nhân viên Bán hàng</h3>
            <div class="space-y-2 text-xs">
                @forelse($salesStaff as $row)
                    <div class="p-3 rounded-xl bg-gray-50 flex justify-between items-center">
                        <div>
                            <p class="font-bold">{{ $row['user']->full_name }}</p>
                            <p class="text-gray-500">{{ $row['orders_handled'] }} đơn xử lý</p>
                        </div>
                        <span class="font-black text-indigo-700">{{ number_format($row['revenue'], 0, ',', '.') }} đ</span>
                    </div>
                @empty
                    <p class="text-gray-400">Chưa có dữ liệu.</p>
                @endforelse
            </div>
        </div>

        <div class="bg-white rounded-2xl border shadow-sm p-5">
            <h3 class="font-bold text-sm text-gray-900 mb-3">Hiệu suất Nhân viên Kho</h3>
            <div class="space-y-2 text-xs">
                @forelse($warehouseStaff as $row)
                    <div class="p-3 rounded-xl bg-gray-50 flex justify-between items-center">
                        <p class="font-bold">{{ $row['user']->full_name }}</p>
                        <div class="text-right text-[11px]">
                            <span>Nhập: <strong>{{ $row['imports'] }}</strong></span> &bull;
                            <span>Xuất: <strong>{{ $row['exports'] }}</strong></span> &bull;
                            <span>Kiểm kê: <strong>{{ $row['audits'] }}</strong></span>
                        </div>
                    </div>
                @empty
                    <p class="text-gray-400">Chưa có dữ liệu.</p>
                @endforelse
            </div>
        </div>

        <div class="bg-white rounded-2xl border shadow-sm p-5">
            <h3 class="font-bold text-sm text-gray-900 mb-3">Hiệu suất Nhân viên Giao hoa</h3>
            <div class="space-y-2 text-xs">
                @forelse($shipperStaff as $row)
                    <div class="p-3 rounded-xl bg-gray-50 flex justify-between items-center">
                        <div>
                            <p class="font-bold">{{ $row['user']->full_name }}</p>
                            <p class="text-gray-500">Giao: {{ $row['delivered'] }}/{{ $row['assigned'] }} (Thất bại: {{ $row['failed'] }})</p>
                        </div>
                        <span class="font-black text-emerald-700">{{ $row['success_rate'] }}%</span>
                    </div>
                @empty
                    <p class="text-gray-400">Chưa có dữ liệu.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
