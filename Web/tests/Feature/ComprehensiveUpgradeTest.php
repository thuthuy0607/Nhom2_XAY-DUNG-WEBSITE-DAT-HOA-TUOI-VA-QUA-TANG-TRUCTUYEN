<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ComprehensiveUpgradeTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $seller;
    private User $customer;
    private User $otherCustomer;
    private Category $category;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');

        $roleAdmin = Role::create(['name' => 'Quản trị viên', 'slug' => 'admin']);
        $roleSeller = Role::create(['name' => 'Người bán hàng', 'slug' => 'seller']);
        $roleCustomer = Role::create(['name' => 'Khách hàng', 'slug' => 'customer']);

        $this->admin = User::create([
            'role_id' => $roleAdmin->id,
            'full_name' => 'Admin Test',
            'email' => 'admin-test@example.com',
            'phone' => '0901000001',
            'password' => Hash::make('Admin@123'),
            'status' => 'active',
        ]);

        $this->seller = User::create([
            'role_id' => $roleSeller->id,
            'full_name' => 'Seller Test',
            'email' => 'seller-test@example.com',
            'phone' => '0901000002',
            'password' => Hash::make('Seller@123'),
            'status' => 'active',
        ]);

        $this->customer = User::create([
            'role_id' => $roleCustomer->id,
            'full_name' => 'Khách Hàng Một',
            'email' => 'customer1@example.com',
            'phone' => '0901000003',
            'password' => Hash::make('Customer@123'),
            'status' => 'active',
        ]);

        $this->otherCustomer = User::create([
            'role_id' => $roleCustomer->id,
            'full_name' => 'Khách Hàng Hai',
            'email' => 'customer2@example.com',
            'phone' => '0901000004',
            'password' => Hash::make('Customer@123'),
            'status' => 'active',
        ]);

        $this->category = Category::create([
            'category_code' => 'CAT01',
            'name' => 'Hoa Sinh Nhật',
            'slug' => 'hoa-sinh-nhat',
            'status' => 'active',
        ]);
    }

    public function test_scenario_1_delete_product_preserves_order_snapshot_and_image(): void
    {
        // 1. Seller creates Product A with uploaded image
        $imageFile = UploadedFile::fake()->image('hoa-a.jpg');
        $this->actingAs($this->seller)->post(route('seller.products.store'), [
            'category_id' => $this->category->id,
            'sku' => 'FLWA01',
            'name' => 'Sản phẩm A',
            'price' => 200000,
            'description' => 'Mô tả sản phẩm A',
            'status' => 'active',
            'stock' => 10,
            'image_file' => $imageFile,
        ])->assertRedirect(route('seller.products.index'));

        $productA = Product::where('sku', 'FLWA01')->firstOrFail();
        $snapshotImage = $productA->image;
        $this->assertNotNull($snapshotImage);
        $relativePath = str_replace('/storage/', '', $snapshotImage);
        Storage::disk('public')->assertExists($relativePath);

        // 2. Customer adds 2 units of Product A & places order
        $this->actingAs($this->customer)->post(route('cart.store'), [
            'product_id' => $productA->id,
            'quantity' => 2,
        ])->assertRedirect(route('cart.index'));

        $this->actingAs($this->customer)->post(route('checkout.placeOrder'), [
            'sender_name' => 'Khách Hàng Một',
            'sender_phone' => '0901000003',
            'recipient_name' => 'Người Nhận A',
            'recipient_phone' => '0912345678',
            'delivery_address' => '123 Lê Lợi, Q.1',
            'delivery_date' => now()->addDay()->format('Y-m-d'),
            'delivery_time' => '17:00 - 19:00',
            'payment_method' => 'COD',
        ])->assertRedirect();

        $order = Order::firstOrFail();
        $orderItem = OrderItem::where('order_id', $order->id)->firstOrFail();
        $this->assertSame('Sản phẩm A', $orderItem->product_name);
        $this->assertSame($snapshotImage, $orderItem->product_image);
        $this->assertEquals(200000, (float) $orderItem->unit_price);
        $this->assertSame(2, (int) $orderItem->quantity);
        $this->assertEquals(400000, (float) $orderItem->subtotal);

        // 3. Seller soft-deletes Product A
        $this->actingAs($this->seller)
            ->followingRedirects()
            ->delete(route('seller.products.destroy', $productA->id))
            ->assertOk();
        $this->assertSoftDeleted('products', ['id' => $productA->id]);

        // 4. Product A no longer appears in storefront or AJAX search (checked as customer)
        $this->actingAs($this->customer)->get(route('home'))->assertDontSee('Sản phẩm A');
        $this->getJson(route('products.ajaxSearch', ['keyword' => 'Sản phẩm A']))
            ->assertOk()
            ->assertJson(['count' => 0]);

        // 5. Seller, Admin, and Customer order detail views still show snapshot name, image, price, quantity, subtotal
        $this->actingAs($this->seller)->get(route('seller.orders.show', $order->order_code))
            ->assertOk()
            ->assertSee('Sản phẩm A')
            ->assertSee($snapshotImage)
            ->assertSee('200.000')
            ->assertSee('400.000');

        $this->actingAs($this->admin)->get(route('admin.orders.show', $order->order_code))
            ->assertOk()
            ->assertSee('Sản phẩm A')
            ->assertSee($snapshotImage)
            ->assertSee('200.000')
            ->assertSee('400.000');

        $this->actingAs($this->customer)->get(route('orders.show', $order->order_code))
            ->assertOk()
            ->assertSee('Sản phẩm A')
            ->assertSee($snapshotImage);

        // 6. Force delete Product A -> order_items still survives & image file used in order snapshot is NOT deleted!
        $this->actingAs($this->seller)->delete(route('seller.products.forceDelete', $productA->id))
            ->assertRedirect(route('seller.products.trash'));

        $orderItem->refresh();
        $this->assertNull($orderItem->product_id);
        $this->assertSame('Sản phẩm A', $orderItem->product_name);
        $this->assertSame($snapshotImage, $orderItem->product_image);
        Storage::disk('public')->assertExists($relativePath);
    }

    public function test_scenario_2_updating_product_preserves_old_order_snapshot(): void
    {
        $oldFile = UploadedFile::fake()->image('hoa-b-cu.jpg');
        $oldPath = $oldFile->store('products', 'public');
        $oldImageUrl = Storage::url($oldPath);

        $productB = Product::create([
            'category_id' => $this->category->id,
            'sku' => 'FLWB01',
            'name' => 'Sản phẩm B',
            'slug' => 'san-pham-b',
            'description' => 'Mô tả B',
            'price' => 100000,
            'image' => $oldImageUrl,
            'status' => 'active',
        ]);

        ProductVariant::create([
            'product_id' => $productB->id,
            'sku' => 'FLWB01-STD',
            'size' => 'Tiêu chuẩn',
            'price' => 100000,
            'stock' => 20,
        ]);

        // Place order at 100.000đ
        $this->actingAs($this->customer)->post(route('cart.store'), [
            'product_id' => $productB->id,
            'quantity' => 1,
        ]);
        $this->actingAs($this->customer)->post(route('checkout.placeOrder'), [
            'sender_name' => 'Khách Hàng Một',
            'sender_phone' => '0901000003',
            'recipient_name' => 'Người Nhận B',
            'recipient_phone' => '0912345678',
            'delivery_address' => '456 Hai Bà Trưng, Q.1',
            'delivery_date' => now()->addDay()->format('Y-m-d'),
            'delivery_time' => '08:00 - 10:00',
            'payment_method' => 'COD',
        ]);

        $order = Order::firstOrFail();

        // Seller changes product name, price to 150.000đ, and uploads new image
        $newFile = UploadedFile::fake()->image('hoa-b-moi.jpg');
        $this->actingAs($this->seller)->put(route('seller.products.update', $productB->id), [
            'category_id' => $this->category->id,
            'name' => 'Sản phẩm B Đã Đổi Tên',
            'price' => 150000,
            'description' => 'Mô tả mới',
            'status' => 'active',
            'stock' => 15,
            'image_file' => $newFile,
        ])->assertRedirect(route('seller.products.index'));

        // Old image file is preserved because historical order references it
        Storage::disk('public')->assertExists($oldPath);

        // Old order still shows old name "Sản phẩm B", old price 100.000, and old image
        $sellerView = $this->actingAs($this->seller)->get(route('seller.orders.show', $order->order_code));
        $sellerView->assertOk()
            ->assertSee('Sản phẩm B')
            ->assertDontSee('Sản phẩm B Đã Đổi Tên')
            ->assertSee('100.000')
            ->assertDontSee('150.000')
            ->assertSee($oldImageUrl);
    }

    public function test_admin_can_crud_soft_delete_and_restore_products(): void
    {
        $file = UploadedFile::fake()->image('admin-flower.jpg');

        $this->actingAs($this->admin)->post(route('admin.products.store'), [
            'sku' => 'ADM001',
            'name' => 'Hoa Admin Tạo',
            'category_id' => $this->category->id,
            'price' => 350000,
            'description' => 'Hoa tươi cao cấp',
            'image_file' => $file,
            'variants' => [
                ['size' => 'M', 'sku' => 'ADM001-M', 'price' => 350000, 'stock' => 12],
            ],
        ])->assertRedirect(route('admin.products.index'));

        $product = Product::where('sku', 'ADM001')->firstOrFail();

        $this->actingAs($this->admin)->put(route('admin.products.update', $product->id), [
            'name' => 'Hoa Admin Sửa',
            'category_id' => $this->category->id,
            'price' => 380000,
            'status' => 'active',
            'stock' => 25,
        ])->assertRedirect(route('admin.products.index'));

        $this->assertDatabaseHas('products', ['id' => $product->id, 'name' => 'Hoa Admin Sửa']);

        $this->actingAs($this->admin)->delete(route('admin.products.destroy', $product->id))
            ->assertRedirect(route('admin.products.index'));
        $this->assertSoftDeleted('products', ['id' => $product->id]);

        $this->actingAs($this->admin)->get(route('admin.products.trash'))
            ->assertOk()
            ->assertSee('Hoa Admin Sửa');

        $this->actingAs($this->admin)->post(route('admin.products.restore', $product->id))
            ->assertRedirect(route('admin.products.trash'));
        $this->assertNotSoftDeleted('products', ['id' => $product->id]);
    }

    public function test_user_avatar_upload_and_validation(): void
    {
        $avatar = UploadedFile::fake()->image('avatar.webp');

        $this->actingAs($this->customer)->put(route('profile.update'), [
            'name' => 'Khách Hàng Đã Cập Nhật',
            'phone' => '0901000003',
            'avatar' => $avatar,
        ])->assertSessionHas('success');

        $this->customer->refresh();
        $this->assertSame('Khách Hàng Đã Cập Nhật', $this->customer->full_name);
        $this->assertNotNull($this->customer->avatar);
        Storage::disk('public')->assertExists(str_replace('/storage/', '', $this->customer->avatar));

        // Reject invalid non-image file
        $badFile = UploadedFile::fake()->create('script.php', 100);
        $this->actingAs($this->customer)->put(route('profile.update'), [
            'name' => 'Khách Hàng Đã Cập Nhật',
            'phone' => '0901000003',
            'avatar' => $badFile,
        ])->assertSessionHasErrors('avatar');
    }

    public function test_ajax_cart_update_delete_search_and_review(): void
    {
        $product = Product::create([
            'category_id' => $this->category->id,
            'sku' => 'AJAX01',
            'name' => 'Bó Hoa Tulip Hồng',
            'slug' => 'bo-hoa-tulip-hong',
            'description' => 'Tulip nhập khẩu',
            'price' => 250000,
            'status' => 'active',
        ]);
        ProductVariant::create([
            'product_id' => $product->id,
            'sku' => 'AJAX01-STD',
            'size' => 'Tiêu chuẩn',
            'price' => 250000,
            'stock' => 10,
        ]);

        // AJAX Search
        $this->getJson(route('products.ajaxSearch', ['keyword' => 'Tulip']))
            ->assertOk()
            ->assertJsonFragment(['name' => 'Bó Hoa Tulip Hồng', 'sku' => 'AJAX01']);

        // AJAX Add to cart
        $this->actingAs($this->customer)->postJson(route('cart.store'), [
            'product_id' => $product->id,
            'quantity' => 1,
        ])->assertOk()->assertJson(['success' => true, 'cart_count' => 1]);

        $cartItemId = $this->customer->cart()->first()->items()->first()->id;

        // AJAX Update quantity to 2 (total 500.000 >= 300.000 freeship)
        $this->actingAs($this->customer)->patchJson(route('cart.update', $cartItemId), [
            'quantity' => 2,
        ])->assertOk()->assertJson([
            'success' => true,
            'quantity' => 2,
            'cart_count' => 2,
            'subtotal' => 500000,
            'is_eligible_freeship' => true,
        ]);

        // AJAX Review submit
        $this->actingAs($this->customer)->postJson(route('reviews.store', $product->id), [
            'rating' => 5,
            'comment' => 'Hoa tulip rất tươi và thơm!',
        ])->assertOk()->assertJson([
            'success' => true,
            'review_count' => 1,
            'avg_rating' => '5.0',
        ]);

        // AJAX Delete item from cart
        $this->actingAs($this->customer)->deleteJson(route('cart.destroy', $cartItemId))
            ->assertOk()
            ->assertJson(['success' => true, 'is_empty' => true, 'cart_count' => 0]);
    }

    public function test_weather_api_handles_missing_key_and_live_response(): void
    {
        Cache::forget('store_weather_data');
        config(['services.openweather.key' => '']);

        $this->get(route('contact'))
            ->assertOk()
            ->assertSee('Chưa cấu hình OPENWEATHER_API_KEY');

        Cache::forget('store_weather_data');
        config(['services.openweather.key' => 'demo-test-key']);

        Http::fake([
            'api.openweathermap.org/*' => Http::response([
                'name' => 'Ho Chi Minh City',
                'main' => ['temp' => 29.5, 'feels_like' => 31.0, 'humidity' => 70],
                'weather' => [['main' => 'Clouds', 'description' => 'mây rải rác', 'icon' => '03d']],
            ], 200),
        ]);

        $this->get(route('contact'))
            ->assertOk()
            ->assertSee('29.5°C')
            ->assertSee('OpenWeather Live');
    }

    public function test_role_middleware_and_footers_separation(): void
    {
        // Guest redirected to login
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
        $this->get(route('seller.dashboard'))->assertRedirect(route('login'));
        $this->get(route('orders.index'))->assertRedirect(route('login'));

        // Customer blocked from Admin and Seller
        $this->actingAs($this->customer)->get(route('admin.dashboard'))->assertStatus(403);
        $this->actingAs($this->customer)->get(route('seller.dashboard'))->assertStatus(403);
        $this->actingAs($this->customer)->get(route('admin.users.index'))->assertStatus(403);

        // Seller allowed in /seller with Seller Footer, blocked from Admin Users management
        $this->actingAs($this->seller)->get(route('seller.dashboard'))
            ->assertOk()
            ->assertSee('id="seller-footer"', false)
            ->assertDontSee('id="admin-footer"', false);
        $this->actingAs($this->seller)->get(route('admin.users.index'))->assertStatus(403);

        // Admin allowed in /admin and /admin/users with Admin Footer
        $adminRoutes = [
            route('admin.dashboard'),
            route('admin.products.index'),
            route('admin.orders.index'),
            route('admin.users.index'),
            route('admin.categories.index'),
            route('admin.banners.index'),
            route('admin.inventory.index'),
            route('admin.coupons.index'),
        ];
        foreach ($adminRoutes as $url) {
            $this->actingAs($this->admin)->get($url)
                ->assertOk()
                ->assertSee('id="admin-footer"', false)
                ->assertDontSee('id="seller-footer"', false);
        }

        // Seller allowed in all /seller pages with Seller Footer
        $sellerRoutes = [
            route('seller.dashboard'),
            route('seller.products.index'),
            route('seller.products.trash'),
            route('seller.orders.index'),
            route('seller.reviews.index'),
            route('seller.coupons.index'),
            route('seller.chat.index'),
        ];
        foreach ($sellerRoutes as $url) {
            $this->actingAs($this->seller)->get($url)
                ->assertOk()
                ->assertSee('id="seller-footer"', false)
                ->assertDontSee('id="admin-footer"', false);
        }
    }

    public function test_checkout_blocks_soft_deleted_or_hidden_product_in_cart(): void
    {
        $product = Product::create([
            'category_id' => $this->category->id,
            'sku' => 'HIDE01',
            'name' => 'Hoa Sắp Ẩn',
            'slug' => 'hoa-sap-an',
            'price' => 220000,
            'status' => 'active',
        ]);
        ProductVariant::create([
            'product_id' => $product->id,
            'sku' => 'HIDE01-STD',
            'size' => 'Tiêu chuẩn',
            'price' => 220000,
            'stock' => 10,
        ]);

        // Add to cart while active
        $this->actingAs($this->customer)->post(route('cart.store'), [
            'product_id' => $product->id,
            'quantity' => 1,
        ])->assertRedirect(route('cart.index'));

        // Soft delete product before checkout
        $product->delete();

        $res = $this->actingAs($this->customer)->post(route('checkout.placeOrder'), [
            'sender_name' => 'Khách Hàng Một',
            'sender_phone' => '0901000003',
            'recipient_name' => 'Người Nhận',
            'recipient_phone' => '0912345678',
            'delivery_address' => '789 Điện Biên Phủ',
            'delivery_date' => now()->addDay()->format('Y-m-d'),
            'delivery_time' => '17:00 - 19:00',
            'payment_method' => 'COD',
        ]);

        $res->assertRedirect(route('cart.index'));
        $res->assertSessionHas('error');
        $this->assertSame(0, Order::count());
    }

    public function test_seller_delete_product_hides_only_from_customer_not_seller_or_admin(): void
    {
        $imageFile = UploadedFile::fake()->image('hoa-an.jpg');
        $this->actingAs($this->seller)->post(route('seller.products.store'), [
            'category_id' => $this->category->id,
            'sku' => 'VIS001',
            'name' => 'Hoa Hồng Ẩn Khách',
            'price' => 320000,
            'description' => 'Mô tả hoa ẩn khách',
            'status' => 'active',
            'stock' => 5,
            'image_file' => $imageFile,
        ])->assertRedirect(route('seller.products.index'));

        $product = Product::where('sku', 'VIS001')->firstOrFail();

        // Customer places an order before deletion, and otherCustomer keeps it in cart
        $this->actingAs($this->customer)->post(route('cart.store'), [
            'product_id' => $product->id,
            'quantity' => 1,
        ])->assertRedirect(route('cart.index'));

        $this->actingAs($this->customer)->post(route('checkout.placeOrder'), [
            'sender_name' => 'Khách Hàng Một',
            'sender_phone' => '0901000003',
            'recipient_name' => 'Người Nhận C',
            'recipient_phone' => '0912345678',
            'delivery_address' => '100 Pasteur, Q.1',
            'delivery_date' => now()->addDay()->format('Y-m-d'),
            'delivery_time' => '17:00 - 19:00',
            'payment_method' => 'COD',
        ])->assertRedirect();

        $order = Order::firstOrFail();

        $this->actingAs($this->otherCustomer)->post(route('cart.store'), [
            'product_id' => $product->id,
            'quantity' => 1,
        ])->assertRedirect(route('cart.index'));

        // Seller deletes the product (following redirect to seller.products.index)
        $this->actingAs($this->seller)
            ->followingRedirects()
            ->delete(route('seller.products.destroy', $product->id))
            ->assertOk()
            ->assertSee('Hoa Hồng Ẩn Khách')
            ->assertSee('Đã ẩn với khách');

        // Hidden from customer storefront, product detail, AJAX search, cart add, and checkout page
        $this->actingAs($this->customer)->get(route('home'))->assertDontSee('Hoa Hồng Ẩn Khách');
        $this->actingAs($this->customer)->get(route('products.show', $product->slug))->assertNotFound();
        $this->getJson(route('products.ajaxSearch', ['keyword' => 'Hoa Hồng Ẩn Khách']))
            ->assertOk()
            ->assertJson(['count' => 0]);
        $this->actingAs($this->customer)->post(route('cart.store'), [
            'product_id' => $product->id,
            'quantity' => 1,
        ])->assertNotFound();
        $this->actingAs($this->otherCustomer)->get(route('cart.index'))
            ->assertOk()
            ->assertSee('Hoa Hồng Ẩn Khách')
            ->assertSee('Sản phẩm đã ngừng kinh doanh');
        $this->actingAs($this->otherCustomer)->get(route('checkout.index'))
            ->assertRedirect(route('cart.index'))
            ->assertSessionHas('error');

        // Still visible and editable in Seller & Admin product lists, inventory, and orders
        $this->actingAs($this->seller)->get(route('seller.products.index'))
            ->assertOk()
            ->assertSee('Hoa Hồng Ẩn Khách')
            ->assertSee('Đã ẩn với khách');

        $this->actingAs($this->seller)->get(route('seller.products.index', ['status' => 'trashed']))
            ->assertOk()
            ->assertSee('Hoa Hồng Ẩn Khách');

        $this->actingAs($this->seller)->get(route('seller.products.edit', $product->id))
            ->assertOk()
            ->assertSee('Hoa Hồng Ẩn Khách')
            ->assertSee('Khôi phục hiển thị');

        $this->actingAs($this->admin)->get(route('admin.products.index'))
            ->assertOk()
            ->assertSee('Hoa Hồng Ẩn Khách')
            ->assertSee('Đã ẩn với khách');

        $this->actingAs($this->admin)->get(route('admin.products.edit', $product->id))
            ->assertOk()
            ->assertSee('Hoa Hồng Ẩn Khách');

        $this->actingAs($this->admin)->get(route('admin.inventory.index'))
            ->assertOk()
            ->assertSee('Hoa Hồng Ẩn Khách')
            ->assertSee('Đã ẩn với khách');

        $this->actingAs($this->seller)->get(route('seller.orders.index'))
            ->assertOk()
            ->assertSee('Hoa Hồng Ẩn Khách')
            ->assertSee('Đã ẩn với khách');

        $this->actingAs($this->seller)->get(route('seller.orders.show', $order->order_code))
            ->assertOk()
            ->assertSee('Hoa Hồng Ẩn Khách')
            ->assertSee('Đã ẩn với khách')
            ->assertSee(route('seller.products.edit', $product->id), false);

        $this->actingAs($this->admin)->get(route('admin.orders.index'))
            ->assertOk()
            ->assertSee('Hoa Hồng Ẩn Khách')
            ->assertSee('Đã ẩn với khách');

        $this->actingAs($this->admin)->get(route('admin.orders.show', $order->order_code))
            ->assertOk()
            ->assertSee('Hoa Hồng Ẩn Khách')
            ->assertSee('Đã ẩn với khách')
            ->assertSee(route('admin.products.edit', $product->id), false);

        // Customer still sees historical order snapshot
        $this->actingAs($this->customer)->get(route('orders.show', $order->order_code))
            ->assertOk()
            ->assertSee('Hoa Hồng Ẩn Khách');

        // Restore from Seller index brings product back to customer storefront
        $this->actingAs($this->seller)
            ->followingRedirects()
            ->post(route('seller.products.restore', $product->id), [
                'redirect_to' => 'index',
            ])
            ->assertOk()
            ->assertSee('Hoa Hồng Ẩn Khách');

        $this->actingAs($this->customer)->get(route('home'))->assertSee('Hoa Hồng Ẩn Khách');
        $this->actingAs($this->customer)->get(route('products.show', $product->slug))->assertOk();
    }
}
