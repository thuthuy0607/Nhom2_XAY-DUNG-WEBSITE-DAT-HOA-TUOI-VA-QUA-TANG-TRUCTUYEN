<?php

namespace App\Services;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Support\Facades\Schema;

class PermissionCatalog
{
    /**
     * Canonical permission definitions grouped by domain.
     */
    public static function definitions(): array
    {
        return [
            // Admin & System
            ['slug' => 'users.manage', 'name' => 'Quản lý tài khoản & phân quyền', 'group' => 'admin'],
            ['slug' => 'roles.manage', 'name' => 'Quản lý vai trò & quyền hạn', 'group' => 'admin'],
            ['slug' => 'suppliers.manage', 'name' => 'Quản lý nhà cung cấp', 'group' => 'admin'],
            ['slug' => 'activity_logs.view', 'name' => 'Xem nhật ký hoạt động nhân viên', 'group' => 'admin'],
            ['slug' => 'reports.view', 'name' => 'Xem báo cáo doanh thu, nhập-xuất-tồn & hiệu suất', 'group' => 'admin'],
            ['slug' => 'banners.manage', 'name' => 'Quản lý banner chiến dịch', 'group' => 'admin'],
            ['slug' => 'categories.manage', 'name' => 'Quản lý danh mục sản phẩm', 'group' => 'admin'],
            ['slug' => 'coupons.manage', 'name' => 'Quản lý mã giảm giá', 'group' => 'admin'],

            // Products & Inventory
            ['slug' => 'products.view', 'name' => 'Xem danh sách sản phẩm & số lượng có thể bán', 'group' => 'product'],
            ['slug' => 'products.manage', 'name' => 'Thêm, sửa, ẩn/xóa sản phẩm', 'group' => 'product'],
            ['slug' => 'inventory.view', 'name' => 'Xem dữ liệu tồn kho nội bộ', 'group' => 'warehouse'],
            ['slug' => 'inventory.transactions.view', 'name' => 'Xem lịch sử giao dịch kho', 'group' => 'warehouse'],
            ['slug' => 'inventory.export_report', 'name' => 'Xuất báo cáo tồn kho', 'group' => 'warehouse'],
            ['slug' => 'inventory.cost_price', 'name' => 'Xem và chỉnh sửa giá vốn', 'group' => 'warehouse'],
            ['slug' => 'inventory.quality', 'name' => 'Cập nhật tình trạng hư hỏng/hết hạn', 'group' => 'warehouse'],

            // Orders & Sales
            ['slug' => 'orders.view_all', 'name' => 'Xem tất cả đơn hàng', 'group' => 'sales'],
            ['slug' => 'orders.confirm', 'name' => 'Tiếp nhận & xác nhận đơn hàng', 'group' => 'sales'],
            ['slug' => 'orders.create_direct', 'name' => 'Tạo đơn hàng trực tiếp cho khách', 'group' => 'sales'],
            ['slug' => 'orders.update_customer', 'name' => 'Cập nhật thông tin khách & địa chỉ giao hàng', 'group' => 'sales'],
            ['slug' => 'orders.payment_check', 'name' => 'Kiểm tra và cập nhật trạng thái thanh toán', 'group' => 'sales'],
            ['slug' => 'orders.request_export', 'name' => 'Gửi yêu cầu xuất kho theo đơn', 'group' => 'sales'],
            ['slug' => 'orders.assign_shipper', 'name' => 'Phân công nhân viên giao hoa', 'group' => 'admin'],
            ['slug' => 'chat.manage', 'name' => 'Tư vấn trực tuyến với khách hàng', 'group' => 'sales'],
            ['slug' => 'reviews.reply', 'name' => 'Xem và phản hồi đánh giá khách hàng', 'group' => 'sales'],

            // Warehouse Receipts
            ['slug' => 'warehouse.import.create', 'name' => 'Lập phiếu nhập kho & nhập hoàn', 'group' => 'warehouse'],
            ['slug' => 'warehouse.import.confirm', 'name' => 'Xác nhận đã nhận hàng nhập kho', 'group' => 'warehouse'],
            ['slug' => 'warehouse.import.approve', 'name' => 'Duyệt phiếu nhập kho', 'group' => 'admin'],
            ['slug' => 'warehouse.export.create', 'name' => 'Lập phiếu xuất kho', 'group' => 'warehouse'],
            ['slug' => 'warehouse.export.confirm', 'name' => 'Xác nhận đã xuất hàng khỏi kho', 'group' => 'warehouse'],
            ['slug' => 'warehouse.export.approve', 'name' => 'Duyệt phiếu xuất kho', 'group' => 'admin'],
            ['slug' => 'warehouse.audit.create', 'name' => 'Lập phiếu kiểm kê kho', 'group' => 'warehouse'],
            ['slug' => 'warehouse.audit.approve', 'name' => 'Duyệt điều chỉnh kiểm kê kho', 'group' => 'admin'],

            // Shipper
            ['slug' => 'shipper.orders.view', 'name' => 'Xem đơn giao hoa được phân công', 'group' => 'shipper'],
            ['slug' => 'shipper.orders.update', 'name' => 'Xác nhận nhận hàng & cập nhật trạng thái giao', 'group' => 'shipper'],

            // Customer
            ['slug' => 'customer.shop', 'name' => 'Mua hàng, giỏ hàng, thanh toán', 'group' => 'customer'],
            ['slug' => 'customer.orders', 'name' => 'Theo dõi & hủy đơn hàng của bản thân', 'group' => 'customer'],
            ['slug' => 'customer.review', 'name' => 'Đánh giá sản phẩm', 'group' => 'customer'],
        ];
    }

    /**
     * Default role slug => permission slugs map.
     */
    public static function roleMatrix(): array
    {
        $allSlugs = array_column(self::definitions(), 'slug');

        $salesPermissions = [
            'products.view',
            'orders.view_all',
            'orders.confirm',
            'orders.create_direct',
            'orders.update_customer',
            'orders.payment_check',
            'orders.request_export',
            'chat.manage',
            'reviews.reply',
            'coupons.manage',
        ];

        return [
            'admin' => $allSlugs,
            'sales' => $salesPermissions,
            // Legacy 'seller' role retains product CRUD for existing storefront/capstone compatibility,
            // but is strictly blocked from admin & warehouse approvals/inventory adjustment.
            'seller' => array_merge($salesPermissions, ['products.manage']),
            'warehouse' => [
                'products.view',
                'inventory.view',
                'inventory.transactions.view',
                'inventory.export_report',
                'inventory.quality',
                'warehouse.import.create',
                'warehouse.import.confirm',
                'warehouse.export.create',
                'warehouse.export.confirm',
                'warehouse.audit.create',
            ],
            'shipper' => [
                'shipper.orders.view',
                'shipper.orders.update',
            ],
            'customer' => [
                'customer.shop',
                'customer.orders',
                'customer.review',
            ],
        ];
    }

    public static function seedAll(): void
    {
        if (!Schema::hasTable('permissions') || !Schema::hasTable('role_permission')) {
            return;
        }

        foreach (self::definitions() as $def) {
            Permission::updateOrCreate(['slug' => $def['slug']], $def);
        }

        $roles = Role::all();
        foreach ($roles as $role) {
            self::syncForRole($role);
        }
    }

    public static function syncForRole(Role $role): void
    {
        if (!Schema::hasTable('permissions') || !Schema::hasTable('role_permission')) {
            return;
        }

        $matrix = self::roleMatrix();
        $slugs = $matrix[$role->slug] ?? [];

        if (empty($slugs)) {
            return;
        }

        $definitions = collect(self::definitions())->keyBy('slug');
        $permissionIds = [];

        foreach ($slugs as $slug) {
            $def = $definitions->get($slug);
            if (!$def) {
                continue;
            }
            $perm = Permission::firstOrCreate(['slug' => $slug], $def);
            $permissionIds[] = $perm->id;
        }

        $role->permissions()->syncWithoutDetaching($permissionIds);
    }
}
