<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ReviewController extends Controller
{
    /**
     * Store a product review by a customer who purchased or viewed.
     */
    public function store(Request $request, int $productId)
    {
        if (!auth()->check()) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'Vui lòng đăng nhập để gửi đánh giá sản phẩm.'], 401);
            }
            return redirect()->route('login')->with('error', 'Vui lòng đăng nhập để gửi đánh giá sản phẩm.');
        }

        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|string|min:5|max:1000',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
        ], [
            'rating.required' => 'Vui lòng chọn số sao đánh giá (1-5 sao).',
            'comment.required' => 'Vui lòng viết nhận xét về sản phẩm.',
            'comment.min' => 'Nhận xét phải có ít nhất 5 ký tự.',
            'image.image' => 'File tải lên phải là hình ảnh hợp lệ.',
            'image.max' => 'Kích thước ảnh tối đa là 5MB.',
        ]);

        $product = Product::active()->findOrFail($productId);
        $user = auth()->user();

        // Check if user already reviewed this product
        $existingReview = Review::where('product_id', $product->id)
            ->where('user_id', $user->id)
            ->first();

        $imageUrl = null;
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('reviews', 'public');
            $imageUrl = Storage::url($path);
        }

        $updated = false;
        if ($existingReview) {
            $updateData = [
                'rating' => $request->rating,
                'comment' => $request->comment,
            ];
            if ($imageUrl) {
                // If old image exists, remove it if stored locally
                if ($existingReview->image && str_starts_with($existingReview->image, '/storage/')) {
                    Storage::disk('public')->delete(str_replace('/storage/', '', $existingReview->image));
                }
                $updateData['image'] = $imageUrl;
            }
            $existingReview->update($updateData);
            $review = $existingReview->fresh('user');
            $updated = true;
            $message = 'Đánh giá của bạn đã được cập nhật thành công!';
        } else {
            // Find recent order of this user containing this product if any
            $order = Order::where('user_id', $user->id)
                ->whereHas('items', function ($q) use ($product) {
                    $q->where('product_id', $product->id);
                })
                ->latest()
                ->first();

            $review = Review::create([
                'product_id' => $product->id,
                'user_id' => $user->id,
                'order_id' => $order?->id,
                'rating' => $request->rating,
                'comment' => $request->comment,
                'image' => $imageUrl,
            ]);
            $review->load('user');
            $message = 'Cảm ơn bạn đã gửi đánh giá! Nhận xét của bạn giúp cửa hàng nâng cao chất lượng dịch vụ.';
        }

        if ($request->ajax() || $request->wantsJson()) {
            $reviewCount = $product->reviews()->count();
            $avgRating = $reviewCount > 0 ? number_format((float) $product->reviews()->avg('rating'), 1) : '5.0';

            return response()->json([
                'success' => true,
                'updated' => $updated,
                'message' => $message,
                'review_count' => $reviewCount,
                'avg_rating' => $avgRating,
                'review' => [
                    'id' => $review->id,
                    'user_name' => $review->user?->full_name ?? 'Khách hàng MayFlower',
                    'user_initial' => strtoupper(substr($review->user?->full_name ?? 'K', 0, 1)),
                    'rating' => (int) $review->rating,
                    'comment' => $review->comment,
                    'image' => $review->image,
                    'seller_reply' => $review->seller_reply,
                    'created_at' => $review->created_at->format('d/m/Y'),
                ],
            ]);
        }

        return back()->with('success', $message);
    }
}
