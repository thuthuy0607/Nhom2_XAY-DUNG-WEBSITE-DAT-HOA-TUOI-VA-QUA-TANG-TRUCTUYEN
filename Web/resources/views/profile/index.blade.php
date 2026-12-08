@extends('layouts.app', ['title' => 'Tài khoản & Sổ địa chỉ'])

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-6">
        <h1 class="text-2xl font-extrabold text-[#594743] flex items-center gap-2 font-serif-title">
            <i class="fa-solid fa-user-gear text-[#DF7788]"></i> Quản lý tài khoản cá nhân (SCOPE-10)
        </h1>
        <p class="text-xs text-[#9A8580]">Cập nhật thông tin tài khoản, đổi mật khẩu và quản lý địa chỉ nhận hàng</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        <!-- Left: Account & Password (1 col) -->
        <div class="md:col-span-1 space-y-6">
            <!-- Profile Info Form -->
            <div class="bg-white rounded-2xl border border-[#F0DAD6] shadow-xs p-6">
                <h3 class="font-bold text-[#594743] text-sm mb-4">Thông tin cá nhân</h3>
                @if($errors->any())
                    <div class="bg-red-50 border border-red-200 text-red-700 rounded-xl p-3 mb-4 text-xs">
                        <ul class="list-disc pl-4 space-y-0.5">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    @method('PUT')
                    <div class="flex flex-col items-center text-center pb-3 border-b border-[#F0DAD6]">
                        <div class="w-20 h-20 rounded-full overflow-hidden border-2 border-[#E99AA5] bg-[#FCEDEA] flex items-center justify-center mb-2 shadow-xs">
                            @if($user->avatar)
                                <img id="avatar-preview" src="{{ $user->avatar }}" alt="{{ $user->full_name }}" class="w-full h-full object-cover">
                            @else
                                <img id="avatar-preview" src="" alt="" class="w-full h-full object-cover hidden">
                                <span id="avatar-fallback" class="text-2xl font-black text-[#D96F83]">{{ strtoupper(substr($user->full_name, 0, 1)) }}</span>
                            @endif
                        </div>
                        <label class="cursor-pointer text-[11px] font-bold text-[#DF7788] hover:underline">
                            <i class="fa-solid fa-camera mr-1"></i> Đổi ảnh đại diện (JPG, PNG, WEBP &le; 2MB)
                            <input type="file" name="avatar" accept="image/jpeg,image/png,image/jpg,image/webp" class="hidden"
                                   onchange="previewUserAvatar(this)">
                        </label>
                        @if($user->avatar)
                            <label class="inline-flex items-center gap-1.5 text-[11px] text-rose-500 mt-1 cursor-pointer">
                                <input type="checkbox" name="remove_avatar" value="1" class="rounded border-[#F0DAD6]">
                                Xóa ảnh đại diện
                            </label>
                        @endif
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-[#594743] mb-1">Họ và tên</label>
                        <input type="text" name="name" value="{{ old('name', $user->full_name) }}" required
                               class="w-full text-xs border border-[#F0DAD6] rounded-xl p-2.5 bg-[#FFF8F5] text-[#594743] focus:border-[#E99AA5] focus:ring-[#FCEDEA]">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-[#594743] mb-1">Email (Cố định)</label>
                        <input type="email" value="{{ $user->email }}" disabled
                               class="w-full text-xs border border-[#F0DAD6] bg-[#FCEDEA]/50 rounded-xl p-2.5 text-[#9A8580] cursor-not-allowed">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-[#594743] mb-1">Số điện thoại</label>
                        <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" required
                               class="w-full text-xs border border-[#F0DAD6] rounded-xl p-2.5 bg-[#FFF8F5] text-[#594743] focus:border-[#E99AA5] focus:ring-[#FCEDEA]">
                    </div>
                    <button type="submit" class="w-full py-2.5 bg-[#DF7788] hover:bg-[#D96F83] text-white rounded-full text-xs font-bold transition shadow-xs">
                        Lưu thay đổi
                    </button>
                </form>
            </div>

            <!-- Change Password Form -->
            <div class="bg-white rounded-2xl border border-[#F0DAD6] shadow-xs p-6">
                <h3 class="font-bold text-[#594743] text-sm mb-4">Đổi mật khẩu</h3>
                <form action="{{ route('profile.password') }}" method="POST" class="space-y-3">
                    @csrf
                    @method('PUT')
                    <div>
                        <label class="block text-xs font-bold text-[#594743] mb-1">Mật khẩu hiện tại</label>
                        <input type="password" name="current_password" required
                               class="w-full text-xs border border-[#F0DAD6] rounded-xl p-2.5 bg-[#FFF8F5] text-[#594743] focus:border-[#E99AA5] focus:ring-[#FCEDEA]">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-[#594743] mb-1">Mật khẩu mới</label>
                        <input type="password" name="new_password" required
                               class="w-full text-xs border border-[#F0DAD6] rounded-xl p-2.5 bg-[#FFF8F5] text-[#594743] focus:border-[#E99AA5] focus:ring-[#FCEDEA]">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-[#594743] mb-1">Xác nhận mật khẩu</label>
                        <input type="password" name="new_password_confirmation" required
                               class="w-full text-xs border border-[#F0DAD6] rounded-xl p-2.5 bg-[#FFF8F5] text-[#594743] focus:border-[#E99AA5] focus:ring-[#FCEDEA]">
                    </div>
                    <button type="submit" class="w-full py-2.5 bg-[#DF7788] hover:bg-[#D96F83] text-white rounded-full text-xs font-bold transition shadow-xs">
                        Cập nhật mật khẩu
                    </button>
                </form>
            </div>
        </div>

        <!-- Right: Address Book (2 cols) -->
        <div class="md:col-span-2 space-y-6">
            <div class="bg-white rounded-2xl border border-[#F0DAD6] shadow-xs p-6">
                <h3 class="font-bold text-[#594743] text-sm mb-4">Sổ địa chỉ nhận hoa</h3>
                <div class="space-y-4">
                    @forelse($user->addresses as $addr)

                        <div class="p-4 rounded-xl border border-[#F0DAD6] flex justify-between items-start bg-[#FFF8F5]">
                            <div class="space-y-1 text-xs text-[#594743]">
                                <div class="flex items-center gap-2">
                                    <span class="font-bold">{{ $addr->recipient_name }}</span>
                                    @if($addr->is_default)
                                        <span class="bg-[#FCEDEA] text-[#D96F83] text-[10px] font-bold px-2 py-0.5 rounded-full border border-[#F0DAD6]">
                                            Mặc định
                                        </span>
                                    @endif
                                </div>
                                <p class="text-[#9A8580]">{{ $addr->phone }}</p>
                                <p>{{ $addr->address }}</p>
                            </div>
                        </div>
                    @empty
                        <p class="text-xs text-[#9A8580]">Chưa có địa chỉ nào được lưu.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function previewUserAvatar(input) {
        if (input.files && input.files[0]) {
            const img = document.getElementById('avatar-preview');
            const fallback = document.getElementById('avatar-fallback');
            if (img) {
                img.src = URL.createObjectURL(input.files[0]);
                img.classList.remove('hidden');
            }
            if (fallback) {
                fallback.classList.add('hidden');
            }
        }
    }
</script>
@endsection
