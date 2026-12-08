<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Role;
use App\Models\User;
use App\Services\PermissionCatalog;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class OrderDateTimeSyncTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $seller;
    private User $shipper;
    private User $customer;
    private Product $product;
    private ProductVariant $variant;

    protected function setUp(): void
    {
        parent::setUp();

        $roleAdmin = Role::create(['name' => 'Quản trị viên', 'slug' => 'admin']);
        $roleSeller = Role::create(['name' => 'Người bán hàng', 'slug' => 'seller']);
        $roleShipper = Role::create(['name' => 'Nhân viên Giao hàng', 'slug' => 'shipper']);
        $roleCustomer = Role::create(['name' => 'Khách hàng', 'slug' => 'customer']);
        PermissionCatalog::seedAll();

        $this->admin = User::create([
            'role_id' => $roleAdmin->id,
            'full_name' => 'Admin Time',
            'email' => 'admin-time@example.com',
            'phone' => '0903000001',
            'password' => Hash::make('Password@123'),
            'status' => 'active',
        ]);

        $this->seller = User::create([
            'role_id' => $roleSeller->id,
            'full_name' => 'Seller Time',
            'email' => 'seller-time@example.com',
            'phone' => '0903000002',
            'password' => Hash::make('Password@123'),
            'status' => 'active',
        ]);

        $this->shipper = User::create([
            'role_id' => $roleShipper->id,
            'full_name' => 'Shipper Time',
            'email' => 'shipper-time@example.com',
            'phone' => '0903000003',
            'password' => Hash::make('Password@123'),
            'status' => 'active',
        ]);

        $this->customer = User::create([
            'role_id' => $roleCustomer->id,
            'full_name' => 'Customer Time',
            'email' => 'customer-time@example.com',
            'phone' => '0903000004',
            'password' => Hash::make('Password@123'),
            'status' => 'active',
        ]);

        $category = Category::create([
            'category_code' => 'CATTIME',
            'name' => 'Hoa Sinh Nhật',
            'slug' => 'hoa-sinh-nhat-time',
            'status' => 'active',
        ]);

        $this->product = Product::create([
            'category_id' => $category->id,
            'sku' => 'TIME01',
            'name' => 'Hoa Hồng Thời Gian',
            'slug' => 'hoa-hong-thoi-gian',
            'price' => 350000,
            'status' => 'active',
        ]);

        $this->variant = ProductVariant::create([
            'product_id' => $this->product->id,
            'sku' => 'TIME01-STD',
            'size' => 'Tiêu chuẩn',
            'price' => 350000,
            'stock' => 20,
        ]);
    }

    public function test_application_timezone_is_asia_ho_chi_minh(): void
    {
        $this->assertSame('Asia/Ho_Chi_Minh', config('app.timezone'));
        $this->assertSame('Asia/Ho_Chi_Minh', date_default_timezone_get());
        $this->assertSame('+07:00', now()->format('P'));
    }

    public function test_order_creation_and_status_updates_use_vietnam_time_and_render_consistently(): void
    {
        $frozenNow = Carbon::create(2026, 12, 3, 14, 17, 45, 'Asia/Ho_Chi_Minh');
        Carbon::setTestNow($frozenNow);

        try {
            // Customer adds item and places order for tomorrow
            $this->actingAs($this->customer)->post(route('cart.store'), [
                'product_id' => $this->product->id,
                'variant_id' => $this->variant->id,
                'quantity' => 1,
            ])->assertRedirect(route('cart.index'));

            // Even if someone tampers with created_at in request, backend ignores it
            $this->actingAs($this->customer)->post(route('checkout.placeOrder'), [
                'sender_name' => 'Customer Time',
                'sender_phone' => '0903000004',
                'recipient_name' => 'Người Nhận Time',
                'recipient_phone' => '0912345678',
                'delivery_address' => '123 Lê Lợi, Q.1',
                'delivery_date' => $frozenNow->copy()->addDay()->toDateString(),
                'delivery_time' => '17:00 - 19:00',
                'payment_method' => 'COD',
                'created_at' => '2020-01-01 00:00:00',
            ])->assertRedirect();

            $order = Order::firstOrFail();
            $this->assertSame('2026-12-03 14:17:45', $order->created_at->format('Y-m-d H:i:s'));
            $this->assertSame('2026-12-04', $order->delivery_date->format('Y-m-d'));

            // Displayed across Admin, Seller, Customer in dd/mm/yyyy HH:mm:ss without 7h offset
            $this->actingAs($this->admin)->get(route('admin.orders.index'))
                ->assertOk()
                ->assertSee('03/12/2026 14:17:45');

            $this->actingAs($this->seller)->get(route('seller.orders.index'))
                ->assertOk()
                ->assertSee('03/12/2026 14:17:45');

            $this->actingAs($this->customer)->get(route('orders.show', $order->order_code))
                ->assertOk()
                ->assertSee('03/12/2026 14:17:45')
                ->assertSee('04/12/2026');

            // Advance time by 15 minutes and update status as Admin -> created_at must NOT change, confirmed_at must be 14:32:45
            $confirmTime = $frozenNow->copy()->addMinutes(15);
            Carbon::setTestNow($confirmTime);

            $this->actingAs($this->admin)->post(route('admin.orders.updateStatus', $order->order_code), [
                'new_status' => Order::STATUS_CONFIRMED,
                'note' => 'Xác nhận đơn đúng giờ VN',
            ])->assertSessionHas('success');

            $order->refresh();
            $this->assertSame('2026-12-03 14:17:45', $order->created_at->format('Y-m-d H:i:s'));
            $this->assertSame('2026-12-03 14:32:45', $order->confirmed_at->format('Y-m-d H:i:s'));

            $this->actingAs($this->admin)->get(route('admin.orders.show', $order->order_code))
                ->assertOk()
                ->assertSee('03/12/2026 14:17:45')
                ->assertSee('03/12/2026 14:32:45');

            // Assign to shipper & check shipper view shows exact Vietnam time
            $order->update([
                'shipper_id' => $this->shipper->id,
                'delivery_status' => Order::DELIVERY_WAITING_PICKUP,
            ]);

            $this->actingAs($this->shipper)->get(route('shipper.orders.show', $order->order_code))
                ->assertOk()
                ->assertSee('03/12/2026 14:17:45')
                ->assertSee('04/12/2026');
        } finally {
            Carbon::setTestNow();
        }
    }

    public function test_past_delivery_date_and_expired_same_day_slot_are_rejected(): void
    {
        $frozenNow = Carbon::create(2026, 12, 3, 14, 17, 0, 'Asia/Ho_Chi_Minh');
        Carbon::setTestNow($frozenNow);

        try {
            $this->actingAs($this->customer)->post(route('cart.store'), [
                'product_id' => $this->product->id,
                'variant_id' => $this->variant->id,
                'quantity' => 1,
            ]);

            // 1. Past date rejected
            $this->actingAs($this->customer)->post(route('checkout.placeOrder'), [
                'sender_name' => 'Customer Time',
                'sender_phone' => '0903000004',
                'recipient_name' => 'Người Nhận',
                'recipient_phone' => '0912345678',
                'delivery_address' => '123 Lê Lợi',
                'delivery_date' => '2026-12-02',
                'delivery_time' => '17:00 - 19:00',
                'payment_method' => 'COD',
            ])->assertSessionHasErrors('delivery_date');

            // 2. Expired slot today (08:00 - 10:00 when current time is 14:17) rejected
            $this->actingAs($this->customer)->post(route('checkout.placeOrder'), [
                'sender_name' => 'Customer Time',
                'sender_phone' => '0903000004',
                'recipient_name' => 'Người Nhận',
                'recipient_phone' => '0912345678',
                'delivery_address' => '123 Lê Lợi',
                'delivery_date' => '2026-12-03',
                'delivery_time' => '08:00 - 10:00',
                'payment_method' => 'COD',
            ])->assertSessionHasErrors('delivery_time');

            // 3. Valid future slot today (17:00 - 19:00 when current time is 14:17) succeeds
            $this->actingAs($this->customer)->post(route('checkout.placeOrder'), [
                'sender_name' => 'Customer Time',
                'sender_phone' => '0903000004',
                'recipient_name' => 'Người Nhận',
                'recipient_phone' => '0912345678',
                'delivery_address' => '123 Lê Lợi',
                'delivery_date' => '2026-12-03',
                'delivery_time' => '17:00 - 19:00',
                'payment_method' => 'COD',
            ])->assertRedirect();

            $this->assertSame(1, Order::count());
        } finally {
            Carbon::setTestNow();
        }
    }
}
