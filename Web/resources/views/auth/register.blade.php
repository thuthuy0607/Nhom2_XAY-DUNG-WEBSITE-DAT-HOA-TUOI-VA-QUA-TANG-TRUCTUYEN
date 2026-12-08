@extends('layouts.app', ['title' => 'Đăng ký tài khoản mới'])

@section('content')
<div class="max-w-md mx-auto px-4 py-12">
    <!-- Registration Form Container (SCR-002 / BA Module 01) -->
    <div class="bg-white rounded-2xl border border-[#F0DAD6] shadow-xs p-6 sm:p-8">
        <div class="text-center mb-6">
            <h1 class="text-2xl font-extrabold text-[#594743] font-serif-title">Đăng ký tài khoản</h1>
            <p class="text-xs text-[#9A8580] mt-1">Tạo tài khoản để trải nghiệm mua hoa và theo dõi đơn hàng tiện lợi</p>
        </div>

        <form action="{{ route('register') }}" method="POST" class="space-y-4">
            @csrf

            <!-- Full Name (FR-REG-002) -->
            <div>
                <label class="block text-xs font-bold text-[#594743] mb-1">Họ và tên <span class="text-[#D96F83]">*</span></label>
                <input type="text" name="name" value="{{ old('name') }}" required
                       placeholder="Ví dụ: Nguyễn Văn An"
                       class="w-full text-xs border border-[#F0DAD6] rounded-xl p-3 bg-[#FFF8F5] text-[#594743] focus:border-[#E99AA5] focus:ring-[#FCEDEA] @error('name') border-red-400 @enderror">
                @error('name')
                    <span class="text-[11px] text-red-500 mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <!-- Email (FR-REG-003) -->
            <div>
                <label class="block text-xs font-bold text-[#594743] mb-1">Email <span class="text-[#D96F83]">*</span></label>
                <input type="email" name="email" value="{{ old('email') }}" required
                       placeholder="an.nguyen@example.com"
                       class="w-full text-xs border border-[#F0DAD6] rounded-xl p-3 bg-[#FFF8F5] text-[#594743] focus:border-[#E99AA5] focus:ring-[#FCEDEA] @error('email') border-red-400 @enderror">
                @error('email')
                    <span class="text-[11px] text-red-500 mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <!-- Phone (FR-REG-004) -->
            <div>
                <label class="block text-xs font-bold text-[#594743] mb-1">Số điện thoại <span class="text-[#D96F83]">*</span></label>
                <input type="text" name="phone" value="{{ old('phone') }}" required
                       placeholder="0901234567"
                       class="w-full text-xs border border-[#F0DAD6] rounded-xl p-3 bg-[#FFF8F5] text-[#594743] focus:border-[#E99AA5] focus:ring-[#FCEDEA] @error('phone') border-red-400 @enderror">
                @error('phone')
                    <span class="text-[11px] text-red-500 mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <!-- Password (FR-REG-005) -->
            <div>
                <label class="block text-xs font-bold text-[#594743] mb-1">Mật khẩu <span class="text-[#D96F83]">*</span></label>
                <input type="password" name="password" required
                       placeholder="Tối thiểu 8 ký tự, có chữ hoa, chữ thường và số"
                       class="w-full text-xs border border-[#F0DAD6] rounded-xl p-3 bg-[#FFF8F5] text-[#594743] focus:border-[#E99AA5] focus:ring-[#FCEDEA] @error('password') border-red-400 @enderror">
                <span class="text-[10px] text-[#9A8580] mt-0.5 block">Ví dụ mật khẩu hợp lệ: <strong>An@123456</strong></span>
                @error('password')
                    <span class="text-[11px] text-red-500 mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <!-- Confirm Password (FR-REG-006) -->
            <div>
                <label class="block text-xs font-bold text-[#594743] mb-1">Xác nhận mật khẩu <span class="text-[#D96F83]">*</span></label>
                <input type="password" name="password_confirmation" required
                       placeholder="Nhập lại mật khẩu"
                       class="w-full text-xs border border-[#F0DAD6] rounded-xl p-3 bg-[#FFF8F5] text-[#594743] focus:border-[#E99AA5] focus:ring-[#FCEDEA] @error('password_confirmation') border-red-400 @enderror">
                @error('password_confirmation')
                    <span class="text-[11px] text-red-500 mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <!-- Terms Agreement -->
            <div class="pt-2">
                <label class="flex items-start">
                    <input type="checkbox" name="terms" value="1" required class="mt-0.5 rounded border-[#F0DAD6] text-[#DF7788] focus:ring-[#FCEDEA] h-4 w-4">
                    <span class="ml-2 text-[11px] text-[#594743]">
                        Tôi đã đọc và đồng ý với <a href="#" class="text-[#DF7788] hover:underline">Điều khoản dịch vụ</a> & <a href="#" class="text-[#DF7788] hover:underline">Chính sách bảo mật</a> của MayFlower.
                    </span>
                </label>
                @error('terms')
                    <span class="text-[11px] text-red-500 mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <!-- Submit Button (FR-REG-007) -->
            <button type="submit"
                    class="w-full py-3.5 bg-[#DF7788] hover:bg-[#D96F83] text-white rounded-full font-bold text-xs shadow-xs transition">
                Tạo tài khoản
            </button>
        </form>

        <div class="mt-6 text-center text-xs text-[#9A8580]">
            Đã có tài khoản?
            <a href="{{ route('login') }}" class="font-bold text-[#DF7788] hover:text-[#D96F83] hover:underline ml-1">
                Đăng nhập ngay
            </a>
        </div>
    </div>
</div>
@endsection
