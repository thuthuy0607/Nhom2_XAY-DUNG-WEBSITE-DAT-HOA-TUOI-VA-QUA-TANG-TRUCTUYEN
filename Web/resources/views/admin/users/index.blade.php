@extends('layouts.admin', ['title' => 'Quản lý tài khoản & Người dùng'])

@section('page_title', 'Quản lý tài khoản người dùng & Phân quyền')

@section('content')
<div class="space-y-6">
    @if($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-700 rounded-xl p-4 text-xs">
            <ul class="list-disc pl-4 space-y-0.5">
                @foreach($errors->all() as $err)<li>{{ $err }}</li>@endforeach
            </ul>
        </div>
    @endif

    <!-- Create New Account Form -->
    <div class="bg-white p-6 rounded-2xl border shadow-sm">
        <h3 class="text-sm font-bold text-gray-900 mb-4 flex items-center gap-2">
            <i class="fa-solid fa-user-plus text-indigo-600"></i> Tạo tài khoản nhân viên / khách hàng mới
        </h3>
        <form method="POST" action="{{ route('admin.users.store') }}" class="grid grid-cols-1 md:grid-cols-6 gap-3">
            @csrf
            <input type="text" name="full_name" value="{{ old('full_name') }}" required placeholder="Họ và tên *"
                   class="px-3 py-2 border rounded-xl text-xs focus:outline-none focus:border-indigo-500">
            <input type="email" name="email" value="{{ old('email') }}" required placeholder="Email *"
                   class="px-3 py-2 border rounded-xl text-xs focus:outline-none focus:border-indigo-500">
            <input type="text" name="phone" value="{{ old('phone') }}" required placeholder="SĐT (09xxxxxxxx) *"
                   class="px-3 py-2 border rounded-xl text-xs focus:outline-none focus:border-indigo-500">
            <input type="password" name="password" required placeholder="Mật khẩu (>=6 ký tự) *"
                   class="px-3 py-2 border rounded-xl text-xs focus:outline-none focus:border-indigo-500">
            <select name="role_id" required class="px-3 py-2 border rounded-xl text-xs focus:outline-none focus:border-indigo-500">
                @foreach($roles as $r)
                    <option value="{{ $r->id }}">{{ $r->name }}</option>
                @endforeach
            </select>
            <div class="flex gap-2">
                <select name="status" class="px-2 py-2 border rounded-xl text-xs">
                    <option value="active">Hoạt động</option>
                    <option value="locked">Khóa</option>
                </select>
                <button type="submit" class="flex-1 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold px-4 py-2 rounded-xl transition">
                    Tạo TK
                </button>
            </div>
        </form>
    </div>

    <!-- Filter bar -->
    <div class="bg-white p-5 rounded-2xl border shadow-sm flex flex-col md:flex-row items-center justify-between gap-4">
        <form method="GET" action="{{ route('admin.users.index') }}" class="flex-1 flex flex-wrap items-center gap-3">
            <div class="relative flex-1 min-w-[220px]">
                <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400">
                    <i class="fa-solid fa-magnifying-glass text-xs"></i>
                </span>
                <input type="text" name="keyword" value="{{ request('keyword') }}" placeholder="Tên, Email hoặc Số điện thoại..."
                       class="w-full pl-9 pr-4 py-2 border rounded-xl text-sm focus:outline-none focus:border-indigo-500">
            </div>

            <select name="role_id" class="px-3 py-2 border rounded-xl text-sm focus:outline-none focus:border-indigo-500">
                <option value="">-- Tất cả vai trò --</option>
                @foreach($roles as $r)
                    <option value="{{ $r->id }}" {{ request('role_id') == $r->id ? 'selected' : '' }}>
                        {{ $r->name }}
                    </option>
                @endforeach
            </select>

            <select name="status" class="px-3 py-2 border rounded-xl text-sm focus:outline-none focus:border-indigo-500">
                <option value="">-- Trạng thái --</option>
                <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Hoạt động (Active)</option>
                <option value="locked" {{ request('status') === 'locked' ? 'selected' : '' }}>Đang khóa (Locked)</option>
            </select>

            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold px-4 py-2 rounded-xl transition">
                <i class="fa-solid fa-filter mr-1"></i> Lọc
            </button>
            @if(request()->hasAny(['keyword', 'role_id', 'status']))
                <a href="{{ route('admin.users.index') }}" class="text-xs text-gray-500 hover:text-gray-800 font-bold px-2 py-2">
                    Xóa lọc
                </a>
            @endif
        </form>

        <span class="text-xs text-gray-500">
            Tổng số: <strong>{{ $users->total() }}</strong> tài khoản
        </span>
    </div>

    <!-- Users Table -->
    <div class="bg-white rounded-2xl border shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-gray-700">
                <thead class="bg-gray-50 text-xs font-bold text-gray-500 uppercase tracking-wider">
                    <tr>
                        <th class="px-6 py-4">Họ và tên & Email</th>
                        <th class="px-6 py-4">Số điện thoại</th>
                        <th class="px-6 py-4">Vai trò (Role)</th>
                        <th class="px-6 py-4">Trạng thái</th>
                        <th class="px-6 py-4">Ngày đăng ký</th>
                        <th class="px-6 py-4 text-right">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($users as $user)
                        <tr class="hover:bg-gray-50/60 transition">
                            <td class="px-6 py-4">
                                <div class="flex items-center space-x-3">
                                    <div class="w-9 h-9 rounded-full bg-slate-200 text-slate-700 flex items-center justify-center font-bold text-xs flex-shrink-0">
                                        {{ strtoupper(substr($user->full_name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <p class="font-bold text-gray-900">{{ $user->full_name }}</p>
                                        <p class="text-xs text-gray-500">{{ $user->email }}</p>
                                    </div>
                                </div>
                            </td>

                            <td class="px-6 py-4 text-xs font-medium">
                                {{ $user->phone ?? 'Chưa cập nhật' }}
                            </td>

                            <td class="px-6 py-4">
                                <form method="POST" action="{{ route('admin.users.updateRole', $user->id) }}" class="inline-flex items-center">
                                    @csrf
                                    <select name="role_id" onchange="this.form.submit()"
                                            class="text-xs font-semibold px-2.5 py-1 rounded-lg border focus:outline-none focus:border-indigo-500 bg-gray-50 text-gray-700 border-gray-200">
                                        @foreach($roles as $r)
                                            <option value="{{ $r->id }}" {{ $user->role_id == $r->id ? 'selected' : '' }}>
                                                {{ $r->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </form>
                            </td>

                            <td class="px-6 py-4">
                                <span class="text-xs font-bold px-2.5 py-1 rounded-full border {{ $user->status === 'active' ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-rose-50 text-rose-700 border-rose-200' }}">
                                    {{ $user->status === 'active' ? 'Hoạt động' : 'Đã khóa' }}
                                </span>
                            </td>

                            <td class="px-6 py-4 text-xs text-gray-500">
                                {{ $user->created_at->format('d/m/Y') }}
                            </td>

                            <td class="px-6 py-4 text-right space-x-1 whitespace-nowrap">
                                <button type="button"
                                        onclick="openEditUserModal({{ $user->id }}, '{{ addslashes($user->full_name) }}', '{{ $user->email }}', '{{ $user->phone }}', {{ $user->role_id }}, '{{ $user->status }}')"
                                        class="text-xs font-bold px-2.5 py-1.5 rounded-lg border border-indigo-200 bg-indigo-50 text-indigo-700 hover:bg-indigo-100">
                                    Sửa
                                </button>
                                @if($user->id !== auth()->id())
                                    <form method="POST" action="{{ route('admin.users.toggle', $user->id) }}" class="inline">
                                        @csrf
                                        <button type="submit" class="text-xs font-bold px-2.5 py-1.5 rounded-lg border transition {{ $user->status === 'active' ? 'text-rose-600 bg-rose-50 hover:bg-rose-100 border-rose-200' : 'text-emerald-600 bg-emerald-50 hover:bg-emerald-100 border-emerald-200' }}">
                                            <i class="fa-solid fa-{{ $user->status === 'active' ? 'lock' : 'unlock' }} mr-1"></i>
                                            {{ $user->status === 'active' ? 'Khóa' : 'Mở khóa' }}
                                        </button>
                                    </form>
                                @else
                                    <span class="text-xs text-gray-400 italic">Đang đăng nhập</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                                Không tìm thấy người dùng phù hợp.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($users->hasPages())
            <div class="p-4 border-t bg-gray-50">
                {{ $users->links() }}
            </div>
        @endif
    </div>
</div>

<!-- Edit User Modal -->
<div id="editUserModal" class="fixed inset-0 bg-black/40 z-50 hidden items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 space-y-4 shadow-xl">
        <div class="flex items-center justify-between border-b pb-3">
            <h4 class="font-bold text-sm text-gray-900">Chỉnh sửa tài khoản</h4>
            <button type="button" onclick="closeEditUserModal()" class="text-gray-400 hover:text-gray-700">&times;</button>
        </div>
        <form id="editUserForm" method="POST" class="space-y-3 text-xs">
            @csrf
            @method('PUT')
            <div>
                <label class="font-bold block mb-1">Họ tên</label>
                <input type="text" name="full_name" id="eu_name" required class="w-full border rounded-xl p-2.5">
            </div>
            <div>
                <label class="font-bold block mb-1">Email</label>
                <input type="email" name="email" id="eu_email" required class="w-full border rounded-xl p-2.5">
            </div>
            <div>
                <label class="font-bold block mb-1">Số điện thoại</label>
                <input type="text" name="phone" id="eu_phone" required class="w-full border rounded-xl p-2.5">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="font-bold block mb-1">Vai trò</label>
                    <select name="role_id" id="eu_role" class="w-full border rounded-xl p-2.5">
                        @foreach($roles as $r)
                            <option value="{{ $r->id }}">{{ $r->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="font-bold block mb-1">Trạng thái</label>
                    <select name="status" id="eu_status" class="w-full border rounded-xl p-2.5">
                        <option value="active">Hoạt động</option>
                        <option value="locked">Đã khóa</option>
                    </select>
                </div>
            </div>
            <div>
                <label class="font-bold block mb-1">Mật khẩu mới (để trống nếu giữ nguyên)</label>
                <input type="password" name="password" class="w-full border rounded-xl p-2.5" placeholder="******">
            </div>
            <div class="flex justify-end gap-2 pt-3 border-t">
                <button type="button" onclick="closeEditUserModal()" class="px-4 py-2 rounded-xl bg-gray-100 text-gray-700 font-bold">Hủy</button>
                <button type="submit" class="px-4 py-2 rounded-xl bg-indigo-600 text-white font-bold">Lưu thay đổi</button>
            </div>
        </form>
    </div>
</div>

<script>
function openEditUserModal(id, name, email, phone, roleId, status) {
    document.getElementById('editUserForm').action = '/admin/users/' + id;
    document.getElementById('eu_name').value = name;
    document.getElementById('eu_email').value = email;
    document.getElementById('eu_phone').value = phone;
    document.getElementById('eu_role').value = roleId;
    document.getElementById('eu_status').value = status;
    const modal = document.getElementById('editUserModal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}
function closeEditUserModal() {
    const modal = document.getElementById('editUserModal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}
</script>
@endsection
