<?php

namespace App\Http\Controllers\Shipper;

use App\Http\Controllers\Controller;
use App\Services\ActivityLogger;
use App\Services\StorageImageService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function __construct(private readonly StorageImageService $imageService)
    {
    }

    public function index()
    {
        $user = Auth::user()->load('role');
        return view('shipper.profile.index', compact('user'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'full_name' => 'required|string|min:2|max:100',
            'phone' => ['required', 'regex:/^(0[3|5|7|8|9])[0-9]{8}$/', 'unique:users,phone,' . $user->id],
            'avatar' => 'nullable|file|image|mimes:jpg,jpeg,png,webp|mimetypes:image/jpeg,image/png,image/webp|max:2048',
        ]);

        // Never allow updating role_id or status here!
        $data = [
            'full_name' => $request->full_name,
            'phone' => $request->phone,
        ];

        if ($request->hasFile('avatar')) {
            $this->imageService->deleteUserAvatarSafely($user->avatar);
            $path = $request->file('avatar')->store('avatars', 'public');
            $data['avatar'] = Storage::url($path);
        }

        $user->update($data);

        ActivityLogger::log('shipper.profile_update', 'User', $user->id, $user->email, null, ['full_name' => $user->full_name], 'Shipper cập nhật thông tin cá nhân');

        return back()->with('success', 'Đã cập nhật thông tin cá nhân thành công.');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password' => ['required', 'string', 'min:8', 'regex:/[a-z]/', 'regex:/[A-Z]/', 'regex:/[0-9]/'],
            'new_password_confirmation' => 'required|same:new_password',
        ], [
            'new_password.regex' => 'Mật khẩu mới phải tối thiểu 8 ký tự, có chữ hoa, chữ thường và số.',
            'new_password_confirmation.same' => 'Mật khẩu xác nhận không khớp.',
        ]);

        $user = Auth::user();
        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Mật khẩu hiện tại không chính xác.']);
        }

        $user->update(['password' => Hash::make($request->new_password)]);
        ActivityLogger::log('shipper.password_update', 'User', $user->id, $user->email, null, null, 'Shipper đổi mật khẩu');

        return back()->with('success', 'Đã đổi mật khẩu thành công.');
    }
}
