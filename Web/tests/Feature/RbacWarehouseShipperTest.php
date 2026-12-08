<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\InventoryTransaction;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderStatusHistory;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Role;
use App\Models\StockAudit;
use App\Models\StockExport;
use App\Models\StockImport;
use App\Models\Supplier;
use App\Models\User;
use App\Services\PermissionCatalog;
use App\Services\WarehouseReceiptService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class RbacWarehouseShipperTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $sales;
    private User $warehouse;
    private User $shipperA;
    private User $shipperB;
    private User $customer;
    private Category $category;
    private Product $product;
    private ProductVariant $variant1;
    private ProductVariant $variant2;
    private Supplier $supplier;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');

        $roleAdmin = Role::create(['name' => 'Quản trị viên', 'slug' => 'admin']);
        $roleSales = Role::create(['name' => 'Nhân viên Bán hàng', 'slug' => 'sales']);
        $roleWarehouse = Role::create(['name' => 'Nhân viên Kho', 'slug' => 'warehouse']);
        $roleShipper = Role::create(['name' => 'Nhân viên Giao hàng', 'slug' => 'shipper']);
        $roleCustomer = Role::create(['name' => 'Khách hàng', 'slug' => 'customer']);

        PermissionCatalog::seedAll();

        $this->admin = User::create([
            'role_id' => $roleAdmin->id,
            'full_name' => 'Admin Boss',
            'email' => 'admin-rbac@example.com',
            'phone' => '0902000001',
            'password' => Hash::make('Password@123'),
            'status' => 'active',
        ]);

        $this->sales = User::create([
            'role_id' => $roleSales->id,
            'full_name' => 'Nhân viên Sales',
            'email' => 'sales-rbac@example.com',
            'phone' => '0902000002',
            'password' => Hash::make('Password@123'),
            'status' => 'active',
        ]);

        $this->warehouse = User::create([
            'role_id' => $roleWarehouse->id,
            'full_name' => 'Nhân viên Kho',
            'email' => 'warehouse-rbac@example.com',
            'phone' => '0902000003',
            'password' => Hash::make('Password@123'),
            'status' => 'active',
        ]);

        $this->shipperA = User::create([
            'role_id' => $roleShipper->id,
            'full_name' => 'Shipper A',
            'email' => 'shipper-a@example.com',
            'phone' => '0902000004',
            'password' => Hash::make('Password@123'),
            'status' => 'active',
        ]);

        $this->shipperB = User::create([
            'role_id' => $roleShipper->id,
            'full_name' => 'Shipper B',
            'email' => 'shipper-b@example.com',
            'phone' => '0902000005',
            'password' => Hash::make('Password@123'),
            'status' => 'active',
        ]);

        $this->customer = User::create([
            'role_id' => $roleCustomer->id,
            'full_name' => 'Khách Hàng Test',
            'email' => 'customer-rbac@example.com',
            'phone' => '0902000006',
            'password' => Hash::make('Password@123'),
            'status' => 'active',
        ]);

        $this->category = Category::create([
            'category_code' => 'CAT_RBAC',
            'name' => 'Hoa Hồng',
            'slug' => 'hoa-hong-rbac',
            'status' => 'active',
        ]);

        $this->product = Product::create([
            'category_id' => $this->category->id,
            'sku' => 'SP001',
            'name' => 'Hoa hồng đỏ',
            'slug' => 'hoa-hong-do-rbac',
            'price' => 300000,
            'status' => 'active',
        ]);

        $this->variant1 = ProductVariant::create([
            'product_id' => $this->product->id,
            'sku' => 'SP001-M',
            'size' => 'M',
            'price' => 300000,
            'cost_price' => 150000,
            'stock' => 20,
        ]);

        $this->variant2 = ProductVariant::create([
            'product_id' => $this->product->id,
            'sku' => 'SP001-L',
            'size' => 'L',
            'price' => 450000,
            'cost_price' => 220000,
            'stock' => 5,
        ]);

        $this->supplier = Supplier::create([
            'code' => 'NCC_TEST',
            'name' => 'Trang trại Hoa Đà Lạt',
            'status' => 'active',
        ]);
    }

    public function test_role_based_login_redirects_and_dashboards_load(): void
    {
        $this->post('/login', ['login' => $this->admin->email, 'password' => 'Password@123'])
            ->assertRedirect(route('admin.dashboard'));
        $this->post('/logout');

        $this->post('/login', ['login' => $this->sales->email, 'password' => 'Password@123'])
            ->assertRedirect(route('seller.dashboard'));
        $this->post('/logout');

        $this->post('/login', ['login' => $this->warehouse->email, 'password' => 'Password@123'])
            ->assertRedirect(route('warehouse.dashboard'));
        $this->post('/logout');

        $this->post('/login', ['login' => $this->shipperA->email, 'password' => 'Password@123'])
            ->assertRedirect(route('shipper.dashboard'));
        $this->post('/logout');

        $this->actingAs($this->admin)->get(route('admin.dashboard'))->assertOk();
        $this->actingAs($this->sales)->get(route('seller.dashboard'))->assertOk();
        $this->actingAs($this->warehouse)->get(route('warehouse.dashboard'))->assertOk();
        $this->actingAs($this->shipperA)->get(route('shipper.dashboard'))->assertOk();
        $this->actingAs($this->customer)->get(route('account.dashboard'))->assertOk();
    }

    public function test_access_control_boundaries_across_all_5_roles(): void
    {
        // 1. Sales cannot access warehouse or admin
        $this->actingAs($this->sales)->get(route('warehouse.dashboard'))->assertStatus(403);
        $this->actingAs($this->sales)->get(route('warehouse.inventory.index'))->assertStatus(403);
        $this->actingAs($this->sales)->get(route('warehouse.imports.create'))->assertStatus(403);
        $this->actingAs($this->sales)->get(route('admin.inventory.index'))->assertStatus(403);
        $this->actingAs($this->sales)->get(route('admin.users.index'))->assertStatus(403);
        // Sales can view products & stock, but cannot create/edit products
        $this->actingAs($this->sales)->get(route('seller.products.index'))->assertOk();
        $this->actingAs($this->sales)->get(route('seller.products.create'))->assertStatus(403);

        // 2. Warehouse cannot edit product price or access admin/seller/shipper
        $this->actingAs($this->warehouse)->get(route('admin.products.index'))->assertStatus(403);
        $this->actingAs($this->warehouse)->put(route('admin.products.update', $this->product->id), ['price' => 999])->assertStatus(403);
        $this->actingAs($this->warehouse)->get(route('seller.products.edit', $this->product->id))->assertStatus(403);
        $this->actingAs($this->warehouse)->get(route('shipper.dashboard'))->assertStatus(403);
        $this->actingAs($this->warehouse)->get(route('warehouse.inventory.index'))->assertOk();
        $this->actingAs($this->warehouse)->get(route('warehouse.transactions.index'))->assertOk();

        // 3. Shipper cannot access admin, seller, warehouse, or create orders
        $this->actingAs($this->shipperA)->get(route('admin.dashboard'))->assertStatus(403);
        $this->actingAs($this->shipperA)->get(route('seller.dashboard'))->assertStatus(403);
        $this->actingAs($this->shipperA)->get(route('seller.orders.create'))->assertStatus(403);
        $this->actingAs($this->shipperA)->get(route('warehouse.dashboard'))->assertStatus(403);
        $this->actingAs($this->shipperA)->get(route('warehouse.imports.create'))->assertStatus(403);
        $this->actingAs($this->shipperA)->post(route('admin.orders.assignShipper', 'ANY'), ['shipper_id' => $this->shipperA->id])->assertStatus(403);
        $this->actingAs($this->shipperA)->get(route('shipper.profile'))->assertOk();

        // 4. Customer cannot access admin, seller, warehouse, shipper
        $this->actingAs($this->customer)->get(route('admin.dashboard'))->assertStatus(403);
        $this->actingAs($this->customer)->get(route('seller.dashboard'))->assertStatus(403);
        $this->actingAs($this->customer)->get(route('warehouse.dashboard'))->assertStatus(403);
        $this->actingAs($this->customer)->get(route('shipper.dashboard'))->assertStatus(403);
    }

    public function test_staff_cannot_self_change_role(): void
    {
        $adminRoleId = Role::where('slug', 'admin')->value('id');

        // Profile update ignores role_id
        $this->actingAs($this->shipperA)->put(route('shipper.profile.update'), [
            'full_name' => 'Shipper A Updated',
            'phone' => $this->shipperA->phone,
            'role_id' => $adminRoleId,
        ])->assertSessionHas('success');

        $this->shipperA->refresh();
        $this->assertTrue($this->shipperA->isShipper());

        // Customer profile update ignores role_id
        $this->actingAs($this->customer)->put(route('profile.update'), [
            'name' => 'Khách Updated',
            'phone' => $this->customer->phone,
            'role_id' => $adminRoleId,
        ])->assertSessionHas('success');

        $this->customer->refresh();
        $this->assertTrue($this->customer->isCustomer());

        // Admin cannot change their own role
        $shipperRoleId = Role::where('slug', 'shipper')->value('id');
        $this->actingAs($this->admin)->post(route('admin.users.updateRole', $this->admin->id), [
            'role_id' => $shipperRoleId,
        ])->assertSessionHas('error');

        $this->admin->refresh();
        $this->assertTrue($this->admin->isAdmin());
    }

    public function test_warehouse_import_export_audit_lifecycle_transactions_and_rollback(): void
    {
        // 1. Create Import (+50 units of variant1)
        $this->actingAs($this->warehouse)->post(route('warehouse.imports.store'), [
            'import_type' => 'supplier',
            'supplier_id' => $this->supplier->id,
            'reason' => 'Nhập hoa buổi sáng',
            'items' => [
                ['variant_id' => $this->variant1->id, 'quantity' => 50, 'unit' => 'Bó', 'unit_cost' => 140000, 'condition_status' => 'good'],
            ],
        ])->assertRedirect();

        $import = StockImport::firstOrFail();
        $this->assertEquals(StockImport::STATUS_PENDING, $import->status);
        $this->assertEquals(20, $this->variant1->fresh()->stock); // Not incremented until approved + completed

        // Admin views import detail page
        $this->actingAs($this->admin)->get(route('admin.warehouse.imports.show', $import->id))
            ->assertOk()
            ->assertSee($import->code)
            ->assertSee($this->warehouse->full_name);

        // Warehouse cannot self-approve
        $service = app(WarehouseReceiptService::class);
        try {
            $service->approveImport($this->warehouse, $import->id);
            $this->fail('Warehouse should not self-approve own import.');
        } catch (\RuntimeException $e) {
            $this->assertStringContainsString('tự duyệt', $e->getMessage());
        }

        // Admin approves, then Warehouse completes
        $this->actingAs($this->admin)->post(route('admin.warehouse.imports.approve', $import->id))->assertSessionHas('success');
        $this->actingAs($this->warehouse)->post(route('warehouse.imports.complete', $import->id))->assertSessionHas('success');

        $this->variant1->refresh();
        $this->assertEquals(70, $this->variant1->stock); // 20 + 50

        // Double completion must fail and NOT add another +50
        $this->actingAs($this->warehouse)->post(route('warehouse.imports.complete', $import->id))->assertSessionHas('error');
        $this->assertEquals(70, $this->variant1->fresh()->stock);

        // Verify InventoryTransaction created with correct actors
        $importTx = InventoryTransaction::where('reference_code', $import->code)->firstOrFail();
        $this->assertEquals(50, $importTx->quantity_change);
        $this->assertEquals(20, $importTx->before_quantity);
        $this->assertEquals(70, $importTx->after_quantity);
        $this->assertEquals($this->warehouse->id, $importTx->actor_id);
        $this->assertEquals($this->admin->id, $importTx->approver_id);

        // 2. Export exceeding stock must be rejected
        $this->actingAs($this->warehouse)->post(route('warehouse.exports.store'), [
            'export_type' => 'direct_sale',
            'export_reason' => 'Xuất quá tồn',
            'items' => [
                ['variant_id' => $this->variant1->id, 'quantity' => 999],
            ],
        ])->assertSessionHas('error');
        $this->assertEquals(70, $this->variant1->fresh()->stock);

        // 3. Valid Export (-10 units of variant1)
        $this->actingAs($this->warehouse)->post(route('warehouse.exports.store'), [
            'export_type' => 'direct_sale',
            'export_reason' => 'Xuất bán tại quầy',
            'items' => [
                ['variant_id' => $this->variant1->id, 'quantity' => 10, 'unit' => 'Bó'],
            ],
        ])->assertRedirect();

        $export = StockExport::firstOrFail();
        $this->actingAs($this->admin)->post(route('admin.warehouse.exports.approve', $export->id))->assertSessionHas('success');
        $this->actingAs($this->warehouse)->post(route('warehouse.exports.complete', $export->id))->assertSessionHas('success');
        $this->assertEquals(60, $this->variant1->fresh()->stock); // 70 - 10

        // Double export completion prevented
        $this->actingAs($this->warehouse)->post(route('warehouse.exports.complete', $export->id))->assertSessionHas('error');
        $this->assertEquals(60, $this->variant1->fresh()->stock);

        // 4. Multi-item rollback test: item 1 has enough stock, item 2 exceeds stock during completeExport -> NO partial deduction!
        $raceExport = StockExport::create([
            'code' => StockExport::generateCode(),
            'export_type' => StockExport::TYPE_INTERNAL,
            'status' => StockExport::STATUS_APPROVED,
            'created_by' => $this->warehouse->id,
            'approved_by' => $this->admin->id,
            'approved_at' => now(),
        ]);
        $raceExport->items()->create([
            'product_id' => $this->product->id,
            'variant_id' => $this->variant1->id,
            'product_sku' => $this->variant1->sku,
            'product_name' => $this->product->name,
            'quantity' => 5,
        ]);
        $raceExport->items()->create([
            'product_id' => $this->product->id,
            'variant_id' => $this->variant2->id,
            'product_sku' => $this->variant2->sku,
            'product_name' => $this->product->name,
            'quantity' => 99, // variant2 only has 5!
        ]);

        try {
            $service->completeExport($this->warehouse, $raceExport->id);
            $this->fail('Expected exception for insufficient stock on second item.');
        } catch (\RuntimeException $e) {
            $this->assertStringContainsString('không đủ', $e->getMessage());
        }
        // variant1 MUST remain 60 (rolled back!)
        $this->assertEquals(60, $this->variant1->fresh()->stock);

        // 5. Stock Audit adjustment (-2 damaged)
        $this->actingAs($this->warehouse)->post(route('warehouse.audits.store'), [
            'reason' => 'Kiểm kê hoa dập cuối ngày',
            'items' => [
                ['variant_id' => $this->variant1->id, 'actual_quantity' => 58, 'quality_status' => 'damaged', 'reason' => 'Dập 2 bó'],
            ],
        ])->assertRedirect();

        $audit = StockAudit::firstOrFail();
        $this->actingAs($this->admin)->post(route('admin.warehouse.audits.approve', $audit->id))->assertSessionHas('success');
        $this->assertEquals(58, $this->variant1->fresh()->stock);

        // 6. Transaction history survives product soft/force delete & cannot be deleted
        $this->actingAs($this->admin)->delete(route('admin.products.destroy', $this->product->id));
        $this->actingAs($this->admin)->delete(route('admin.products.forceDelete', $this->product->id));
        $this->assertGreaterThanOrEqual(3, InventoryTransaction::count());

        $this->actingAs($this->admin)->get(route('admin.inventory.transactions'))
            ->assertOk()
            ->assertSee('SP001-M')
            ->assertSee($import->code)
            ->assertSee($export->code)
            ->assertSee($audit->code);
    }

    public function test_shipper_isolation_strict_workflow_proof_image_and_failure_reason(): void
    {
        // Order assigned to Shipper A, ready for pickup
        $orderA = Order::create([
            'order_code' => 'FLWSHIPA01',
            'user_id' => $this->customer->id,
            'shipper_id' => $this->shipperA->id,
            'subtotal' => 300000,
            'shipping_fee' => 0,
            'total_amount' => 300000,
            'status' => Order::STATUS_READY_TO_SHIP,
            'delivery_status' => Order::DELIVERY_WAITING_PICKUP,
            'payment_status' => Order::PAYMENT_UNPAID,
            'payment_method' => 'COD',
            'stock_reserved' => true,
            'stock_exported' => true,
            'recipient_name' => 'Người Nhận A',
            'recipient_phone' => '0911223344',
            'delivery_address' => '10 Lê Lợi, Q1',
        ]);
        OrderItem::create([
            'order_id' => $orderA->id,
            'product_id' => $this->product->id,
            'variant_id' => $this->variant1->id,
            'product_name' => $this->product->name,
            'sku' => $this->variant1->sku,
            'size' => 'M',
            'unit_price' => 300000,
            'quantity' => 1,
            'subtotal' => 300000,
        ]);

        // Order assigned to Shipper B
        $orderB = Order::create([
            'order_code' => 'FLWSHIPB01',
            'user_id' => $this->customer->id,
            'shipper_id' => $this->shipperB->id,
            'subtotal' => 300000,
            'shipping_fee' => 0,
            'total_amount' => 300000,
            'status' => Order::STATUS_READY_TO_SHIP,
            'delivery_status' => Order::DELIVERY_WAITING_PICKUP,
            'payment_status' => Order::PAYMENT_UNPAID,
            'payment_method' => 'COD',
            'recipient_name' => 'Người Nhận B',
            'recipient_phone' => '0911223355',
            'delivery_address' => '20 Nguyễn Huệ, Q1',
        ]);

        // Shipper A CANNOT view Shipper B's order (both /shipper/orders/* and /orders/*)
        $this->actingAs($this->shipperA)->get(route('shipper.orders.show', $orderB->order_code))->assertStatus(403);
        $this->actingAs($this->shipperA)->get(route('orders.show', $orderB->order_code))->assertStatus(403);
        $this->actingAs($this->shipperA)->post(route('shipper.orders.pickup', $orderB->order_code))->assertStatus(403);

        // Shipper A CANNOT skip status (WAITING_PICKUP -> startDelivery or deliver directly)
        $this->actingAs($this->shipperA)->post(route('shipper.orders.startDelivery', $orderA->order_code))->assertSessionHas('error');
        $this->actingAs($this->shipperA)->post(route('shipper.orders.deliver', $orderA->order_code), [
            'delivery_receiver_name' => 'Người Nhận A',
        ])->assertSessionHas('error');

        // Step 1: WAITING_PICKUP -> PICKED_UP
        $this->actingAs($this->shipperA)->post(route('shipper.orders.pickup', $orderA->order_code))->assertSessionHas('success');
        $this->assertEquals(Order::DELIVERY_PICKED_UP, $orderA->fresh()->delivery_status);

        // Still CANNOT deliver before startDelivery!
        $this->actingAs($this->shipperA)->post(route('shipper.orders.deliver', $orderA->order_code), [
            'delivery_receiver_name' => 'Người Nhận A',
        ])->assertSessionHas('error');

        // Step 2: PICKED_UP -> DELIVERING
        $this->actingAs($this->shipperA)->post(route('shipper.orders.startDelivery', $orderA->order_code))->assertSessionHas('success');
        $this->assertEquals(Order::DELIVERY_DELIVERING, $orderA->fresh()->delivery_status);

        // Invalid proof file (fake PHP file) rejected
        $badFile = UploadedFile::fake()->create('exploit.php', 10, 'application/x-php');
        $this->actingAs($this->shipperA)->post(route('shipper.orders.deliver', $orderA->order_code), [
            'delivery_receiver_name' => 'Người Nhận A',
            'delivery_proof_image' => $badFile,
        ])->assertSessionHasErrors('delivery_proof_image');

        // Step 3: DELIVERING -> DELIVERED with valid image (payment_status must stay UNPAID because Shipper cannot confirm payment!)
        $validProof = UploadedFile::fake()->image('proof.jpg');
        $this->actingAs($this->shipperA)->post(route('shipper.orders.deliver', $orderA->order_code), [
            'delivery_receiver_name' => 'Chị Lan nhận thay',
            'delivery_proof_image' => $validProof,
            'note' => 'Đã giao tận tay',
        ])->assertSessionHas('success');

        $orderA->refresh();
        $this->assertEquals(Order::STATUS_DELIVERED, $orderA->status);
        $this->assertEquals(Order::DELIVERY_DELIVERED, $orderA->delivery_status);
        $this->assertEquals(Order::PAYMENT_UNPAID, $orderA->payment_status); // Shipper did NOT mutate payment!
        $this->assertNotNull($orderA->delivery_proof_image);
        Storage::disk('public')->assertExists(str_replace('/storage/', '', $orderA->delivery_proof_image));

        // Failure test on Order B by Shipper B:
        $this->actingAs($this->shipperB)->post(route('shipper.orders.pickup', $orderB->order_code));
        $this->actingAs($this->shipperB)->post(route('shipper.orders.startDelivery', $orderB->order_code));

        // Empty reason rejected
        $this->actingAs($this->shipperB)->post(route('shipper.orders.fail', $orderB->order_code), [
            'delivery_failed_reason' => '',
        ])->assertSessionHasErrors('delivery_failed_reason');

        // Valid failure reason saved + history + Admin can view
        $this->actingAs($this->shipperB)->post(route('shipper.orders.fail', $orderB->order_code), [
            'delivery_failed_reason' => 'Khách không nghe máy nhiều lần',
        ])->assertSessionHas('success');

        $orderB->refresh();
        $this->assertEquals(Order::STATUS_DELIVERY_FAILED, $orderB->status);
        $this->assertEquals(Order::DELIVERY_FAILED, $orderB->delivery_status);

        $failHistory = OrderStatusHistory::where('order_id', $orderB->id)
            ->where('new_status', Order::STATUS_DELIVERY_FAILED)
            ->firstOrFail();
        $this->assertEquals($this->shipperB->id, $failHistory->changed_by);
        $this->assertEquals('Khách không nghe máy nhiều lần', $failHistory->failed_reason);

        // Admin views delivery history on Admin order detail page
        $this->actingAs($this->admin)->get(route('admin.orders.show', $orderA->order_code))
            ->assertOk()
            ->assertSee('Chị Lan nhận thay')
            ->assertSee($orderA->delivery_proof_image);
    }
}
