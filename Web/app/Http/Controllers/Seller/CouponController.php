<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Promotion;
use Illuminate\Http\Request;

class CouponController extends Controller
{
    /**
     * Display coupons list.
     */
    public function index()
    {
        $coupons = Promotion::orderBy('created_at', 'desc')->paginate(15);
        $trashedCount = Promotion::onlyTrashed()->count();

        return view('seller.coupons.index', compact('coupons', 'trashedCount'));
    }

    /**
     * Display trashed coupons.
     */
    public function trash()
    {
        $coupons = Promotion::onlyTrashed()->orderBy('deleted_at', 'desc')->paginate(15);

        return view('seller.coupons.trash', compact('coupons'));
    }

    /**
     * Store a new coupon.
     */
    public function store(Request $request)
    {
        $request->validate([
            'code' => 'required|string|max:50|unique:promotions,code',
            'discount_type' => 'required|in:fixed,percent',
            'discount_value' => 'required|numeric|min:1',
            'min_order_amount' => 'nullable|numeric|min:0',
            'starts_at' => 'nullable|date',
            'expires_at' => 'nullable|date|after_or_equal:starts_at',
            'usage_limit' => 'nullable|integer|min:1',
        ]);

        Promotion::create([
            'code' => strtoupper($request->code),
            'discount_type' => $request->discount_type,
            'discount_value' => $request->discount_value,
            'min_order_amount' => $request->min_order_amount ?? 0,
            'starts_at' => $request->starts_at ?? now(),
            'expires_at' => $request->expires_at ?? now()->addMonths(3),
            'usage_limit' => $request->usage_limit ?? 100,
            'used_count' => 0,
            'is_active' => true,
        ]);

        return back()->with('success', 'Tạo mã giảm giá mới thành công!');
    }

    /**
     * Toggle coupon active/inactive status.
     */
    public function toggle(int $id)
    {
        $coupon = Promotion::findOrFail($id);
        $coupon->update(['is_active' => !$coupon->is_active]);

        return back()->with('success', 'Đã thay đổi trạng thái mã giảm giá!');
    }

    /**
     * Soft delete coupon.
     */
    public function destroy(int $id)
    {
        $coupon = Promotion::findOrFail($id);
        $coupon->delete();

        return back()->with('success', 'Đã chuyển mã giảm giá vào thùng rác.');
    }

    /**
     * Restore soft-deleted coupon.
     */
    public function restore(int $id)
    {
        $coupon = Promotion::onlyTrashed()->findOrFail($id);
        $coupon->restore();

        return back()->with('success', 'Đã khôi phục mã giảm giá thành công!');
    }
}
