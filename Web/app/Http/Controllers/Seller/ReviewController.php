<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    /**
     * Display list of customer reviews.
     */
    public function index(Request $request)
    {
        $query = Review::with(['product', 'user', 'order']);

        if ($request->filled('rating')) {
            $query->where('rating', $request->rating);
        }

        if ($request->has('has_reply')) {
            if ($request->has_reply === 'yes') {
                $query->whereNotNull('seller_reply');
            } elseif ($request->has_reply === 'no') {
                $query->whereNull('seller_reply');
            }
        }

        $reviews = $query->orderBy('created_at', 'desc')->paginate(12)->withQueryString();

        return view('seller.reviews.index', compact('reviews'));
    }

    /**
     * Seller replies to customer review.
     */
    public function reply(Request $request, int $id)
    {
        $request->validate([
            'seller_reply' => 'required|string|max:1000',
        ], [
            'seller_reply.required' => 'Vui lòng nhập nội dung phản hồi khách hàng.',
        ]);

        $review = Review::findOrFail($id);
        $review->update([
            'seller_reply' => $request->seller_reply,
        ]);

        return back()->with('success', 'Đã gửi phản hồi đánh giá khách hàng thành công!');
    }
}
