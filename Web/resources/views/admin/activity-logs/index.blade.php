@extends('layouts.admin', ['title' => 'Nhật ký hoạt động hệ thống'])

@section('page_title', 'Nhật ký hoạt động nhân viên (Audit Trail)')

@section('content')
<div class="space-y-6">
    <!-- Filters -->
    <div class="bg-white rounded-2xl border shadow-sm p-5">
        <form method="GET" action="{{ route('admin.activityLogs.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3 text-xs">
            <select name="user_id" class="border rounded-xl p-2.5">
                <option value="">-- Tất cả nhân viên --</option>
                @foreach($staffUsers as $u)
                    <option value="{{ $u->id }}" {{ request('user_id') == $u->id ? 'selected' : '' }}>
                        {{ $u->full_name }} ({{ $u->role?->name }})
                    </option>
                @endforeach
            </select>

            <select name="role_slug" class="border rounded-xl p-2.5">
                <option value="">-- Tất cả vai trò --</option>
                @foreach($roles as $r)
                    <option value="{{ $r->slug }}" {{ request('role_slug') === $r->slug ? 'selected' : '' }}>{{ $r->name }}</option>
                @endforeach
            </select>

            <select name="action_type" class="border rounded-xl p-2.5">
                <option value="">-- Loại thao tác --</option>
                @foreach($actionTypes as $at)
                    <option value="{{ $at }}" {{ request('action_type') === $at ? 'selected' : '' }}>{{ $at }}</option>
                @endforeach
            </select>

            <input type="text" name="reference_code" value="{{ request('reference_code') }}" placeholder="Mã đơn / Mã phiếu..."
                   class="border rounded-xl p-2.5">

            <div class="flex gap-2">
                <input type="date" name="from_date" value="{{ request('from_date') }}" class="border rounded-xl p-2 w-full">
                <input type="date" name="to_date" value="{{ request('to_date') }}" class="border rounded-xl p-2 w-full">
            </div>

            <div class="flex gap-2">
                <button type="submit" class="flex-1 bg-indigo-600 text-white font-bold rounded-xl px-4 py-2">Tra cứu</button>
                <a href="{{ route('admin.activityLogs.index') }}" class="px-3 py-2 bg-gray-100 rounded-xl font-bold text-gray-700">Reset</a>
            </div>
        </form>
    </div>

    <!-- Logs Table -->
    <div class="bg-white rounded-2xl border shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-gray-50 border-b text-gray-500 uppercase font-semibold">
                    <tr>
                        <th class="p-3">Thời gian</th>
                        <th class="p-3">Người thực hiện & Vai trò</th>
                        <th class="p-3">Thao tác</th>
                        <th class="p-3">Mã đơn / Phiếu</th>
                        <th class="p-3">Dữ liệu Trước &rarr; Sau</th>
                        <th class="p-3">Lý do</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse($logs as $log)
                        <tr class="hover:bg-gray-50/60 align-top">
                            <td class="p-3 whitespace-nowrap text-gray-500">
                                {{ $log->created_at->format('d/m/Y H:i:s') }}
                            </td>
                            <td class="p-3">
                                <span class="font-bold text-gray-900 block">{{ $log->user_name }}</span>
                                <span class="px-2 py-0.5 rounded bg-indigo-50 text-indigo-700 text-[10px] font-bold">{{ $log->role_name ?? $log->role_slug }}</span>
                            </td>
                            <td class="p-3 font-mono font-bold text-slate-700">{{ $log->action_type }}</td>
                            <td class="p-3 font-mono font-bold text-indigo-600">
                                {{ $log->reference_code ?? '-' }}
                                @if($log->reference_type)
                                    <span class="block text-[10px] text-gray-400 font-sans">{{ $log->reference_type }}</span>
                                @endif
                            </td>
                            <td class="p-3 max-w-xs">
                                @if($log->before_data)
                                    <div class="mb-1">
                                        <span class="text-[10px] font-bold text-rose-600 uppercase">Trước:</span>
                                        <code class="text-[10px] bg-rose-50 px-1.5 py-0.5 rounded block break-all">{{ json_encode($log->before_data, JSON_UNESCAPED_UNICODE) }}</code>
                                    </div>
                                @endif
                                @if($log->after_data)
                                    <div>
                                        <span class="text-[10px] font-bold text-emerald-600 uppercase">Sau:</span>
                                        <code class="text-[10px] bg-emerald-50 px-1.5 py-0.5 rounded block break-all">{{ json_encode($log->after_data, JSON_UNESCAPED_UNICODE) }}</code>
                                    </div>
                                @endif
                            </td>
                            <td class="p-3 text-gray-700">{{ $log->reason ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="p-8 text-center text-gray-400">Chưa có nhật ký hoạt động nào.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t">{{ $logs->links() }}</div>
    </div>
</div>
@endsection
