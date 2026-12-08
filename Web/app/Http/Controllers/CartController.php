<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    const MIN_FREE_SHIPPING = 300000;
    const FREESHIP_CODE = 'FREESHIP';

    private function getCart(): Cart
    {
        if (Auth::check()) {
            return Cart::firstOrCreate(['user_id' => Auth::id()]);
        }

        $sessionId = session()->getId();
        return Cart::firstOrCreate(['session_id' => $sessionId]);
    }

    public function index()
    {
        $cart = $this->getCart();
        $cart->load(['items.product', 'items.variant']);

        $subtotal = $cart->subtotal;
        
        // Kiểm tra điều kiện freeship
        $isEligibleFreeShip = $subtotal >= self::MIN_FREE_SHIPPING;
        $freeShipThreshold = self::MIN_FREE_SHIPPING;
        $freeShipCode = self::FREESHIP_CODE;

        return view('cart.index', compact(
            'cart', 
            'subtotal', 
            'isEligibleFreeShip',
            'freeShipThreshold',
            'freeShipCode'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'variant_id' => 'nullable|exists:product_variants,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $product = Product::findOrFail($request->product_id);

        if ($product->status !== 'active') {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['error' => 'Sản phẩm hoa này hiện đang tạm ẩn.'], 422);
            }
            return back()->with('error', 'Sản phẩm hoa này hiện đang tạm ẩn.');
        }

        $variant = null;
        if ($request->filled('variant_id')) {
            $variant = ProductVariant::where('product_id', $product->id)->where('id', $request->variant_id)->first();
        } else {
            $variant = $product->variants()->first();
        }

        $availableStock = $variant ? $variant->stock : $product->total_stock;
        if ($availableStock <= 0) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['error' => 'Mẫu hoa hoặc kích thước này hiện đã hết hàng.'], 422);
            }
            return back()->with('error', 'Mẫu hoa hoặc kích thước này hiện đã hết hàng.');
        }

        $cart = $this->getCart();
        $cartItem = CartItem::where('cart_id', $cart->id)
            ->where('product_id', $product->id)
            ->where('variant_id', $variant?->id)
            ->first();

        $requestedQty = (int)$request->quantity;
        $currentQty = $cartItem ? $cartItem->quantity : 0;
        $newTotalQty = $currentQty + $requestedQty;

        if ($newTotalQty > $availableStock) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['error' => "Số lượng đặt vượt quá tồn kho khả dụng (còn {$availableStock} sản phẩm)."], 422);
            }
            return back()->with('error', "Số lượng đặt vượt quá tồn kho khả dụng (còn {$availableStock} sản phẩm).");
        }

        if ($cartItem) {
            $cartItem->quantity = $newTotalQty;
            $cartItem->save();
        } else {
            CartItem::create([
                'cart_id' => $cart->id,
                'product_id' => $product->id,
                'variant_id' => $variant?->id,
                'quantity' => $requestedQty,
            ]);
        }

        if ($request->ajax() || $request->wantsJson()) {
            $cartCount = $cart->items()->sum('quantity');
            $newSubtotal = $cart->subtotal;
            return response()->json([
                'success' => true,
                'message' => 'Đã thêm "' . $product->name . '" vào giỏ hàng!',
                'cart_count' => $cartCount,
                'subtotal' => $newSubtotal,
                'is_eligible_freeship' => $newSubtotal >= self::MIN_FREE_SHIPPING,
                'freeship_code' => self::FREESHIP_CODE,
                'threshold' => self::MIN_FREE_SHIPPING,
            ]);
        }

        return redirect()->route('cart.index')->with('success', 'Đã thêm bó hoa vào giỏ hàng thành công!');
    }

    public function update(Request $request, $id)
    {
        $request->validate(['quantity' => 'required|integer|min:1']);

        $cart = $this->getCart();
        $cartItem = CartItem::with(['product' => fn ($q) => $q->withTrashed(), 'variant'])
            ->where('cart_id', $cart->id)
            ->where('id', $id)
            ->firstOrFail();

        if (!$cartItem->product || $cartItem->product->trashed() || $cartItem->product->status !== 'active') {
            $msg = 'Sản phẩm này đã ngừng kinh doanh hoặc bị xóa.';
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'error' => $msg], 422);
            }
            return back()->with('error', $msg);
        }

        $stock = $cartItem->variant ? $cartItem->variant->stock : $cartItem->product->total_stock;
        if ((int) $request->quantity > $stock) {
            $msg = "Không thể cập nhật: số lượng vượt quá tồn kho khả dụng ({$stock}).";
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'error' => $msg], 422);
            }
            return back()->with('error', $msg);
        }

        $cartItem->quantity = (int) $request->quantity;
        $cartItem->save();

        if ($request->ajax() || $request->wantsJson()) {
            $cart->load(['items.product', 'items.variant']);
            $subtotal = (float) $cart->subtotal;
            $totalQty = (int) $cart->total_quantity;
            return response()->json([
                'success' => true,
                'message' => 'Đã cập nhật số lượng giỏ hàng.',
                'item_id' => $cartItem->id,
                'quantity' => $cartItem->quantity,
                'item_subtotal' => (float) $cartItem->subtotal,
                'cart_count' => $totalQty,
                'total_quantity' => $totalQty,
                'subtotal' => $subtotal,
                'is_eligible_freeship' => $subtotal >= self::MIN_FREE_SHIPPING,
                'remaining_for_freeship' => max(0, self::MIN_FREE_SHIPPING - $subtotal),
            ]);
        }

        return back()->with('success', 'Đã cập nhật số lượng giỏ hàng.');
    }

    public function destroy(Request $request, $id)
    {
        $cart = $this->getCart();
        CartItem::where('cart_id', $cart->id)->where('id', $id)->delete();

        if ($request->ajax() || $request->wantsJson()) {
            $cart->load(['items.product', 'items.variant']);
            $subtotal = (float) $cart->subtotal;
            $totalQty = (int) $cart->total_quantity;
            return response()->json([
                'success' => true,
                'message' => 'Đã xóa sản phẩm khỏi giỏ hàng.',
                'removed_item_id' => (int) $id,
                'cart_count' => $totalQty,
                'total_quantity' => $totalQty,
                'subtotal' => $subtotal,
                'is_empty' => $cart->items->isEmpty(),
                'is_eligible_freeship' => $subtotal >= self::MIN_FREE_SHIPPING,
                'remaining_for_freeship' => max(0, self::MIN_FREE_SHIPPING - $subtotal),
            ]);
        }

        return back()->with('success', 'Đã xóa sản phẩm khỏi giỏ hàng.');
    }
}
