@extends('layouts.admin', ['title' => 'Chi tiết Phiếu kiểm kê ' . $audit->code])

@section('page_title', 'Chi tiết Phiếu Kiểm kê / Điều chỉnh: ' . $audit->code)

@section('content')
<div class="space-y-4">
    <div class="max-w-5xl mx-auto flex flex-wrap items-center justify-end gap-2 no-print">
        @if($audit->status === 'pending')
            <form method="POST" action="{{ route('admin.warehouse.audits.approve', $audit->id) }}">
                @csrf
                <button type="submit" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-bold">
                    <i class="fa-solid fa-check mr-1"></i> Duyệt điều chỉnh tồn kho
                </button>
            </form>
            <form method="POST" action="{{ route('admin.warehouse.audits.reject', $audit->id) }}" class="flex items-center gap-2">
                @csrf
                <input type="text" name="reason" required placeholder="Lý do từ chối..." class="border rounded-xl px-3 py-2 text-xs">
                <button type="submit" class="px-4 py-2 bg-rose-600 hover:bg-rose-700 text-white rounded-xl text-xs font-bold">Từ chối</button>
            </form>
        @endif
    </div>

    @include('partials.receipts.audit-detail', [
        'audit' => $audit,
        'backUrl' => route('admin.warehouse.receipts.index', ['tab' => 'audits']),
    ])
</div>
@endsection
