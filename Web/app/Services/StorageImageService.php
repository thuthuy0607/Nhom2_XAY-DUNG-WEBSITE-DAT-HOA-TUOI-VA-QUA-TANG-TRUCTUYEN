<?php

namespace App\Services;

use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class StorageImageService
{
    /**
     * Safely delete a local product image from public storage only when it is not
     * referenced by any historical order snapshot or another product/gallery record.
     */
    public function deleteProductImageSafely(?string $imageUrl, ?int $ignoreProductId = null, ?int $ignoreGalleryImageId = null): bool
    {
        if (!$imageUrl || !str_starts_with($imageUrl, '/storage/')) {
            return false;
        }

        // Preserve historical order snapshots at all costs
        if (OrderItem::where('product_image', $imageUrl)->exists()) {
            return false;
        }

        $usedByOtherProduct = Product::withTrashed()
            ->when($ignoreProductId, fn ($q) => $q->where('id', '!=', $ignoreProductId))
            ->where('image', $imageUrl)
            ->exists();

        if ($usedByOtherProduct) {
            return false;
        }

        $usedByGallery = ProductImage::query()
            ->when($ignoreGalleryImageId, fn ($q) => $q->where('id', '!=', $ignoreGalleryImageId))
            ->when($ignoreProductId, fn ($q) => $q->where('product_id', '!=', $ignoreProductId))
            ->where('image_url', $imageUrl)
            ->exists();

        if ($usedByGallery) {
            return false;
        }

        $relativePath = Str::after($imageUrl, '/storage/');
        if ($relativePath !== '' && Storage::disk('public')->exists($relativePath)) {
            return Storage::disk('public')->delete($relativePath);
        }

        return false;
    }

    /**
     * Safely delete an old user avatar stored under /storage/avatars/.
     */
    public function deleteUserAvatarSafely(?string $avatarUrl): bool
    {
        if (!$avatarUrl || !str_starts_with($avatarUrl, '/storage/avatars/')) {
            return false;
        }

        $relativePath = Str::after($avatarUrl, '/storage/');
        if ($relativePath !== '' && Storage::disk('public')->exists($relativePath)) {
            return Storage::disk('public')->delete($relativePath);
        }

        return false;
    }
}
