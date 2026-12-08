<?php

namespace App\Http\Controllers;

use App\Models\Address;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderAddress;
use App\Models\OrderItem;
use App\Models\OrderStatusHistory;
use App\Models\ProductVariant;
use App\Models\Promotion;
use App\Services\GeocodingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    // === HẰNG SỐ FREESHIP ===
    const MIN_FREE_SHIPPING = 300000;  // Miễn ship từ 300.000đ
    const SHIPPING_FEE = 35000;   // Phí ship tiêu chuẩn
    const FREESHIP_CODE = 'FREESHIP';

    public function __construct(private readonly GeocodingService $geocoding)
    {
    }
          
    private function getCart(): ?Cart
    {
        $relations = [
            'items.product' => fn ($q) => $q->withTrashed(),
            'items.variant',
        ];

        if (Auth::check()) {
            return Cart::where('user_id', Auth::id())->with($relations)->first();
        }

        $sessionId = session()->getId();
        return Cart::where('session_id', $sessionId)->with($relations)->first();
    }

    public function index()
    {
        $cart = $this->getCart();

        if (!$cart || $cart->items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Giỏ hàng của bạn đang trống.');
        }

        foreach ($cart->items as $item) {
            if (!$item->product || $item->product->trashed() || $item->product->status !== 'active') {
                $name = $item->product?->name ?? 'Sản phẩm';
                return redirect()->route('cart.index')
                    ->with('error', "Sản phẩm \"{$name}\" hiện đã ngừng kinh doanh hoặc bị ẩn. Vui lòng xóa khỏi giỏ hàng trước khi đặt.");
            }
        }

        $user = Auth::user();
        $defaultAddress = $user ? $user->addresses()->where('is_default', true)->first() : null;

        // Subtotal
        $subtotal = $cart->subtotal;

        // === TÍNH FREESHIP ===
        $isEligibleFreeShip = $subtotal >= self::MIN_FREE_SHIPPING;
        $shippingFee = $isEligibleFreeShip ? 0 : self::SHIPPING_FEE;

        // Promotion calculation
        $promoCode = session('promotion_code');
        $discountAmount = 0;
        $promotion = null;
        if ($promoCode) {
            $promotion = Promotion::where('code', $promoCode)->first();
            if ($promotion && $promotion->isValidFor($subtotal)) {
                $discountAmount = $promotion->calculateDiscount($subtotal);
            } else {
                session()->forget('promotion_code');
            }
        }

        // Total amount = Subtotal + Shipping - Discount
        $totalAmount = max(0, $subtotal + $shippingFee - $discountAmount);

        // Các mã giảm giá của shop còn dùng được (người bán đã tạo, đang bật, trong hạn, còn lượt)
        $availablePromotions = $this->availablePromotions();

        // Standard Delivery time slots
        $deliveryTimeSlots = [
            '08:00 - 10:00',
            '10:00 - 12:00',
            '13:00 - 15:00',
            '15:00 - 17:00',
            '17:00 - 19:00',
            '19:00 - 21:00',
        ];

        return view('checkout.index', compact(
            'cart',
            'user',
            'defaultAddress',
            'subtotal',
            'isEligibleFreeShip',  // ✅ Truyền biến ra view
            'shippingFee',
            'promotion',
            'discountAmount',
            'totalAmount',
            'deliveryTimeSlots',
            'availablePromotions'
        ))->with([
            'freeShipCode' => self::FREESHIP_CODE,
            'freeShipThreshold' => self::MIN_FREE_SHIPPING,
        ]);
    }

    private function availablePromotions()
    {
        return Promotion::query()
            ->where('is_active', true)
            ->where(fn ($q) => $q->whereNull('starts_at')->orWhere('starts_at', '<=', now()))
            ->where(fn ($q) => $q->whereNull('expires_at')->orWhere('expires_at', '>=', now()))
            ->where(fn ($q) => $q->whereNull('usage_limit')->orWhereColumn('used_count', '<', 'usage_limit'))
            ->orderBy('min_order_amount')
            ->get();
    }

    /**
     * Endpoint cho trang checkout tự làm mới (polling): trả về danh sách mã mới nhất
     * và trạng thái mã đang áp dụng.
     */
    public function liveCoupons()
    {
        $cart = $this->getCart();
        $subtotal = $cart ? (float) $cart->subtotal : 0.0;

        // Kiểm tra lại mã đang áp dụng với dữ liệu mới nhất của shop
        $applied = '';
        $promoCode = session('promotion_code');
        if ($promoCode) {
            $promotion = Promotion::where('code', $promoCode)->first();
            if ($promotion && $promotion->isValidFor($subtotal)) {
                $applied = $promotion->code . ':' . (int) round($promotion->calculateDiscount($subtotal));
            } else {
                session()->forget('promotion_code');
                session()->flash('error', "Mã giảm giá {$promoCode} không còn áp dụng được (shop vừa thay đổi hoặc ngừng mã).");
            }
        }

        $html = view('checkout._coupon_list', [
            'availablePromotions' => $this->availablePromotions(),
            'subtotal' => $subtotal,
        ])->render();

        return response()->json(['applied' => $applied, 'html' => $html])
            ->header('Cache-Control', 'no-store');
    }

    public function applyCoupon(Request $request)
    {
        $request->validate(['coupon_code' => 'required|string']);

        $cart = $this->getCart();
        if (!$cart || $cart->items->isEmpty()) {
            return back()->with('error', 'Giỏ hàng đang trống.');
        }

        $code = strtoupper(trim($request->coupon_code));
        $promotion = Promotion::where('code', $code)->first();

        if (!$promotion) {
            return back()->with('error', 'Mã giảm giá không tồn tại hoặc đã bị người bán xóa.');
        }

        if ($reason = $promotion->invalidReason((float) $cart->subtotal)) {
            session()->forget('promotion_code');
            return back()->with('error', $reason);
        }

        session(['promotion_code' => $promotion->code]);
        return back()->with('success', 'Đã áp dụng mã giảm giá ' . $promotion->code);
    }

    public function removeCoupon()
    {
        session()->forget('promotion_code');
        return back()->with('success', 'Đã gỡ mã giảm giá.');
    }

    public function placeOrder(Request $request)
    {
        $request->validate([
            'sender_name' => 'required|string|max:255',
            'sender_phone' => ['required', 'regex:/^(0[3|5|7|8|9])[0-9]{8}$/'],
            'recipient_name' => 'required|string|max:255',
            'recipient_phone' => ['required', 'regex:/^(0[3|5|7|8|9])[0-9]{8}$/'],
            'delivery_address' => 'required|string|min:5|max:500',
            'delivery_date' => 'required|date|after_or_equal:today',
            'delivery_time' => 'required|string',
            'card_message' => 'nullable|string|max:500',
            'note' => 'nullable|string|max:500',
            'payment_method' => 'required|in:COD,Bank Transfer,Payment Gateway',
            'idempotency_key' => 'nullable|string',
        ]);

        $coords = $this->geocoding->validateAndResolveOrderCoordinates($request, $request->delivery_address);

        if (!Order::isValidDeliverySlotForDate($request->delivery_date, $request->delivery_time)) {
            return back()->withErrors([
                'delivery_time' => "Khung giờ giao {$request->delivery_time} hôm nay đã qua. Vui lòng chọn khung giờ khác hoặc chọn ngày giao tiếp theo.",
            ])->withInput();
        }

        $cart = $this->getCart();
        if (!$cart || $cart->items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Giỏ hàng đang trống.');
        }

        $idempotencyKey = $request->input('idempotency_key') ?: Str::uuid()->toString();
        $existingOrder = Order::where('idempotency_key', $idempotencyKey)->first();
        if ($existingOrder) {
            return redirect()->route('order.confirmation', $existingOrder->order_code);
        }

        try {
            $order = DB::transaction(function () use ($request, $cart, $idempotencyKey, $coords) {
                $subtotal = 0;
                $itemsData = [];

                // Server-side availability, stock & price validation (Rule BR05 & BR06)
                foreach ($cart->items as $item) {
                    $product = $item->product;
                    if (!$product || $product->trashed() || $product->status !== 'active') {
                        $name = $product?->name ?? 'Sản phẩm';
                        throw new \Exception("Sản phẩm \"{$name}\" hiện đã ngừng kinh doanh hoặc bị xóa. Vui lòng xóa khỏi giỏ hàng trước khi đặt.");
                    }

                    $variant = null;
                    if ($item->variant_id) {
                        $variant = ProductVariant::where('id', $item->variant_id)->lockForUpdate()->firstOrFail();
                        if ($variant->stock < $item->quantity) {
                            throw new \Exception("Mẫu hoa {$product->name} ({$variant->size}) không đủ số lượng khả dụng.");
                        }
                        $unitPrice = (float)$variant->price;
                    } else {
                        $unitPrice = (float)$product->price;
                    }

                    $lineSubtotal = $unitPrice * $item->quantity;
                    $subtotal += $lineSubtotal;

                    $itemsData[] = [
                        'product' => $product,
                        'variant' => $variant,
                        'unit_price' => $unitPrice,
                        'quantity' => $item->quantity,
                        'subtotal' => $lineSubtotal,
                    ];
                }

            // === TÍNH FREESHIP KHI LƯU ĐƠN HÀNG ===
            $isEligibleFreeShip = $subtotal >= self::MIN_FREE_SHIPPING;
            $shippingFee = $isEligibleFreeShip ? 0 : self::SHIPPING_FEE;

            // Promotion calculation
            $promoCode = session('promotion_code');
            $discountAmount = 0;
            $promotion = null;
            if ($promoCode) {
                $promotion = Promotion::where('code', $promoCode)->lockForUpdate()->first();
                if ($promotion && $promotion->isValidFor($subtotal)) {
                    $discountAmount = $promotion->calculateDiscount($subtotal);
                    if ($discountAmount > 0) {
                        $promotion->increment('used_count');
                    }
                }
            }

            // Total amount = Subtotal + Shipping - Discount
            $totalAmount = max(0, $subtotal + $shippingFee - $discountAmount);

            // Deduct available stock & reserve until warehouse export completes
            foreach ($itemsData as $it) {
                if ($it['variant']) {
                    $it['variant']->stock = max(0, $it['variant']->stock - $it['quantity']);
                    $it['variant']->reserved_stock += $it['quantity'];
                    $it['variant']->save();
                }
            }

            // Create Order
            $order = Order::create([
                'order_code' => Order::generateOrderCode(),
                'order_source' => 'online',
                'user_id' => Auth::id(),
                'subtotal' => $subtotal,
                'shipping_fee' => $shippingFee,
                'discount_amount' => $discountAmount,
                // Ưu tiên lưu mã giảm giá của người bán nếu đã được áp dụng; nếu không thì lưu mã FREESHIP
                'promotion_code' => $discountAmount > 0
                    ? $promotion->code
                    : ($isEligibleFreeShip ? self::FREESHIP_CODE : null),
                'total_amount' => $totalAmount,
                'status' => Order::STATUS_PENDING,
                'stock_reserved' => true,
                'stock_exported' => false,
                'return_status' => 'none',
                'payment_status' => Order::PAYMENT_UNPAID,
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
                'idempotency_key' => $idempotencyKey,
            ]);

            // Create Order Items (Independent Historical Snapshot)
            foreach ($itemsData as $it) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $it['product']->id,
                    'variant_id' => $it['variant']?->id,
                    'product_name' => $it['product']->name,
                    'product_image' => $it['product']->image,
                    'sku' => $it['variant']?->sku ?: $it['product']->sku,
                    'size' => $it['variant']?->size ?: 'Tiêu chuẩn',
                    'unit_price' => $it['unit_price'],
                    'quantity' => $it['quantity'],
                    'subtotal' => $it['subtotal'],
                ]);
            }

            // Create Order Address Snapshot
            OrderAddress::create([
                'order_id' => $order->id,
                'sender_name' => $request->sender_name,
                'sender_phone' => $request->sender_phone,
                'recipient_name' => $request->recipient_name,
                'recipient_phone' => $request->recipient_phone,
                'delivery_address' => $request->delivery_address,
                'delivery_date' => $request->delivery_date,
                'delivery_time' => $request->delivery_time,
                'card_message' => $request->card_message,
                'latitude' => $coords['latitude'],
                'longitude' => $coords['longitude'],
            ]);

            // Initial Order Status History
            OrderStatusHistory::create([
                'order_id' => $order->id,
                'old_status' => null,
                'new_status' => Order::STATUS_PENDING,
                'changed_by' => Auth::id(),
                'note' => 'Khách hàng đặt hoa thành công qua website.',
            ]);

            // Clear Cart & Coupon session
            $cart->items()->delete();
            session()->forget('promotion_code');

            return $order;
            });
        } catch (\Exception $e) {
            return redirect()->route('cart.index')->with('error', $e->getMessage());
        }

        // Payment redirect
        if ($order->payment_method === 'Payment Gateway') {
            return redirect()->route('payment.gateway', $order->order_code);
        }

        if ($order->payment_method === 'Bank Transfer') {
            return redirect()->route('payment.bank', $order->order_code);
        }

        return redirect()->route('order.confirmation', $order->order_code)
            ->with('success', 'Đặt hoa thành công! Đơn hàng của bạn đang được chờ nhân viên bán hàng xác nhận.');
    }

    public function confirmation(string $orderCode)
    {
        $order = Order::with(['items.product', 'statusHistories', 'orderAddress'])->where('order_code', $orderCode)->firstOrFail();
        return view('checkout.confirmation', compact('order'));
    }
}
