<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderStatusHistory;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PaymentController extends Controller
{
    private function authorizeOrderPayment(Order $order): void
    {
        if ($order->user_id && Auth::check() && $order->user_id !== Auth::id() && !Auth::user()->isStaff()) {
            abort(403, 'Bạn không có quyền thanh toán đơn hàng này.');
        }
    }

    public function showGateway(string $orderCode)
    {
        $order = Order::with('items')->where('order_code', $orderCode)->firstOrFail();
        $this->authorizeOrderPayment($order);

        if ($order->payment_status === Order::PAYMENT_PAID) {
            return redirect()->route('order.confirmation', $order->order_code)
                ->with('info', 'Đơn hàng này đã được thanh toán thành công.');
        }

        return view('payment.gateway', compact('order'));
    }

    public function processGatewayPayment(Request $request, string $orderCode)
    {
        $order = Order::where('order_code', $orderCode)->firstOrFail();
        $this->authorizeOrderPayment($order);
        $action = $request->input('action', 'success');

        if ($action === 'fail') {
            Payment::create([
                'order_id' => $order->id,
                'transaction_id' => 'TXN-' . Str::upper(Str::random(10)),
                'payment_method' => 'Payment Gateway',
                'amount' => $order->total_amount,
                'status' => Order::PAYMENT_FAILED,
                'paid_at' => null,
                'payload' => json_encode(['error' => 'Khách hàng hủy thanh toán hoặc giao dịch bị từ chối']),
            ]);

            $order->update(['payment_status' => Order::PAYMENT_FAILED]);

            return redirect()->route('order.confirmation', $order->order_code)
                ->with('error', 'Thanh toán trực tuyến không thành công. Bạn có thể thanh toán lại hoặc chọn COD.');
        }

        // Simulate successful gateway transaction (VNPay / MoMo)
        return DB::transaction(function () use ($order) {
            if ($order->payment_status === Order::PAYMENT_PAID) {
                return redirect()->route('order.confirmation', $order->order_code);
            }

            $transactionId = 'VNPAY-' . strtoupper(Str::random(10));

            Payment::create([
                'order_id' => $order->id,
                'transaction_id' => $transactionId,
                'payment_method' => 'VNPay Gateway',
                'amount' => $order->total_amount,
                'status' => Order::PAYMENT_PAID,
                'paid_at' => now(),
                'payload' => json_encode(['bank' => 'NCB', 'response_code' => '00', 'message' => 'Success']),
            ]);

            $order->update([
                'payment_status' => Order::PAYMENT_PAID,
                'status' => Order::STATUS_CONFIRMED,
                'confirmed_at' => $order->confirmed_at ?: now(),
            ]);

            OrderStatusHistory::create([
                'order_id' => $order->id,
                'old_status' => Order::STATUS_PENDING,
                'new_status' => Order::STATUS_CONFIRMED,
                'changed_by' => Auth::id(),
                'note' => 'Cổng thanh toán xác nhận thành công (Mã GD: ' . $transactionId . '). Đơn tự động chuyển sang CONFIRMED.',
            ]);

            return redirect()->route('order.confirmation', $order->order_code)
                ->with('success', 'Thanh toán online thành công! Mã giao dịch: ' . $transactionId);
        });
    }

    public function showBankTransfer(string $orderCode)
    {
        $order = Order::with('items')->where('order_code', $orderCode)->firstOrFail();
        $this->authorizeOrderPayment($order);
        return view('payment.bank', compact('order'));
    }

    public function webhookCallback(Request $request)
    {
        $transactionId = $request->input('transaction_id');
        $orderCode = $request->input('order_code');
        $amount = (float)$request->input('amount');
        $status = $request->input('status'); // SUCCESS / FAILED

        if (!$orderCode || !$transactionId) {
            return response()->json(['success' => false, 'message' => 'Invalid parameters'], 400);
        }

        $order = Order::where('order_code', $orderCode)->first();
        if (!$order) {
            return response()->json(['success' => false, 'message' => 'Order not found'], 404);
        }

        // Idempotency: avoid double processing (Rule BR10)
        $existing = Payment::where('transaction_id', $transactionId)->first();
        if ($existing && $existing->status === Order::PAYMENT_PAID) {
            return response()->json(['success' => true, 'message' => 'Transaction already processed']);
        }

        if ($status === 'SUCCESS') {
            DB::transaction(function () use ($order, $transactionId, $amount, $request) {
                Payment::updateOrCreate(
                    ['transaction_id' => $transactionId],
                    [
                        'order_id' => $order->id,
                        'payment_method' => 'Webhook Online',
                        'amount' => $amount,
                        'status' => Order::PAYMENT_PAID,
                        'paid_at' => now(),
                        'payload' => json_encode($request->all()),
                    ]
                );

                $order->update([
                    'payment_status' => Order::PAYMENT_PAID,
                    'status' => Order::STATUS_CONFIRMED,
                    'confirmed_at' => $order->confirmed_at ?: now(),
                ]);

                OrderStatusHistory::create([
                    'order_id' => $order->id,
                    'new_status' => Order::STATUS_CONFIRMED,
                    'note' => 'Webhook callback xác nhận thanh toán trực tuyến thành công: ' . $transactionId,
                ]);
            });

            return response()->json(['success' => true, 'message' => 'Payment verified']);
        }

        return response()->json(['success' => false, 'message' => 'Payment failed']);
    }
}
