<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    /**
     * Display categories list.
     */
    public function index()
    {
        $categories = Category::withCount(['products' => fn ($q) => $q->withTrashed()])->orderBy('name', 'asc')->get();
        $trashedCount = Category::onlyTrashed()->count();

        return view('admin.categories.index', compact('categories', 'trashedCount'));
    }

    /**
     * Store new category.
     */
    public function store(Request $request)
    {
        $request->validate([
            'category_code' => 'required|string|max:50|unique:categories,category_code',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image_file' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
        ]);

        $imageUrl = null;
        if ($request->hasFile('image_file')) {
            $path = $request->file('image_file')->store('categories', 'public');
            $imageUrl = '/storage/' . $path;
        }

        Category::create([
            'category_code' => strtoupper($request->category_code),
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'description' => $request->description,
            'image' => $imageUrl,
            'status' => 'active',
        ]);

        return back()->with('success', 'Thêm danh mục hoa mới thành công!');
    }

    /**
     * Update or replace category image.
     */
    public function updateImage(Request $request, int $id)
    {
        $request->validate([
            'image_file' => 'required|image|mimes:jpeg,png,jpg,webp|max:5120',
        ]);

        $category = Category::findOrFail($id);
        if ($category->image && str_starts_with($category->image, '/storage/')) {
            Storage::disk('public')->delete(str_replace('/storage/', '', $category->image));
        }

        $path = $request->file('image_file')->store('categories', 'public');
        $category->update(['image' => '/storage/' . $path]);

        return back()->with('success', 'Đã cập nhật ảnh danh mục "' . $category->name . '"!');
    }

    /**
     * Soft delete category.
     */
    public function destroy(int $id)
    {
        $category = Category::findOrFail($id);
        $category->delete();

        return back()->with('success', 'Đã chuyển danh mục vào thùng rác!');
    }

    /**
     * Restore category.
     */
    public function restore(int $id)
    {
        $category = Category::onlyTrashed()->findOrFail($id);
        $category->restore();

        return back()->with('success', 'Đã khôi phục danh mục thành công!');
    }
}
