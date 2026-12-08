<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Models\Order;
use App\Models\OrderAssignment;
use App\Models\OrderStatusHistory;
use App\Models\ProductVariant;
use App\Models\User;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with(['user', 'shipper', 'salesUser', 'items.product', 'orderAddress']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->payment_status);
        }

        if ($request->filled('keyword')) {
            $kw = $request->keyword;
            $query->where(function ($q) use ($kw) {
                $q->where('order_code', 'like', "%{$kw}%")
                  ->orWhere('recipient_name', 'like', "%{$kw}%")
                  ->orWhere('recipient_phone', 'like', "%{$kw}%")
                  ->orWhere('sender_name', 'like', "%{$kw}%");
            });
        }

        $orders = $query->orderBy('created_at', 'desc')->paginate(15)->withQueryString();

        // 9 Statuses per BA Section 4.8
        $statuses = [
            Order::STATUS_PENDING,
            Order::STATUS_CONFIRMED,
            Order::STATUS_PREPARING,
            Order::STATUS_READY_TO_SHIP,
            Order::STATUS_SHIPPING,
            Order::STATUS_DELIVERED,
            Order::STATUS_COMPLETED,
            Order::STATUS_CANCELLED,
            Order::STATUS_DELIVERY_FAILED,
        ];

        return view('admin.orders.index', compact('orders', 'statuses'));
    }

    public function show(string $orderCode)
    {
        $order = Order::with(['items.product', 'items.variant', 'orderAddress', 'payments', 'statusHistories.changedByUser', 'shipper', 'salesUser', 'warehouseUser', 'stockExports', 'stockImports'])
            ->where('order_code', $orderCode)
            ->firstOrFail();

        $shippers = User::whereHas('role', fn ($q) => $q->where('slug', 'shipper'))
            ->where('status', 'active')
            ->orderBy('full_name')
            ->get();

        return view('admin.orders.show', compact('order', 'shippers'));
    }

    public function assignShipper(Request $request, string $orderCode)
    {
        $request->validate([
            'shipper_id' => 'required|exists:users,id',
        ]);

        $order = Order::where('order_code', $orderCode)->firstOrFail();
        $shipper = User::with('role')->findOrFail($request->shipper_id);

        if (!$shipper->isShipper()) {
            return back()->with('error', 'Người dùng được chọn không phải là Nhân viên giao hoa.');
        }

        $before = ['shipper_id' => $order->shipper_id];
        $order->update(['shipper_id' => $shipper->id]);

        OrderAssignment::create([
            'order_id' => $order->id,
            'role_type' => 'shipper',
            'assigned_to' => $shipper->id,
            'assigned_by' => Auth::id(),
            'status' => 'assigned',
            'note' => 'Admin phân công nhân viên giao hoa',
            'assigned_at' => now(),
        ]);

        Notification::create([
            'user_id' => $shipper->id,
            'title' => 'Được phân công đơn giao hoa #' . $order->order_code,
            'content' => "Admin đã phân công bạn giao đơn hàng {$order->order_code} đến {$order->delivery_address}.",
        ]);

        ActivityLogger::log(
            'order.assign_shipper',
            'Order',
            $order->id,
            $order->order_code,
            $before,
            ['shipper_id' => $shipper->id, 'shipper_name' => $shipper->full_name],
            'Phân công nhân viên giao hoa'
        );

        return back()->with('success', "Đã phân công đơn {$order->order_code} cho {$shipper->full_name}.");
    }

    public function updateStatus(Request $request, string $orderCode)
    {
        $request->validate([
            'new_status' => 'required|string',
            'note' => 'nullable|string|max:500',
        ]);

        $order = Order::with('items')->where('order_code', $orderCode)->firstOrFail();
        $oldStatus = $order->status;
        $newStatus = $request->new_status;

        DB::transaction(function () use ($order, $oldStatus, $newStatus, $request) {
            $note = $request->note ?: "Cập nhật trạng thái từ {$oldStatus} sang {$newStatus}";

            if ($newStatus === Order::STATUS_CONFIRMED && !$order->confirmed_at) {
                $order->confirmed_at = now();
            }

            if ($newStatus === Order::STATUS_SHIPPING && !$order->shipped_at) {
                $order->shipped_at = now();
            }

            if (in_array($newStatus, [Order::STATUS_DELIVERED, Order::STATUS_COMPLETED]) && !$order->delivered_at) {
                $order->delivered_at = now();
            }

            if ($newStatus === Order::STATUS_COMPLETED && $order->payment_method === 'COD') {
                $order->payment_status = Order::PAYMENT_PAID;
                $note .= ' (Đã xác nhận thu tiền COD thành công)';
            }

            if ($newStatus === Order::STATUS_CANCELLED && $oldStatus !== Order::STATUS_CANCELLED) {
                if ($order->stock_exported) {
                    $order->return_status = 'pending_return';
                    $note .= ' (Đơn đã xuất kho, chuyển chờ kho kiểm tra và lập phiếu nhập hoàn)';
                } else {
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
                }
            }

            $order->status = $newStatus;
            $order->save();

            OrderStatusHistory::create([
                'order_id' => $order->id,
                'old_status' => $oldStatus,
                'new_status' => $newStatus,
                'changed_by' => Auth::id(),
                'note' => $note,
            ]);

            ActivityLogger::log(
                'order.update_status',
                'Order',
                $order->id,
                $order->order_code,
                ['status' => $oldStatus],
                ['status' => $newStatus, 'return_status' => $order->return_status],
                $note
            );
        });

        return back()->with('success', 'Đã cập nhật trạng thái đơn hoa tươi thành công!');
    }
}
