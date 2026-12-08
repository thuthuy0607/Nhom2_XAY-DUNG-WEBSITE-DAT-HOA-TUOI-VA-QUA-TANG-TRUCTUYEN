<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * List all accounts in the system with filters.
     */
    public function index(Request $request)
    {
        $query = User::with('role');

        if ($request->filled('role_id')) {
            $query->where('role_id', $request->role_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('keyword')) {
            $kw = $request->keyword;
            $query->where(function ($q) use ($kw) {
                $q->where('full_name', 'like', "%{$kw}%")
                  ->orWhere('email', 'like', "%{$kw}%")
                  ->orWhere('phone', 'like', "%{$kw}%");
            });
        }

        $users = $query->orderBy('created_at', 'desc')->paginate(15)->withQueryString();
        $roles = Role::all();

        return view('admin.users.index', compact('users', 'roles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'full_name' => 'required|string|min:2|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'phone' => ['required', 'string', 'regex:/^(0[3|5|7|8|9])[0-9]{8}$/', 'unique:users,phone'],
            'role_id' => 'required|exists:roles,id',
            'password' => 'required|string|min:6',
            'status' => 'required|in:active,locked',
        ]);

        $user = User::create([
            'full_name' => $request->full_name,
            'email' => strtolower(trim($request->email)),
            'phone' => trim($request->phone),
            'role_id' => $request->role_id,
            'password' => Hash::make($request->password),
            'status' => $request->status,
        ]);

        $user->load('role');

        ActivityLogger::log(
            'user.create',
            'User',
            $user->id,
            $user->email,
            null,
            ['full_name' => $user->full_name, 'role' => $user->role?->slug, 'status' => $user->status],
            'Admin tạo tài khoản mới'
        );

        return back()->with('success', 'Đã tạo tài khoản ' . $user->email . ' (' . ($user->role?->name ?? '') . ') thành công!');
    }

    public function update(Request $request, int $id)
    {
        $user = User::with('role')->findOrFail($id);

        $request->validate([
            'full_name' => 'required|string|min:2|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'phone' => ['required', 'string', 'regex:/^(0[3|5|7|8|9])[0-9]{8}$/', 'unique:users,phone,' . $user->id],
            'role_id' => 'required|exists:roles,id',
            'status' => 'required|in:active,locked',
            'password' => 'nullable|string|min:6',
        ]);

        if ($user->id === auth()->id() && $request->status === 'locked') {
            return back()->with('error', 'Bạn không thể tự khóa tài khoản của chính mình!');
        }

        if ($user->id === auth()->id() && (int) $request->role_id !== (int) $user->role_id) {
            return back()->with('error', 'Bạn không thể tự đổi vai trò của chính mình!');
        }

        $before = [
            'full_name' => $user->full_name,
            'email' => $user->email,
            'phone' => $user->phone,
            'role_id' => $user->role_id,
            'status' => $user->status,
        ];

        $data = [
            'full_name' => $request->full_name,
            'email' => strtolower(trim($request->email)),
            'phone' => trim($request->phone),
            'role_id' => $request->role_id,
            'status' => $request->status,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);
        $user->refresh();

        ActivityLogger::log(
            'user.update',
            'User',
            $user->id,
            $user->email,
            $before,
            [
                'full_name' => $user->full_name,
                'email' => $user->email,
                'phone' => $user->phone,
                'role_id' => $user->role_id,
                'status' => $user->status,
            ],
            'Admin cập nhật thông tin tài khoản'
        );

        return back()->with('success', 'Đã cập nhật thông tin tài khoản ' . $user->email . '!');
    }

    /**
     * Toggle active/locked status for an account.
     */
    public function toggleStatus(int $id)
    {
        $user = User::findOrFail($id);

        if ($user->id === auth()->id()) {
            return back()->with('error', 'Bạn không thể tự khóa tài khoản của chính mình!');
        }

        $before = ['status' => $user->status];
        $newStatus = $user->status === 'active' ? 'locked' : 'active';
        $user->update(['status' => $newStatus]);

        ActivityLogger::log(
            'user.toggle_status',
            'User',
            $user->id,
            $user->email,
            $before,
            ['status' => $newStatus],
            $newStatus === 'locked' ? 'Khóa tài khoản' : 'Mở khóa tài khoản'
        );

        return back()->with('success', 'Đã ' . ($newStatus === 'locked' ? 'khóa' : 'mở khóa') . ' tài khoản ' . $user->email . ' thành công!');
    }

    /**
     * Update user role.
     */
    public function updateRole(Request $request, int $id)
    {
        $request->validate([
            'role_id' => 'required|exists:roles,id',
        ]);

        $user = User::with('role')->findOrFail($id);

        if ($user->id === auth()->id()) {
            return back()->with('error', 'Bạn không thể tự đổi vai trò của chính mình!');
        }

        $before = ['role_id' => $user->role_id, 'role_slug' => $user->role?->slug];
        $user->update(['role_id' => $request->role_id]);
        $user->load('role');

        ActivityLogger::log(
            'user.update_role',
            'User',
            $user->id,
            $user->email,
            $before,
            ['role_id' => $user->role_id, 'role_slug' => $user->role?->slug],
            'Phân quyền vai trò tài khoản'
        );

        return back()->with('success', 'Đã phân quyền vai trò mới cho tài khoản ' . $user->email . ' thành công!');
    }
}
