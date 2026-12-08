<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
    public function index(Request $request)
    {
        $query = ActivityLog::with('user');

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        if ($request->filled('role_slug')) {
            $query->where('role_slug', $request->role_slug);
        }

        if ($request->filled('action_type')) {
            $query->where('action_type', 'like', '%' . $request->action_type . '%');
        }

        if ($request->filled('reference_code')) {
            $query->where('reference_code', 'like', '%' . trim($request->reference_code) . '%');
        }

        if ($request->filled('from_date')) {
            $query->whereDate('created_at', '>=', $request->from_date);
        }

        if ($request->filled('to_date')) {
            $query->whereDate('created_at', '<=', $request->to_date);
        }

        $logs = $query->orderByDesc('created_at')->orderByDesc('id')->paginate(20)->withQueryString();
        $staffUsers = User::with('role')->orderBy('full_name')->get();
        $roles = Role::all();
        $actionTypes = ActivityLog::select('action_type')->distinct()->orderBy('action_type')->pluck('action_type');

        return view('admin.activity-logs.index', compact('logs', 'staffUsers', 'roles', 'actionTypes'));
    }
}
