@extends('layouts.app', ['title' => 'Đăng nhập hệ thống'])

@section('content')
<div class="max-w-md mx-auto px-4 py-12">
    <!-- Login Form Container (SCR-003 / BA Module 02) -->
    <div class="bg-white rounded-2xl border border-[#F0DAD6] shadow-xs p-6 sm:p-8">
        <div class="text-center mb-6">
            <h1 class="text-2xl font-extrabold text-[#594743] font-serif-title">Đăng nhập</h1>
            <p class="text-xs text-[#9A8580] mt-1">Nhập email hoặc số điện thoại để tiếp tục</p>
        </div>

        <form action="{{ route('login') }}" method="POST" class="space-y-4">
            @csrf

            <!-- Login Input (Email or Phone per FR-LOG-002) -->
            <div>
                <label class="block text-xs font-bold text-[#594743] mb-1">Email hoặc Số điện thoại <span class="text-[#D96F83]">*</span></label>
                <input type="text" name="login" value="{{ old('login') }}" required autofocus
                       placeholder="Ví dụ: an.nguyen@example.com hoặc 0901234567"
                       class="w-full text-xs border border-[#F0DAD6] rounded-xl p-3 bg-[#FFF8F5] text-[#594743] focus:border-[#E99AA5] focus:ring-[#FCEDEA] @error('login') border-red-400 @enderror">
                @error('login')
                    <span class="text-[11px] text-red-500 mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <!-- Password (FR-LOG-003) -->
            <div>
                <div class="flex justify-between items-center mb-1">
                    <label class="block text-xs font-bold text-[#594743]">Mật khẩu <span class="text-[#D96F83]">*</span></label>
                    <a href="{{ route('password.request') }}" class="text-[11px] text-[#DF7788] hover:text-[#D96F83] hover:underline">
                        Quên mật khẩu?
                    </a>
                </div>
                <input type="password" name="password" required
                       placeholder="Nhập mật khẩu của bạn"
                       class="w-full text-xs border border-[#F0DAD6] rounded-xl p-3 bg-[#FFF8F5] text-[#594743] focus:border-[#E99AA5] focus:ring-[#FCEDEA] @error('password') border-red-400 @enderror">
                @error('password')
                    <span class="text-[11px] text-red-500 mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <!-- Remember Me (FR-LOG-005) -->
            <div class="flex items-center justify-between pt-1">
                <label class="flex items-center">
                    <input type="checkbox" name="remember" class="rounded border-[#F0DAD6] text-[#DF7788] focus:ring-[#FCEDEA] h-4 w-4">
                    <span class="ml-2 text-xs text-[#594743]">Ghi nhớ đăng nhập</span>
                </label>
            </div>

            <!-- Submit Button (FR-LOG-007) -->
            <button type="submit"
                    class="w-full py-3.5 bg-[#DF7788] hover:bg-[#D96F83] text-white rounded-full font-bold text-xs shadow-xs transition">
                Đăng nhập
            </button>
        </form>

        <!-- Quick Demo logins for evaluation -->
        <div class="mt-6 pt-4 border-t border-[#F0DAD6] text-xs text-[#9A8580]">
            <span class="font-bold text-[#594743] block mb-1">Tài khoản kiểm thử nhanh (Demo):</span>
            <div class="space-y-1 text-[11px] text-[#594743] bg-[#FCEDEA] p-3 rounded-xl border border-[#F0DAD6]">
                <p>🌸 <strong>Khách hàng:</strong> an.nguyen@example.com / An@123456</p>
                <p>🌸 <strong>Quản trị:</strong> admin@example.com / Admin@123456</p>
            </div>
        </div>

        <div class="mt-6 text-center text-xs text-[#9A8580]">
            Chưa có tài khoản?
            <a href="{{ route('register') }}" class="font-bold text-[#DF7788] hover:text-[#D96F83] hover:underline ml-1">
                Đăng ký ngay
            </a>
        </div>
    </div>
</div>
@endsection
