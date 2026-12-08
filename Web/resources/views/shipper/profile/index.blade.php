@extends('layouts.shipper', ['title' => 'Thông tin cá nhân Shipper'])

@section('page_title', 'Thông tin cá nhân & Đổi mật khẩu')

@section('content')
<div class="max-w-4xl mx-auto grid grid-cols-1 md:grid-cols-2 gap-6">
    <div class="bg-white rounded-2xl border shadow-sm p-6 space-y-4 text-xs">
        <h3 class="font-bold text-sm text-slate-900 border-b pb-3">Thông tin tài khoản Nhân viên Giao hoa</h3>
        <form method="POST" action="{{ route('shipper.profile.update') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label class="font-bold block mb-1">Họ và tên *</label>
                <input type="text" name="full_name" value="{{ old('full_name', $user->full_name) }}" required class="w-full border rounded-xl p-2.5">
            </div>
            <div>
                <label class="font-bold block mb-1">Email (Cố định)</label>
                <input type="email" value="{{ $user->email }}" disabled class="w-full border rounded-xl p-2.5 bg-slate-100 text-slate-500">
            </div>
            <div>
                <label class="font-bold block mb-1">Vai trò công việc (Cố định)</label>
                <input type="text" value="{{ $user->role?->name ?? 'Nhân viên Giao hàng' }}" disabled class="w-full border rounded-xl p-2.5 bg-slate-100 text-slate-500">
            </div>
            <div>
                <label class="font-bold block mb-1">Số điện thoại *</label>
                <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" required class="w-full border rounded-xl p-2.5">
            </div>
            <div>
                <label class="font-bold block mb-1">Ảnh đại diện</label>
                <input type="file" name="avatar" accept="image/jpeg,image/png,image/webp" class="w-full border rounded-xl p-2">
            </div>
            <button type="submit" class="w-full py-2.5 bg-sky-600 hover:bg-sky-700 text-white rounded-xl font-bold">
                Lưu thông tin
            </button>
        </form>
    </div>

    <div id="change-password" class="bg-white rounded-2xl border shadow-sm p-6 space-y-4 text-xs">
        <h3 class="font-bold text-sm text-slate-900 border-b pb-3">Đổi mật khẩu</h3>
        <form method="POST" action="{{ route('shipper.profile.password') }}" class="space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label class="font-bold block mb-1">Mật khẩu hiện tại *</label>
                <input type="password" name="current_password" required class="w-full border rounded-xl p-2.5">
            </div>
            <div>
                <label class="font-bold block mb-1">Mật khẩu mới *</label>
                <input type="password" name="new_password" required placeholder=">= 8 ký tự, gồm hoa, thường, số" class="w-full border rounded-xl p-2.5">
            </div>
            <div>
                <label class="font-bold block mb-1">Xác nhận mật khẩu mới *</label>
                <input type="password" name="new_password_confirmation" required class="w-full border rounded-xl p-2.5">
            </div>
            <button type="submit" class="w-full py-2.5 bg-slate-800 hover:bg-black text-white rounded-xl font-bold">
                Cập nhật mật khẩu
            </button>
        </form>
    </div>
</div>
@endsection
