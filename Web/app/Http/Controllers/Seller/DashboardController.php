<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Conversation;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Review;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalRevenue = Order::where(function ($q) {
            $q->where('status', Order::STATUS_COMPLETED)
              ->orWhere('payment_status', Order::PAYMENT_PAID);
        })->sum('total_amount');

        $totalOrders = Order::count();
        $newOrdersToday = Order::whereDate('created_at', today())->count();
        $pendingOrders = Order::where('status', Order::STATUS_PENDING)->count();
        $shippingOrders = Order::whereIn('status', [Order::STATUS_CONFIRMED, Order::STATUS_PREPARING, Order::STATUS_READY_TO_SHIP, Order::STATUS_SHIPPING])->count();
        $totalProducts = Product::withTrashed()->count();
        $activeProductsCount = Product::whereNull('deleted_at')->where('status', 'active')->count();
        $totalReviews = Review::count();
        $unreadMessages = Conversation::sum(DB::raw("(SELECT COUNT(*) FROM messages WHERE messages.conversation_id = conversations.id AND messages.sender_id != " . (int)auth()->id() . " AND messages.is_read = 0)"));

        // Low stock warning (< 10)
        $lowStockVariants = ProductVariant::with('product')
            ->where('stock', '<', 10)
            ->take(5)
            ->get();

        // Recent 5 orders
        $recentOrders = Order::with(['orderAddress', 'items.product'])
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        // Revenue by day for the last 7 days for visual chart
        $revenueLast7Days = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i)->format('Y-m-d');
            $dayLabel = now()->subDays($i)->format('d/m');
            $amount = Order::whereDate('created_at', $date)
                ->where(function ($q) {
                    $q->where('status', Order::STATUS_COMPLETED)
                      ->orWhere('payment_status', Order::PAYMENT_PAID);
                })
                ->sum('total_amount');

            $revenueLast7Days[] = [
                'date' => $dayLabel,
                'amount' => (float)$amount,
            ];
        }

        return view('seller.dashboard', compact(
            'totalRevenue',
            'totalOrders',
            'newOrdersToday',
            'pendingOrders',
            'shippingOrders',
            'totalProducts',
            'activeProductsCount',
            'totalReviews',
            'unreadMessages',
            'lowStockVariants',
            'recentOrders',
            'revenueLast7Days'
        ));
    }
}
