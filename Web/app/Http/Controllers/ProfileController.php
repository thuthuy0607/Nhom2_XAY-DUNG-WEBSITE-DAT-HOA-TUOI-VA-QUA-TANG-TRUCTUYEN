<?php

namespace App\Http\Controllers;

use App\Models\Address;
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
        $user = Auth::user()->load('addresses');
        return view('profile.index', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|min:2|max:100',
            'phone' => ['required', 'regex:/^(0[3|5|7|8|9])[0-9]{8}$/', 'unique:users,phone,' . $user->id],
            'avatar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'avatar.image' => 'Ảnh đại diện phải là tệp hình ảnh hợp lệ.',
            'avatar.mimes' => 'Ảnh đại diện chỉ hỗ trợ định dạng JPG, JPEG, PNG hoặc WEBP.',
            'avatar.max' => 'Kích thước ảnh đại diện tối đa là 2MB.',
        ]);

        $data = [
            'full_name' => $request->name,
            'phone' => $request->phone,
        ];

        if ($request->hasFile('avatar')) {
            $this->imageService->deleteUserAvatarSafely($user->avatar);
            $path = $request->file('avatar')->store('avatars', 'public');
            $data['avatar'] = Storage::url($path);
        } elseif ($request->boolean('remove_avatar')) {
            $this->imageService->deleteUserAvatarSafely($user->avatar);
            $data['avatar'] = null;
        }

        $user->update($data);

        return back()->with('success', 'Cập nhật thông tin cá nhân thành công.');
    }

    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password' => [
                'required',
                'string',
                'min:8',
                'regex:/[a-z]/',
                'regex:/[A-Z]/',
                'regex:/[0-9]/',
            ],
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

        return back()->with('success', 'Đổi mật khẩu thành công.');
    }

    public function storeAddress(Request $request)
    {
        $request->validate([
            'recipient_name' => 'required|string|max:100',
            'phone' => ['required', 'regex:/^(0[3|5|7|8|9])[0-9]{8}$/'],
            'province' => 'required|string|max:100',
            'district' => 'required|string|max:100',
            'ward' => 'required|string|max:100',
            'address_detail' => 'required|string|max:255',
            'is_default' => 'nullable|boolean',
        ]);

        $userId = Auth::id();
        $isDefault = $request->boolean('is_default');

        if ($isDefault) {
            Address::where('user_id', $userId)->update(['is_default' => false]);
        }

        Address::create([
            'user_id' => $userId,
            'recipient_name' => $request->recipient_name,
            'phone' => $request->phone,
            'province' => $request->province,
            'district' => $request->district,
            'ward' => $request->ward,
            'address_detail' => $request->address_detail,
            'is_default' => $isDefault,
        ]);

        return back()->with('success', 'Đã thêm địa chỉ giao hàng mới.');
    }

    public function deleteAddress($id)
    {
        Address::where('user_id', Auth::id())->where('id', $id)->delete();
        return back()->with('success', 'Đã xóa địa chỉ.');
    }
}
