@extends('layouts.warehouse', ['title' => 'Chi tiết Phiếu kiểm kê ' . $audit->code])

@section('page_title', 'Chi tiết Phiếu Kiểm kê / Điều chỉnh: ' . $audit->code)

@section('content')
<div class="space-y-4">
    <div class="max-w-5xl mx-auto flex flex-wrap items-center justify-end gap-2 no-print">
        @if($audit->status === 'draft')
            <form method="POST" action="{{ route('warehouse.audits.submit', $audit->id) }}">
                @csrf
                <button type="submit" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-xs font-bold">
                    <i class="fa-solid fa-paper-plane mr-1"></i> Gửi chờ xác nhận
                </button>
            </form>
        @endif

        @if(in_array($audit->status, ['draft', 'pending']))
            <form method="POST" action="{{ route('warehouse.audits.cancel', $audit->id) }}" onsubmit="return confirm('Hủy phiếu kiểm kê này?')">
                @csrf
                <button type="submit" class="px-4 py-2 bg-rose-600 hover:bg-rose-700 text-white rounded-xl text-xs font-bold">
                    <i class="fa-solid fa-ban mr-1"></i> Hủy phiếu
                </button>
            </form>
        @endif
    </div>

    @include('partials.receipts.audit-detail', [
        'audit' => $audit,
        'backUrl' => route('warehouse.audits.index'),
    ])
</div>
@endsection
