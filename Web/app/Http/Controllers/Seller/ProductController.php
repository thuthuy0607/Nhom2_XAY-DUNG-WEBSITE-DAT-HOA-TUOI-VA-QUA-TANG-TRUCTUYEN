<?php

namespace App\Http\Controllers\Seller;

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

    private function authorizeProductManage(): void
    {
        if (!auth()->user()?->hasPermission('products.manage')) {
            abort(403, 'Nhân viên bán hàng chỉ được xem sản phẩm và số lượng có thể bán, không được chỉnh sửa dữ liệu kho/sản phẩm.');
        }
    }
    /**
     * Display list of active products with filter and search.
     */
    public function index(Request $request)
    {
        $query = Product::withTrashed()->with(['category', 'variants', 'images']);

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

        if ($request->filled('keyword')) {
            $kw = $request->keyword;
            $query->where(function ($q) use ($kw) {
                $q->where('name', 'like', "%{$kw}%")
                  ->orWhere('sku', 'like', "%{$kw}%")
                  ->orWhere('occasion', 'like', "%{$kw}%");
            });
        }

        $products = $query->orderBy('created_at', 'desc')->paginate(12)->withQueryString();
        $categories = Category::all();
        $trashedCount = Product::onlyTrashed()->count();

        return view('seller.products.index', compact('products', 'categories', 'trashedCount'));
    }

    /**
     * Display soft-deleted products (Thùng rác).
     */
    public function trash()
    {
        $this->authorizeProductManage();

        $products = Product::onlyTrashed()
            ->with(['category', 'variants'])
            ->orderBy('deleted_at', 'desc')
            ->paginate(12);

        return view('seller.products.trash', compact('products'));
    }

    /**
     * Show form to create a new flower/gift product.
     */
    public function create()
    {
        $this->authorizeProductManage();

        $categories = Category::where('status', 'active')->get();
        return view('seller.products.create', compact('categories'));
    }

    /**
     * Store new product with multiple image uploads via Laravel Storage.
     */
    public function store(Request $request)
    {
        $this->authorizeProductManage();
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'sku' => 'required|string|max:50|unique:products,sku',
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'description' => 'required|string',
            'occasion' => 'nullable|string|max:100',
            'color' => 'nullable|string|max:100',
            'status' => 'required|in:active,hidden,out_of_stock',
            'image_file' => 'required|image|mimes:jpeg,png,jpg,webp|max:5120',
            'gallery_files.*' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'stock' => 'required|integer|min:0',
        ], [
            'sku.unique' => 'Mã SKU này đã tồn tại, vui lòng chọn mã khác.',
            'image_file.required' => 'Vui lòng tải lên ảnh đại diện cho sản phẩm.',
            'image_file.image' => 'File ảnh đại diện phải là định dạng hình ảnh.',
        ]);

        DB::beginTransaction();
        try {
            // Upload primary image via Laravel Storage
            $primaryPath = $request->file('image_file')->store('products', 'public');
            $primaryUrl = Storage::url($primaryPath);

            $product = Product::create([
                'category_id' => $request->category_id,
                'sku' => strtoupper($request->sku),
                'name' => $request->name,
                'slug' => Str::slug($request->name) . '-' . strtolower(Str::random(5)),
                'description' => $request->description,
                'price' => $request->price,
                'image' => $primaryUrl,
                'occasion' => $request->occasion,
                'color' => $request->color,
                'status' => $request->status,
            ]);

            // Create standard variant with stock
            ProductVariant::create([
                'product_id' => $product->id,
                'sku' => $product->sku . '-STD',
                'size' => $request->size_name ?? 'Tiêu chuẩn',
                'price' => $product->price,
                'stock' => (int)$request->stock,
            ]);

            // Handle optional multiple gallery images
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

            DB::commit();
            return redirect()->route('seller.products.index')->with('success', 'Thêm mẫu hoa mới vào gian hàng thành công!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Có lỗi xảy ra: ' . $e->getMessage());
        }
    }

    /**
     * Show form to edit product.
     */
    public function edit(int $id)
    {
        $this->authorizeProductManage();

        $product = Product::withTrashed()->with(['category', 'variants', 'images'])->findOrFail($id);
        $categories = Category::all();

        return view('seller.products.edit', compact('product', 'categories'));
    }

    /**
     * Update product details and handle image updates.
     */
    public function update(Request $request, int $id)
    {
        $this->authorizeProductManage();

        $product = Product::withTrashed()->findOrFail($id);

        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'description' => 'required|string',
            'occasion' => 'nullable|string|max:100',
            'color' => 'nullable|string|max:100',
            'status' => 'required|in:active,hidden,out_of_stock',
            'image_file' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'gallery_files.*' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'stock' => 'required|integer|min:0',
        ]);

        DB::beginTransaction();
        try {
            $data = [
                'category_id' => $request->category_id,
                'name' => $request->name,
                'description' => $request->description,
                'price' => $request->price,
                'occasion' => $request->occasion,
                'color' => $request->color,
                'status' => $request->status,
            ];

            // If new primary image uploaded
            if ($request->hasFile('image_file')) {
                $this->imageService->deleteProductImageSafely($product->image, $product->id);
                $path = $request->file('image_file')->store('products', 'public');
                $data['image'] = Storage::url($path);
            } elseif ($request->boolean('remove_primary_image')) {
                $this->imageService->deleteProductImageSafely($product->image, $product->id);
                $nextGallery = $product->images()->first();
                if ($nextGallery) {
                    $data['image'] = $nextGallery->image_url;
                    $nextGallery->delete();
                } else {
                    $data['image'] = null;
                }
            }

            $product->update($data);

            // Update default variant stock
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
                        'note' => 'Điều chỉnh tồn kho khi cập nhật sản phẩm (Seller)',
                        'transacted_at' => now(),
                    ]);
                    ActivityLogger::log('product.stock_adjust', 'Product', $product->id, $product->sku, ['stock' => $oldStock], ['stock' => $newStock], 'Cập nhật tồn kho từ trang sản phẩm');
                }
            } else {
                ProductVariant::create([
                    'product_id' => $product->id,
                    'sku' => $product->sku . '-STD',
                    'size' => 'Tiêu chuẩn',
                    'price' => $product->price,
                    'stock' => $newStock,
                ]);
            }

            // Append new gallery images if uploaded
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

            DB::commit();
            return redirect()->route('seller.products.index')->with('success', 'Cập nhật thông tin mẫu hoa thành công!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Có lỗi xảy ra: ' . $e->getMessage());
        }
    }

    /**
     * Soft delete product (Ẩn với người dùng, vẫn hiển thị với Người bán & Admin).
     */
    public function destroy(int $id)
    {
        $this->authorizeProductManage();

        $product = Product::findOrFail($id);
        $product->delete();

        return redirect()->route('seller.products.index')->with('success', 'Đã ẩn mẫu hoa "' . $product->name . '" khỏi người dùng (vẫn hiển thị cho Người bán và Admin)!');
    }

    /**
     * Restore soft-deleted product.
     */
    public function restore(Request $request, int $id)
    {
        $this->authorizeProductManage();

        $product = Product::onlyTrashed()->findOrFail($id);
        $product->restore();

        $route = $request->input('redirect_to') === 'index'
            ? 'seller.products.index'
            : 'seller.products.trash';

        return redirect()->route($route)->with('success', 'Đã khôi phục hiển thị mẫu hoa "' . $product->name . '" thành công!');
    }

    /**
     * Permanently delete product and delete files from storage.
     */
    public function forceDelete(Request $request, int $id)
    {
        $this->authorizeProductManage();

        $product = Product::onlyTrashed()->with('images')->findOrFail($id);

        // Delete primary and gallery images only if not referenced in historical orders
        $this->imageService->deleteProductImageSafely($product->image, $product->id);
        foreach ($product->images as $img) {
            $this->imageService->deleteProductImageSafely($img->image_url, $product->id, $img->id);
        }

        $product->forceDelete();

        $route = $request->input('redirect_to') === 'index'
            ? 'seller.products.index'
            : 'seller.products.trash';

        return redirect()->route($route)->with('success', 'Đã xóa vĩnh viễn mẫu hoa khỏi hệ thống!');
    }

    /**
     * Toggle product status (active/hidden) or restore if trashed.
     */
    public function toggleStatus(int $id)
    {
        $this->authorizeProductManage();

        $product = Product::withTrashed()->findOrFail($id);

        if ($product->trashed()) {
            $product->restore();
            $product->update(['status' => 'active']);
            return back()->with('success', 'Đã khôi phục và mở bán lại sản phẩm "' . $product->name . '" cho người dùng!');
        }

        $newStatus = $product->status === 'active' ? 'hidden' : 'active';
        $product->update(['status' => $newStatus]);

        return back()->with('success', 'Đã thay đổi trạng thái sản phẩm sang: ' . ($newStatus === 'active' ? 'Đang mở bán' : 'Tạm ẩn'));
    }

    /**
     * Delete a single gallery image of a product from Laravel Storage and DB.
     */
    public function deleteGalleryImage(int $id, int $imageId)
    {
        $this->authorizeProductManage();

        $product = Product::withTrashed()->findOrFail($id);
        $img = ProductImage::where('product_id', $product->id)->findOrFail($imageId);

        $this->imageService->deleteProductImageSafely($img->image_url, $product->id, $img->id);
        $img->delete();

        return back()->with('success', 'Đã xóa ảnh khỏi bộ sưu tập sản phẩm!');
    }

    /**
     * Promote a gallery image to be the primary product image.
     */
    public function setPrimaryImage(int $id, int $imageId)
    {
        $this->authorizeProductManage();

        $product = Product::withTrashed()->findOrFail($id);
        $img = ProductImage::where('product_id', $product->id)->findOrFail($imageId);

        $oldPrimary = $product->image;
        $product->update(['image' => $img->image_url]);

        if ($oldPrimary) {
            $img->update(['image_url' => $oldPrimary, 'is_primary' => false]);
        } else {
            $img->delete();
        }

        return back()->with('success', 'Đã đặt ảnh được chọn làm ảnh đại diện chính!');
    }
}
