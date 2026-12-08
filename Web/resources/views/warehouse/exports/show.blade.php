@extends('layouts.warehouse', ['title' => 'Chi tiết Phiếu xuất ' . $export->code])

@section('page_title', 'Chi tiết Phiếu Xuất Kho: ' . $export->code)

@section('content')
<div class="space-y-4">
    <div class="max-w-5xl mx-auto flex flex-wrap items-center justify-end gap-2 no-print">
        @if($export->status === 'draft')
            <form method="POST" action="{{ route('warehouse.exports.submit', $export->id) }}">
                @csrf
                <button type="submit" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-xs font-bold">
                    <i class="fa-solid fa-paper-plane mr-1"></i> Gửi chờ xác nhận
                </button>
            </form>
        @endif

        @if($export->status === 'approved')
            <form method="POST" action="{{ route('warehouse.exports.complete', $export->id) }}" class="flex flex-wrap items-center gap-2">
                @csrf
                <select name="shipper_id" class="border rounded-xl px-3 py-2 text-xs">
                    <option value="">-- Giữ / Chọn Shipper nhận hàng --</option>
                    @foreach($shippers as $sp)
                        <option value="{{ $sp->id }}" {{ $export->shipper_id == $sp->id ? 'selected' : '' }}>{{ $sp->full_name }}</option>
                    @endforeach
                </select>
                <input type="text" name="note" placeholder="Ghi chú bàn giao..." class="border rounded-xl px-3 py-2 text-xs">
                <button type="submit" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-bold">
                    <i class="fa-solid fa-check-double mr-1"></i> Xác nhận đã xuất kho &amp; Bàn giao
                </button>
            </form>
        @endif

        @if(in_array($export->status, ['draft', 'pending']))
            <form method="POST" action="{{ route('warehouse.exports.cancel', $export->id) }}" onsubmit="return confirm('Hủy phiếu xuất kho này?')">
                @csrf
                <button type="submit" class="px-4 py-2 bg-rose-600 hover:bg-rose-700 text-white rounded-xl text-xs font-bold">
                    <i class="fa-solid fa-ban mr-1"></i> Hủy phiếu
                </button>
            </form>
        @endif
    </div>

    @include('partials.receipts.export-detail', [
        'export' => $export,
        'backUrl' => route('warehouse.exports.index'),
    ])
</div>
@endsection
