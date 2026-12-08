<?php

namespace App\Http\Controllers\Shipper;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Models\Order;
use App\Models\OrderStatusHistory;
use App\Models\StockExport;
use App\Models\User;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class OrderController extends Controller
{
    private function findAssignedOrder(string $orderCode): Order
    {
        $order = Order::with(['items.product', 'orderAddress', 'statusHistories.changedByUser', 'stockExports'])
            ->where('order_code', $orderCode)
            ->firstOrFail();

        if (!auth()->user()->isAdmin() && (int) $order->shipper_id !== (int) auth()->id()) {
            abort(403, 'Bạn chỉ được phép xem và xử lý đơn giao hoa được phân công cho mình.');
        }

        return $order;
    }

    public function index(Request $request)
    {
        $query = Order::with(['items', 'orderAddress'])
            ->where('shipper_id', auth()->id());

        if ($request->filled('delivery_status')) {
            $query->where('delivery_status', $request->delivery_status);
        } else {
            $query->whereIn('delivery_status', [
                Order::DELIVERY_WAITING_PICKUP,
                Order::DELIVERY_PICKED_UP,
                Order::DELIVERY_DELIVERING,
            ]);
        }

        if ($request->filled('keyword')) {
            $kw = trim($request->keyword);
            $query->where(function ($q) use ($kw) {
                $q->where('order_code', 'like', "%{$kw}%")
                  ->orWhere('recipient_name', 'like', "%{$kw}%")
                  ->orWhere('recipient_phone', 'like', "%{$kw}%");
            });
        }

        $orders = $query->orderByDesc('updated_at')->paginate(12)->withQueryString();

        return view('shipper.orders.index', compact('orders'));
    }

    public function history(Request $request)
    {
        $orders = Order::with(['items', 'orderAddress'])
            ->where('shipper_id', auth()->id())
            ->whereIn('delivery_status', [
                Order::DELIVERY_DELIVERED,
                Order::DELIVERY_FAILED,
                Order::DELIVERY_RETURNED,
            ])
            ->orderByDesc('delivered_at')
            ->orderByDesc('updated_at')
            ->paginate(12);

        return view('shipper.orders.history', compact('orders'));
    }

    public function show(string $orderCode)
    {
        $order = $this->findAssignedOrder($orderCode);
        return view('shipper.orders.show', compact('order'));
    }

    public function pickup(string $orderCode)
    {
        $order = $this->findAssignedOrder($orderCode);

        if ($order->delivery_status !== Order::DELIVERY_WAITING_PICKUP) {
            return back()->with('error', 'Đơn hàng không ở trạng thái Chờ nhận hàng từ kho.');
        }

        DB::transaction(function () use ($order) {
            $before = ['delivery_status' => $order->delivery_status];

            $order->update([
                'delivery_status' => Order::DELIVERY_PICKED_UP,
            ]);

            StockExport::where('order_id', $order->id)
                ->where('status', StockExport::STATUS_COMPLETED)
                ->whereNull('shipper_confirmed_at')
                ->update([
                    'shipper_id' => auth()->id(),
                    'shipper_confirmed_at' => now(),
                ]);

            OrderStatusHistory::create([
                'order_id' => $order->id,
                'old_status' => $order->status,
                'new_status' => $order->status,
                'changed_by' => auth()->id(),
                'note' => 'Nhân viên giao hoa xác nhận đã nhận hàng từ kho.',
            ]);

            ActivityLogger::log(
                'shipper.pickup',
                'Order',
                $order->id,
                $order->order_code,
                $before,
                ['delivery_status' => Order::DELIVERY_PICKED_UP],
                'Shipper xác nhận đã nhận hàng từ kho'
            );
        });

        return back()->with('success', "Đã xác nhận nhận đơn #{$order->order_code} từ kho!");
    }

    public function startDelivery(string $orderCode)
    {
        $order = $this->findAssignedOrder($orderCode);

        if ($order->delivery_status !== Order::DELIVERY_PICKED_UP) {
            return back()->with('error', 'Bạn cần xác nhận đã nhận hàng từ kho trước khi bắt đầu giao.');
        }

        DB::transaction(function () use ($order) {
            $before = ['status' => $order->status, 'delivery_status' => $order->delivery_status];

            $order->update([
                'status' => Order::STATUS_SHIPPING,
                'delivery_status' => Order::DELIVERY_DELIVERING,
                'shipped_at' => now(),
            ]);

            OrderStatusHistory::create([
                'order_id' => $order->id,
                'old_status' => $before['status'],
                'new_status' => Order::STATUS_SHIPPING,
                'changed_by' => auth()->id(),
                'note' => 'Nhân viên giao hoa đang trên đường giao hàng.',
            ]);

            if ($order->user_id) {
                Notification::create([
                    'user_id' => $order->user_id,
                    'title' => "Đơn hoa #{$order->order_code} đang được giao",
                    'content' => 'Nhân viên giao hoa đang trên đường giao bó hoa đến địa chỉ nhận của bạn.',
                ]);
            }

            ActivityLogger::log(
                'shipper.start_delivery',
                'Order',
                $order->id,
                $order->order_code,
                $before,
                ['status' => Order::STATUS_SHIPPING, 'delivery_status' => Order::DELIVERY_DELIVERING],
                'Bắt đầu giao hoa'
            );
        });

        return back()->with('success', "Đã chuyển đơn #{$order->order_code} sang trạng thái Đang giao!");
    }

    public function deliver(Request $request, string $orderCode)
    {
        $request->validate([
            'delivery_receiver_name' => 'required|string|max:150',
            'delivery_proof_image' => 'nullable|file|image|mimes:jpeg,png,jpg,webp|mimetypes:image/jpeg,image/png,image/webp|max:5120',
            'note' => 'nullable|string|max:500',
        ], [
            'delivery_proof_image.image' => 'Ảnh minh chứng phải là tệp hình ảnh hợp lệ.',
            'delivery_proof_image.mimes' => 'Chỉ chấp nhận ảnh định dạng JPG, JPEG, PNG hoặc WEBP.',
            'delivery_proof_image.mimetypes' => 'Định dạng MIME ảnh không hợp lệ.',
            'delivery_proof_image.max' => 'Dung lượng ảnh tối đa 5MB.',
        ]);

        $order = $this->findAssignedOrder($orderCode);

        if ($order->delivery_status !== Order::DELIVERY_DELIVERING) {
            return back()->with('error', 'Đơn hàng phải đang ở trạng thái Đang giao hàng mới có thể xác nhận giao thành công.');
        }

        $proofUrl = $order->delivery_proof_image;
        if ($request->hasFile('delivery_proof_image')) {
            $path = $request->file('delivery_proof_image')->store('delivery_proofs', 'public');
            $proofUrl = Storage::url($path);
        }

        DB::transaction(function () use ($order, $request, $proofUrl) {
            $before = ['status' => $order->status, 'delivery_status' => $order->delivery_status];

            // Shipper does NOT alter order price or payment_status
            $order->update([
                'status' => Order::STATUS_DELIVERED,
                'delivery_status' => Order::DELIVERY_DELIVERED,
                'delivered_at' => now(),
                'delivery_receiver_name' => $request->delivery_receiver_name,
                'delivery_proof_image' => $proofUrl,
            ]);

            OrderStatusHistory::create([
                'order_id' => $order->id,
                'old_status' => $before['status'],
                'new_status' => Order::STATUS_DELIVERED,
                'changed_by' => auth()->id(),
                'note' => 'Giao thành công cho: ' . $request->delivery_receiver_name . ($request->note ? ' — ' . $request->note : ''),
                'proof_image' => $proofUrl,
            ]);

            if ($order->user_id) {
                Notification::create([
                    'user_id' => $order->user_id,
                    'title' => "Đơn hoa #{$order->order_code} đã giao thành công!",
                    'content' => 'Đơn hoa đã được giao thành công. Hãy chia sẻ đánh giá của bạn về sản phẩm nhé!',
                ]);
            }

            ActivityLogger::log(
                'shipper.deliver_success',
                'Order',
                $order->id,
                $order->order_code,
                $before,
                [
                    'status' => Order::STATUS_DELIVERED,
                    'delivery_status' => Order::DELIVERY_DELIVERED,
                    'delivery_receiver_name' => $request->delivery_receiver_name,
                    'delivery_proof_image' => $proofUrl,
                    'delivered_at' => $order->delivered_at?->toDateTimeString(),
                ],
                $request->note ?? 'Giao hàng thành công'
            );
        });

        return back()->with('success', "Đã xác nhận giao thành công đơn #{$order->order_code}!");
    }

    public function fail(Request $request, string $orderCode)
    {
        $request->validate([
            'delivery_failed_reason' => 'required|string|min:5|max:500',
        ], [
            'delivery_failed_reason.required' => 'Vui lòng nhập lý do giao thất bại.',
            'delivery_failed_reason.min' => 'Lý do giao thất bại phải có ít nhất 5 ký tự.',
        ]);

        $order = $this->findAssignedOrder($orderCode);

        if ($order->delivery_status !== Order::DELIVERY_DELIVERING) {
            return back()->with('error', 'Đơn hàng phải đang ở trạng thái Đang giao hàng mới có thể báo giao thất bại.');
        }

        DB::transaction(function () use ($order, $request) {
            $before = ['status' => $order->status, 'delivery_status' => $order->delivery_status, 'return_status' => $order->return_status];

            // IMPORTANT: Do NOT auto-increment inventory stock here!
            // Set return_status = 'pending_return' so Warehouse physically inspects and creates a Return StockImport receipt.
            $order->update([
                'status' => Order::STATUS_DELIVERY_FAILED,
                'delivery_status' => Order::DELIVERY_FAILED,
                'delivery_failed_reason' => $request->delivery_failed_reason,
                'return_status' => $order->stock_exported ? 'pending_return' : 'none',
            ]);

            OrderStatusHistory::create([
                'order_id' => $order->id,
                'old_status' => $before['status'],
                'new_status' => Order::STATUS_DELIVERY_FAILED,
                'changed_by' => auth()->id(),
                'note' => 'Giao thất bại: ' . $request->delivery_failed_reason . ($order->stock_exported ? ' (Chờ hoàn về kho kiểm tra & lập phiếu nhập hoàn).' : ''),
                'failed_reason' => $request->delivery_failed_reason,
            ]);

            // Notify Admin, Seller & Warehouse
            $notifyStaff = User::whereHas('role', fn ($q) => $q->whereIn('slug', ['admin', 'seller', 'sales', 'warehouse']))
                ->where('status', 'active')
                ->get();
            foreach ($notifyStaff as $staff) {
                Notification::create([
                    'user_id' => $staff->id,
                    'title' => "Giao hoa thất bại: #{$order->order_code}",
                    'content' => "Shipper báo đơn {$order->order_code} giao thất bại ({$request->delivery_failed_reason}).",
                ]);
            }

            if ($order->user_id) {
                Notification::create([
                    'user_id' => $order->user_id,
                    'title' => "Giao hoa không thành công: #{$order->order_code}",
                    'content' => 'Lý do: ' . $request->delivery_failed_reason . '. Bộ phận CSKH sẽ liên hệ lại với bạn.',
                ]);
            }

            ActivityLogger::log(
                'shipper.deliver_failed',
                'Order',
                $order->id,
                $order->order_code,
                $before,
                [
                    'status' => Order::STATUS_DELIVERY_FAILED,
                    'delivery_status' => Order::DELIVERY_FAILED,
                    'delivery_failed_reason' => $request->delivery_failed_reason,
                    'return_status' => $order->return_status,
                ],
                $request->delivery_failed_reason
            );
        });

        return back()->with('success', "Đã cập nhật đơn #{$order->order_code} sang Giao thất bại và thông báo Admin/Bán hàng/Kho.");
    }
}
