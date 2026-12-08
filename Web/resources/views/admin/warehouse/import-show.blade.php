@extends('layouts.admin', ['title' => 'Chi tiết Phiếu nhập ' . $import->code])

@section('page_title', 'Chi tiết Phiếu Nhập Kho: ' . $import->code)

@section('content')
<div class="space-y-4">
    <div class="max-w-5xl mx-auto flex flex-wrap items-center justify-end gap-2 no-print">
        @if($import->status === 'pending')
            <form method="POST" action="{{ route('admin.warehouse.imports.approve', $import->id) }}">
                @csrf
                <button type="submit" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-bold">
                    <i class="fa-solid fa-check mr-1"></i> Phê duyệt phiếu nhập
                </button>
            </form>
            <form method="POST" action="{{ route('admin.warehouse.imports.reject', $import->id) }}" class="flex items-center gap-2">
                @csrf
                <input type="text" name="reason" required placeholder="Lý do từ chối..." class="border rounded-xl px-3 py-2 text-xs">
                <button type="submit" class="px-4 py-2 bg-rose-600 hover:bg-rose-700 text-white rounded-xl text-xs font-bold">Từ chối</button>
            </form>
        @elseif($import->status === 'approved')
            <form method="POST" action="{{ route('admin.warehouse.imports.complete', $import->id) }}">
                @csrf
                <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-xs font-bold">
                    <i class="fa-solid fa-check-double mr-1"></i> Xác nhận hoàn tất nhập kho
                </button>
            </form>
        @endif
    </div>

    @include('partials.receipts.import-detail', [
        'import' => $import,
        'backUrl' => route('admin.warehouse.receipts.index', ['tab' => 'imports']),
    ])
</div>
@endsection
