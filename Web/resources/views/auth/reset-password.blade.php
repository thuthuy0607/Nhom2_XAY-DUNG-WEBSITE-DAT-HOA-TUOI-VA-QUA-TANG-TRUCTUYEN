@extends('layouts.app', ['title' => 'Đặt lại mật khẩu mới'])

@section('content')
<div class="max-w-md mx-auto px-4 py-12">
    <div class="bg-white rounded-2xl border border-[#F0DAD6] shadow-xs p-6 sm:p-8">
        <div class="text-center mb-6">
            <h1 class="text-xl font-extrabold text-[#594743] font-serif-title">Đặt lại mật khẩu</h1>
            <p class="text-xs text-[#9A8580] mt-1">Nhập mã OTP đã nhận và thiết lập mật khẩu mới</p>
        </div>

        @if (session('success'))
            <div class="mb-4 rounded-xl bg-green-50 border border-green-200 p-3 text-xs text-green-700" role="status">
                {{ session('success') }}
            </div>
        @endif
        @if ($errors->any() && !$errors->has('otp'))
            <div class="mb-4 rounded-xl bg-red-50 border border-red-200 p-3 text-xs text-red-700" role="alert">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('password.update') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label class="block text-xs font-bold text-[#594743] mb-1">Email <span class="text-[#D96F83]">*</span></label>
                <input type="email" name="email" value="{{ old('email', session('reset_email')) }}" required
                       class="w-full text-xs border border-[#F0DAD6] rounded-xl p-3 bg-[#FFF8F5] text-[#594743] focus:border-[#E99AA5]">
            </div>

            <div>
                <label class="block text-xs font-bold text-[#594743] mb-1">Mã xác thực OTP (6 chữ số) <span class="text-[#D96F83]">*</span></label>
                <input type="text" name="otp" value="{{ old('otp') }}" required maxlength="6"
                       placeholder="123456"
                       class="w-full text-xs border border-[#F0DAD6] rounded-xl p-3 text-center tracking-widest font-mono text-base font-bold bg-[#FFF8F5] text-[#594743] focus:border-[#E99AA5]">
                @error('otp')
                    <span class="text-[11px] text-red-500 mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label class="block text-xs font-bold text-[#594743] mb-1">Mật khẩu mới <span class="text-[#D96F83]">*</span></label>
                <input type="password" name="password" required
                       placeholder="Tối thiểu 8 ký tự, có chữ hoa, chữ thường và số"
                       class="w-full text-xs border border-[#F0DAD6] rounded-xl p-3 bg-[#FFF8F5] text-[#594743] focus:border-[#E99AA5]">
            </div>

            <div>
                <label class="block text-xs font-bold text-[#594743] mb-1">Xác nhận mật khẩu mới <span class="text-[#D96F83]">*</span></label>
                <input type="password" name="password_confirmation" required
                       placeholder="Nhập lại mật khẩu mới"
                       class="w-full text-xs border border-[#F0DAD6] rounded-xl p-3 bg-[#FFF8F5] text-[#594743] focus:border-[#E99AA5]">
            </div>

            <button type="submit"
                    class="w-full py-3.5 bg-[#DF7788] hover:bg-[#D96F83] text-white rounded-full font-bold text-xs shadow-xs transition">
                Cập nhật mật khẩu mới
            </button>
        </form>
    </div>
</div>
@endsection
