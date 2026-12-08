@extends('layouts.admin', ['title' => 'Chi tiết Phiếu xuất ' . $export->code])

@section('page_title', 'Chi tiết Phiếu Xuất Kho: ' . $export->code)

@section('content')
<div class="space-y-4">
    <div class="max-w-5xl mx-auto flex flex-wrap items-center justify-end gap-2 no-print">
        @if($export->status === 'pending')
            <form method="POST" action="{{ route('admin.warehouse.exports.approve', $export->id) }}" class="flex items-center gap-2">
                @csrf
                <select name="shipper_id" class="border rounded-xl px-3 py-2 text-xs">
                    <option value="">-- Giữ / Chọn Shipper --</option>
                    @foreach($shippers as $sp)
                        <option value="{{ $sp->id }}" {{ $export->shipper_id == $sp->id ? 'selected' : '' }}>{{ $sp->full_name }}</option>
                    @endforeach
                </select>
                <button type="submit" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-bold">
                    <i class="fa-solid fa-check mr-1"></i> Phê duyệt phiếu xuất
                </button>
            </form>
            <form method="POST" action="{{ route('admin.warehouse.exports.reject', $export->id) }}" class="flex items-center gap-2">
                @csrf
                <input type="text" name="reason" required placeholder="Lý do từ chối..." class="border rounded-xl px-3 py-2 text-xs">
                <button type="submit" class="px-4 py-2 bg-rose-600 hover:bg-rose-700 text-white rounded-xl text-xs font-bold">Từ chối</button>
            </form>
        @elseif($export->status === 'approved')
            <form method="POST" action="{{ route('admin.warehouse.exports.complete', $export->id) }}">
                @csrf
                <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-xs font-bold">
                    <i class="fa-solid fa-check-double mr-1"></i> Xác nhận hoàn tất xuất kho
                </button>
            </form>
        @endif
    </div>

    @include('partials.receipts.export-detail', [
        'export' => $export,
        'backUrl' => route('admin.warehouse.receipts.index', ['tab' => 'exports']),
    ])
</div>
@endsection
