<?php

namespace App\Services;

use App\Models\Category;
use App\Models\InventoryTransaction;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class InventoryQueryService
{
    public function filterVariants(Request $request): Builder
    {
        $query = ProductVariant::with(['product.category']);

        if ($request->filled('keyword')) {
            $kw = trim($request->keyword);
            $query->where(function ($q) use ($kw) {
                $q->where('sku', 'like', "%{$kw}%")
                    ->orWhereHas('product', fn ($pq) => $pq->withTrashed()
                        ->where('name', 'like', "%{$kw}%")
                        ->orWhere('sku', 'like', "%{$kw}%"));
            });
        }

        if ($request->filled('category_id')) {
            $categoryId = $request->category_id;
            $query->whereHas('product', fn ($pq) => $pq->withTrashed()->where('category_id', $categoryId));
        }

        if ($request->filled('quality_status')) {
            $query->where('quality_status', $request->quality_status);
        }

        if ($request->filled('stock_status')) {
            match ($request->stock_status) {
                'in_stock' => $query->where('stock', '>=', 10),
                'low_stock' => $query->where('stock', '>', 0)->where('stock', '<', 10),
                'out_of_stock' => $query->where('stock', '<=', 0),
                default => null,
            };
        } elseif ($request->boolean('low_stock')) {
            $query->where('stock', '<', 10);
        }

        return $query;
    }

    public function inventorySummary(): array
    {
        return [
            'total_skus' => ProductVariant::count(),
            'total_physical' => (int) ProductVariant::sum('stock') + (int) ProductVariant::sum('reserved_stock'),
            'total_reserved' => (int) ProductVariant::sum('reserved_stock'),
            'total_available' => (int) ProductVariant::sum('stock'),
            'total_damaged' => (int) ProductVariant::sum('damaged_stock'),
            'low_stock_count' => ProductVariant::where('stock', '>', 0)->where('stock', '<', 10)->count(),
            'out_of_stock_count' => ProductVariant::where('stock', '<=', 0)->count(),
        ];
    }

    public function categories()
    {
        return Category::orderBy('name')->get();
    }

    public function filterTransactions(Request $request): Builder
    {
        $query = InventoryTransaction::with(['product', 'variant', 'actor', 'approver']);

        if ($request->filled('from_date')) {
            $query->whereDate('transacted_at', '>=', $request->from_date);
        }

        if ($request->filled('to_date')) {
            $query->whereDate('transacted_at', '<=', $request->to_date);
        }

        if ($request->filled('actor_id')) {
            $query->where('actor_id', $request->actor_id);
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('sku')) {
            $sku = trim($request->sku);
            $query->where(function ($q) use ($sku) {
                $q->where('product_sku', 'like', "%{$sku}%")
                    ->orWhere('product_name', 'like', "%{$sku}%");
            });
        }

        if ($request->filled('reference_code')) {
            $ref = trim($request->reference_code);
            $query->where(function ($q) use ($ref) {
                $q->where('reference_code', 'like', "%{$ref}%")
                    ->orWhere('transaction_code', 'like', "%{$ref}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        return $query->orderByDesc('transacted_at')->orderByDesc('id');
    }

    public function staffActors()
    {
        return User::with('role')
            ->whereHas('role', fn ($q) => $q->whereIn('slug', ['admin', 'warehouse']))
            ->orderBy('full_name')
            ->get();
    }

    public function exportInventoryCsv(Request $request): StreamedResponse
    {
        $variants = $this->filterVariants($request)->orderBy('sku')->get();
        $filename = 'bao-cao-ton-kho-' . now()->format('Ymd-His') . '.csv';

        return response()->streamDownload(function () use ($variants) {
            $handle = fopen('php://output', 'w');
            // UTF-8 BOM for Excel compatibility
            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, [
                'Mã SP (SKU)',
                'Tên sản phẩm',
                'Size',
                'Danh mục',
                'Tồn kho vật lý',
                'Đã đặt / Chờ xuất',
                'Có thể bán',
                'Hư hỏng / Hết hạn',
                'Trạng thái tồn',
                'Chất lượng',
                'Giá vốn (VNĐ)',
                'Giá bán (VNĐ)',
            ]);

            foreach ($variants as $v) {
                $statusText = $v->stock <= 0 ? 'Hết hàng' : ($v->stock < 10 ? 'Sắp hết' : 'Còn hàng');
                fputcsv($handle, [
                    $v->sku,
                    $v->product?->name ?? $v->sku,
                    $v->size,
                    $v->product?->category?->name ?? '-',
                    $v->physical_stock,
                    $v->reserved_stock,
                    $v->stock,
                    $v->damaged_stock,
                    $statusText,
                    $v->quality_status ?? 'good',
                    (float) $v->cost_price,
                    (float) $v->price,
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
