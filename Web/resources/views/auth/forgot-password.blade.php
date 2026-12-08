@extends('layouts.app', ['title' => 'Quên mật khẩu'])

@section('content')
<div class="max-w-md mx-auto px-4 py-12">
    <div class="bg-white rounded-2xl border border-[#F0DAD6] shadow-xs p-6 sm:p-8">
        <div class="text-center mb-6">
            <div class="w-12 h-12 bg-[#FCEDEA] text-[#DF7788] rounded-2xl flex items-center justify-center mx-auto mb-2 text-xl">
                <i class="fa-solid fa-key"></i>
            </div>
            <h1 class="text-xl font-extrabold text-[#594743] font-serif-title">Quên mật khẩu?</h1>
            <p class="text-xs text-[#9A8580] mt-1">Nhập email tài khoản của bạn để nhận mã xác thực OTP đặt lại mật khẩu</p>
        </div>

        @if (session('success'))
            <div class="mb-4 rounded-xl bg-green-50 border border-green-200 p-3 text-xs text-green-700" role="status">
                {{ session('success') }}
            </div>
        @endif
        @if ($errors->any())
            <div class="mb-4 rounded-xl bg-red-50 border border-red-200 p-3 text-xs text-red-700" role="alert">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('password.otp') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-[#594743] mb-1">Email tài khoản <span class="text-[#D96F83]">*</span></label>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus
                       placeholder="Ví dụ: an.nguyen@example.com"
                       class="w-full text-xs border border-[#F0DAD6] rounded-xl p-3 bg-[#FFF8F5] text-[#594743] focus:border-[#E99AA5] focus:ring-[#FCEDEA]">
            </div>

            <button type="submit"
                    class="w-full py-3.5 bg-[#DF7788] hover:bg-[#D96F83] text-white rounded-full font-bold text-xs shadow-xs transition">
                Gửi mã xác thực OTP
            </button>
        </form>

        <div class="mt-6 text-center text-xs text-[#9A8580]">
            <a href="{{ route('login') }}" class="font-bold text-[#DF7788] hover:text-[#D96F83] hover:underline">
                <i class="fa-solid fa-arrow-left mr-1"></i> Quay lại Đăng nhập
            </a>
        </div>
    </div>
</div>
@endsection
