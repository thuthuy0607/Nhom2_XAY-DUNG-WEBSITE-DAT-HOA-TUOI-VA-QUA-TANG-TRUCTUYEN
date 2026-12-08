<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\InventoryTransaction;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use App\Services\ActivityLogger;
use App\Services\StorageImageService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function __construct(private readonly StorageImageService $imageService)
    {
    }

    public function index(Request $request)
    {
        $query = Product::withTrashed()->with(['category', 'variants']);

        if ($request->filled('keyword')) {
            $kw = $request->keyword;
            $query->where(function ($q) use ($kw) {
                $q->where('name', 'like', "%{$kw}%")
                  ->orWhere('sku', 'like', "%{$kw}%");
            });
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('status')) {
            if ($request->status === 'trashed') {
                $query->onlyTrashed();
            } else {
                $query->whereNull('deleted_at')->where('status', $request->status);
            }
        }

        $products = $query->orderBy('id', 'desc')->paginate(10)->withQueryString();
        $categories = Category::all();
        $trashedCount = Product::onlyTrashed()->count();

        return view('admin.products.index', compact('products', 'categories', 'trashedCount'));
    }

    public function trash()
    {
        $products = Product::onlyTrashed()
            ->with(['category', 'variants'])
            ->orderBy('deleted_at', 'desc')
            ->paginate(10);

        return view('admin.products.trash', compact('products'));
    }

    public function create()
    {
        $categories = Category::active()->get();
        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'sku' => 'required|string|unique:products,sku|max:100',
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'occasion' => 'nullable|string|max:100',
            'color' => 'nullable|string|max:50',
            'description' => 'nullable|string',
            'status' => 'nullable|in:active,hidden,out_of_stock',
            'image' => 'nullable|url|max:500',
            'image_file' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'variants' => 'required|array|min:1',
            'variants.*.size' => 'required|string|max:20',
            'variants.*.sku' => 'required|string|distinct|unique:product_variants,sku',
            'variants.*.price' => 'required|numeric|min:0',
            'variants.*.stock' => 'required|integer|min:0',
        ]);

        $imageUrl = $request->image ?: '/storage/flowers/hoa-sinh-nhat/bo-hong-pastel-cuc-hoa-mi.jpg';
        if ($request->hasFile('image_file')) {
            $path = $request->file('image_file')->store('products', 'public');
            $imageUrl = Storage::url($path);
        }

        DB::transaction(function () use ($request, $imageUrl) {
            $product = Product::create([
                'category_id' => $request->category_id,
                'sku' => strtoupper($request->sku),
                'name' => $request->name,
                'slug' => Str::slug($request->name) . '-' . strtolower($request->sku),
                'price' => $request->price,
                'occasion' => $request->occasion,
                'color' => $request->color,
                'description' => $request->description,
                'image' => $imageUrl,
                'status' => $request->input('status', 'active'),
            ]);

            foreach ($request->variants as $varData) {
                ProductVariant::create([
                    'product_id' => $product->id,
                    'sku' => strtoupper($varData['sku']),
                    'size' => $varData['size'],
                    'price' => $varData['price'],
                    'stock' => (int) $varData['stock'],
                ]);
            }
        });

        return redirect()->route('admin.products.index')->with('success', 'Thêm mẫu hoa/quà tặng mới thành công!');
    }

    public function edit(int $id)
    {
        $product = Product::withTrashed()->with(['category', 'variants', 'images'])->findOrFail($id);
        $categories = Category::all();

        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, int $id)
    {
        $product = Product::withTrashed()->with('variants')->findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'occasion' => 'nullable|string|max:100',
            'color' => 'nullable|string|max:50',
            'description' => 'nullable|string',
            'status' => 'required|in:active,hidden,out_of_stock',
            'stock' => 'required|integer|min:0',
            'image' => 'nullable|url|max:500',
            'image_file' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'gallery_files.*' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
        ]);

        DB::transaction(function () use ($request, $product) {
            $data = [
                'category_id' => $request->category_id,
                'name' => $request->name,
                'price' => $request->price,
                'occasion' => $request->occasion,
                'color' => $request->color,
                'description' => $request->description,
                'status' => $request->status,
            ];

            if ($request->hasFile('image_file')) {
                $this->imageService->deleteProductImageSafely($product->image, $product->id);
                $path = $request->file('image_file')->store('products', 'public');
                $data['image'] = Storage::url($path);
            } elseif ($request->boolean('remove_primary_image')) {
                $this->imageService->deleteProductImageSafely($product->image, $product->id);
                $data['image'] = null;
            } elseif ($request->filled('image') && $request->image !== $product->image) {
                $this->imageService->deleteProductImageSafely($product->image, $product->id);
                $data['image'] = $request->image;
            }

            $product->update($data);

            $defaultVariant = $product->variants()->first();
            $newStock = (int) $request->stock;
            if ($defaultVariant) {
                $oldStock = (int) $defaultVariant->stock;
                $defaultVariant->update([
                    'price' => $product->price,
                    'stock' => $newStock,
                ]);
                if ($oldStock !== $newStock && auth()->check()) {
                    InventoryTransaction::create([
                        'transaction_code' => InventoryTransaction::generateCode(InventoryTransaction::TYPE_ADJUSTMENT),
                        'type' => InventoryTransaction::TYPE_ADJUSTMENT,
                        'product_id' => $product->id,
                        'variant_id' => $defaultVariant->id,
                        'product_sku' => $defaultVariant->sku,
                        'product_name' => $product->name,
                        'variant_size' => $defaultVariant->size,
                        'quantity_change' => $newStock - $oldStock,
                        'before_quantity' => $oldStock,
                        'after_quantity' => $newStock,
                        'before_reserved' => (int) $defaultVariant->reserved_stock,
                        'after_reserved' => (int) $defaultVariant->reserved_stock,
                        'unit' => 'Bó',
                        'unit_cost' => (float) $defaultVariant->cost_price,
                        'reference_type' => 'Product',
                        'reference_id' => $product->id,
                        'reference_code' => $product->sku,
                        'status' => 'completed',
                        'actor_id' => auth()->id(),
                        'actor_name' => auth()->user()->full_name,
                        'approver_id' => auth()->id(),
                        'approver_name' => auth()->user()->full_name,
                        'note' => 'Điều chỉnh tồn kho khi cập nhật sản phẩm',
                        'transacted_at' => now(),
                    ]);
                    ActivityLogger::log('product.stock_adjust', 'Product', $product->id, $product->sku, ['stock' => $oldStock], ['stock' => $newStock], 'Cập nhật tồn kho từ trang sản phẩm');
                }
            } else {
                $createdVariant = ProductVariant::create([
                    'product_id' => $product->id,
                    'sku' => $product->sku . '-STD',
                    'size' => 'Tiêu chuẩn',
                    'price' => $product->price,
                    'stock' => $newStock,
                ]);
                if ($newStock > 0 && auth()->check()) {
                    InventoryTransaction::create([
                        'transaction_code' => InventoryTransaction::generateCode(InventoryTransaction::TYPE_IMPORT),
                        'type' => InventoryTransaction::TYPE_IMPORT,
                        'product_id' => $product->id,
                        'variant_id' => $createdVariant->id,
                        'product_sku' => $createdVariant->sku,
                        'product_name' => $product->name,
                        'variant_size' => $createdVariant->size,
                        'quantity_change' => $newStock,
                        'before_quantity' => 0,
                        'after_quantity' => $newStock,
                        'unit' => 'Bó',
                        'reference_type' => 'Product',
                        'reference_id' => $product->id,
                        'reference_code' => $product->sku,
                        'status' => 'completed',
                        'actor_id' => auth()->id(),
                        'actor_name' => auth()->user()->full_name,
                        'approver_id' => auth()->id(),
                        'approver_name' => auth()->user()->full_name,
                        'note' => 'Khởi tạo tồn kho biến thể mặc định',
                        'transacted_at' => now(),
                    ]);
                }
            }

            if ($request->hasFile('gallery_files')) {
                foreach ($request->file('gallery_files') as $file) {
                    $galleryPath = $file->store('products', 'public');
                    ProductImage::create([
                        'product_id' => $product->id,
                        'image_url' => Storage::url($galleryPath),
                        'is_primary' => false,
                    ]);
                }
            }
        });

        return redirect()->route('admin.products.index')->with('success', 'Cập nhật sản phẩm "' . $product->name . '" thành công!');
    }

    public function destroy(int $id)
    {
        $product = Product::findOrFail($id);
        $product->delete();

        return redirect()->route('admin.products.index')->with('success', 'Đã ẩn sản phẩm "' . $product->name . '" khỏi người dùng (vẫn hiển thị cho Người bán và Admin)!');
    }

    public function restore(Request $request, int $id)
    {
        $product = Product::onlyTrashed()->findOrFail($id);
        $product->restore();

        $route = $request->input('redirect_to') === 'index'
            ? 'admin.products.index'
            : 'admin.products.trash';

        return redirect()->route($route)->with('success', 'Đã khôi phục hiển thị sản phẩm "' . $product->name . '" thành công!');
    }

    public function forceDelete(Request $request, int $id)
    {
        $product = Product::onlyTrashed()->with('images')->findOrFail($id);

        $this->imageService->deleteProductImageSafely($product->image, $product->id);
        foreach ($product->images as $img) {
            $this->imageService->deleteProductImageSafely($img->image_url, $product->id, $img->id);
        }

        $product->forceDelete();

        $route = $request->input('redirect_to') === 'index'
            ? 'admin.products.index'
            : 'admin.products.trash';

        return redirect()->route($route)->with('success', 'Đã xóa vĩnh viễn sản phẩm khỏi hệ thống!');
    }

    public function toggleStatus($id)
    {
        $product = Product::withTrashed()->findOrFail($id);

        if ($product->trashed()) {
            $product->restore();
            $product->status = 'active';
            $product->save();
            return back()->with('success', 'Đã khôi phục và kích hoạt lại sản phẩm "' . $product->name . '" cho người dùng.');
        }

        $product->status = $product->status === 'active' ? 'hidden' : 'active';
        $product->save();

        return back()->with('success', 'Đã thay đổi trạng thái kinh doanh của sản phẩm: ' . $product->status);
    }
}
