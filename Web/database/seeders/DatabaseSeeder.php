<?php

namespace Database\Seeders;

use App\Models\Address;
use App\Models\Banner;
use App\Models\Category;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use App\Models\Promotion;
use App\Models\Review;
use App\Models\Role;
use App\Models\Supplier;
use App\Models\User;
use App\Services\PermissionCatalog;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Roles per Section 3.1
        $roleAdmin = Role::firstOrCreate(['slug' => 'admin'], ['name' => 'Quản trị viên', 'description' => 'Quản lý toàn bộ hệ thống']);
        $roleSeller = Role::firstOrCreate(['slug' => 'seller'], ['name' => 'Người bán hàng (Seller)', 'description' => 'Chủ shop hoa, đăng sản phẩm, xử lý đơn và chăm sóc khách hàng']);
        $roleSales = Role::firstOrCreate(['slug' => 'sales'], ['name' => 'Nhân viên Bán hàng', 'description' => 'Tiếp nhận và xác nhận đơn hàng']);
        $roleWarehouse = Role::firstOrCreate(['slug' => 'warehouse'], ['name' => 'Nhân viên Kho', 'description' => 'Chuẩn bị và cắm hoa theo yêu cầu']);
        $roleShipper = Role::firstOrCreate(['slug' => 'shipper'], ['name' => 'Nhân viên Giao hàng', 'description' => 'Giao hoa đến tay người nhận']);
        $roleCustomer = Role::firstOrCreate(['slug' => 'customer'], ['name' => 'Khách hàng', 'description' => 'Đặt hoa và thanh toán']);

        // 2. Users per Section 1.3
        $admin = User::firstOrCreate(['email' => 'admin@example.com'], [
            'role_id' => $roleAdmin->id,
            'full_name' => 'Quản trị viên Bloom & Gift',
            'phone' => '0900000001',
            'password' => Hash::make('Admin@123456'),
            'status' => 'active',
        ]);

        $seller = User::firstOrCreate(['email' => 'seller@example.com'], [
            'role_id' => $roleSeller->id,
            'full_name' => 'Tiệm Hoa MayFlower (Seller)',
            'phone' => '0900000005',
            'password' => Hash::make('Seller@123456'),
            'status' => 'active',
        ]);

        $sales = User::firstOrCreate(['email' => 'sales@example.com'], [
            'role_id' => $roleSales->id,
            'full_name' => 'Nhân viên Bán hàng',
            'phone' => '0900000002',
            'password' => Hash::make('Sales@123456'),
            'status' => 'active',
        ]);

        $warehouse = User::firstOrCreate(['email' => 'warehouse@example.com'], [
            'role_id' => $roleWarehouse->id,
            'full_name' => 'Nhân viên Kho hoa',
            'phone' => '0900000003',
            'password' => Hash::make('Warehouse@123456'),
            'status' => 'active',
        ]);

        $shipper = User::firstOrCreate(['email' => 'shipper@example.com'], [
            'role_id' => $roleShipper->id,
            'full_name' => 'Nhân viên Giao hoa',
            'phone' => '0900000004',
            'password' => Hash::make('Shipper@123456'),
            'status' => 'active',
        ]);

        // Customer Nguyen An per BA Section 4.6
        $customer = User::firstOrCreate(['email' => 'an.nguyen@example.com'], [
            'role_id' => $roleCustomer->id,
            'full_name' => 'Nguyễn An',
            'phone' => '0901234567',
            'password' => Hash::make('An@123456'),
            'status' => 'active',
        ]);

        // Customer Default Address
        Address::firstOrCreate(['user_id' => $customer->id, 'is_default' => true], [
            'recipient_name' => 'Trần Minh',
            'phone' => '0912345678',
            'address' => '12 Nguyễn Trãi, Phường Bến Thành, Quận 1, TP.HCM',
        ]);

        // 3. Categories per Section 5.2
        $catBirthday = Category::updateOrCreate(['category_code' => 'CAT001'], [
            'name' => 'Hoa sinh nhật',
            'slug' => 'hoa-sinh-nhat',
            'description' => 'Mẫu hoa tươi chúc mừng sinh nhật rực rỡ và ý nghĩa',
            'image' => '/storage/categories/hoa-sinh-nhat.jpg',
            'status' => 'active',
        ]);

        $catOpening = Category::updateOrCreate(['category_code' => 'CAT002'], [
            'name' => 'Hoa khai trương',
            'slug' => 'hoa-khai-truong',
            'description' => 'Kệ hoa, lẵng hoa chúc mừng khai trương hồng phát',
            'image' => '/storage/categories/hoa-khai-truong.jpg',
            'status' => 'active',
        ]);

        $catLove = Category::updateOrCreate(['category_code' => 'CAT003'], [
            'name' => 'Hoa tình yêu',
            'slug' => 'hoa-tinh-yeu',
            'description' => 'Hoa hồng, hoa tươi trao gửi lời yêu thương ngọt ngào',
            'image' => '/storage/categories/hoa-tinh-yeu.jpg',
            'status' => 'active',
        ]);

        $catWedding = Category::updateOrCreate(['category_code' => 'CAT004'], [
            'name' => 'Hoa cưới',
            'slug' => 'hoa-cuoi',
            'description' => 'Hoa cưới cầm tay cô dâu và trang trí tiệc cưới trang nhã',
            'image' => '/storage/categories/hoa-cuoi.jpg',
            'status' => 'active',
        ]);

        $catCondolence = Category::updateOrCreate(['category_code' => 'CAT005'], [
            'name' => 'Hoa chia buồn',
            'slug' => 'hoa-chia-buon',
            'description' => 'Vòng hoa viếng trang trọng bày tỏ sự thành kính',
            'image' => '/storage/categories/hoa-chia-buon.jpg',
            'status' => 'active',
        ]);

        $catGifts = Category::updateOrCreate(['category_code' => 'CAT006'], [
            'name' => 'Quà tặng kèm',
            'slug' => 'qua-tang',
            'description' => 'Thiệp chúc mừng viết tay, gấu bông, hộp quà và phụ kiện',
            'image' => '/storage/categories/qua-tang.jpg',
            'status' => 'active',
        ]);

        $catAnniversary = Category::updateOrCreate(['category_code' => 'CAT007'], [
            'name' => 'Hoa kỷ niệm',
            'slug' => 'hoa-ky-niem',
            'description' => 'Các mẫu hoa sang trọng kỷ niệm ngày cưới, ngày gắn kết',
            'image' => '/storage/categories/hoa-ky-niem.jpg',
            'status' => 'active',
        ]);

        $catCombo = Category::updateOrCreate(['category_code' => 'CAT008'], [
            'name' => 'Combo hoa & quà',
            'slug' => 'combo-hoa-qua',
            'description' => 'Bộ quà tặng phối hợp hoa tươi và phụ kiện tinh tế',
            'image' => '/storage/categories/combo-hoa-qua.jpg',
            'status' => 'active',
        ]);

        // 4. Products Catalog (Using real uploaded images in Laravel Storage)

        // FLW001: Bó hồng pastel (Best Seller)
        $flw001 = Product::updateOrCreate(['sku' => 'FLW001'], [
            'category_id' => $catBirthday->id,
            'name' => 'Bó hồng pastel',
            'slug' => 'bo-hong-pastel',
            'description' => 'Thành phần gồm hoa hồng pastel phớt, hoa cúc trắng nhỏ xinh và giấy gói hồng phấn. Bó hoa mang ý nghĩa gửi gắm tình cảm dịu dàng, ngọt ngào.',
            'price' => 299000.00,
            'image' => '/storage/flowers/hoa-sinh-nhat/bo-hong-pastel-cuc-hoa-mi.jpg',
            'occasion' => 'Sinh nhật',
            'color' => 'Hồng pastel',
            'status' => 'active',
        ]);
        ProductVariant::updateOrCreate(['sku' => 'FLW001-S'], ['product_id' => $flw001->id, 'size' => 'S', 'price' => 259000.00, 'stock' => 25]);
        ProductVariant::updateOrCreate(['sku' => 'FLW001-M'], ['product_id' => $flw001->id, 'size' => 'M', 'price' => 299000.00, 'stock' => 35]);
        ProductVariant::updateOrCreate(['sku' => 'FLW001-L'], ['product_id' => $flw001->id, 'size' => 'L', 'price' => 389000.00, 'stock' => 20]);
        ProductImage::firstOrCreate(['product_id' => $flw001->id, 'image_url' => '/storage/flowers/hoa-ky-niem/bo-hoa-ky-niem-hong-pastel-diu-dang.jpg'], ['is_primary' => false]);

        // FLW005: Bó hồng trái tim trắng tinh khôi
        $flw005 = Product::updateOrCreate(['sku' => 'FLW005'], [
            'category_id' => $catLove->id,
            'name' => 'Bó hồng trắng tinh khôi',
            'slug' => 'tulip-trang-tinh-khoi',
            'description' => 'Bó hoa hồng trắng kem xếp hình trái tim tinh tế, biểu tượng cho sự thuần khiết, chân thành và khởi đầu trọn vẹn.',
            'price' => 349000.00,
            'image' => '/storage/flowers/hoa-tinh-yeu/bo-hoa-trai-tim-hong-trang-kem.jpg',
            'occasion' => 'Kỷ niệm',
            'color' => 'Trắng',
            'status' => 'active',
        ]);
        ProductVariant::updateOrCreate(['sku' => 'FLW005-STD'], ['product_id' => $flw005->id, 'size' => 'Tiêu chuẩn', 'price' => 349000.00, 'stock' => 30]);

        // FLW006: Bó hoa dịu dàng đa sắc pastel
        $flw006 = Product::updateOrCreate(['sku' => 'FLW006'], [
            'category_id' => $catBirthday->id,
            'name' => 'Bó hoa dịu dàng pastel',
            'slug' => 'gio-hoa-diu-dang',
            'description' => 'Bó hoa phối hồng pastel, đồng tiền, cẩm tú cầu và hoa phụ đa sắc dịu nhẹ, thích hợp chúc mừng sinh nhật bạn bè và người thân.',
            'price' => 399000.00,
            'image' => '/storage/flowers/hoa-sinh-nhat/bo-hoa-da-sac-pastel.jpg',
            'occasion' => 'Sinh nhật',
            'color' => 'Hồng pastel',
            'status' => 'active',
        ]);
        ProductVariant::updateOrCreate(['sku' => 'FLW006-STD'], ['product_id' => $flw006->id, 'size' => 'Tiêu chuẩn', 'price' => 399000.00, 'stock' => 20]);

        // FLW007: Giỏ hoa khai trương vàng rực rỡ
        $flw007 = Product::updateOrCreate(['sku' => 'FLW007'], [
            'category_id' => $catOpening->id,
            'name' => 'Giỏ hoa khai trương rực rỡ',
            'slug' => 'bo-huong-duong-ruc-ro',
            'description' => 'Giỏ hoa hồng vàng kết hợp lan vũ nữ và lá bạc sang trọng, biểu tượng của sự may mắn, thịnh vượng và khởi đầu hanh thông.',
            'price' => 479000.00,
            'image' => '/storage/flowers/hoa-khai-truong/gio-hoa-khai-truong-vang-thinh-vuong.jpg',
            'occasion' => 'Khai trương',
            'color' => 'Vàng',
            'status' => 'active',
        ]);
        ProductVariant::updateOrCreate(['sku' => 'FLW007-STD'], ['product_id' => $flw007->id, 'size' => 'Tiêu chuẩn', 'price' => 479000.00, 'stock' => 45]);

        // FLW008: Bó hồng tình yêu
        $flw008 = Product::updateOrCreate(['sku' => 'FLW008'], [
            'category_id' => $catLove->id,
            'name' => 'Bó hồng tình yêu',
            'slug' => 'bo-hong-tinh-yeu',
            'description' => 'Bó hoa hồng đỏ nhung tạo hình trái tim quyến rũ kết hợp giấy gói trắng và nơ lụa cao cấp, mang trọn lời thổ lộ nồng nàn.',
            'price' => 419000.00,
            'image' => '/storage/flowers/hoa-tinh-yeu/bo-hoa-trai-tim-hong-do.jpg',
            'occasion' => 'Tình yêu',
            'color' => 'Đỏ',
            'status' => 'active',
        ]);
        ProductVariant::updateOrCreate(['sku' => 'FLW008-STD'], ['product_id' => $flw008->id, 'size' => 'Tiêu chuẩn', 'price' => 419000.00, 'stock' => 30]);

        // FLW009: Bó hoa trắng nhẹ nhàng
        $flw009 = Product::updateOrCreate(['sku' => 'FLW009'], [
            'category_id' => $catBirthday->id,
            'name' => 'Bó hoa trắng nhẹ nhàng',
            'slug' => 'bo-baby-nhe-nhang',
            'description' => 'Hoa hồng trắng, cúc trắng và lan ý gói theo phong cách Hàn Quốc tối giản, thanh tao và tinh khiết.',
            'price' => 299000.00,
            'image' => '/storage/flowers/hoa-sinh-nhat/bo-hoa-trang-tinh-khoi.jpg',
            'occasion' => 'Sinh nhật',
            'color' => 'Trắng',
            'status' => 'active',
        ]);
        ProductVariant::updateOrCreate(['sku' => 'FLW009-STD'], ['product_id' => $flw009->id, 'size' => 'Tiêu chuẩn', 'price' => 299000.00, 'stock' => 50]);

        // FLW010: Lẵng hoa khai trương thanh lịch
        $flw010 = Product::updateOrCreate(['sku' => 'FLW010'], [
            'category_id' => $catOpening->id,
            'name' => 'Lẵng hoa thanh lịch',
            'slug' => 'binh-hoa-thanh-lich',
            'description' => 'Lẵng hoa chúc mừng sang trọng cắm phối lan hồ điệp trắng hồng, hoa hồng kem và hoa ly đài các cho không gian khai trương.',
            'price' => 659000.00,
            'image' => '/storage/flowers/hoa-khai-truong/lang-hoa-khai-truong-hong-trang.jpg',
            'occasion' => 'Khai trương',
            'color' => 'Hồng pastel',
            'status' => 'active',
        ]);
        ProductVariant::updateOrCreate(['sku' => 'FLW010-STD'], ['product_id' => $flw010->id, 'size' => 'Tiêu chuẩn', 'price' => 659000.00, 'stock' => 15]);

        // FLW011: Bó hồng trái tim ngọt ngào
        $flw011 = Product::updateOrCreate(['sku' => 'FLW011'], [
            'category_id' => $catLove->id,
            'name' => 'Bó hồng trái tim ngọt ngào',
            'slug' => 'bo-tulip-ngot-ngao',
            'description' => 'Bó hoa hồng hồng phấn tạo hình trái tim kết đôi cánh thiên thần lãng mạn, dành riêng cho những khoảnh khắc ngọt ngào.',
            'price' => 499000.00,
            'image' => '/storage/flowers/hoa-tinh-yeu/bo-hoa-trai-tim-hong-pastel.jpg',
            'occasion' => 'Tình yêu',
            'color' => 'Hồng pastel',
            'status' => 'active',
        ]);
        ProductVariant::updateOrCreate(['sku' => 'FLW011-STD'], ['product_id' => $flw011->id, 'size' => 'Tiêu chuẩn', 'price' => 499000.00, 'stock' => 25]);

        // FLW002: Kệ hoa khai trương Đại Cát
        $flw002 = Product::updateOrCreate(['sku' => 'FLW002'], [
            'category_id' => $catOpening->id,
            'name' => 'Kệ hoa khai trương Phát Tài',
            'slug' => 'lang-hoa-khai-truong-phat-tai',
            'description' => 'Kệ hoa khai trương tone đỏ thắm phối hợp hoa hồng đỏ, lan hồ điệp và lá phụ sang trọng, mang lời chúc tấn tài tấn lộc.',
            'price' => 950000.00,
            'image' => '/storage/flowers/hoa-khai-truong/ke-hoa-khai-truong-dai-cat-do.jpg',
            'occasion' => 'Khai trương',
            'color' => 'Đỏ',
            'status' => 'active',
        ]);
        ProductVariant::updateOrCreate(['sku' => 'FLW002-STD'], ['product_id' => $flw002->id, 'size' => 'Tiêu chuẩn', 'price' => 950000.00, 'stock' => 25]);

        // GIFT003: Thỏ bông đáng yêu
        $gift003 = Product::updateOrCreate(['sku' => 'GIFT003'], [
            'category_id' => $catGifts->id,
            'name' => 'Thỏ bông đáng yêu',
            'slug' => 'gau-bong-dang-yeu',
            'description' => 'Thỏ bông lông mịn trắng kem thắt nơ ruy băng hồng mềm mại, món quà kèm hoàn hảo cùng bó hoa tươi thắm.',
            'price' => 199000.00,
            'image' => '/storage/gifts/qua-tang/tho-bong-kem-ruy-bang-hong.jpg',
            'occasion' => 'Quà tặng',
            'color' => 'Trắng kem',
            'status' => 'active',
        ]);
        ProductVariant::updateOrCreate(['sku' => 'GIFT003-STD'], ['product_id' => $gift003->id, 'size' => 'Tiêu chuẩn', 'price' => 199000.00, 'stock' => 50]);
        ProductImage::firstOrCreate(['product_id' => $gift003->id, 'image_url' => '/storage/gifts/qua-tang/tho-bong-tai-dai-no-hoa.jpg'], ['is_primary' => false]);

        // GIFT004: Hộp quà cao cấp
        $gift004 = Product::updateOrCreate(['sku' => 'GIFT004'], [
            'category_id' => $catGifts->id,
            'name' => 'Hộp quà cao cấp',
            'slug' => 'hop-qua-cao-cap',
            'description' => 'Hộp quà thắt nơ ruy băng lụa cao cấp tông pastel thanh lịch, thích hợp đựng quà tặng sinh nhật, kỷ niệm.',
            'price' => 149000.00,
            'image' => '/storage/gifts/qua-tang/hop-qua-pastel-no-ruy-bang.jpg',
            'occasion' => 'Quà tặng',
            'color' => 'Hồng pastel',
            'status' => 'active',
        ]);
        ProductVariant::updateOrCreate(['sku' => 'GIFT004-STD'], ['product_id' => $gift004->id, 'size' => 'Tiêu chuẩn', 'price' => 149000.00, 'stock' => 40]);
        ProductImage::firstOrCreate(['product_id' => $gift004->id, 'image_url' => '/storage/gifts/qua-tang/hop-qua-trang-kem-tinh-te.jpg'], ['is_primary' => false]);
        ProductImage::firstOrCreate(['product_id' => $gift004->id, 'image_url' => '/storage/gifts/qua-tang/hop-qua-anh-kim-cao-cap.jpg'], ['is_primary' => false]);
        ProductImage::firstOrCreate(['product_id' => $gift004->id, 'image_url' => '/storage/gifts/qua-tang/hop-qua-ribbon-da-sac.jpg'], ['is_primary' => false]);

        // GIFT005: Gấu bông & Quà xinh xắn
        $gift005 = Product::updateOrCreate(['sku' => 'GIFT005'], [
            'category_id' => $catGifts->id,
            'name' => 'Gấu bông vàng dễ thương',
            'slug' => 'qua-handmade-xinh-xan',
            'description' => 'Chú gấu bông vàng đáng yêu kèm áo xinh xắn, món quà dễ thương tạo điểm nhấn cho mọi bó hoa.',
            'price' => 179000.00,
            'image' => '/storage/gifts/qua-tang/gau-bong-vang-de-thuong.jpg',
            'occasion' => 'Quà tặng',
            'color' => 'Vàng',
            'status' => 'active',
        ]);
        ProductVariant::updateOrCreate(['sku' => 'GIFT005-STD'], ['product_id' => $gift005->id, 'size' => 'Tiêu chuẩn', 'price' => 179000.00, 'stock' => 30]);
        ProductImage::firstOrCreate(['product_id' => $gift005->id, 'image_url' => '/storage/gifts/qua-tang/gau-bong-teddy-co-dien.jpg'], ['is_primary' => false]);

        // GIFT006: Set thiệp chúc mừng
        $gift006 = Product::updateOrCreate(['sku' => 'GIFT006'], [
            'category_id' => $catGifts->id,
            'name' => 'Set thiệp chúc mừng',
            'slug' => 'set-thiep-chuc-mung',
            'description' => 'Bộ thiệp chúc mừng phong cách thanh lịch thắt nơ ruy băng lụa kèm phong bao giấy mỹ thuật cao cấp.',
            'price' => 79000.00,
            'image' => '/storage/gifts/qua-tang/set-thiep-chuc-mung-no-trang.jpg',
            'occasion' => 'Quà tặng',
            'color' => 'Trắng',
            'status' => 'active',
        ]);
        ProductVariant::updateOrCreate(['sku' => 'GIFT006-STD'], ['product_id' => $gift006->id, 'size' => 'Tiêu chuẩn', 'price' => 79000.00, 'stock' => 100]);
        ProductImage::firstOrCreate(['product_id' => $gift006->id, 'image_url' => '/storage/gifts/qua-tang/thiep-chuc-mung-no-hong-pastel.jpg'], ['is_primary' => false]);
        ProductImage::firstOrCreate(['product_id' => $gift006->id, 'image_url' => '/storage/gifts/qua-tang/set-phong-bi-thiep-kem-toi-gian.jpg'], ['is_primary' => false]);
        ProductImage::firstOrCreate(['product_id' => $gift006->id, 'image_url' => '/storage/gifts/qua-tang/thiep-do-vien-ren-cao-cap.jpg'], ['is_primary' => false]);

        // Additional products using every real image supplied across all 8 categories
        $extraProducts = [
            // Hoa sinh nhật
            [
                'category_id' => $catBirthday->id,
                'sku' => 'FLW012',
                'name' => 'Bó hoa hồng vàng lan vũ nữ',
                'slug' => 'bo-hoa-hong-vang-lan-vu-nu',
                'description' => 'Sự kết hợp rạng rỡ giữa hoa hồng vàng kem, cúc họa mi và lan vũ nữ vàng tươi tắn cho ngày sinh nhật ấm áp.',
                'price' => 369000.00,
                'image' => '/storage/flowers/hoa-sinh-nhat/bo-hoa-hong-vang-lan-vu-nu.jpg',
                'occasion' => 'Sinh nhật',
                'color' => 'Vàng',
                'stock' => 25,
            ],
            [
                'category_id' => $catBirthday->id,
                'sku' => 'FLW013',
                'name' => 'Bó hoa đỏ Burgundy cá tính',
                'slug' => 'bo-hoa-do-burgundy-ca-tinh',
                'description' => 'Thiết kế bó hoa tone đỏ rượu vang phối calla lily trầm quyến rũ, mang phong cách hiện đại đầy ấn tượng.',
                'price' => 429000.00,
                'image' => '/storage/flowers/hoa-sinh-nhat/bo-hoa-do-burgundy-ca-tinh.jpg',
                'occasion' => 'Sinh nhật',
                'color' => 'Đỏ',
                'stock' => 20,
            ],
            // Hoa khai trương
            [
                'category_id' => $catOpening->id,
                'sku' => 'FLW014',
                'name' => 'Kệ hoa khai trương trắng thanh lịch',
                'slug' => 'ke-hoa-khai-truong-trang-thanh-lich',
                'description' => 'Kệ hoa chúc mừng tone trắng tinh khôi phối hoa hồng trắng, cúc mẫu đơn và voan lụa nhẹ nhàng.',
                'price' => 790000.00,
                'image' => '/storage/flowers/hoa-khai-truong/ke-hoa-khai-truong-trang-thanh-lich.jpg',
                'occasion' => 'Khai trương',
                'color' => 'Trắng',
                'stock' => 12,
            ],
            [
                'category_id' => $catOpening->id,
                'sku' => 'FLW015',
                'name' => 'Lẵng hoa khai trương ngũ sắc',
                'slug' => 'lang-hoa-khai-truong-ngu-sac',
                'description' => 'Lẵng hoa đa sắc rực rỡ tượng trưng cho sự sung túc, hưng thịnh và may mắn viên mãn.',
                'price' => 680000.00,
                'image' => '/storage/flowers/hoa-khai-truong/lang-hoa-khai-truong-ngu-sac.jpg',
                'occasion' => 'Khai trương',
                'color' => 'Cầu vồng',
                'stock' => 15,
            ],
            // Hoa tình yêu
            [
                'category_id' => $catLove->id,
                'sku' => 'FLW016',
                'name' => 'Bó hồng vàng giấy đen sang trọng',
                'slug' => 'bo-hoa-hong-vang-giay-den',
                'description' => 'Bó hoa hồng vàng rực rỡ phối cúc họa mi trên nền giấy gói đen huyền bí, nổi bật và đầy cuốn hút.',
                'price' => 449000.00,
                'image' => '/storage/flowers/hoa-tinh-yeu/bo-hoa-hong-vang-giay-den.jpg',
                'occasion' => 'Tình yêu',
                'color' => 'Vàng',
                'stock' => 20,
            ],
            [
                'category_id' => $catLove->id,
                'sku' => 'FLW017',
                'name' => 'Hộp hoa tình yêu đa sắc cầu vồng',
                'slug' => 'bo-hoa-hop-da-sac-cau-vong',
                'description' => 'Bó hoa thiết kế nhiều ô sắc màu rực rỡ gửi gắm muôn vàn cung bậc cảm xúc yêu thương.',
                'price' => 469000.00,
                'image' => '/storage/flowers/hoa-tinh-yeu/bo-hoa-hop-da-sac-cau-vong.jpg',
                'occasion' => 'Tình yêu',
                'color' => 'Cầu vồng',
                'stock' => 18,
            ],
            // Hoa cưới
            [
                'category_id' => $catWedding->id,
                'sku' => 'WED001',
                'name' => 'Hoa cưới linh lan trắng tinh khôi',
                'slug' => 'hoa-cuoi-linh-lan-trang-tinh-khoi',
                'description' => 'Bó hoa cưới cầm tay cô dâu từ hoa linh lan trắng thuần khiết buộc ruy băng lụa trắng tinh tế.',
                'price' => 890000.00,
                'image' => '/storage/flowers/hoa-cuoi/hoa-cuoi-linh-lan-trang-tinh-khoi.jpg',
                'occasion' => 'Hoa cưới',
                'color' => 'Trắng',
                'stock' => 10,
            ],
            [
                'category_id' => $catWedding->id,
                'sku' => 'WED002',
                'name' => 'Hoa cưới lan hồ điệp hồng pastel',
                'slug' => 'hoa-cuoi-lan-ho-diep-hong-pastel',
                'description' => 'Bó hoa cưới cầm tay lan hồ điệp hồng phấn phối hồng kem mềm mại, tôn lên nét dịu dàng của cô dâu.',
                'price' => 750000.00,
                'image' => '/storage/flowers/hoa-cuoi/hoa-cuoi-lan-ho-diep-hong-pastel.jpg',
                'occasion' => 'Hoa cưới',
                'color' => 'Hồng pastel',
                'stock' => 12,
            ],
            [
                'category_id' => $catWedding->id,
                'sku' => 'WED003',
                'name' => 'Hoa cưới đỏ quyến rũ phối lan',
                'slug' => 'hoa-cuoi-do-quyen-ru-phoi-lan',
                'description' => 'Hoa cưới cầm tay tone đỏ rượu vang phối lan hồ điệp mang vẻ đẹp kiêu sa, nổi bật trong lễ đường.',
                'price' => 790000.00,
                'image' => '/storage/flowers/hoa-cuoi/hoa-cuoi-do-quyen-ru-phoi-lan.jpg',
                'occasion' => 'Hoa cưới',
                'color' => 'Đỏ',
                'stock' => 10,
            ],
            [
                'category_id' => $catWedding->id,
                'sku' => 'WED004',
                'name' => 'Hoa cưới calla vàng ngọc trai',
                'slug' => 'hoa-cuoi-calla-vang-ngoc-trai',
                'description' => 'Bó hoa cưới calla lily vàng phối baby trắng và dây ngọc trai sang trọng, độc đáo.',
                'price' => 720000.00,
                'image' => '/storage/flowers/hoa-cuoi/hoa-cuoi-calla-vang-ngoc-trai.jpg',
                'occasion' => 'Hoa cưới',
                'color' => 'Vàng',
                'stock' => 12,
            ],
            [
                'category_id' => $catWedding->id,
                'sku' => 'WED005',
                'name' => 'Hoa cưới đa sắc pastel ngọt ngào',
                'slug' => 'hoa-cuoi-da-sac-pastel',
                'description' => 'Bó hoa cưới cầm tay phối hồng cam, vàng nhạt, tím pastel cùng dải ruy băng voan bay bổng.',
                'price' => 690000.00,
                'image' => '/storage/flowers/hoa-cuoi/hoa-cuoi-da-sac-pastel.jpg',
                'occasion' => 'Hoa cưới',
                'color' => 'Cầu vồng',
                'stock' => 14,
            ],
            // Hoa chia buồn
            [
                'category_id' => $catCondolence->id,
                'sku' => 'CND001',
                'name' => 'Vòng hoa chia buồn tròn trắng',
                'slug' => 'vong-hoa-chia-buon-tron-trang',
                'description' => 'Vòng hoa viếng cúc trắng và lan trắng trang nghiêm cùng dải lụa trắng bày tỏ lòng thành kính phân ưu.',
                'price' => 850000.00,
                'image' => '/storage/flowers/hoa-chia-buon/vong-hoa-chia-buon-tron-trang.jpg',
                'occasion' => 'Chia buồn',
                'color' => 'Trắng',
                'stock' => 15,
            ],
            [
                'category_id' => $catCondolence->id,
                'sku' => 'CND002',
                'name' => 'Vòng hoa hồng trắng kệ gỗ',
                'slug' => 'vong-hoa-hong-trang-ke-go',
                'description' => 'Vòng hoa chia buồn hoa hồng trắng phối lá bạc trên chân kệ gỗ thanh nhã và trang trọng.',
                'price' => 980000.00,
                'image' => '/storage/flowers/hoa-chia-buon/vong-hoa-hong-trang-ke-go.jpg',
                'occasion' => 'Chia buồn',
                'color' => 'Trắng',
                'stock' => 12,
            ],
            [
                'category_id' => $catCondolence->id,
                'sku' => 'CND003',
                'name' => 'Kệ hoa lan trắng chia buồn',
                'slug' => 'ke-hoa-lan-trang-chia-buon',
                'description' => 'Kệ hoa lan hồ điệp trắng và hoa cúc trắng 2 tầng trang nghiêm gửi lời tiễn biệt thành kính.',
                'price' => 1250000.00,
                'image' => '/storage/flowers/hoa-chia-buon/ke-hoa-lan-trang-chia-buon.jpg',
                'occasion' => 'Chia buồn',
                'color' => 'Trắng',
                'stock' => 10,
            ],
            [
                'category_id' => $catCondolence->id,
                'sku' => 'CND004',
                'name' => 'Kệ hoa chia buồn 2 tầng cúc trắng',
                'slug' => 'ke-hoa-chia-buon-2-tang-trang',
                'description' => 'Kệ hoa 2 tầng kết cúc trắng viền xanh trang trọng, thể hiện sự kính trọng sâu sắc.',
                'price' => 1150000.00,
                'image' => '/storage/flowers/hoa-chia-buon/ke-hoa-chia-buon-2-tang-trang.jpg',
                'occasion' => 'Chia buồn',
                'color' => 'Trắng',
                'stock' => 10,
            ],
            [
                'category_id' => $catCondolence->id,
                'sku' => 'CND005',
                'name' => 'Kệ hoa chia buồn thanh khiết',
                'slug' => 'ke-hoa-chia-buon-thanh-kinh',
                'description' => 'Kệ hoa viếng hoa trắng tinh khiết phối lá xanh trang nhã, giao nhanh tận nơi chu đáo.',
                'price' => 1090000.00,
                'image' => '/storage/flowers/hoa-chia-buon/ke-hoa-chia-buon-thanh-kinh.jpg',
                'occasion' => 'Chia buồn',
                'color' => 'Trắng',
                'stock' => 10,
            ],
            // Hoa kỷ niệm
            [
                'category_id' => $catAnniversary->id,
                'sku' => 'ANN001',
                'name' => 'Bó hoa kỷ niệm hồng pastel dịu dàng',
                'slug' => 'bo-hoa-ky-niem-hong-pastel-diu-dang',
                'description' => 'Bó hoa hồng phấn, đồng tiền và cúc mẫu đơn pastel gói giấy kem thắt ruy băng hồng tinh tế.',
                'price' => 389000.00,
                'image' => '/storage/flowers/hoa-ky-niem/bo-hoa-ky-niem-hong-pastel-diu-dang.jpg',
                'occasion' => 'Kỷ niệm',
                'color' => 'Hồng pastel',
                'stock' => 25,
            ],
            [
                'category_id' => $catAnniversary->id,
                'sku' => 'ANN002',
                'name' => 'Bó hoa kỷ niệm hồng sen phối trắng',
                'slug' => 'bo-hoa-ky-niem-hong-sen-phoi-trang',
                'description' => 'Hoa hồng sen rực rỡ điểm xuyết cúc trắng nhỏ xinh, gói giấy hồng pastel nổi bật cho ngày kỷ niệm.',
                'price' => 369000.00,
                'image' => '/storage/flowers/hoa-ky-niem/bo-hoa-ky-niem-hong-sen-phoi-trang.jpg',
                'occasion' => 'Kỷ niệm',
                'color' => 'Hồng pastel',
                'stock' => 22,
            ],
            [
                'category_id' => $catAnniversary->id,
                'sku' => 'ANN003',
                'name' => 'Bó hoa kỷ niệm xanh dương pastel',
                'slug' => 'bo-hoa-ky-niem-xanh-duong-pastel',
                'description' => 'Bó hoa cẩm tú cầu xanh dương kết hợp hoa trắng gói giấy trắng thanh lịch, gửi trọn sự bình yên.',
                'price' => 419000.00,
                'image' => '/storage/flowers/hoa-ky-niem/bo-hoa-ky-niem-xanh-duong-pastel.jpg',
                'occasion' => 'Kỷ niệm',
                'color' => 'Trắng',
                'stock' => 18,
            ],
            [
                'category_id' => $catAnniversary->id,
                'sku' => 'ANN004',
                'name' => 'Bó hoa kỷ niệm vàng kem olive',
                'slug' => 'bo-hoa-ky-niem-vang-kem-olive',
                'description' => 'Hoa hồng vàng kem phối phi yến trắng gói giấy xanh olive sang trọng, phong cách châu Âu.',
                'price' => 399000.00,
                'image' => '/storage/flowers/hoa-ky-niem/bo-hoa-ky-niem-vang-kem-olive.jpg',
                'occasion' => 'Kỷ niệm',
                'color' => 'Vàng',
                'stock' => 20,
            ],
            [
                'category_id' => $catAnniversary->id,
                'sku' => 'ANN005',
                'name' => 'Kệ hoa kỷ niệm hồng vàng rực rỡ',
                'slug' => 'ke-hoa-ky-niem-hong-vang',
                'description' => 'Kệ hoa chúc mừng kỷ niệm 2 tầng phối lan hồng pastel và hoa vàng rạng rỡ.',
                'price' => 890000.00,
                'image' => '/storage/flowers/hoa-ky-niem/ke-hoa-ky-niem-hong-vang.jpg',
                'occasion' => 'Kỷ niệm',
                'color' => 'Hồng pastel',
                'stock' => 10,
            ],
            // Combo hoa & quà (all 10 real images)
            [
                'category_id' => $catCombo->id,
                'sku' => 'CMB001',
                'name' => 'Combo bó hồng pastel & gấu bông hồng',
                'slug' => 'combo-hong-pastel-gau-bong-hong',
                'description' => 'Bó hoa hồng pastel nhập khẩu phối lá bạc kết hợp chú gấu bông hồng dễ thương trong giấy gói trắng nơ lụa.',
                'price' => 499000.00,
                'image' => '/storage/flowers/combo-hoa-qua/combo-hong-pastel-gau-bong-hong.jpg',
                'occasion' => 'Sinh nhật',
                'color' => 'Hồng pastel',
                'stock' => 20,
            ],
            [
                'category_id' => $catCombo->id,
                'sku' => 'CMB002',
                'name' => 'Combo hộp hoa & nến thơm pastel',
                'slug' => 'combo-hop-hoa-nen-thom-pastel',
                'description' => 'Hộp hoa tươi hồng cam tinh tế kết hợp nến thơm thảo mộc thư giãn, món quà sang trọng cho phái đẹp.',
                'price' => 549000.00,
                'image' => '/storage/flowers/combo-hoa-qua/combo-hop-hoa-nen-thom-pastel.jpg',
                'occasion' => 'Kỷ niệm',
                'color' => 'Hồng pastel',
                'stock' => 18,
            ],
            [
                'category_id' => $catCombo->id,
                'sku' => 'CMB003',
                'name' => 'Combo hộp hoa xanh trắng & nến thơm',
                'slug' => 'combo-hop-hoa-xanh-trang-nen-thom',
                'description' => 'Hộp hoa trắng phối xanh dương nhẹ nhàng kèm nến thơm cao cấp và thiệp chúc mừng.',
                'price' => 569000.00,
                'image' => '/storage/flowers/combo-hoa-qua/combo-hop-hoa-xanh-trang-nen-thom.jpg',
                'occasion' => 'Kỷ niệm',
                'color' => 'Trắng',
                'stock' => 15,
            ],
            [
                'category_id' => $catCombo->id,
                'sku' => 'CMB004',
                'name' => 'Combo bó hoa rực rỡ & gấu trúc Panda',
                'slug' => 'combo-hoa-ruc-ro-gau-truc-panda',
                'description' => 'Bó hoa hồng đa sắc phối chú gấu trúc Panda đáng yêu, mang lại nụ cười rạng rỡ cho người nhận.',
                'price' => 479000.00,
                'image' => '/storage/flowers/combo-hoa-qua/combo-hoa-ruc-ro-gau-truc-panda.jpg',
                'occasion' => 'Sinh nhật',
                'color' => 'Hồng pastel',
                'stock' => 20,
            ],
            [
                'category_id' => $catCombo->id,
                'sku' => 'CMB005',
                'name' => 'Combo hồng trắng & thỏ bông nâu',
                'slug' => 'combo-hong-trang-tho-bong-nau',
                'description' => 'Bó hoa hồng trắng kem lớn gói giấy xếp tầng kèm thỏ bông nâu cầm thư đáng yêu.',
                'price' => 529000.00,
                'image' => '/storage/flowers/combo-hoa-qua/combo-hong-trang-tho-bong-nau.jpg',
                'occasion' => 'Tình yêu',
                'color' => 'Trắng',
                'stock' => 15,
            ],
            [
                'category_id' => $catCombo->id,
                'sku' => 'CMB006',
                'name' => 'Combo hướng dương & gấu nhỏ',
                'slug' => 'combo-huong-duong-gau-nho',
                'description' => 'Bó hoa hướng dương rạng rỡ kèm chú gấu nhỏ xinh xắn, phù hợp dịp tốt nghiệp và sinh nhật.',
                'price' => 459000.00,
                'image' => '/storage/flowers/combo-hoa-qua/combo-huong-duong-gau-nho.jpg',
                'occasion' => 'Sinh nhật',
                'color' => 'Vàng',
                'stock' => 22,
            ],
            [
                'category_id' => $catCombo->id,
                'sku' => 'CMB007',
                'name' => 'Combo hồng đỏ & gấu bông trắng',
                'slug' => 'combo-hong-do-gau-bong-trang',
                'description' => 'Bó hoa hồng đỏ thắm gói giấy kraft kèm gấu bông trắng thắt nơ đỏ lãng mạn.',
                'price' => 489000.00,
                'image' => '/storage/flowers/combo-hoa-qua/combo-hong-do-gau-bong-trang.jpg',
                'occasion' => 'Tình yêu',
                'color' => 'Đỏ',
                'stock' => 20,
            ],
            [
                'category_id' => $catCombo->id,
                'sku' => 'CMB008',
                'name' => 'Combo túi hoa mica hồng đỏ trắng',
                'slug' => 'combo-tui-mica-hong-do-trang',
                'description' => 'Túi mica trong suốt hiện đại đựng hoa hồng đỏ và trắng tinh tế, tiện lợi khi di chuyển và trưng bày.',
                'price' => 519000.00,
                'image' => '/storage/flowers/combo-hoa-qua/combo-tui-mica-hong-do-trang.jpg',
                'occasion' => 'Tình yêu',
                'color' => 'Đỏ',
                'stock' => 16,
            ],
            [
                'category_id' => $catCombo->id,
                'sku' => 'CMB009',
                'name' => 'Combo hộp hoa đa sắc & quà cao cấp',
                'slug' => 'combo-hop-hoa-da-sac-qua-cao-cap',
                'description' => 'Hộp hoa tươi đa sắc sang trọng thiết kế ô quà tặng kèm gấu bông lớn cao cấp.',
                'price' => 790000.00,
                'image' => '/storage/flowers/combo-hoa-qua/combo-hop-hoa-da-sac-qua-cao-cap.jpg',
                'occasion' => 'Kỷ niệm',
                'color' => 'Cầu vồng',
                'stock' => 10,
            ],
            [
                'category_id' => $catCombo->id,
                'sku' => 'CMB010',
                'name' => 'Combo túi hoa pastel thanh lịch',
                'slug' => 'combo-tui-hoa-pastel-thanh-lich',
                'description' => 'Túi xách hoa hồng pastel trắng phối cúc họa mi kèm túi quà trang nhã.',
                'price' => 469000.00,
                'image' => '/storage/flowers/combo-hoa-qua/combo-tui-hoa-pastel-thanh-lich.jpg',
                'occasion' => 'Sinh nhật',
                'color' => 'Hồng pastel',
                'stock' => 18,
            ],
            // Extra Gifts so all 15 gift images are browsable directly
            [
                'category_id' => $catGifts->id,
                'sku' => 'GIFT007',
                'name' => 'Hộp quà đỏ nhung sang trọng',
                'slug' => 'hop-qua-do-nhung-sang-trong',
                'description' => 'Hộp quà tông đỏ rượu vang thắt nơ lụa đồng điệu, sang trọng cho dịp Valentine và kỷ niệm.',
                'price' => 169000.00,
                'image' => '/storage/gifts/qua-tang/hop-qua-do-nhung-sang-trong.jpg',
                'occasion' => 'Quà tặng',
                'color' => 'Đỏ',
                'stock' => 35,
            ],
            [
                'category_id' => $catGifts->id,
                'sku' => 'GIFT008',
                'name' => 'Thỏ bông tai dài nơ hoa',
                'slug' => 'tho-bong-tai-dai-no-hoa',
                'description' => 'Thỏ bông hồng tai dài thắt nơ hoa vintage mềm mịn đáng yêu.',
                'price' => 219000.00,
                'image' => '/storage/gifts/qua-tang/tho-bong-tai-dai-no-hoa.jpg',
                'occasion' => 'Quà tặng',
                'color' => 'Hồng pastel',
                'stock' => 30,
            ],
            [
                'category_id' => $catGifts->id,
                'sku' => 'GIFT009',
                'name' => 'Gối ôm trái tim nhung đỏ',
                'slug' => 'goi-om-trai-tim-nhung-do',
                'description' => 'Thú bông hình trái tim đỏ nhung mặt cười dễ thương, món quà tặng kèm đầy tình cảm.',
                'price' => 159000.00,
                'image' => '/storage/gifts/qua-tang/goi-om-trai-tim-nhung-do.jpg',
                'occasion' => 'Quà tặng',
                'color' => 'Đỏ',
                'stock' => 40,
            ],
            [
                'category_id' => $catGifts->id,
                'sku' => 'GIFT010',
                'name' => 'Thiệp chúc mừng cầu vồng pastel',
                'slug' => 'thiep-cau-vong-de-thuong',
                'description' => 'Thiệp chúc mừng họa tiết cầu vồng pastel kèm phong bì hồng và hoa giấy trái tim.',
                'price' => 59000.00,
                'image' => '/storage/gifts/qua-tang/thiep-cau-vong-de-thuong.jpg',
                'occasion' => 'Quà tặng',
                'color' => 'Pastel',
                'stock' => 80,
            ],
        ];

        foreach ($extraProducts as $ep) {
            $stock = $ep['stock'];
            unset($ep['stock']);
            $p = Product::updateOrCreate(['sku' => $ep['sku']], array_merge($ep, ['status' => 'active']));
            ProductVariant::updateOrCreate(
                ['sku' => $p->sku . '-STD'],
                ['product_id' => $p->id, 'size' => 'Tiêu chuẩn', 'price' => $p->price, 'stock' => $stock]
            );
        }

        // 5. Promotions per BA Section 4.6 (GIAM30K: 450k + 20k + 35k - 30k = 475k)
        Promotion::updateOrCreate(['code' => 'GIAM30K'], [
            'discount_type' => 'fixed',
            'discount_value' => 30000.00,
            'min_order_amount' => 200000.00,
            'starts_at' => now()->subDays(5),
            'expires_at' => now()->addDays(60),
            'usage_limit' => 500,
            'used_count' => 0,
            'is_active' => true,
        ]);

        Promotion::updateOrCreate(['code' => 'HOA10'], [
            'discount_type' => 'percent',
            'discount_value' => 10.00,
            'min_order_amount' => 300000.00,
            'starts_at' => now()->subDays(5),
            'expires_at' => now()->addDays(60),
            'usage_limit' => 500,
            'used_count' => 0,
            'is_active' => true,
        ]);

        // 6. Banners (Hero / Promotion stored in Laravel Storage)
        Banner::updateOrCreate(['title' => 'Trao Gửi Yêu Thương - Hoa Tươi Tinh Tế'], [
            'subtitle' => 'Ưu đãi lên tới 30% cho khách hàng mới đặt hoa hôm nay',
            'image' => '/storage/banners/hero-main.jpg',
            'link' => '/#flower-featured',
            'position' => 'hero',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        Banner::updateOrCreate(['title' => 'Bộ Sưu Tập Hoa Mùa Cưới & Khai Trương'], [
            'subtitle' => 'Thiết kế sang trọng cao cấp, dịch vụ giao hỏa tốc 2 giờ',
            'image' => '/storage/banners/hero-wedding-opening.jpg',
            'link' => '/#all-flowers',
            'position' => 'hero',
            'sort_order' => 2,
            'is_active' => true,
        ]);

        Banner::updateOrCreate(['title' => 'Combo hoa & quà tặng'], [
            'subtitle' => 'Gửi trọn yêu thương trong từng món quà được chuẩn bị tinh tế và sang trọng nhất',
            'image' => '/storage/banners/promo-combo.jpg',
            'link' => '/?category=combo-hoa-qua',
            'position' => 'promo',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        // 7. Live Chat: Sample Conversation & Messages between Customer and Seller
        $conversation = Conversation::firstOrCreate([
            'customer_id' => $customer->id,
            'seller_id' => $seller->id,
        ], [
            'last_message_at' => now(),
        ]);

        Message::firstOrCreate([
            'conversation_id' => $conversation->id,
            'sender_id' => $customer->id,
            'message' => 'Chào shop, em muốn hỏi mẫu Bó hồng pastel FLW001 có thể đổi sang giấy gói màu trắng kem được không ạ?',
        ], [
            'is_read' => true,
            'created_at' => now()->subMinutes(30),
        ]);

        Message::firstOrCreate([
            'conversation_id' => $conversation->id,
            'sender_id' => $seller->id,
            'message' => 'Dạ chào bạn An! Shop hoàn toàn có thể gói theo tone giấy trắng kem và thắt ruy băng hồng pastel theo yêu cầu bạn nhé. Bạn ghi chú trong đơn hàng là được ạ!',
        ], [
            'is_read' => true,
            'created_at' => now()->subMinutes(25),
        ]);

        // 8. Reviews
        Review::firstOrCreate([
            'product_id' => $flw001->id,
            'user_id' => $customer->id,
        ], [
            'rating' => 5,
            'comment' => 'Hoa tươi y hình, thơm nhẹ tự nhiên và giữ được hơn 5 ngày. Đóng gói rất cẩn thận, shipper giao đúng giờ hẹn!',
            'seller_reply' => 'MayFlower xin chân thành cảm ơn bạn An đã ủng hộ shop ạ! Chúc bạn và người nhận thật nhiều niềm vui!',
        ]);

        // 9. Permissions & Suppliers
        PermissionCatalog::seedAll();

        Supplier::updateOrCreate(['code' => 'NCC001'], [
            'name' => 'Trang trại Hoa Đà Lạt Xanh',
            'contact_person' => 'Nguyễn Văn Hòa',
            'phone' => '0918001122',
            'email' => 'dalatxanh@example.com',
            'address' => 'Phường 8, TP. Đà Lạt, Lâm Đồng',
            'status' => 'active',
        ]);

        Supplier::updateOrCreate(['code' => 'NCC002'], [
            'name' => 'Phụ kiện & Quà tặng Bloom Craft',
            'contact_person' => 'Trần Thị Mai',
            'phone' => '0918003344',
            'email' => 'bloomcraft@example.com',
            'address' => 'Quận 3, TP. Hồ Chí Minh',
            'status' => 'active',
        ]);
    }
}
