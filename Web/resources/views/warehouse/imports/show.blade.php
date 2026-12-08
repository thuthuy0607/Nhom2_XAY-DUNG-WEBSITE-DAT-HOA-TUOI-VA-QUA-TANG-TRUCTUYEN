@extends('layouts.warehouse', ['title' => 'Chi tiết Phiếu nhập ' . $import->code])

@section('page_title', 'Chi tiết Phiếu Nhập Kho: ' . $import->code)

@section('content')
<div class="space-y-4">
    <div class="max-w-5xl mx-auto flex flex-wrap items-center justify-end gap-2 no-print">
        @if($import->status === 'draft')
            <form method="POST" action="{{ route('warehouse.imports.submit', $import->id) }}">
                @csrf
                <button type="submit" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-xs font-bold">
                    <i class="fa-solid fa-paper-plane mr-1"></i> Gửi chờ xác nhận
                </button>
            </form>
        @endif

        @if($import->status === 'approved')
            <form method="POST" action="{{ route('warehouse.imports.complete', $import->id) }}" class="flex items-center gap-2">
                @csrf
                <input type="text" name="note" placeholder="Ghi chú nhận hàng..." class="border rounded-xl px-3 py-2 text-xs">
                <button type="submit" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-bold">
                    <i class="fa-solid fa-check-double mr-1"></i> Xác nhận đã nhập hàng vào kho
                </button>
            </form>
        @endif

        @if(in_array($import->status, ['draft', 'pending']))
            <form method="POST" action="{{ route('warehouse.imports.cancel', $import->id) }}" onsubmit="return confirm('Hủy phiếu nhập kho này?')">
                @csrf
                <button type="submit" class="px-4 py-2 bg-rose-600 hover:bg-rose-700 text-white rounded-xl text-xs font-bold">
                    <i class="fa-solid fa-ban mr-1"></i> Hủy phiếu
                </button>
            </form>
        @endif
    </div>

    @include('partials.receipts.import-detail', [
        'import' => $import,
        'backUrl' => route('warehouse.imports.index'),
    ])
</div>
@endsection
