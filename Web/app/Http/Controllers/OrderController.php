<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use App\Models\Order;
use App\Models\OrderStatusHistory;
use App\Models\ProductVariant;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::where('user_id', Auth::id())
            ->with(['items.product', 'orderAddress'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('orders.index', compact('orders'));
    }

    public function show(string $orderCode)
    {
        $order = Order::with(['items.product', 'orderAddress', 'payments', 'statusHistories.changedByUser'])
            ->where('order_code', $orderCode)
            ->firstOrFail();

        // Customer can only view their own order; Shipper only assigned orders; Admin/Sales/Seller/Warehouse can view any
        $user = Auth::user();
        $canView = $order->user_id === Auth::id()
            || ($user && ($user->isAdmin() || $user->isSeller() || $user->isWarehouse()))
            || ($user && $user->isShipper() && (int) $order->shipper_id === (int) Auth::id());

        if (!$canView) {
            abort(403, 'Bạn không có quyền truy cập đơn hàng này.');
        }

        return view('orders.show', compact('order'));
    }

    // Cancellation rule BR11: Đơn đã giao không được tự hủy. Chỉ hủy khi PENDING hoặc CONFIRMED.
    public function cancel(Request $request, string $orderCode)
    {
        $order = Order::with('items')->where('order_code', $orderCode)->firstOrFail();

        $user = Auth::user();
        if ($order->user_id !== Auth::id() && (!$user || (!$user->isAdmin() && !$user->isSeller()))) {
            abort(403, 'Bạn không có quyền hủy đơn hàng này.');
        }

        if (!$order->canBeCancelled()) {
            return back()->with('error', 'Đơn hàng ở trạng thái ' . $order->status . ' không thể tự hủy. Đơn đã được chuẩn bị hoặc đang giao hàng.');
        }

        DB::transaction(function () use ($order, $request) {
            $oldStatus = $order->status;
            $reason = $request->input('reason', 'Khách hàng yêu cầu hủy.');

            if ($order->stock_exported) {
                // Physical goods already exported: require warehouse return inspection & receipt
                $order->update([
                    'status' => Order::STATUS_CANCELLED,
                    'return_status' => 'pending_return',
                    'payment_status' => $order->payment_status === Order::PAYMENT_PAID ? Order::PAYMENT_REFUNDED : $order->payment_status,
                ]);
                $note = 'Khách hàng hủy đơn hàng sau khi đã xuất kho: ' . $reason . ' (Chờ kho kiểm tra và lập phiếu nhập hoàn).';
            } else {
                // Restock reserved variants before export
                foreach ($order->items as $item) {
                    if ($item->variant_id) {
                        $variant = ProductVariant::where('id', $item->variant_id)->lockForUpdate()->first();
                        if ($variant) {
                            $variant->stock += $item->quantity;
                            $variant->reserved_stock = max(0, $variant->reserved_stock - $item->quantity);
                            $variant->save();
                        }
                    }
                }

                $order->update([
                    'status' => Order::STATUS_CANCELLED,
                    'payment_status' => $order->payment_status === Order::PAYMENT_PAID ? Order::PAYMENT_REFUNDED : $order->payment_status,
                ]);
                $note = 'Khách hàng hủy đơn hàng: ' . $reason . ' (Đã hoàn lại số lượng tồn kho).';
            }

            OrderStatusHistory::create([
                'order_id' => $order->id,
                'old_status' => $oldStatus,
                'new_status' => Order::STATUS_CANCELLED,
                'changed_by' => Auth::id(),
                'note' => $note,
            ]);

            ActivityLogger::log(
                'order.cancel',
                'Order',
                $order->id,
                $order->order_code,
                ['status' => $oldStatus],
                ['status' => Order::STATUS_CANCELLED, 'return_status' => $order->return_status],
                $reason
            );
        });

        return back()->with('success', 'Đơn hàng ' . $order->order_code . ' đã được hủy thành công.');
    }

    public function requestReturn(Request $request, string $orderCode)
    {
        $order = Order::where('order_code', $orderCode)->firstOrFail();

        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        if (!in_array($order->status, [Order::STATUS_DELIVERED, Order::STATUS_COMPLETED])) {
            return back()->with('error', 'Chỉ có thể yêu cầu hoàn trả đối với đơn hàng đã giao.');
        }

        $reason = $request->input('reason', 'Khách hàng yêu cầu hoàn trả đơn hàng.');

        DB::transaction(function () use ($order, $reason) {
            $before = ['return_status' => $order->return_status];
            $order->update(['return_status' => 'pending_return']);

            OrderStatusHistory::create([
                'order_id' => $order->id,
                'old_status' => $order->status,
                'new_status' => $order->status,
                'changed_by' => Auth::id(),
                'note' => 'Khách hàng yêu cầu hoàn trả: ' . $reason,
            ]);

            ActivityLogger::log(
                'order.request_return',
                'Order',
                $order->id,
                $order->order_code,
                $before,
                ['return_status' => 'pending_return'],
                $reason
            );
        });

        return back()->with('success', 'Đã gửi yêu cầu hoàn trả đơn hàng tới cửa hàng.');
    }
}
