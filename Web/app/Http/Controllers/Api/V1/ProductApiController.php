<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductApiController extends Controller
{
    public function index(Request $request)
    {
        $products = Product::with(['category', 'variants.inventory'])
            ->active()
            ->paginate($request->get('size', 10));

        return response()->json([
            'success' => true,
            'data' => $products,
        ]);
    }

    public function show($id)
    {
        $product = Product::with(['category', 'variants.inventory'])->active()->findOrFail($id);
        return response()->json([
            'success' => true,
            'data' => $product,
        ]);
    }

    public function search(Request $request)
    {
        $query = Product::with(['category', 'variants.inventory'])->active();

        if ($request->filled('keyword')) {
            $kw = $request->keyword;
            $query->where(function ($q) use ($kw) {
                $q->where('product_name', 'like', "%{$kw}%")
                  ->orWhere('product_code', 'like', "%{$kw}%");
            });
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('min_price')) {
            $query->where('price', '>=', (float)$request->min_price);
        }

        if ($request->filled('max_price')) {
            $query->where('price', '<=', (float)$request->max_price);
        }

        $products = $query->paginate($request->get('size', 10));

        return response()->json([
            'success' => true,
            'data' => $products,
        ]);
    }

    public function categories()
    {
        $categories = Category::active()->get();
        return response()->json([
            'success' => true,
            'data' => $categories,
        ]);
    }

    public function variants($id)
    {
        $product = Product::with('variants.inventory')->findOrFail($id);
        return response()->json([
            'success' => true,
            'data' => $product->variants,
        ]);
    }
}
