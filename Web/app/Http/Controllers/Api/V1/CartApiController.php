<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\ProductVariant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartApiController extends Controller
{
    private function getCart(Request $request): Cart
    {
        $userId = Auth::id() ?: $request->header('X-User-ID');
        if ($userId) {
            return Cart::firstOrCreate(['user_id' => $userId]);
        }

        $sessionId = $request->header('X-Session-ID') ?: 'api-session-' . $request->ip();
        return Cart::firstOrCreate(['session_id' => $sessionId]);
    }

    public function index(Request $request)
    {
        $cart = $this->getCart($request);
        $cart->load(['items.variant.product', 'items.variant.inventory']);

        return response()->json([
            'success' => true,
            'data' => [
                'cart_id' => $cart->id,
                'items' => $cart->items,
                'subtotal' => $cart->subtotal,
                'total_quantity' => $cart->total_quantity,
            ],
        ]);
    }

    public function addItem(Request $request)
    {
        $request->validate([
            'variant_id' => 'required|exists:product_variants,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $variant = ProductVariant::with(['product', 'inventory'])->findOrFail($request->variant_id);

        if (!$variant->product || $variant->product->trashed() || strtolower((string) $variant->product->status) !== 'active') {
            return response()->json(['success' => false, 'message' => 'Sản phẩm đã ngừng bán'], 400);
        }

        $availableStock = $variant->available_quantity;
        if ($request->quantity > $availableStock) {
            return response()->json(['success' => false, 'message' => "Vượt quá tồn kho khả dụng ({$availableStock})"], 400);
        }

        $cart = $this->getCart($request);
        $item = CartItem::where('cart_id', $cart->id)->where('variant_id', $variant->id)->first();

        if ($item) {
            $newQty = $item->quantity + (int)$request->quantity;
            if ($newQty > $availableStock) {
                return response()->json(['success' => false, 'message' => "Vượt quá tồn kho khả dụng ({$availableStock})"], 400);
            }
            $item->quantity = $newQty;
            $item->save();
        } else {
            $item = CartItem::create([
                'cart_id' => $cart->id,
                'variant_id' => $variant->id,
                'quantity' => $request->quantity,
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Item added to cart',
            'data' => $item,
        ], 201);
    }

    public function updateItem(Request $request, $id)
    {
        $request->validate(['quantity' => 'required|integer|min:1']);

        $cart = $this->getCart($request);
        $item = CartItem::where('cart_id', $cart->id)->where('id', $id)->firstOrFail();
        $variant = $item->variant()->with('inventory')->first();

        if ($request->quantity > $variant->available_quantity) {
            return response()->json(['success' => false, 'message' => 'Số lượng vượt quá tồn kho khả dụng'], 400);
        }

        $item->quantity = $request->quantity;
        $item->save();

        return response()->json([
            'success' => true,
            'message' => 'Cart item updated',
            'data' => $item,
        ]);
    }

    public function removeItem(Request $request, $id)
    {
        $cart = $this->getCart($request);
        CartItem::where('cart_id', $cart->id)->where('id', $id)->delete();

        return response()->json(['success' => true, 'message' => 'Item removed from cart']);
    }
}
