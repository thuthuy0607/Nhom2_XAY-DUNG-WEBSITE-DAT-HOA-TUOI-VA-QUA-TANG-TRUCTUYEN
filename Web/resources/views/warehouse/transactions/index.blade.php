@extends('layouts.warehouse', ['title' => 'Lịch sử giao dịch kho'])

@section('page_title', 'Lịch sử Giao dịch Kho (Nhập – Xuất – Điều chỉnh)')

@section('content')
    @include('partials.receipts.transactions-table', [
        'filterRoute' => 'warehouse.transactions.index',
        'receiptPrefix' => 'warehouse',
        'transactions' => $transactions,
        'actors' => $actors,
    ])
@endsection
