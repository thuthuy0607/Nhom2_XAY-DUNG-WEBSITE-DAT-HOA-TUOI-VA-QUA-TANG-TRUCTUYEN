<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderStatusHistory;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PaymentApiController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'order_id' => 'required|exists:orders,id',
            'payment_method' => 'required|string',
            'amount' => 'required|numeric|min:0',
        ]);

        $order = Order::findOrFail($request->order_id);
        $transactionId = 'TXN-' . strtoupper(Str::random(12));

        $payment = Payment::create([
            'order_id' => $order->id,
            'transaction_id' => $transactionId,
            'payment_method' => $request->payment_method,
            'amount' => $request->amount,
            'status' => Order::PAYMENT_PENDING,
        ]);

        return response()->json([
            'success' => true,
            'data' => $payment,
        ], 201);
    }

    public function show($id)
    {
        $payment = Payment::with('order')->where('id', $id)->orWhere('transaction_id', $id)->firstOrFail();
        return response()->json(['success' => true, 'data' => $payment]);
    }

    public function callback(Request $request)
    {
        $transactionId = $request->input('transaction_id');
        $orderCode = $request->input('order_code');
        $status = $request->input('status'); // SUCCESS / FAILED

        if (!$transactionId || !$orderCode) {
            return response()->json(['success' => false, 'message' => 'Invalid parameters'], 400);
        }

        $order = Order::where('order_code', $orderCode)->first();
        if (!$order) {
            return response()->json(['success' => false, 'message' => 'Order not found'], 404);
        }

        // Idempotency check (Section 6.7.6 & 14 EX-008)
        $existing = Payment::where('transaction_id', $transactionId)->first();
        if ($existing && $existing->status === Order::PAYMENT_PAID) {
            return response()->json(['success' => true, 'message' => 'Transaction already processed']);
        }

        if ($status === 'SUCCESS') {
            DB::transaction(function () use ($order, $transactionId, $request) {
                Payment::updateOrCreate(
                    ['transaction_id' => $transactionId],
                    [
                        'order_id' => $order->id,
                        'payment_method' => 'Payment Gateway',
                        'amount' => $order->total_amount,
                        'status' => Order::PAYMENT_PAID,
                        'paid_at' => now(),
                        'payload' => json_encode($request->all()),
                    ]
                );

                $order->update([
                    'payment_status' => Order::PAYMENT_PAID,
                    'order_status' => Order::STATUS_CONFIRMED,
                ]);

                OrderStatusHistory::create([
                    'order_id' => $order->id,
                    'new_status' => Order::STATUS_CONFIRMED,
                    'note' => 'Payment verified via API callback',
                ]);
            });

            return response()->json(['success' => true, 'message' => 'Payment processed successfully']);
        }

        return response()->json(['success' => false, 'message' => 'Payment failed']);
    }

    public function refund(Request $request, $id)
    {
        $payment = Payment::with('order')->where('id', $id)->orWhere('transaction_id', $id)->firstOrFail();

        if ($payment->status !== Order::PAYMENT_PAID) {
            return response()->json(['success' => false, 'message' => 'Only paid transactions can be refunded'], 400);
        }

        $payment->status = Order::PAYMENT_REFUNDED;
        $payment->save();

        $payment->order->update(['payment_status' => Order::PAYMENT_REFUNDED]);

        OrderStatusHistory::create([
            'order_id' => $payment->order_id,
            'new_status' => $payment->order->order_status,
            'note' => 'Giao dịch thanh toán được hoàn trả: ' . $payment->transaction_id,
        ]);

        return response()->json(['success' => true, 'message' => 'Refund processed', 'data' => $payment]);
    }
}
