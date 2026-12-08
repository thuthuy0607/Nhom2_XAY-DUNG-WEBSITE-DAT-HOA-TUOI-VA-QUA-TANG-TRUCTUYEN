<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Models\Order;
use App\Models\OrderAddress;
use App\Models\OrderItem;
use App\Models\OrderStatusHistory;
use App\Models\ProductVariant;
use App\Models\User;
use App\Services\ActivityLogger;
use App\Services\GeocodingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    public function __construct(private readonly GeocodingService $geocoding)
    {
    }

    public function index(Request $request)
    {
        $query = Order::with(['user', 'shipper', 'items.product', 'orderAddress']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->payment_status);
        }

        if ($request->filled('order_source')) {
            $query->where('order_source', $request->order_source);
        }

        if ($request->filled('return_status')) {
            if ($request->return_status === 'cancelled_or_returned') {
                $query->where(function ($q) {
                    $q->whereIn('status', [Order::STATUS_CANCELLED, Order::STATUS_DELIVERY_FAILED])
                      ->orWhere('return_status', '!=', 'none');
                });
            } else {
                $query->where('return_status', $request->return_status);
            }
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

        $orders = $query->orderBy('created_at', 'desc')->paginate(12)->withQueryString();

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

        return view('seller.orders.index', compact('orders', 'statuses'));
    }

    public function create()
    {
        $variants = ProductVariant::with('product')
            ->whereHas('product', fn ($q) => $q->whereNull('deleted_at')->where('status', 'active'))
            ->where('stock', '>', 0)
            ->orderBy('sku')
            ->get();

        $customers = User::whereHas('role', fn ($q) => $q->where('slug', 'customer'))
            ->where('status', 'active')
            ->orderBy('full_name')
            ->get();

        return view('seller.orders.create', compact('variants', 'customers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_id' => 'nullable|exists:users,id',
            'sender_name' => 'required|string|max:255',
            'sender_phone' => ['required', 'regex:/^(0[3|5|7|8|9])[0-9]{8}$/'],
            'recipient_name' => 'required|string|max:255',
            'recipient_phone' => ['required', 'regex:/^(0[3|5|7|8|9])[0-9]{8}$/'],
            'delivery_address' => 'required|string|min:5|max:500',
            'delivery_date' => 'required|date|after_or_equal:today',
            'delivery_time' => 'required|string|max:50',
            'payment_method' => 'required|in:COD,Bank Transfer,Payment Gateway',
            'payment_status' => 'required|in:UNPAID,PAID',
            'card_message' => 'nullable|string|max:500',
            'note' => 'nullable|string|max:500',
            'items' => 'required|array|min:1',
            'items.*.variant_id' => 'required|exists:product_variants,id',
            'items.*.quantity' => 'required|integer|min:1',
            'request_export_now' => 'nullable|boolean',
        ]);

        if (!Order::isValidDeliverySlotForDate($request->delivery_date, $request->delivery_time)) {
            return back()->withErrors([
                'delivery_time' => "Khung giờ giao {$request->delivery_time} hôm nay đã qua. Vui lòng chọn khung giờ khác hoặc chọn ngày giao tiếp theo.",
            ])->withInput();
        }

        $coords = $this->geocoding->validateAndResolveOrderCoordinates($request, $request->delivery_address);

        try {
            $order = DB::transaction(function () use ($request, $coords) {
                $subtotal = 0;
                $itemsData = [];

                foreach ($request->items as $row) {
                    $variant = ProductVariant::with('product')->where('id', $row['variant_id'])->lockForUpdate()->firstOrFail();
                    $product = $variant->product;
                    if (!$product || $product->trashed() || $product->status !== 'active') {
                        throw new \RuntimeException("Sản phẩm {$variant->sku} hiện không mở bán.");
                    }
                    $qty = (int) $row['quantity'];
                    if ($variant->stock < $qty) {
                        throw new \RuntimeException("Sản phẩm {$product->name} ({$variant->size}) chỉ còn {$variant->stock} sản phẩm khả dụng.");
                    }

                    $unitPrice = (float) $variant->price;
                    $lineSubtotal = $unitPrice * $qty;
                    $subtotal += $lineSubtotal;

                    $variant->stock -= $qty;
                    $variant->reserved_stock += $qty;
                    $variant->save();

                    $itemsData[] = [
                        'product' => $product,
                        'variant' => $variant,
                        'unit_price' => $unitPrice,
                        'quantity' => $qty,
                        'subtotal' => $lineSubtotal,
                    ];
                }

                $shippingFee = $subtotal >= 300000 ? 0 : 35000;
                $totalAmount = $subtotal + $shippingFee;
                $requestExportNow = $request->boolean('request_export_now');

                $order = Order::create([
                    'order_code' => Order::generateOrderCode(),
                    'order_source' => 'direct',
                    'user_id' => $request->customer_id ?: null,
                    'sales_user_id' => auth()->id(),
                    'subtotal' => $subtotal,
                    'shipping_fee' => $shippingFee,
                    'discount_amount' => 0,
                    'promotion_code' => $shippingFee === 0 ? 'FREESHIP' : null,
                    'total_amount' => $totalAmount,
                    'status' => $requestExportNow ? Order::STATUS_PREPARING : Order::STATUS_CONFIRMED,
                    'stock_reserved' => true,
                    'stock_exported' => false,
                    'confirmed_at' => now(),
                    'export_requested_at' => $requestExportNow ? now() : null,
                    'return_status' => 'none',
                    'payment_status' => $request->payment_status,
                    'payment_method' => $request->payment_method,
                    'sender_name' => $request->sender_name,
                    'sender_phone' => $request->sender_phone,
                    'recipient_name' => $request->recipient_name,
                    'recipient_phone' => $request->recipient_phone,
                    'delivery_address' => $request->delivery_address,
                    'delivery_date' => $request->delivery_date,
                    'delivery_time' => $request->delivery_time,
                    'card_message' => $request->card_message,
                    'note' => $request->note,
                    'idempotency_key' => Str::uuid()->toString(),
                ]);

                foreach ($itemsData as $it) {
                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $it['product']->id,
                        'variant_id' => $it['variant']->id,
                        'product_name' => $it['product']->name,
                        'product_image' => $it['product']->image,
                        'sku' => $it['variant']->sku,
                        'size' => $it['variant']->size,
                        'unit_price' => $it['unit_price'],
                        'quantity' => $it['quantity'],
                        'subtotal' => $it['subtotal'],
                    ]);
                }

                OrderAddress::create([
                    'order_id' => $order->id,
                    'sender_name' => $request->sender_name,
                    'sender_phone' => $request->sender_phone,
                    'recipient_name' => $request->recipient_name,
                    'recipient_phone' => $request->recipient_phone,
                    'delivery_address' => $request->delivery_address,
                    'latitude' => $coords['latitude'],
                    'longitude' => $coords['longitude'],
                    'delivery_date' => $request->delivery_date,
                    'delivery_time' => $request->delivery_time,
                    'card_message' => $request->card_message,
                ]);

                OrderStatusHistory::create([
                    'order_id' => $order->id,
                    'old_status' => null,
                    'new_status' => $order->status,
                    'changed_by' => auth()->id(),
                    'note' => 'Nhân viên bán hàng tạo đơn trực tiếp cho khách.',
                ]);

                if ($requestExportNow) {
                    $this->notifyWarehouseForExport($order);
                }

                ActivityLogger::log(
                    'order.create_direct',
                    'Order',
                    $order->id,
                    $order->order_code,
                    null,
                    ['status' => $order->status, 'total_amount' => (float) $order->total_amount, 'order_source' => 'direct'],
                    'Tạo đơn hàng trực tiếp cho khách'
                );

                return $order;
            });

            return redirect()->route('seller.orders.show', $order->order_code)
                ->with('success', "Đã tạo đơn hàng trực tiếp #{$order->order_code} thành công!");
        } catch (\Throwable $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function show(string $orderCode)
    {
        $order = Order::with(['items.product', 'items.variant', 'orderAddress', 'payments', 'statusHistories.changedByUser', 'shipper', 'salesUser', 'stockExports', 'stockImports'])
            ->where('order_code', $orderCode)
            ->firstOrFail();

        $statuses = [
            Order::STATUS_PENDING,
            Order::STATUS_CONFIRMED,
            Order::STATUS_PREPARING,
            Order::STATUS_READY_TO_SHIP,
            Order::STATUS_SHIPPING,
            Order::STATUS_DELIVERED,
            Order::STATUS_COMPLETED,
            Order::STATUS_CANCELLED,
        ];

        return view('seller.orders.show', compact('order', 'statuses'));
    }

    public function updateCustomerInfo(Request $request, string $orderCode)
    {
        $request->validate([
            'sender_name' => 'required|string|max:255',
            'sender_phone' => 'required|string|max:20',
            'recipient_name' => 'required|string|max:255',
            'recipient_phone' => 'required|string|max:20',
            'delivery_address' => 'required|string|min:5|max:500',
            'delivery_date' => 'nullable|date',
            'delivery_time' => 'nullable|string|max:50',
            'card_message' => 'nullable|string|max:500',
            'note' => 'nullable|string|max:500',
        ]);

        $order = Order::with('orderAddress')->where('order_code', $orderCode)->firstOrFail();

        if (in_array($order->delivery_status, [Order::DELIVERY_PICKED_UP, Order::DELIVERY_DELIVERING, Order::DELIVERY_DELIVERED])
            || in_array($order->status, [Order::STATUS_SHIPPING, Order::STATUS_DELIVERED, Order::STATUS_COMPLETED, Order::STATUS_CANCELLED])) {
            return back()->with('error', 'Không thể chỉnh sửa thông tin đơn hàng sau khi đơn đã bàn giao giao hàng hoặc đã hoàn tất/hủy.');
        }

        $coords = $this->geocoding->validateAndResolveOrderCoordinates($request, $request->delivery_address);
        $before = $order->only(['sender_name', 'sender_phone', 'recipient_name', 'recipient_phone', 'delivery_address', 'delivery_date', 'delivery_time', 'card_message', 'note']);

        DB::transaction(function () use ($order, $request, $before, $coords) {
            $updates = $request->only([
                'sender_name', 'sender_phone', 'recipient_name', 'recipient_phone',
                'delivery_address', 'delivery_date', 'delivery_time', 'card_message', 'note',
            ]);
            $order->update($updates);

            $addressPayload = [
                'sender_name' => $request->sender_name,
                'sender_phone' => $request->sender_phone,
                'recipient_name' => $request->recipient_name,
                'recipient_phone' => $request->recipient_phone,
                'delivery_address' => $request->delivery_address,
                'latitude' => $coords['latitude'],
                'longitude' => $coords['longitude'],
                'delivery_date' => $request->delivery_date,
                'delivery_time' => $request->delivery_time,
                'card_message' => $request->card_message,
            ];

            if ($order->orderAddress) {
                $order->orderAddress->update($addressPayload);
            } else {
                OrderAddress::create(array_merge(['order_id' => $order->id], $addressPayload));
            }

            ActivityLogger::log(
                'order.update_customer',
                'Order',
                $order->id,
                $order->order_code,
                $before,
                $updates,
                'Nhân viên bán hàng cập nhật thông tin khách hàng / địa chỉ giao hoa'
            );
        });

        return back()->with('success', 'Đã cập nhật thông tin khách hàng & địa chỉ giao hoa!');
    }

    public function updatePaymentStatus(Request $request, string $orderCode)
    {
        $request->validate([
            'payment_status' => 'required|in:UNPAID,PENDING,PAID,FAILED,REFUNDED',
            'note' => 'nullable|string|max:500',
        ]);

        $order = Order::where('order_code', $orderCode)->firstOrFail();
        $before = ['payment_status' => $order->payment_status];

        $order->update(['payment_status' => $request->payment_status]);

        OrderStatusHistory::create([
            'order_id' => $order->id,
            'old_status' => $order->status,
            'new_status' => $order->status,
            'changed_by' => auth()->id(),
            'note' => "Cập nhật thanh toán từ {$before['payment_status']} sang {$request->payment_status}." . ($request->note ? ' ' . $request->note : ''),
        ]);

        ActivityLogger::log(
            'order.payment_check',
            'Order',
            $order->id,
            $order->order_code,
            $before,
            ['payment_status' => $request->payment_status],
            $request->note ?? 'Cập nhật trạng thái thanh toán'
        );

        return back()->with('success', 'Đã cập nhật trạng thái thanh toán đơn hàng!');
    }

    public function requestExport(Request $request, string $orderCode)
    {
        $order = Order::with('items.variant')->where('order_code', $orderCode)->firstOrFail();

        if (in_array($order->status, [Order::STATUS_CANCELLED, Order::STATUS_DELIVERY_FAILED, Order::STATUS_DELIVERED, Order::STATUS_COMPLETED])) {
            return back()->with('error', 'Không thể gửi yêu cầu xuất kho cho đơn hàng ở trạng thái hiện tại.');
        }

        if ($order->stock_exported) {
            return back()->with('info', 'Đơn hàng này đã được xuất kho.');
        }

        if ($order->export_requested_at) {
            return back()->with('info', 'Đơn hàng đã được gửi yêu cầu xuất kho trước đó.');
        }

        try {
            DB::transaction(function () use ($order) {
                $oldStatus = $order->status;

                foreach ($order->items as $item) {
                    if ($item->variant_id) {
                        $variant = ProductVariant::where('id', $item->variant_id)->lockForUpdate()->first();
                        if ($variant) {
                            $availableCheck = $order->stock_reserved ? $variant->physical_stock : $variant->stock;
                            if ($availableCheck < $item->quantity) {
                                throw new \RuntimeException("Sản phẩm {$item->product_name} không đủ tồn kho để xuất (còn {$availableCheck}).");
                            }
                        }
                    }
                }

                $order->update([
                    'sales_user_id' => $order->sales_user_id ?: auth()->id(),
                    'confirmed_at' => $order->confirmed_at ?: now(),
                    'export_requested_at' => now(),
                    'status' => Order::STATUS_PREPARING,
                ]);

                OrderStatusHistory::create([
                    'order_id' => $order->id,
                    'old_status' => $oldStatus,
                    'new_status' => Order::STATUS_PREPARING,
                    'changed_by' => auth()->id(),
                    'note' => 'Nhân viên bán hàng xác nhận đơn và gửi yêu cầu xuất kho.',
                ]);

                $this->notifyWarehouseForExport($order);

                ActivityLogger::log(
                    'order.request_export',
                    'Order',
                    $order->id,
                    $order->order_code,
                    ['status' => $oldStatus, 'export_requested_at' => null],
                    ['status' => Order::STATUS_PREPARING, 'export_requested_at' => $order->export_requested_at?->toDateTimeString()],
                    'Xác nhận đơn & gửi yêu cầu xuất kho'
                );
            });

            return back()->with('success', "Đã xác nhận đơn #{$order->order_code} và gửi yêu cầu xuất kho cho bộ phận Kho!");
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function updateStatus(Request $request, string $orderCode)
    {
        $request->validate([
            'status' => 'required|in:PENDING,CONFIRMED,PREPARING,READY_TO_SHIP,SHIPPING,DELIVERED,COMPLETED,CANCELLED,DELIVERY_FAILED',
            'note' => 'nullable|string|max:500',
        ]);

        $order = Order::with('items')->where('order_code', $orderCode)->firstOrFail();
        $oldStatus = $order->status;
        $newStatus = $request->status;

        if ($oldStatus === $newStatus) {
            return back()->with('info', 'Trạng thái đơn hàng không có thay đổi.');
        }

        DB::beginTransaction();
        try {
            if ($newStatus === Order::STATUS_CANCELLED && !in_array($oldStatus, [Order::STATUS_CANCELLED, Order::STATUS_DELIVERY_FAILED])) {
                if ($order->stock_exported) {
                    $order->return_status = 'pending_return';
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

            if ($newStatus === Order::STATUS_CONFIRMED && !$order->confirmed_at) {
                $order->confirmed_at = now();
            }

            if ($newStatus === Order::STATUS_SHIPPING && !$order->shipped_at) {
                $order->shipped_at = now();
            }

            if (in_array($newStatus, [Order::STATUS_DELIVERED, Order::STATUS_COMPLETED])) {
                if (!$order->delivered_at) {
                    $order->delivered_at = now();
                }
                if ($order->payment_status !== Order::PAYMENT_PAID) {
                    $order->payment_status = Order::PAYMENT_PAID;
                }
            }

            $order->sales_user_id = $order->sales_user_id ?: auth()->id();
            $order->status = $newStatus;
            $order->save();

            OrderStatusHistory::create([
                'order_id' => $order->id,
                'old_status' => $oldStatus,
                'new_status' => $newStatus,
                'changed_by' => auth()->id(),
                'note' => $request->note ?? 'Cập nhật trạng thái từ Kênh Bán hàng',
            ]);

            ActivityLogger::log(
                'order.update_status',
                'Order',
                $order->id,
                $order->order_code,
                ['status' => $oldStatus],
                ['status' => $newStatus, 'return_status' => $order->return_status],
                $request->note ?? 'Cập nhật trạng thái đơn hàng'
            );

            DB::commit();
            return back()->with('success', "Đã cập nhật đơn hàng sang trạng thái: {$newStatus}");
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Có lỗi khi cập nhật: ' . $e->getMessage());
        }
    }

    private function notifyWarehouseForExport(Order $order): void
    {
        $warehouseUsers = User::whereHas('role', fn ($q) => $q->where('slug', 'warehouse'))
            ->where('status', 'active')
            ->get();

        foreach ($warehouseUsers as $wu) {
            Notification::create([
                'user_id' => $wu->id,
                'title' => 'Yêu cầu xuất kho đơn #' . $order->order_code,
                'content' => "Đơn hàng {$order->order_code} đã được Sales xác nhận và yêu cầu chuẩn bị xuất kho.",
            ]);
        }
    }
}
