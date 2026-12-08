<?php

namespace App\Services;

use App\Models\InventoryTransaction;
use App\Models\Notification;
use App\Models\Order;
use App\Models\OrderAssignment;
use App\Models\OrderStatusHistory;
use App\Models\ProductVariant;
use App\Models\StockAudit;
use App\Models\StockExport;
use App\Models\StockImport;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class WarehouseReceiptService
{
    public function createImport(User $actor, array $data, array $items): StockImport
    {
        return DB::transaction(function () use ($actor, $data, $items) {
            if (empty($items)) {
                throw new \RuntimeException('Phiếu nhập kho phải có ít nhất một sản phẩm.');
            }

            $importType = $data['import_type'] ?? StockImport::TYPE_SUPPLIER;
            $order = !empty($data['order_id']) ? Order::lockForUpdate()->findOrFail($data['order_id']) : null;

            if ($importType === StockImport::TYPE_ORDER_RETURN) {
                if (!$order) {
                    throw new \RuntimeException('Phiếu nhập hoàn kho phải gắn với mã đơn hàng.');
                }
                if ($order->return_status === 'returned_verified') {
                    throw new \RuntimeException('Đơn hàng này đã được kiểm tra và nhập hoàn kho trước đó.');
                }
            }

            $totalAmount = 0;
            $preparedItems = [];

            foreach ($items as $row) {
                $qty = (int) ($row['quantity'] ?? 0);
                $unitCost = (float) ($row['unit_cost'] ?? 0);
                if ($qty <= 0) {
                    throw new \RuntimeException('Số lượng nhập phải lớn hơn 0.');
                }
                if ($unitCost < 0) {
                    throw new \RuntimeException('Đơn giá nhập không được âm.');
                }

                $variant = ProductVariant::with('product')->findOrFail($row['variant_id']);
                $lineSubtotal = $qty * $unitCost;
                $totalAmount += $lineSubtotal;

                $preparedItems[] = [
                    'product_id' => $variant->product_id,
                    'variant_id' => $variant->id,
                    'product_sku' => $variant->sku,
                    'product_name' => $variant->product?->name ?? $variant->sku,
                    'quantity' => $qty,
                    'unit' => $row['unit'] ?? 'Bó',
                    'unit_cost' => $unitCost,
                    'subtotal' => $lineSubtotal,
                    'condition_status' => $row['condition_status'] ?? 'good',
                    'note' => $row['note'] ?? null,
                ];
            }

            $status = !empty($data['save_as_draft']) ? StockImport::STATUS_DRAFT : StockImport::STATUS_PENDING;

            $import = StockImport::create([
                'code' => StockImport::generateCode(),
                'import_type' => $importType,
                'supplier_id' => $data['supplier_id'] ?? null,
                'order_id' => $order?->id,
                'imported_at' => $data['imported_at'] ?? now(),
                'total_amount' => $totalAmount,
                'status' => $status,
                'created_by' => $actor->id,
                'received_by' => $data['received_by'] ?? $actor->id,
                'document_ref' => $data['document_ref'] ?? null,
                'document_image' => $data['document_image'] ?? null,
                'reason' => $data['reason'] ?? null,
                'note' => $data['note'] ?? null,
            ]);

            foreach ($preparedItems as $itemData) {
                $import->items()->create($itemData);
            }

            ActivityLogger::log(
                'stock_import.create',
                'StockImport',
                $import->id,
                $import->code,
                null,
                [
                    'import_type' => $import->import_type,
                    'supplier_id' => $import->supplier_id,
                    'order_id' => $import->order_id,
                    'total_amount' => (float) $import->total_amount,
                    'status' => $import->status,
                    'items_count' => count($preparedItems),
                ],
                $data['reason'] ?? $data['note'] ?? 'Lập phiếu nhập kho'
            );

            return $import->load('items.variant.product', 'supplier', 'order');
        });
    }

    public function submitImport(User $actor, int $importId): StockImport
    {
        return DB::transaction(function () use ($actor, $importId) {
            $import = StockImport::where('id', $importId)->lockForUpdate()->firstOrFail();

            if ($import->status !== StockImport::STATUS_DRAFT) {
                throw new \RuntimeException('Chỉ có thể gửi duyệt phiếu nhập đang ở trạng thái Nháp.');
            }

            $import->update(['status' => StockImport::STATUS_PENDING]);

            ActivityLogger::log(
                'stock_import.submit',
                'StockImport',
                $import->id,
                $import->code,
                ['status' => StockImport::STATUS_DRAFT],
                ['status' => StockImport::STATUS_PENDING],
                'Gửi phiếu nhập kho chờ xác nhận'
            );

            return $import;
        });
    }

    public function cancelImport(User $actor, int $importId, ?string $reason = null): StockImport
    {
        return DB::transaction(function () use ($actor, $importId, $reason) {
            $import = StockImport::where('id', $importId)->lockForUpdate()->firstOrFail();

            if (!in_array($import->status, [StockImport::STATUS_DRAFT, StockImport::STATUS_PENDING], true)) {
                throw new \RuntimeException('Không thể hủy phiếu nhập kho đã được duyệt hoặc hoàn thành.');
            }

            $before = ['status' => $import->status];
            $import->update([
                'status' => StockImport::STATUS_CANCELLED,
                'cancelled_by' => $actor->id,
                'cancelled_at' => now(),
                'reject_reason' => $reason ?: 'Hủy phiếu nhập kho',
            ]);

            ActivityLogger::log(
                'stock_import.cancel',
                'StockImport',
                $import->id,
                $import->code,
                $before,
                ['status' => StockImport::STATUS_CANCELLED],
                $reason ?: 'Hủy phiếu nhập kho'
            );

            return $import;
        });
    }

    public function approveImport(User $approver, int $importId, ?string $reason = null): StockImport
    {
        return DB::transaction(function () use ($approver, $importId, $reason) {
            $import = StockImport::where('id', $importId)->lockForUpdate()->firstOrFail();

            if ($import->status !== StockImport::STATUS_PENDING) {
                throw new \RuntimeException('Phiếu nhập kho đã được xử lý trước đó, không thể duyệt hai lần.');
            }

            if ($import->created_by === $approver->id && !$approver->isAdmin()) {
                throw new \RuntimeException('Không được phép tự duyệt phiếu nhập kho do chính mình lập.');
            }

            $before = ['status' => $import->status, 'approved_by' => $import->approved_by];

            $import->update([
                'status' => StockImport::STATUS_APPROVED,
                'approved_by' => $approver->id,
                'approved_at' => now(),
            ]);

            ActivityLogger::log(
                'stock_import.approve',
                'StockImport',
                $import->id,
                $import->code,
                $before,
                ['status' => $import->status, 'approved_by' => $approver->id],
                $reason ?? 'Phê duyệt phiếu nhập kho'
            );

            return $import;
        });
    }

    public function rejectImport(User $approver, int $importId, string $reason): StockImport
    {
        return DB::transaction(function () use ($approver, $importId, $reason) {
            $import = StockImport::where('id', $importId)->lockForUpdate()->firstOrFail();

            if ($import->status !== StockImport::STATUS_PENDING) {
                throw new \RuntimeException('Chỉ có thể từ chối phiếu nhập kho đang chờ duyệt.');
            }

            $before = ['status' => $import->status];
            $import->update([
                'status' => StockImport::STATUS_REJECTED,
                'approved_by' => $approver->id,
                'approved_at' => now(),
                'reject_reason' => $reason,
            ]);

            ActivityLogger::log(
                'stock_import.reject',
                'StockImport',
                $import->id,
                $import->code,
                $before,
                ['status' => $import->status, 'reject_reason' => $reason],
                $reason
            );

            return $import;
        });
    }

    public function completeImport(User $receiver, int $importId, ?string $note = null): StockImport
    {
        return DB::transaction(function () use ($receiver, $importId, $note) {
            $import = StockImport::with(['items', 'approver'])->where('id', $importId)->lockForUpdate()->firstOrFail();

            if ($import->status === StockImport::STATUS_COMPLETED) {
                throw new \RuntimeException('Phiếu nhập kho này đã hoàn tất xác nhận trước đó.');
            }

            if ($import->status !== StockImport::STATUS_APPROVED) {
                throw new \RuntimeException('Phiếu nhập kho phải được Quản lý duyệt trước khi xác nhận nhập hàng.');
            }

            $stockChanges = [];
            $txType = $import->import_type === StockImport::TYPE_ORDER_RETURN
                ? InventoryTransaction::TYPE_RETURN_IMPORT
                : InventoryTransaction::TYPE_IMPORT;

            foreach ($import->items as $item) {
                $variant = ProductVariant::with('product')->where('id', $item->variant_id)->lockForUpdate()->firstOrFail();
                $beforeStock = (int) $variant->stock;
                $beforeReserved = (int) $variant->reserved_stock;
                $beforeVariant = [
                    'stock' => $beforeStock,
                    'damaged_stock' => $variant->damaged_stock,
                    'cost_price' => (float) $variant->cost_price,
                ];

                if ($item->condition_status === 'good') {
                    $variant->stock += $item->quantity;
                    if ($import->import_type === StockImport::TYPE_SUPPLIER && (float) $item->unit_cost > 0) {
                        $variant->cost_price = $item->unit_cost;
                    }
                } else {
                    $variant->damaged_stock += $item->quantity;
                    $variant->quality_status = $item->condition_status;
                }

                $variant->save();

                InventoryTransaction::create([
                    'transaction_code' => InventoryTransaction::generateCode($txType),
                    'type' => $txType,
                    'product_id' => $variant->product_id,
                    'variant_id' => $variant->id,
                    'product_sku' => $item->product_sku ?: $variant->sku,
                    'product_name' => $item->product_name ?: ($variant->product?->name ?? $variant->sku),
                    'variant_size' => $variant->size,
                    'quantity_change' => $item->condition_status === 'good' ? (int) $item->quantity : 0,
                    'before_quantity' => $beforeStock,
                    'after_quantity' => (int) $variant->stock,
                    'before_reserved' => $beforeReserved,
                    'after_reserved' => (int) $variant->reserved_stock,
                    'unit' => $item->unit ?: 'Bó',
                    'unit_cost' => (float) $item->unit_cost,
                    'reference_type' => 'StockImport',
                    'reference_id' => $import->id,
                    'reference_code' => $import->code,
                    'status' => 'completed',
                    'actor_id' => $receiver->id,
                    'actor_name' => $receiver->full_name,
                    'approver_id' => $import->approved_by,
                    'approver_name' => $import->approver?->full_name,
                    'note' => $item->condition_status === 'good'
                        ? ($note ?: $import->reason ?: 'Hoàn tất nhập kho')
                        : "Nhập hàng tình trạng [{$item->condition_status}] (+{$item->quantity} vào kho hư hỏng)",
                    'transacted_at' => now(),
                ]);

                $stockChanges[$variant->sku] = [
                    'before' => $beforeVariant,
                    'after' => [
                        'stock' => $variant->stock,
                        'damaged_stock' => $variant->damaged_stock,
                        'cost_price' => (float) $variant->cost_price,
                    ],
                    'condition' => $item->condition_status,
                ];
            }

            $import->update([
                'status' => StockImport::STATUS_COMPLETED,
                'received_by' => $receiver->id,
                'completed_at' => now(),
                'note' => $note ?: $import->note,
            ]);

            if ($import->import_type === StockImport::TYPE_ORDER_RETURN && $import->order_id) {
                $order = Order::where('id', $import->order_id)->lockForUpdate()->first();
                if ($order) {
                    $order->update([
                        'return_status' => 'returned_verified',
                        'delivery_status' => Order::DELIVERY_RETURNED,
                    ]);

                    OrderStatusHistory::create([
                        'order_id' => $order->id,
                        'old_status' => $order->status,
                        'new_status' => $order->status,
                        'changed_by' => $receiver->id,
                        'note' => "Kho đã kiểm tra và nhập hoàn hàng theo phiếu {$import->code}.",
                    ]);
                }
            }

            ActivityLogger::log(
                'stock_import.complete',
                'StockImport',
                $import->id,
                $import->code,
                ['status' => StockImport::STATUS_APPROVED],
                ['status' => StockImport::STATUS_COMPLETED, 'stock_changes' => $stockChanges],
                $note ?? 'Xác nhận đã nhập hàng vào kho'
            );

            return $import;
        });
    }

    public function createExport(User $actor, array $data, array $items): StockExport
    {
        return DB::transaction(function () use ($actor, $data, $items) {
            if (empty($items)) {
                throw new \RuntimeException('Phiếu xuất kho phải có ít nhất một sản phẩm.');
            }

            $exportType = $data['export_type'] ?? StockExport::TYPE_ORDER;
            $order = !empty($data['order_id']) ? Order::lockForUpdate()->findOrFail($data['order_id']) : null;

            if ($exportType === StockExport::TYPE_ORDER) {
                if (!$order) {
                    throw new \RuntimeException('Phiếu xuất giao khách phải gắn với mã đơn hàng.');
                }
                if ($order->stock_exported) {
                    throw new \RuntimeException("Đơn hàng {$order->order_code} đã được xuất kho trước đó.");
                }
                if ($order->status === Order::STATUS_CANCELLED) {
                    throw new \RuntimeException("Đơn hàng {$order->order_code} đã bị hủy, không thể lập phiếu xuất.");
                }
                $hasActiveExport = StockExport::where('order_id', $order->id)
                    ->whereIn('status', [StockExport::STATUS_DRAFT, StockExport::STATUS_PENDING, StockExport::STATUS_APPROVED, StockExport::STATUS_COMPLETED])
                    ->exists();
                if ($hasActiveExport) {
                    throw new \RuntimeException("Đơn hàng {$order->order_code} đã có phiếu xuất kho đang xử lý hoặc hoàn tất.");
                }
            }

            $preparedItems = [];
            foreach ($items as $row) {
                $qty = (int) ($row['quantity'] ?? 0);
                if ($qty <= 0) {
                    throw new \RuntimeException('Số lượng xuất phải lớn hơn 0.');
                }

                $variant = ProductVariant::with('product')->where('id', $row['variant_id'])->lockForUpdate()->firstOrFail();

                if ($order && $order->stock_reserved) {
                    if ($variant->physical_stock < $qty) {
                        throw new \RuntimeException("Sản phẩm {$variant->sku} không đủ hàng thực tế trong kho (hiện còn {$variant->physical_stock}).");
                    }
                } elseif ($variant->stock < $qty) {
                    throw new \RuntimeException("Sản phẩm {$variant->sku} không đủ tồn kho khả dụng (hiện còn {$variant->stock}).");
                }

                $preparedItems[] = [
                    'product_id' => $variant->product_id,
                    'variant_id' => $variant->id,
                    'product_sku' => $variant->sku,
                    'product_name' => $variant->product?->name ?? $variant->sku,
                    'quantity' => $qty,
                    'unit' => $row['unit'] ?? 'Bó',
                    'note' => $row['note'] ?? null,
                ];
            }

            $shipperId = $data['shipper_id'] ?? $order?->shipper_id;
            $status = !empty($data['save_as_draft']) ? StockExport::STATUS_DRAFT : StockExport::STATUS_PENDING;

            $export = StockExport::create([
                'code' => StockExport::generateCode(),
                'export_type' => $exportType,
                'export_reason' => $data['export_reason'] ?? null,
                'order_id' => $order?->id,
                'exported_at' => $data['exported_at'] ?? now(),
                'status' => $status,
                'created_by' => $actor->id,
                'shipper_id' => $shipperId,
                'recipient_department' => $data['recipient_department'] ?? null,
                'note' => $data['note'] ?? null,
            ]);

            foreach ($preparedItems as $itemData) {
                $export->items()->create($itemData);
            }

            if ($order) {
                $order->update([
                    'warehouse_user_id' => $actor->id,
                    'shipper_id' => $shipperId ?: $order->shipper_id,
                ]);
            }

            ActivityLogger::log(
                'stock_export.create',
                'StockExport',
                $export->id,
                $export->code,
                null,
                [
                    'export_type' => $export->export_type,
                    'order_code' => $order?->order_code,
                    'shipper_id' => $shipperId,
                    'status' => $export->status,
                    'items_count' => count($preparedItems),
                ],
                $data['export_reason'] ?? $data['note'] ?? 'Lập phiếu xuất kho'
            );

            return $export->load('items.variant.product', 'order', 'shipper');
        });
    }

    public function submitExport(User $actor, int $exportId): StockExport
    {
        return DB::transaction(function () use ($actor, $exportId) {
            $export = StockExport::where('id', $exportId)->lockForUpdate()->firstOrFail();

            if ($export->status !== StockExport::STATUS_DRAFT) {
                throw new \RuntimeException('Chỉ có thể gửi duyệt phiếu xuất đang ở trạng thái Nháp.');
            }

            $export->update(['status' => StockExport::STATUS_PENDING]);

            ActivityLogger::log(
                'stock_export.submit',
                'StockExport',
                $export->id,
                $export->code,
                ['status' => StockExport::STATUS_DRAFT],
                ['status' => StockExport::STATUS_PENDING],
                'Gửi phiếu xuất kho chờ xác nhận'
            );

            return $export;
        });
    }

    public function cancelExport(User $actor, int $exportId, ?string $reason = null): StockExport
    {
        return DB::transaction(function () use ($actor, $exportId, $reason) {
            $export = StockExport::where('id', $exportId)->lockForUpdate()->firstOrFail();

            if (!in_array($export->status, [StockExport::STATUS_DRAFT, StockExport::STATUS_PENDING], true)) {
                throw new \RuntimeException('Không thể hủy phiếu xuất kho đã được duyệt hoặc đã xuất hàng.');
            }

            $before = ['status' => $export->status];
            $export->update([
                'status' => StockExport::STATUS_CANCELLED,
                'cancelled_by' => $actor->id,
                'cancelled_at' => now(),
                'reject_reason' => $reason ?: 'Hủy phiếu xuất kho',
            ]);

            ActivityLogger::log(
                'stock_export.cancel',
                'StockExport',
                $export->id,
                $export->code,
                $before,
                ['status' => StockExport::STATUS_CANCELLED],
                $reason ?: 'Hủy phiếu xuất kho'
            );

            return $export;
        });
    }

    public function approveExport(User $approver, int $exportId, ?int $shipperId = null, ?string $reason = null): StockExport
    {
        return DB::transaction(function () use ($approver, $exportId, $shipperId, $reason) {
            $export = StockExport::where('id', $exportId)->lockForUpdate()->firstOrFail();

            if ($export->status !== StockExport::STATUS_PENDING) {
                throw new \RuntimeException('Phiếu xuất kho đã được xử lý trước đó, không thể duyệt hai lần.');
            }

            if ($export->created_by === $approver->id && !$approver->isAdmin()) {
                throw new \RuntimeException('Không được phép tự duyệt phiếu xuất kho do chính mình lập.');
            }

            $before = ['status' => $export->status, 'shipper_id' => $export->shipper_id];
            $finalShipperId = $shipperId ?: $export->shipper_id;

            $export->update([
                'status' => StockExport::STATUS_APPROVED,
                'approved_by' => $approver->id,
                'approved_at' => now(),
                'shipper_id' => $finalShipperId,
            ]);

            if ($export->order_id && $finalShipperId) {
                $order = Order::find($export->order_id);
                if ($order && (int) $order->shipper_id !== (int) $finalShipperId) {
                    $order->update(['shipper_id' => $finalShipperId]);
                    OrderAssignment::create([
                        'order_id' => $order->id,
                        'role_type' => 'shipper',
                        'assigned_to' => $finalShipperId,
                        'assigned_by' => $approver->id,
                        'status' => 'assigned',
                        'note' => "Phân công shipper khi duyệt phiếu xuất {$export->code}",
                        'assigned_at' => now(),
                    ]);
                }
            }

            ActivityLogger::log(
                'stock_export.approve',
                'StockExport',
                $export->id,
                $export->code,
                $before,
                ['status' => $export->status, 'approved_by' => $approver->id, 'shipper_id' => $finalShipperId],
                $reason ?? 'Phê duyệt phiếu xuất kho'
            );

            return $export;
        });
    }

    public function rejectExport(User $approver, int $exportId, string $reason): StockExport
    {
        return DB::transaction(function () use ($approver, $exportId, $reason) {
            $export = StockExport::where('id', $exportId)->lockForUpdate()->firstOrFail();

            if ($export->status !== StockExport::STATUS_PENDING) {
                throw new \RuntimeException('Chỉ có thể từ chối phiếu xuất kho đang chờ duyệt.');
            }

            $before = ['status' => $export->status];
            $export->update([
                'status' => StockExport::STATUS_REJECTED,
                'approved_by' => $approver->id,
                'approved_at' => now(),
                'reject_reason' => $reason,
            ]);

            ActivityLogger::log(
                'stock_export.reject',
                'StockExport',
                $export->id,
                $export->code,
                $before,
                ['status' => $export->status, 'reject_reason' => $reason],
                $reason
            );

            return $export;
        });
    }

    public function completeExport(User $exporter, int $exportId, ?int $shipperId = null, ?string $note = null): StockExport
    {
        return DB::transaction(function () use ($exporter, $exportId, $shipperId, $note) {
            $export = StockExport::with(['items', 'order', 'approver'])->where('id', $exportId)->lockForUpdate()->firstOrFail();

            if ($export->status === StockExport::STATUS_COMPLETED) {
                throw new \RuntimeException('Phiếu xuất kho này đã hoàn tất xuất hàng trước đó.');
            }

            if ($export->status !== StockExport::STATUS_APPROVED) {
                throw new \RuntimeException('Phiếu xuất kho phải được Quản lý duyệt trước khi xác nhận xuất hàng.');
            }

            $order = $export->order_id ? Order::where('id', $export->order_id)->lockForUpdate()->first() : null;
            if ($order && $order->stock_exported) {
                throw new \RuntimeException("Đơn hàng {$order->order_code} đã được xuất kho trước đó.");
            }
            $finalShipperId = $shipperId ?: $export->shipper_id ?: $order?->shipper_id;

            $stockChanges = [];
            foreach ($export->items as $item) {
                $variant = ProductVariant::with('product')->where('id', $item->variant_id)->lockForUpdate()->firstOrFail();
                $beforeStock = (int) $variant->stock;
                $beforeReserved = (int) $variant->reserved_stock;
                $beforeVariant = [
                    'stock' => $beforeStock,
                    'reserved_stock' => $beforeReserved,
                ];

                if ($order && $order->stock_reserved) {
                    $consumeReserved = min($variant->reserved_stock, $item->quantity);
                    $remainder = $item->quantity - $consumeReserved;

                    if ($remainder > 0 && $variant->stock < $remainder) {
                        throw new \RuntimeException("Không thể xuất kho: {$variant->sku} thiếu tồn kho khả dụng (còn {$variant->stock}).");
                    }

                    $variant->reserved_stock -= $consumeReserved;
                    $variant->stock -= $remainder;
                } else {
                    if ($variant->stock < $item->quantity) {
                        throw new \RuntimeException("Không thể xuất kho: tồn kho {$variant->sku} không đủ (còn {$variant->stock}, cần {$item->quantity}).");
                    }
                    $variant->stock -= $item->quantity;
                }

                if ($variant->stock < 0 || $variant->reserved_stock < 0) {
                    throw new \RuntimeException("Không cho phép tồn kho âm cho {$variant->sku}.");
                }

                $variant->save();

                InventoryTransaction::create([
                    'transaction_code' => InventoryTransaction::generateCode(InventoryTransaction::TYPE_EXPORT),
                    'type' => InventoryTransaction::TYPE_EXPORT,
                    'product_id' => $variant->product_id,
                    'variant_id' => $variant->id,
                    'product_sku' => $item->product_sku ?: $variant->sku,
                    'product_name' => $item->product_name ?: ($variant->product?->name ?? $variant->sku),
                    'variant_size' => $variant->size,
                    'quantity_change' => -1 * (int) $item->quantity,
                    'before_quantity' => $beforeStock,
                    'after_quantity' => (int) $variant->stock,
                    'before_reserved' => $beforeReserved,
                    'after_reserved' => (int) $variant->reserved_stock,
                    'unit' => $item->unit ?: 'Bó',
                    'unit_cost' => (float) $variant->cost_price,
                    'reference_type' => 'StockExport',
                    'reference_id' => $export->id,
                    'reference_code' => $export->code,
                    'status' => 'completed',
                    'actor_id' => $exporter->id,
                    'actor_name' => $exporter->full_name,
                    'approver_id' => $export->approved_by,
                    'approver_name' => $export->approver?->full_name,
                    'note' => $note ?: $export->export_reason ?: ($order ? "Xuất giao đơn #{$order->order_code}" : 'Xuất kho'),
                    'transacted_at' => now(),
                ]);

                $stockChanges[$variant->sku] = [
                    'before' => $beforeVariant,
                    'after' => [
                        'stock' => $variant->stock,
                        'reserved_stock' => $variant->reserved_stock,
                    ],
                ];
            }

            $export->update([
                'status' => StockExport::STATUS_COMPLETED,
                'exported_by' => $exporter->id,
                'exported_at' => now(),
                'completed_at' => now(),
                'shipper_id' => $finalShipperId,
                'note' => $note ?: $export->note,
            ]);

            if ($order) {
                $oldStatus = $order->status;
                $order->update([
                    'warehouse_user_id' => $exporter->id,
                    'shipper_id' => $finalShipperId ?: $order->shipper_id,
                    'stock_exported' => true,
                    'status' => Order::STATUS_READY_TO_SHIP,
                    'delivery_status' => Order::DELIVERY_WAITING_PICKUP,
                ]);

                OrderAssignment::create([
                    'order_id' => $order->id,
                    'role_type' => 'warehouse',
                    'assigned_to' => $exporter->id,
                    'assigned_by' => $export->approved_by ?: $exporter->id,
                    'status' => 'completed',
                    'note' => "Xuất kho hoàn tất theo phiếu {$export->code}",
                    'assigned_at' => now(),
                ]);

                OrderStatusHistory::create([
                    'order_id' => $order->id,
                    'old_status' => $oldStatus,
                    'new_status' => Order::STATUS_READY_TO_SHIP,
                    'changed_by' => $exporter->id,
                    'note' => "Kho đã xuất hàng theo phiếu {$export->code}. Sẵn sàng bàn giao cho Shipper.",
                ]);

                if ($finalShipperId) {
                    Notification::create([
                        'user_id' => $finalShipperId,
                        'title' => 'Có đơn hoa mới cần giao: ' . $order->order_code,
                        'content' => "Kho đã xuất xong đơn {$order->order_code} ({$export->code}). Vui lòng xác nhận nhận hàng tại kho.",
                    ]);
                }
            }

            ActivityLogger::log(
                'stock_export.complete',
                'StockExport',
                $export->id,
                $export->code,
                ['status' => StockExport::STATUS_APPROVED],
                [
                    'status' => StockExport::STATUS_COMPLETED,
                    'order_code' => $order?->order_code,
                    'shipper_id' => $finalShipperId,
                    'stock_changes' => $stockChanges,
                ],
                $note ?? 'Xác nhận xuất hàng khỏi kho'
            );

            return $export;
        });
    }

    public function createAudit(User $actor, array $data, array $items): StockAudit
    {
        return DB::transaction(function () use ($actor, $data, $items) {
            if (empty($items)) {
                throw new \RuntimeException('Phiếu kiểm kê phải có ít nhất một sản phẩm.');
            }

            $prepared = [];
            foreach ($items as $row) {
                $actualQty = (int) ($row['actual_quantity'] ?? -1);
                if ($actualQty < 0) {
                    throw new \RuntimeException('Số lượng thực tế kiểm kê không được âm.');
                }

                $variant = ProductVariant::with('product')->findOrFail($row['variant_id']);
                $systemQty = (int) $variant->stock;
                $difference = $actualQty - $systemQty;

                $prepared[] = [
                    'product_id' => $variant->product_id,
                    'variant_id' => $variant->id,
                    'product_sku' => $variant->sku,
                    'product_name' => $variant->product?->name ?? $variant->sku,
                    'unit' => $row['unit'] ?? 'Bó',
                    'system_quantity' => $systemQty,
                    'actual_quantity' => $actualQty,
                    'difference' => $difference,
                    'quality_status' => $row['quality_status'] ?? $variant->quality_status ?? 'good',
                    'reason' => $row['reason'] ?? null,
                ];
            }

            $status = !empty($data['save_as_draft']) ? StockAudit::STATUS_DRAFT : StockAudit::STATUS_PENDING;

            $audit = StockAudit::create([
                'code' => StockAudit::generateCode(),
                'audited_at' => $data['audited_at'] ?? now(),
                'status' => $status,
                'created_by' => $actor->id,
                'reason' => $data['reason'] ?? null,
                'note' => $data['note'] ?? null,
                'evidence_image' => $data['evidence_image'] ?? null,
            ]);

            foreach ($prepared as $itemData) {
                $audit->items()->create($itemData);
            }

            ActivityLogger::log(
                'stock_audit.create',
                'StockAudit',
                $audit->id,
                $audit->code,
                null,
                ['status' => $audit->status, 'items_count' => count($prepared)],
                $data['reason'] ?? 'Lập phiếu kiểm kê / điều chỉnh kho'
            );

            return $audit->load('items.variant.product');
        });
    }

    public function submitAudit(User $actor, int $auditId): StockAudit
    {
        return DB::transaction(function () use ($actor, $auditId) {
            $audit = StockAudit::where('id', $auditId)->lockForUpdate()->firstOrFail();

            if ($audit->status !== StockAudit::STATUS_DRAFT) {
                throw new \RuntimeException('Chỉ có thể gửi duyệt phiếu điều chỉnh đang ở trạng thái Nháp.');
            }

            $audit->update(['status' => StockAudit::STATUS_PENDING]);

            ActivityLogger::log(
                'stock_audit.submit',
                'StockAudit',
                $audit->id,
                $audit->code,
                ['status' => StockAudit::STATUS_DRAFT],
                ['status' => StockAudit::STATUS_PENDING],
                'Gửi phiếu điều chỉnh kho chờ xác nhận'
            );

            return $audit;
        });
    }

    public function cancelAudit(User $actor, int $auditId, ?string $reason = null): StockAudit
    {
        return DB::transaction(function () use ($actor, $auditId, $reason) {
            $audit = StockAudit::where('id', $auditId)->lockForUpdate()->firstOrFail();

            if (!in_array($audit->status, [StockAudit::STATUS_DRAFT, StockAudit::STATUS_PENDING], true)) {
                throw new \RuntimeException('Không thể hủy phiếu điều chỉnh đã được duyệt.');
            }

            $before = ['status' => $audit->status];
            $audit->update([
                'status' => StockAudit::STATUS_CANCELLED,
                'cancelled_by' => $actor->id,
                'cancelled_at' => now(),
                'reject_reason' => $reason ?: 'Hủy phiếu điều chỉnh kho',
            ]);

            ActivityLogger::log(
                'stock_audit.cancel',
                'StockAudit',
                $audit->id,
                $audit->code,
                $before,
                ['status' => StockAudit::STATUS_CANCELLED],
                $reason ?: 'Hủy phiếu điều chỉnh kho'
            );

            return $audit;
        });
    }

    public function approveAudit(User $approver, int $auditId, ?string $reason = null): StockAudit
    {
        return DB::transaction(function () use ($approver, $auditId, $reason) {
            $audit = StockAudit::with(['items', 'creator'])->where('id', $auditId)->lockForUpdate()->firstOrFail();

            if ($audit->status !== StockAudit::STATUS_PENDING) {
                throw new \RuntimeException('Phiếu kiểm kê đã được duyệt hoặc từ chối trước đó.');
            }

            if ($audit->created_by === $approver->id && !$approver->isAdmin()) {
                throw new \RuntimeException('Không được phép tự duyệt phiếu kiểm kê do chính mình lập.');
            }

            $adjustments = [];
            foreach ($audit->items as $item) {
                $variant = ProductVariant::with('product')->where('id', $item->variant_id)->lockForUpdate()->firstOrFail();
                $beforeStock = (int) $variant->stock;
                $beforeReserved = (int) $variant->reserved_stock;
                $before = ['stock' => $beforeStock, 'quality_status' => $variant->quality_status];

                $newStock = $beforeStock + $item->difference;
                if ($newStock < 0) {
                    throw new \RuntimeException("Không thể duyệt kiểm kê vì tồn kho {$variant->sku} sẽ bị âm ({$newStock}).");
                }

                $variant->stock = $newStock;
                $variant->quality_status = $item->quality_status ?: $variant->quality_status;
                $variant->save();

                InventoryTransaction::create([
                    'transaction_code' => InventoryTransaction::generateCode(InventoryTransaction::TYPE_ADJUSTMENT),
                    'type' => InventoryTransaction::TYPE_ADJUSTMENT,
                    'product_id' => $variant->product_id,
                    'variant_id' => $variant->id,
                    'product_sku' => $item->product_sku ?: $variant->sku,
                    'product_name' => $item->product_name ?: ($variant->product?->name ?? $variant->sku),
                    'variant_size' => $variant->size,
                    'quantity_change' => (int) $item->difference,
                    'before_quantity' => $beforeStock,
                    'after_quantity' => (int) $variant->stock,
                    'before_reserved' => $beforeReserved,
                    'after_reserved' => (int) $variant->reserved_stock,
                    'unit' => $item->unit ?: 'Bó',
                    'unit_cost' => (float) $variant->cost_price,
                    'reference_type' => 'StockAudit',
                    'reference_id' => $audit->id,
                    'reference_code' => $audit->code,
                    'status' => 'completed',
                    'actor_id' => $audit->created_by,
                    'actor_name' => $audit->creator?->full_name ?? $approver->full_name,
                    'approver_id' => $approver->id,
                    'approver_name' => $approver->full_name,
                    'note' => $item->reason ?: $reason ?: $audit->reason ?: 'Điều chỉnh tồn kho theo kiểm kê',
                    'transacted_at' => now(),
                ]);

                $adjustments[$variant->sku] = [
                    'before' => $before,
                    'after' => ['stock' => $variant->stock, 'quality_status' => $variant->quality_status],
                    'difference' => $item->difference,
                ];
            }

            $audit->update([
                'status' => StockAudit::STATUS_APPROVED,
                'approved_by' => $approver->id,
                'approved_at' => now(),
            ]);

            ActivityLogger::log(
                'stock_audit.approve',
                'StockAudit',
                $audit->id,
                $audit->code,
                ['status' => StockAudit::STATUS_PENDING],
                ['status' => StockAudit::STATUS_APPROVED, 'adjustments' => $adjustments],
                $reason ?? $audit->reason ?? 'Duyệt điều chỉnh tồn kho theo phiếu kiểm kê'
            );

            return $audit;
        });
    }

    public function rejectAudit(User $approver, int $auditId, string $reason): StockAudit
    {
        return DB::transaction(function () use ($approver, $auditId, $reason) {
            $audit = StockAudit::where('id', $auditId)->lockForUpdate()->firstOrFail();

            if ($audit->status !== StockAudit::STATUS_PENDING) {
                throw new \RuntimeException('Chỉ có thể từ chối phiếu kiểm kê đang chờ duyệt.');
            }

            $audit->update([
                'status' => StockAudit::STATUS_REJECTED,
                'approved_by' => $approver->id,
                'approved_at' => now(),
                'reject_reason' => $reason,
            ]);

            ActivityLogger::log(
                'stock_audit.reject',
                'StockAudit',
                $audit->id,
                $audit->code,
                ['status' => StockAudit::STATUS_PENDING],
                ['status' => StockAudit::STATUS_REJECTED, 'reject_reason' => $reason],
                $reason
            );

            return $audit;
        });
    }

    /**
     * Record a documented adjustment audit + inventory transaction whenever stock is modified from admin/product flows.
     */
    public function adjustStockViaAudit(User $actor, ProductVariant $variant, int $newStock, string $reason): StockAudit
    {
        $audit = $this->createAudit($actor, [
            'audited_at' => now(),
            'reason' => $reason,
            'note' => 'Phiếu điều chỉnh tự động ghi nhận biến động tồn kho',
        ], [
            [
                'variant_id' => $variant->id,
                'actual_quantity' => $newStock,
                'quality_status' => $variant->quality_status ?? 'good',
                'reason' => $reason,
            ],
        ]);

        return $this->approveAudit($actor, $audit->id, $reason);
    }
}
