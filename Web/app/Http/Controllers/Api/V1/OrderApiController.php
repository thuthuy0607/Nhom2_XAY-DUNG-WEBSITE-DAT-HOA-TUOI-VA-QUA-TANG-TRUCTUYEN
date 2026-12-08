<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Coupon;
use App\Models\Inventory;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderStatusHistory;
use App\Models\ProductVariant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderApiController extends Controller
{
    public function index(Request $request)
    {
        $userId = Auth::id() ?: $request->header('X-User-ID');
        $orders = Order::when($userId, fn($q) => $q->where('user_id', $userId))
            ->with('items')
            ->orderBy('id', 'desc')
            ->paginate($request->get('size', 10));

        return response()->json(['success' => true, 'data' => $orders]);
    }

    public function show($id)
    {
        $order = Order::with(['items', 'payments', 'statusHistories'])->where('id', $id)->orWhere('order_code', $id)->firstOrFail();
        return response()->json(['success' => true, 'data' => $order]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'recipient_name' => 'required|string|max:100',
            'recipient_phone' => ['required', 'regex:/^(0[3|5|7|8|9])[0-9]{8}$/'],
            'recipient_email' => 'nullable|email',
            'shipping_address' => 'required|string|max:255',
            'payment_method' => 'required|in:COD,Bank Transfer,Payment Gateway',
            'items' => 'required|array|min:1',
            'items.*.variant_id' => 'required|exists:product_variants,id',
            'items.*.quantity' => 'required|integer|min:1',
            'coupon_code' => 'nullable|string',
            'shipping_fee' => 'nullable|numeric|min:0',
        ]);

        try {
            $order = DB::transaction(function () use ($request) {
                $subtotal = 0;
                $itemsData = [];

                foreach ($request->items as $itemInput) {
                    $variant = ProductVariant::with('product')->where('id', $itemInput['variant_id'])->lockForUpdate()->firstOrFail();
                    if (!$variant->product || $variant->product->trashed() || strtolower((string) $variant->product->status) !== 'active') {
                        throw new \Exception("Sản phẩm {$variant->sku} đã ngừng bán hoặc bị ẩn.");
                    }
                    $inventory = $variant->inventory()->lockForUpdate()->firstOrFail();

                    $available = $inventory->quantity_on_hand - $inventory->quantity_reserved;
                    if ($available < $itemInput['quantity']) {
                        throw new \Exception("Sản phẩm {$variant->sku} không đủ tồn kho khả dụng (còn {$available})");
                    }

                    $unitPrice = (float)$variant->price;
                    $lineSubtotal = $unitPrice * $itemInput['quantity'];
                    $subtotal += $lineSubtotal;

                    $itemsData[] = [
                        'variant' => $variant,
                        'inventory' => $inventory,
                        'quantity' => $itemInput['quantity'],
                        'unit_price' => $unitPrice,
                        'subtotal' => $lineSubtotal,
                    ];
                }

                $discount = 0;
                $couponCode = null;
                if ($request->filled('coupon_code')) {
                    $coupon = Coupon::where('code', strtoupper($request->coupon_code))->lockForUpdate()->first();
                    if ($coupon && $coupon->isValidFor($subtotal)) {
                        $discount = $coupon->calculateDiscount($subtotal);
                        $couponCode = $coupon->code;
                        $coupon->increment('used_count');
                    }
                }

                $shippingFee = (float)($request->shipping_fee ?? 30000.00);
                $totalAmount = max(0, $subtotal - $discount + $shippingFee);

                // Reserve inventory
                foreach ($itemsData as $item) {
                    $item['inventory']->quantity_reserved += $item['quantity'];
                    $item['inventory']->save();
                }

                $order = Order::create([
                    'order_code' => Order::generateOrderCode(),
                    'user_id' => Auth::id() ?: $request->header('X-User-ID'),
                    'recipient_name' => $request->recipient_name,
                    'recipient_phone' => $request->recipient_phone,
                    'recipient_email' => $request->recipient_email,
                    'shipping_address' => $request->shipping_address,
                    'subtotal' => $subtotal,
                    'discount_amount' => $discount,
                    'coupon_code' => $couponCode,
                    'shipping_fee' => $shippingFee,
                    'total_amount' => $totalAmount,
                    'order_status' => Order::STATUS_PENDING_CONFIRMATION,
                    'payment_status' => Order::PAYMENT_PENDING,
                    'payment_method' => $request->payment_method,
                    'idempotency_key' => Str::uuid()->toString(),
                ]);

                foreach ($itemsData as $item) {
                    $prod = $item['variant']->product;
                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $item['variant']->product_id,
                        'variant_id' => $item['variant']->id,
                        'product_name' => $prod?->name ?? $prod?->product_name ?? 'Sản phẩm',
                        'product_image' => $prod?->image,
                        'sku' => $item['variant']->sku,
                        'size' => $item['variant']->size,
                        'unit_price' => $item['unit_price'],
                        'quantity' => $item['quantity'],
                        'subtotal' => $item['subtotal'],
                    ]);
                }

                OrderStatusHistory::create([
                    'order_id' => $order->id,
                    'new_status' => Order::STATUS_PENDING_CONFIRMATION,
                    'note' => 'Order created via API',
                ]);

                return $order;
            });

            return response()->json([
                'success' => true,
                'message' => 'Order created successfully',
                'data' => $order->load('items'),
            ], 201);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 400);
        }
    }

    public function cancel(Request $request, $id)
    {
        $order = Order::with('items')->where('id', $id)->orWhere('order_code', $id)->firstOrFail();

        if (!$order->canBeCancelled()) {
            return response()->json(['success' => false, 'message' => 'Đơn hàng không thể hủy ở trạng thái hiện tại'], 400);
        }

        DB::transaction(function () use ($order, $request) {
            foreach ($order->items as $item) {
                if ($item->variant_id) {
                    $inv = Inventory::where('variant_id', $item->variant_id)->first();
                    if ($inv) {
                        $inv->quantity_reserved = max(0, $inv->quantity_reserved - $item->quantity);
                        $inv->save();
                    }
                }
            }

            $order->update([
                'order_status' => Order::STATUS_CANCELLED,
            ]);

            OrderStatusHistory::create([
                'order_id' => $order->id,
                'old_status' => $order->order_status,
                'new_status' => Order::STATUS_CANCELLED,
                'note' => $request->input('reason', 'Cancelled via API'),
            ]);
        });

        return response()->json(['success' => true, 'message' => 'Order cancelled successfully']);
    }

    public function history($id)
    {
        $order = Order::with('statusHistories')->where('id', $id)->orWhere('order_code', $id)->firstOrFail();
        return response()->json(['success' => true, 'data' => $order->statusHistories]);
    }
}
