@extends('layouts.admin', ['title' => 'Lịch sử giao dịch kho'])

@section('page_title', 'Lịch sử Giao dịch Kho (Nhập – Xuất – Điều chỉnh)')

@section('content')
    @include('partials.receipts.transactions-table', [
        'filterRoute' => 'admin.inventory.transactions',
        'receiptPrefix' => 'admin.warehouse',
        'transactions' => $transactions,
        'actors' => $actors,
    ])
@endsection
