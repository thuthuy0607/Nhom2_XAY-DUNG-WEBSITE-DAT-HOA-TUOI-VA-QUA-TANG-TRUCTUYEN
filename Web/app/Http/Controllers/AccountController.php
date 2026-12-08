<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class AccountController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user()->load(['role', 'addresses']);

        $ordersQuery = Order::where('user_id', $user->id);
        $totalOrders = (clone $ordersQuery)->count();
        $pendingOrders = (clone $ordersQuery)->whereIn('status', [Order::STATUS_PENDING, Order::STATUS_CONFIRMED, Order::STATUS_PREPARING])->count();
        $shippingOrders = (clone $ordersQuery)->whereIn('status', [Order::STATUS_READY_TO_SHIP, Order::STATUS_SHIPPING])->count();
        $completedOrders = (clone $ordersQuery)->whereIn('status', [Order::STATUS_DELIVERED, Order::STATUS_COMPLETED])->count();
        $totalSpent = (clone $ordersQuery)
            ->where(function ($q) {
                $q->whereIn('status', [Order::STATUS_DELIVERED, Order::STATUS_COMPLETED])
                    ->orWhere('payment_status', Order::PAYMENT_PAID);
            })
            ->sum('total_amount');

        $recentOrders = Order::with(['items'])
            ->where('user_id', $user->id)
            ->orderByDesc('created_at')
            ->take(6)
            ->get();

        return view('account.dashboard', compact(
            'user',
            'totalOrders',
            'pendingOrders',
            'shippingOrders',
            'completedOrders',
            'totalSpent',
            'recentOrders'
        ));
    }
}
