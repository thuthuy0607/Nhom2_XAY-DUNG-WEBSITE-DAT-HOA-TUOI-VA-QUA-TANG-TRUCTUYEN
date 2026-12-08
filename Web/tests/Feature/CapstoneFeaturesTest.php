<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CapstoneFeaturesTest extends TestCase
{
    use RefreshDatabase;

    private User $customer;
    private User $seller;
    private User $admin;
    private Category $category;
    private Product $product;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');

        $roleCustomer = Role::create(['name' => 'Khách hàng', 'slug' => 'customer']);
        $roleSeller = Role::create(['name' => 'Người bán hàng', 'slug' => 'seller']);
        $roleAdmin = Role::create(['name' => 'Quản trị viên', 'slug' => 'admin']);

        $this->customer = User::create([
            'role_id' => $roleCustomer->id,
            'full_name' => 'Nguyễn Khách',
            'email' => 'khach@example.com',
            'phone' => '0901112222',
            'password' => bcrypt('Password@123'),
            'status' => 'active',
        ]);

        $this->seller = User::create([
            'role_id' => $roleSeller->id,
            'full_name' => 'MayFlower Shop',
            'email' => 'seller@example.com',
            'phone' => '0903334444',
            'password' => bcrypt('Password@123'),
            'status' => 'active',
        ]);

        $this->admin = User::create([
            'role_id' => $roleAdmin->id,
            'full_name' => 'Admin Boss',
            'email' => 'admin@example.com',
            'phone' => '0905556666',
            'password' => bcrypt('Password@123'),
            'status' => 'active',
        ]);

        $this->category = Category::create([
            'category_code' => 'CAT_TEST',
            'name' => 'Hoa Tình Yêu',
            'slug' => 'hoa-tinh-yeu',
            'status' => 'active',
        ]);

        $this->product = Product::create([
            'category_id' => $this->category->id,
            'sku' => 'FLW_TEST',
            'name' => 'Bó Hồng Đỏ',
            'slug' => 'bo-hong-do-test',
            'description' => 'Hoa hồng nhung đỏ thắm',
            'price' => 300000,
            'status' => 'active',
            'image' => 'https://example.com/test.jpg',
        ]);

        ProductVariant::create([
            'product_id' => $this->product->id,
            'sku' => 'FLW_TEST-STD',
            'size' => 'Tiêu chuẩn',
            'price' => 300000,
            'stock' => 20,
        ]);
    }

    /**
     * Test Seller Middleware protects /seller routes from unauthenticated & normal customers.
     */
    public function test_seller_middleware_authorization(): void
    {
        // 1. Guest redirected to login
        $guestRes = $this->get('/seller');
        $guestRes->assertRedirect(route('login'));

        // 2. Customer forbidden (403)
        $customerRes = $this->actingAs($this->customer)->get('/seller');
        $customerRes->assertStatus(403);

        // 3. Seller allowed (200)
        $sellerRes = $this->actingAs($this->seller)->get('/seller');
        $sellerRes->assertStatus(200);

        // 4. Admin allowed (200)
        $adminRes = $this->actingAs($this->admin)->get('/seller');
        $adminRes->assertStatus(200);
    }

    /**
     * Test Soft Delete and Restore for Products.
     */
    public function test_product_soft_delete_and_restore(): void
    {
        // Soft delete
        $delRes = $this->actingAs($this->seller)->delete("/seller/products/{$this->product->id}");
        $delRes->assertRedirect(route('seller.products.index'));

        $this->assertSoftDeleted('products', ['id' => $this->product->id]);

        // Trashed product appears in trash view
        $trashRes = $this->actingAs($this->seller)->get('/seller/products/trash');
        $trashRes->assertStatus(200);
        $trashRes->assertSee($this->product->name);

        // Restore
        $restoreRes = $this->actingAs($this->seller)->post("/seller/products/{$this->product->id}/restore");
        $restoreRes->assertRedirect(route('seller.products.trash'));

        $this->assertNotSoftDeleted('products', ['id' => $this->product->id]);
    }

    /**
     * Test Live Chat system endpoints.
     */
    public function test_live_chat_init_and_send(): void
    {
        // Init conversation as customer
        $initRes = $this->actingAs($this->customer)->get('/chat/init');
        $initRes->assertStatus(200);
        $initRes->assertJsonFragment(['authenticated' => true]);

        $conversationId = $initRes->json('conversation_id');
        $this->assertNotNull($conversationId);

        // Send a text message with image
        $file = UploadedFile::fake()->image('custom_flower.jpg');
        $sendRes = $this->actingAs($this->customer)->post('/chat/send', [
            'conversation_id' => $conversationId,
            'message' => 'Shop ơi mẫu này còn hoa không?',
            'image' => $file,
        ]);

        $sendRes->assertStatus(200);
        $sendRes->assertJsonFragment(['success' => true]);

        $this->assertDatabaseHas('messages', [
            'conversation_id' => $conversationId,
            'sender_id' => $this->customer->id,
            'message' => 'Shop ơi mẫu này còn hoa không?',
        ]);

        // Seller replies
        $replyRes = $this->actingAs($this->seller)->post("/seller/chat/{$conversationId}/reply", [
            'message' => 'Dạ shop còn bạn nhé!',
        ]);
        $replyRes->assertRedirect();

        $this->assertDatabaseHas('messages', [
            'conversation_id' => $conversationId,
            'sender_id' => $this->seller->id,
            'message' => 'Dạ shop còn bạn nhé!',
        ]);
    }

    /**
     * Test AJAX Add to Cart returns JSON response without page reload.
     */
    public function test_ajax_add_to_cart(): void
    {
        $response = $this->actingAs($this->customer)->postJson(route('cart.store'), [
            'product_id' => $this->product->id,
            'quantity' => 2,
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'cart_count' => 2,
        ]);
    }

    /**
     * Test customer review submission with photo.
     */
    public function test_customer_review_submission(): void
    {
        $file = UploadedFile::fake()->image('review.jpg');

        $response = $this->actingAs($this->customer)->post(route('reviews.store', $this->product->id), [
            'rating' => 5,
            'comment' => 'Hoa tươi rất đẹp, đóng gói cẩn thận!',
            'image' => $file,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('reviews', [
            'product_id' => $this->product->id,
            'user_id' => $this->customer->id,
            'rating' => 5,
            'comment' => 'Hoa tươi rất đẹp, đóng gói cẩn thận!',
        ]);
    }
}
