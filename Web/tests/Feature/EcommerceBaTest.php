<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Promotion;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class EcommerceBaTest extends TestCase
{
    use RefreshDatabase;

    protected User $customer;
    protected Product $flower;
    protected Product $card;
    protected ProductVariant $variantM;

    protected function setUp(): void
    {
        parent::setUp();

        // 1. Setup Roles
        $roleCustomer = Role::create(['name' => 'Khách hàng', 'slug' => 'customer']);
        $roleAdmin = Role::create(['name' => 'Quản trị viên', 'slug' => 'admin']);

        // 2. Setup Customer per BA Section 4.6 (Nguyễn An)
        $this->customer = User::create([
            'role_id' => $roleCustomer->id,
            'full_name' => 'Nguyễn An',
            'email' => 'an.nguyen@example.com',
            'phone' => '0901234567',
            'password' => Hash::make('An@123456'),
            'status' => 'active',
        ]);

        // 3. Setup Categories (CAT001: Hoa sinh nhật, CAT006: Quà tặng)
        $catBirthday = Category::create([
            'category_code' => 'CAT001',
            'name' => 'Hoa sinh nhật',
            'slug' => 'hoa-sinh-nhat',
            'status' => 'active',
        ]);

        $catGifts = Category::create([
            'category_code' => 'CAT006',
            'name' => 'Quà tặng',
            'slug' => 'qua-tang',
            'status' => 'active',
        ]);

        // 4. Setup Products per BA Section 4.4, 4.5, 4.6
        $this->flower = Product::create([
            'category_id' => $catBirthday->id,
            'sku' => 'FLW001',
            'name' => 'Bó hoa hồng pastel',
            'slug' => 'bo-hoa-hong-pastel',
            'price' => 450000.00,
            'occasion' => 'Sinh nhật',
            'color' => 'Hồng pastel',
            'status' => 'active',
        ]);

        $this->variantM = ProductVariant::create([
            'product_id' => $this->flower->id,
            'sku' => 'FLW001-M',
            'size' => 'M',
            'price' => 450000.00,
            'stock' => 30,
        ]);

        $this->card = Product::create([
            'category_id' => $catGifts->id,
            'sku' => 'GIFT001',
            'name' => 'Thiệp chúc mừng',
            'slug' => 'thiep-chuc-mung',
            'price' => 20000.00,
            'status' => 'active',
        ]);

        ProductVariant::create([
            'product_id' => $this->card->id,
            'sku' => 'GIFT001-STD',
            'size' => 'Tiêu chuẩn',
            'price' => 20000.00,
            'stock' => 100,
        ]);

        // 5. Setup Promotion per BA Section 4.6 (GIAM30K)
        Promotion::create([
            'code' => 'GIAM30K',
            'discount_type' => 'fixed',
            'discount_value' => 30000.00,
            'min_order_amount' => 200000.00,
            'is_active' => true,
        ]);
    }

    /** TC01: Đăng ký bằng email mới -> Thành công */
    public function test_tc01_register_with_new_email_succeeds()
    {
        $response = $this->post('/register', [
            'name' => 'Trần Minh',
            'email' => 'tranminh@example.com',
            'phone' => '0912345678',
            'password' => 'Pass@123',
            'password_confirmation' => 'Pass@123',
        ]);

        $response->assertRedirect(route('home'));
        $this->assertDatabaseHas('users', ['email' => 'tranminh@example.com']);
    }

    /** TC02: Đăng ký email trùng -> Hiển thị lỗi */
    public function test_tc02_register_with_duplicate_email_fails()
    {
        $response = $this->post('/register', [
            'name' => 'Nguyễn An Clone',
            'email' => 'an.nguyen@example.com',
            'phone' => '0988776655',
            'password' => 'Pass@123',
            'password_confirmation' => 'Pass@123',
        ]);

        $response->assertSessionHasErrors('email');
    }

    /** TC03: Đăng nhập sai mật khẩu -> Không cho đăng nhập */
    public function test_tc03_login_with_wrong_password_fails()
    {
        $response = $this->post('/login', [
            'login' => 'an.nguyen@example.com',
            'password' => 'SaiMatKhau123',
        ]);

        $response->assertSessionHasErrors('login');
        $this->assertGuest();
    }

    /** TC04: Tìm kiếm sản phẩm -> Hiển thị kết quả phù hợp */
    public function test_tc04_product_search_returns_matches()
    {
        $response = $this->get('/?keyword=hoa hồng pastel');
        $response->assertStatus(200);
        $response->assertSee('Bó hoa hồng pastel');
        $response->assertSee('FLW001');
    }

    /** TC05: Tìm sản phẩm không tồn tại -> Hiển thị không tìm thấy */
    public function test_tc05_product_search_not_found()
    {
        $response = $this->get('/?keyword=HoaKhongTonTai999');
        $response->assertStatus(200);
        $response->assertSee('Không tìm thấy mẫu hoa phù hợp');
    }

    /** TC06 & TC09: Thêm giỏ hàng, đặt hàng COD và tính tiền chuẩn BA (Hoa 450k + Thiệp 20k + Ship 35k - Giảm 30k = 475k) */
    public function test_tc06_and_tc09_cart_and_checkout_calculation()
    {
        // Add flower (450,000đ)
        $this->actingAs($this->customer)->post('/cart', [
            'product_id' => $this->flower->id,
            'variant_id' => $this->variantM->id,
            'quantity' => 1,
        ]);

        // Add greeting card (20,000đ)
        $this->actingAs($this->customer)->post('/cart', [
            'product_id' => $this->card->id,
            'quantity' => 1,
        ]);

        // Apply promotion GIAM30K (-30,000đ)
        $this->actingAs($this->customer)->post('/checkout/coupon', [
            'coupon_code' => 'GIAM30K',
        ]);

        // Place order (Shipping fee 35,000đ)
        // Expected: Subtotal 470,000đ + Ship 35,000đ - Discount 30,000đ = Total 475,000đ (Section 4.6)
        $response = $this->actingAs($this->customer)->post('/checkout', [
            'sender_name' => 'Nguyễn An',
            'sender_phone' => '0901234567',
            'recipient_name' => 'Trần Minh',
            'recipient_phone' => '0912345678',
            'delivery_address' => '12 Nguyễn Trãi, TP.HCM',
            'delivery_date' => date('Y-m-d', strtotime('+1 day')),
            'delivery_time' => '17:00 - 19:00',
            'card_message' => 'Chúc mừng sinh nhật vui vẻ!',
            'note' => 'Gọi trước khi giao',
            'payment_method' => 'COD',
        ]);

        $order = Order::first();
        $this->assertNotNull($order);
        $this->assertEquals(470000.00, (float)$order->subtotal);
        $this->assertEquals(35000.00, (float)$order->shipping_fee);
        $this->assertEquals(30000.00, (float)$order->discount_amount);
        $this->assertEquals(475000.00, (float)$order->total_amount);
        $this->assertEquals(Order::STATUS_PENDING, $order->status);
        $this->assertEquals(Order::PAYMENT_UNPAID, $order->payment_status);

        // Check stock deduction (Rule BR05)
        $this->variantM->refresh();
        $this->assertEquals(29, $this->variantM->stock);
    }

    /** TC07: Đặt vượt tồn kho -> Không cho phép */
    public function test_tc07_order_exceeding_stock_rejected()
    {
        $response = $this->actingAs($this->customer)->post('/cart', [
            'product_id' => $this->flower->id,
            'variant_id' => $this->variantM->id,
            'quantity' => 100, // Available is only 30
        ]);

        $response->assertSessionHas('error');
    }

    /** TC08: Đặt hàng thiếu địa chỉ -> Yêu cầu bổ sung */
    public function test_tc08_checkout_missing_address_fails()
    {
        $this->actingAs($this->customer)->post('/cart', [
            'product_id' => $this->flower->id,
            'quantity' => 1,
        ]);

        $response = $this->actingAs($this->customer)->post('/checkout', [
            'sender_name' => 'Nguyễn An',
            'sender_phone' => '0901234567',
            'recipient_name' => 'Trần Minh',
            'recipient_phone' => '0912345678',
            // Missing delivery_address
            'delivery_date' => date('Y-m-d', strtotime('+1 day')),
            'delivery_time' => '17:00 - 19:00',
            'payment_method' => 'COD',
        ]);

        $response->assertSessionHasErrors('delivery_address');
    }

    /** TC10: Thanh toán online thành công -> Cập nhật PAID, status CONFIRMED */
    public function test_tc10_online_payment_success()
    {
        $order = Order::create([
            'order_code' => 'FLWTEST001',
            'user_id' => $this->customer->id,
            'subtotal' => 450000,
            'shipping_fee' => 35000,
            'total_amount' => 485000,
            'status' => Order::STATUS_PENDING,
            'payment_status' => Order::PAYMENT_UNPAID,
            'payment_method' => 'Payment Gateway',
            'recipient_name' => 'Trần Minh',
            'recipient_phone' => '0912345678',
            'delivery_address' => '12 Nguyễn Trãi, TP.HCM',
        ]);

        $response = $this->actingAs($this->customer)->post("/payment/gateway/{$order->order_code}", [
            'action' => 'success',
        ]);

        $order->refresh();
        $this->assertEquals(Order::PAYMENT_PAID, $order->payment_status);
        $this->assertEquals(Order::STATUS_CONFIRMED, $order->status);
    }

    /** TC11: Hủy đơn hợp lệ -> Cập nhật CANCELLED, hoàn tồn kho */
    public function test_tc11_cancel_order_releases_stock()
    {
        $this->variantM->stock = 29;
        $this->variantM->save();

        $order = Order::create([
            'order_code' => 'FLWCANCEL01',
            'user_id' => $this->customer->id,
            'subtotal' => 450000,
            'total_amount' => 450000,
            'status' => Order::STATUS_PENDING,
            'payment_status' => Order::PAYMENT_UNPAID,
            'recipient_name' => 'Trần Minh',
            'recipient_phone' => '0912345678',
            'delivery_address' => '12 Nguyễn Trãi',
        ]);

        $order->items()->create([
            'product_id' => $this->flower->id,
            'variant_id' => $this->variantM->id,
            'product_name' => $this->flower->name,
            'unit_price' => 450000,
            'quantity' => 1,
            'subtotal' => 450000,
        ]);

        $response = $this->actingAs($this->customer)->post("/orders/{$order->order_code}/cancel");
        $response->assertSessionHas('success');

        $order->refresh();
        $this->assertEquals(Order::STATUS_CANCELLED, $order->status);

        $this->variantM->refresh();
        $this->assertEquals(30, $this->variantM->stock);
    }

    /** TC12: Khách xem đơn người khác -> Bị từ chối truy cập (403) */
    public function test_tc12_customer_cannot_view_other_order()
    {
        $roleCustomer = Role::where('slug', 'customer')->first();
        $otherUser = User::create([
            'role_id' => $roleCustomer->id,
            'full_name' => 'Người khác',
            'email' => 'other@example.com',
            'phone' => '0999888777',
            'password' => Hash::make('Pass@123'),
        ]);

        $order = Order::create([
            'order_code' => 'FLWSECRET01',
            'user_id' => $otherUser->id,
            'subtotal' => 500000,
            'total_amount' => 500000,
            'status' => Order::STATUS_PENDING,
            'payment_status' => Order::PAYMENT_UNPAID,
            'recipient_name' => 'Bí mật',
            'recipient_phone' => '0912345678',
            'delivery_address' => 'HN',
        ]);

        $response = $this->actingAs($this->customer)->get("/orders/{$order->order_code}");
        $response->assertStatus(403);
    }
}
