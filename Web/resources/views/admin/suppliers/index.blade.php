@extends('layouts.admin', ['title' => 'Quản lý Nhà cung cấp'])

@section('page_title', 'Quản lý Nhà cung cấp hoa & phụ kiện')

@section('content')
<div class="space-y-6">
    <!-- Add Supplier -->
    <div class="bg-white rounded-2xl border shadow-sm p-6">
        <h3 class="text-sm font-bold text-gray-900 mb-4 flex items-center gap-2">
            <i class="fa-solid fa-truck-field text-indigo-600"></i> Thêm nhà cung cấp mới
        </h3>
        <form method="POST" action="{{ route('admin.suppliers.store') }}" class="grid grid-cols-1 md:grid-cols-4 gap-3 text-xs">
            @csrf
            <input type="text" name="code" required placeholder="Mã NCC (VD: NCC003) *" class="border rounded-xl p-2.5 uppercase">
            <input type="text" name="name" required placeholder="Tên nhà cung cấp *" class="border rounded-xl p-2.5">
            <input type="text" name="contact_person" placeholder="Người liên hệ" class="border rounded-xl p-2.5">
            <input type="text" name="phone" placeholder="Số điện thoại" class="border rounded-xl p-2.5">
            <input type="email" name="email" placeholder="Email" class="border rounded-xl p-2.5">
            <input type="text" name="address" placeholder="Địa chỉ" class="border rounded-xl p-2.5 md:col-span-2">
            <div class="flex gap-2">
                <select name="status" class="border rounded-xl p-2.5">
                    <option value="active">Hoạt động</option>
                    <option value="inactive">Ngừng hợp tác</option>
                </select>
                <button type="submit" class="flex-1 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-xl px-4 py-2.5">Thêm NCC</button>
            </div>
        </form>
    </div>

    <!-- Filter -->
    <div class="bg-white rounded-2xl border shadow-sm p-5">
        <form method="GET" action="{{ route('admin.suppliers.index') }}" class="flex flex-wrap gap-3 text-xs">
            <input type="text" name="keyword" value="{{ request('keyword') }}" placeholder="Tìm mã, tên, SĐT..." class="border rounded-xl p-2.5 flex-1 min-w-[200px]">
            <select name="status" class="border rounded-xl p-2.5">
                <option value="">-- Tất cả --</option>
                <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Hoạt động</option>
                <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Ngừng hợp tác</option>
                <option value="trashed" {{ request('status') === 'trashed' ? 'selected' : '' }}>Đã xóa mềm</option>
            </select>
            <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-xl font-bold">Lọc</button>
        </form>
    </div>

    <!-- List -->
    <div class="bg-white rounded-2xl border shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-gray-50 border-b text-gray-500 uppercase font-semibold">
                    <tr>
                        <th class="p-3">Mã / Tên NCC</th>
                        <th class="p-3">Liên hệ</th>
                        <th class="p-3">Địa chỉ</th>
                        <th class="p-3 text-center">Số phiếu nhập</th>
                        <th class="p-3">Trạng thái</th>
                        <th class="p-3 text-right">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse($suppliers as $sup)
                        <tr class="{{ $sup->trashed() ? 'bg-amber-50/40' : '' }}">
                            <td class="p-3">
                                <span class="font-mono font-bold text-indigo-600">{{ $sup->code }}</span>
                                <p class="font-bold text-gray-900">{{ $sup->name }}</p>
                            </td>
                            <td class="p-3">
                                <p>{{ $sup->contact_person ?? '-' }}</p>
                                <p class="text-gray-500">{{ $sup->phone }} &bull; {{ $sup->email }}</p>
                            </td>
                            <td class="p-3 text-gray-600">{{ $sup->address ?? '-' }}</td>
                            <td class="p-3 text-center font-bold">{{ $sup->stock_imports_count }}</td>
                            <td class="p-3">
                                @if($sup->trashed())
                                    <span class="px-2 py-0.5 rounded bg-amber-100 text-amber-800 font-bold">Đã xóa mềm</span>
                                @else
                                    <span class="px-2 py-0.5 rounded font-bold {{ $sup->status === 'active' ? 'bg-emerald-100 text-emerald-800' : 'bg-gray-100 text-gray-600' }}">{{ $sup->status }}</span>
                                @endif
                            </td>
                            <td class="p-3 text-right whitespace-nowrap space-x-1">
                                @if($sup->trashed())
                                    <form method="POST" action="{{ route('admin.suppliers.restore', $sup->id) }}" class="inline">
                                        @csrf
                                        <button type="submit" class="px-2.5 py-1 bg-emerald-50 text-emerald-700 rounded-lg font-bold">Khôi phục</button>
                                    </form>
                                @else
                                    <form method="POST" action="{{ route('admin.suppliers.destroy', $sup->id) }}" class="inline" onsubmit="return confirm('Ẩn nhà cung cấp này?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-2.5 py-1 bg-rose-50 text-rose-700 rounded-lg font-bold">Xóa</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="p-8 text-center text-gray-400">Chưa có nhà cung cấp nào.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t">{{ $suppliers->links() }}</div>
    </div>
</div>
@endsection
