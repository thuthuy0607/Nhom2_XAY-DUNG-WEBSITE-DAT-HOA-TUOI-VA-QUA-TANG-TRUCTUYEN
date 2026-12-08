<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::query()
            ->with(['category', 'variants', 'reviews'])
            ->active();

        // 1. Search keyword (Tên hoặc mã sản phẩm - Section 4.3)
        if ($request->filled('keyword')) {
            $keyword = trim($request->keyword);
            $query->where(function ($q) use ($keyword) {
                $q->where('name', 'like', "%{$keyword}%")
                  ->orWhere('sku', 'like', "%{$keyword}%")
                  ->orWhere('description', 'like', "%{$keyword}%");
            });
        }

        // 2. Filter by Category (Danh mục hoa)
        if ($request->filled('category')) {
            $categorySlug = $request->category;
            $query->whereHas('category', function ($q) use ($categorySlug) {
                $q->where('slug', $categorySlug)->orWhere('category_code', $categorySlug);
            });
        }

        // 3. Filter by Occasion (Dịp tặng hoa: Sinh nhật, Khai trương, Tình yêu, Cưới...)
        if ($request->filled('occasion')) {
            $query->where('occasion', $request->occasion);
        }

        // 4. Filter by Color (Màu sắc hoa)
        if ($request->filled('color')) {
            $query->where('color', 'like', "%{$request->color}%");
        }

        // 5. Filter by Price Range (Ví dụ: Hoa dưới 500.000đ - Section 4.3)
        if ($request->filled('min_price')) {
            $query->where('price', '>=', (float)$request->min_price);
        }
        if ($request->filled('max_price')) {
            $query->where('price', '<=', (float)$request->max_price);
        }

        // 6. Sorting
        $sort = $request->get('sort', 'relevance');
        match ($sort) {
            'price_asc' => $query->orderBy('price', 'asc'),
            'price_desc' => $query->orderBy('price', 'desc'),
            'newest' => $query->orderBy('created_at', 'desc'),
            default => $query->orderBy('id', 'desc'),
        };

        $products = $query->paginate(9)->withQueryString();
        $categories = Category::active()->get();
        $heroBanners = Banner::active()->where('position', 'hero')->get();
        $promoBanner = Banner::active()->where('position', 'promo')->first();

        $occasions = ['Sinh nhật', 'Khai trương', 'Tình yêu', 'Hoa cưới', 'Chia buồn', 'Quà tặng'];
        $colors = ['Hồng pastel', 'Đỏ', 'Trắng', 'Vàng', 'Cầu vồng'];

        return view('products.index', compact('products', 'categories', 'occasions', 'colors', 'sort', 'heroBanners', 'promoBanner'));
    }

    public function show(string $slug)
    {
        $product = Product::with(['category', 'variants', 'images', 'reviews.user'])
            ->where('slug', $slug)
            ->active()
            ->firstOrFail();

        // Suggested gift add-ons (Thiệp, Gấu bông per Section 4.5)
        $giftAddons = Product::active()
            ->whereHas('category', fn($q) => $q->where('slug', 'qua-tang'))
            ->where('id', '!=', $product->id)
            ->take(3)
            ->get();

        // Related products in same category
        $relatedProducts = Product::active()
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->take(4)
            ->get();

        return view('products.show', compact('product', 'giftAddons', 'relatedProducts'));
    }

    /**
     * Live AJAX product search (active products only).
     */
    public function ajaxSearch(Request $request)
    {
        $keyword = trim((string) $request->query('keyword', ''));

        if (mb_strlen($keyword) < 1) {
            return response()->json([
                'success' => true,
                'count' => 0,
                'products' => [],
            ]);
        }

        $products = Product::query()
            ->with('category')
            ->active()
            ->where(function ($q) use ($keyword) {
                $q->where('name', 'like', "%{$keyword}%")
                  ->orWhere('sku', 'like', "%{$keyword}%")
                  ->orWhere('occasion', 'like', "%{$keyword}%");
            })
            ->orderBy('id', 'desc')
            ->limit(8)
            ->get()
            ->map(function (Product $product) {
                return [
                    'id' => $product->id,
                    'name' => $product->name,
                    'sku' => $product->sku,
                    'slug' => $product->slug,
                    'price' => (float) $product->price,
                    'price_formatted' => number_format($product->price, 0, ',', '.') . 'đ',
                    'image' => $product->image ?: '/storage/flowers/hoa-sinh-nhat/bo-hong-pastel-cuc-hoa-mi.jpg',
                    'category' => $product->category?->name ?? 'Hoa tươi',
                    'url' => route('products.show', $product->slug),
                ];
            });

        return response()->json([
            'success' => true,
            'count' => $products->count(),
            'products' => $products,
        ]);
    }
}
