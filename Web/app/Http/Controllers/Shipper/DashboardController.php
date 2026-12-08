<?php

namespace App\Http\Controllers\Shipper;

use App\Http\Controllers\Controller;
use App\Models\Order;

class DashboardController extends Controller
{
    public function index()
    {
        $userId = auth()->id();

        $baseQuery = Order::where('shipper_id', $userId);

        $totalAssignedCount = (clone $baseQuery)->count();
        $todayOrdersCount = (clone $baseQuery)
            ->whereDate('delivery_date', today())
            ->whereNotIn('delivery_status', [Order::DELIVERY_DELIVERED, Order::DELIVERY_FAILED, Order::DELIVERY_RETURNED])
            ->count();
        $waitingPickupCount = (clone $baseQuery)->where('delivery_status', Order::DELIVERY_WAITING_PICKUP)->count();
        $pickedUpCount = (clone $baseQuery)->where('delivery_status', Order::DELIVERY_PICKED_UP)->count();
        $deliveringCount = (clone $baseQuery)->where('delivery_status', Order::DELIVERY_DELIVERING)->count();
        $deliveredCount = (clone $baseQuery)->where('delivery_status', Order::DELIVERY_DELIVERED)->count();
        $failedCount = (clone $baseQuery)->whereIn('delivery_status', [Order::DELIVERY_FAILED, Order::DELIVERY_RETURNED])->count();

        $activeOrders = Order::with(['items.product', 'orderAddress'])
            ->where('shipper_id', $userId)
            ->whereIn('delivery_status', [
                Order::DELIVERY_WAITING_PICKUP,
                Order::DELIVERY_PICKED_UP,
                Order::DELIVERY_DELIVERING,
            ])
            ->orderBy('delivery_date')
            ->orderByDesc('created_at')
            ->get();

        return view('shipper.dashboard', compact(
            'totalAssignedCount',
            'todayOrdersCount',
            'waitingPickupCount',
            'pickedUpCount',
            'deliveringCount',
            'deliveredCount',
            'failedCount',
            'activeOrders'
        ));
    }
}
