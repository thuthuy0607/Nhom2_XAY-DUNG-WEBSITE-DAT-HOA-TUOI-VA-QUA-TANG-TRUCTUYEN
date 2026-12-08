<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Role;
use App\Models\User;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    public function showRegister()
    {
        if (Auth::check()) {
            return redirect()->route('home');
        }
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $messages = [
            'name.required' => 'Họ và tên là bắt buộc',
            'email.required' => 'Vui lòng nhập email',
            'email.email' => 'Vui lòng nhập email hợp lệ',
            'email.unique' => 'Email đã được sử dụng',
            'phone.required' => 'Vui lòng nhập số điện thoại',
            'phone.regex' => 'Vui lòng kiểm tra số điện thoại (10 chữ số)',
            'phone.unique' => 'Số điện thoại đã được đăng ký',
            'password.required' => 'Vui lòng nhập mật khẩu',
            'password.min' => 'Mật khẩu tối thiểu 6 ký tự',
            'password_confirmation.same' => 'Mật khẩu xác nhận không trùng khớp',
        ];

        $validator = Validator::make($request->all(), [
            'name' => ['required', 'string', 'min:2', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['required', 'string', 'regex:/^(0[3|5|7|8|9])[0-9]{8}$/', 'unique:users,phone'],
            'password' => ['required', 'string', 'min:6'],
            'password_confirmation' => ['required', 'same:password'],
        ], $messages);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $customerRole = Role::firstOrCreate(['slug' => 'customer'], ['name' => 'Khách hàng']);

        $user = User::create([
            'role_id' => $customerRole->id,
            'full_name' => $request->name,
            'email' => strtolower($request->email),
            'phone' => $request->phone,
            'status' => 'active',
            'password' => Hash::make($request->password),
        ]);

        Auth::login($user);
        $this->syncGuestCartToUser($user);

        return redirect()->route('home')->with('success', 'Đăng ký tài khoản thành công! Chào mừng ' . $user->full_name);
    }

    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('home');
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'login' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'login.required' => 'Vui lòng nhập email hoặc số điện thoại',
            'password.required' => 'Vui lòng nhập mật khẩu',
        ]);

        $loginInput = $request->input('login');
        $field = filter_var($loginInput, FILTER_VALIDATE_EMAIL) ? 'email' : 'phone';

        $user = User::with('role')->where($field, $loginInput)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            ActivityLogger::log('auth.login_failed', 'User', $user?->id, $loginInput, null, ['login' => $loginInput], 'Đăng nhập thất bại: sai thông tin');
            return back()->withErrors([
                'login' => 'Email/số điện thoại hoặc mật khẩu không chính xác',
            ])->withInput($request->only('login'));
        }

        if ($user->status === 'locked') {
            ActivityLogger::log('auth.login_locked', 'User', $user->id, $user->email, null, ['status' => 'locked'], 'Tài khoản bị khóa cố gắng đăng nhập');
            return back()->withErrors([
                'login' => 'Tài khoản của bạn đã bị khóa. Vui lòng liên hệ bộ phận hỗ trợ.',
            ])->withInput($request->only('login'));
        }

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        ActivityLogger::log(
            'auth.login',
            'User',
            $user->id,
            $user->email,
            null,
            ['role' => $user->role?->slug],
            'Đăng nhập hệ thống thành công'
        );

        $this->syncGuestCartToUser($user);

        if ($user->isAdmin()) {
            return redirect()->intended(route('admin.dashboard'));
        }

        if ($user->isSeller()) {
            return redirect()->intended(route('seller.dashboard'));
        }

        if ($user->isWarehouse()) {
            return redirect()->intended(route('warehouse.dashboard'));
        }

        if ($user->isShipper()) {
            return redirect()->intended(route('shipper.dashboard'));
        }

        return redirect()->intended(route('home'))->with('success', 'Đăng nhập thành công!');
    }

    public function logout(Request $request)
    {
        $user = Auth::user();
        if ($user) {
            ActivityLogger::log('auth.logout', 'User', $user->id, $user->email, null, ['role' => $user->role?->slug], 'Đăng xuất hệ thống');
        }
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'Đã đăng xuất thành công.');
    }

    /** Hiển thị biểu mẫu yêu cầu mã OTP đặt lại mật khẩu. */
    public function showForgotPassword()
    {
        if (Auth::check()) {
            return redirect()->route('home');
        }

        return view('auth.forgot-password');
    }

    /** Tạo OTP và gửi trực tiếp đến email đã đăng ký của khách hàng. */
    public function sendResetOtp(Request $request)
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:255'],
        ], [
            'email.required' => 'Vui lòng nhập email tài khoản.',
            'email.email' => 'Địa chỉ email không hợp lệ.',
        ]);

        $email = strtolower(trim($validated['email']));
        $user = User::where('email', $email)->first();

        if (!$user) {
            return back()->withErrors([
                'email' => 'Email này chưa được đăng ký trong hệ thống.',
            ])->withInput();
        }

        // Mỗi lần yêu cầu mới sẽ vô hiệu hóa OTP cũ.
        $otp = (string) random_int(100000, 999999);

        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $user->email],
            [
                'token' => Hash::make($otp),
                'created_at' => now(),
            ]
        );

        try {
            Mail::raw(
                "Xin chào {$user->full_name},\n\n"
                . "Mã OTP đặt lại mật khẩu cho tài khoản website hoa và quà tặng của bạn là: {$otp}\n\n"
                . "Mã chỉ có hiệu lực trong 10 phút và chỉ sử dụng được một lần.\n"
                . "Nếu bạn không yêu cầu đặt lại mật khẩu, vui lòng bỏ qua email này.\n\n"
                . "Trân trọng,\nWebsite Hoa và Quà Tặng",
                function ($message) use ($user) {
                    $message->to($user->email)
                        ->subject('Mã OTP đặt lại mật khẩu');
                }
            );
        } catch (\Throwable $exception) {
            // Không giữ OTP nếu Gmail SMTP gửi thất bại.
            DB::table('password_reset_tokens')->where('email', $user->email)->delete();
            Log::error('Không thể gửi email OTP đặt lại mật khẩu.', [
                'email' => $user->email,
                'error' => $exception->getMessage(),
            ]);

            return back()->withErrors([
                'email' => 'Không gửi được email OTP. Vui lòng kiểm tra cấu hình Gmail SMTP hoặc thử lại sau.',
            ])->withInput();
        }

        return redirect()->route('password.reset.form')
            ->with('reset_email', $user->email)
            ->with('success', 'Mã OTP đã được gửi đến email của bạn. Vui lòng kiểm tra hộp thư đến hoặc thư rác.');
    }

    /** Hiển thị biểu mẫu nhập OTP và mật khẩu mới. */
    public function showResetPasswordForm()
    {
        return view('auth.reset-password');
    }

    /** Kiểm tra OTP còn hạn và cập nhật mật khẩu mới. */
    public function resetPassword(Request $request)
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:255'],
            'otp' => ['required', 'digits:6'],
            'password' => [
                'required', 'string', 'min:8', 'confirmed',
                'regex:/[a-z]/', 'regex:/[A-Z]/', 'regex:/[0-9]/',
            ],
        ], [
            'otp.required' => 'Vui lòng nhập mã OTP.',
            'otp.digits' => 'Mã OTP phải gồm đúng 6 chữ số.',
            'password.min' => 'Mật khẩu phải có ít nhất 8 ký tự.',
            'password.confirmed' => 'Mật khẩu xác nhận không khớp.',
            'password.regex' => 'Mật khẩu phải có chữ hoa, chữ thường và chữ số.',
        ]);

        $email = strtolower(trim($validated['email']));
        $resetRecord = DB::table('password_reset_tokens')->where('email', $email)->first();

        if (!$resetRecord || !$resetRecord->created_at) {
            return back()->withErrors(['otp' => 'Mã OTP không hợp lệ. Vui lòng yêu cầu mã mới.'])
                ->withInput($request->only('email'));
        }

        $createdAt = \Illuminate\Support\Carbon::parse($resetRecord->created_at);
        if ($createdAt->lt(now()->subMinutes(10))) {
            DB::table('password_reset_tokens')->where('email', $email)->delete();
            return back()->withErrors(['otp' => 'Mã OTP đã hết hạn. Vui lòng yêu cầu mã mới.'])
                ->withInput($request->only('email'));
        }

        if (!Hash::check($validated['otp'], $resetRecord->token)) {
            return back()->withErrors(['otp' => 'Mã OTP không chính xác. Vui lòng kiểm tra lại.'])
                ->withInput($request->only('email'));
        }

        $user = User::where('email', $email)->first();
        if (!$user) {
            DB::table('password_reset_tokens')->where('email', $email)->delete();
            return back()->withErrors(['email' => 'Không tìm thấy tài khoản tương ứng.'])
                ->withInput($request->only('email'));
        }

        // Model User sử dụng cast 'hashed'; gán mật khẩu rõ để Laravel tự băm.
        $user->password = $validated['password'];
        $user->save();

        // OTP chỉ được sử dụng một lần.
        DB::table('password_reset_tokens')->where('email', $email)->delete();

        return redirect()->route('login')
            ->with('success', 'Đặt lại mật khẩu thành công. Vui lòng đăng nhập bằng mật khẩu mới.');
    }

    private function syncGuestCartToUser(User $user): void
    {
        $sessionId = session()->getId();
        $guestCart = Cart::where('session_id', $sessionId)->with('items')->first();

        if ($guestCart && $guestCart->items->isNotEmpty()) {
            $userCart = Cart::firstOrCreate(['user_id' => $user->id]);

            foreach ($guestCart->items as $guestItem) {
                $existingItem = CartItem::where('cart_id', $userCart->id)
                    ->where('product_id', $guestItem->product_id)
                    ->where('variant_id', $guestItem->variant_id)
                    ->first();

                if ($existingItem) {
                    $existingItem->quantity += $guestItem->quantity;
                    $existingItem->save();
                } else {
                    $guestItem->cart_id = $userCart->id;
                    $guestItem->save();
                }
            }

            $guestCart->delete();
        }
    }
}
