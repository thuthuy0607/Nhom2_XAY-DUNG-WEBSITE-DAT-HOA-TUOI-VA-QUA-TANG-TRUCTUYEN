<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BannerController extends Controller
{
    /**
     * Display banners list.
     */
    public function index()
    {
        $banners = Banner::orderBy('sort_order', 'asc')->paginate(10);
        return view('admin.banners.index', compact('banners'));
    }

    /**
     * Store new banner with image upload via Laravel Storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'link' => 'nullable|string|max:500',
            'position' => 'required|in:hero,promo,popup',
            'sort_order' => 'required|integer|min:0',
            'image_file' => 'required|image|mimes:jpeg,png,jpg,webp|max:5120',
        ]);

        $path = $request->file('image_file')->store('banners', 'public');
        $imageUrl = Storage::url($path);

        Banner::create([
            'title' => $request->title,
            'subtitle' => $request->subtitle,
            'link' => $request->link ?? '/#products-section',
            'position' => $request->position,
            'sort_order' => (int)$request->sort_order,
            'image' => $imageUrl,
            'is_active' => true,
        ]);

        return back()->with('success', 'Thêm banner chiến dịch mới thành công!');
    }

    /**
     * Toggle banner active status.
     */
    public function toggle(int $id)
    {
        $banner = Banner::findOrFail($id);
        $banner->update(['is_active' => !$banner->is_active]);

        return back()->with('success', 'Đã cập nhật trạng thái hiển thị banner!');
    }

    /**
     * Delete banner.
     */
    public function destroy(int $id)
    {
        $banner = Banner::findOrFail($id);
        if ($banner->image && str_starts_with($banner->image, '/storage/')) {
            Storage::disk('public')->delete(str_replace('/storage/', '', $banner->image));
        }
        $banner->delete();

        return back()->with('success', 'Đã xóa banner thành công!');
    }
}
