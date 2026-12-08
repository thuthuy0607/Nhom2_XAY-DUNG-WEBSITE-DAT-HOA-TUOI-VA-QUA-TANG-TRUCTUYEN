<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\Admin\ActivityLogController as AdminActivityLogController;
use App\Http\Controllers\Admin\BannerController as AdminBannerController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\CouponController as AdminCouponController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\InventoryController as AdminInventoryController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\Admin\SupplierController as AdminSupplierController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\WarehouseReceiptController as AdminWarehouseReceiptController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\MapController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\Seller\ChatController as SellerChatController;
use App\Http\Controllers\Seller\CouponController as SellerCouponController;
use App\Http\Controllers\Seller\DashboardController as SellerDashboardController;
use App\Http\Controllers\Seller\OrderController as SellerOrderController;
use App\Http\Controllers\Seller\ProductController as SellerProductController;
use App\Http\Controllers\Seller\ReviewController as SellerReviewController;
use App\Http\Controllers\Shipper\DashboardController as ShipperDashboardController;
use App\Http\Controllers\Shipper\OrderController as ShipperOrderController;
use App\Http\Controllers\Shipper\ProfileController as ShipperProfileController;
use App\Http\Controllers\Warehouse\DashboardController as WarehouseDashboardController;
use App\Http\Controllers\Warehouse\InventoryController as WarehouseInventoryController;
use App\Http\Controllers\Warehouse\StockAuditController as WarehouseStockAuditController;
use App\Http\Controllers\Warehouse\StockExportController as WarehouseStockExportController;
use App\Http\Controllers\Warehouse\StockImportController as WarehouseStockImportController;
use App\Http\Middleware\AdminMiddleware;
use App\Http\Middleware\SellerMiddleware;
use Illuminate\Support\Facades\Route;

// 1. Customer & Public Product Browsing
Route::get('/', [ProductController::class, 'index'])->name('home');
Route::get('/products/search/ajax', [ProductController::class, 'ajaxSearch'])->name('products.ajaxSearch');
Route::get('/products/{slug}', [ProductController::class, 'show'])->name('products.show');

// 2. Authentication
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendResetOtp'])->middleware('throttle:5,1')->name('password.otp');
    Route::get('/reset-password', [AuthController::class, 'showResetPasswordForm'])->name('password.reset.form');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->middleware('throttle:5,1')->name('password.update');
});
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// 3. Shopping Cart
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart', [CartController::class, 'store'])->name('cart.store');
Route::patch('/cart/{id}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/{id}', [CartController::class, 'destroy'])->name('cart.destroy');

// 4. Checkout & Interactive Map Geocoding
Route::get('/maps/geocode', [MapController::class, 'geocode'])->middleware('throttle:60,1')->name('maps.geocode');
Route::get('/maps/reverse', [MapController::class, 'reverse'])->middleware('throttle:60,1')->name('maps.reverse');
Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
Route::post('/checkout', [CheckoutController::class, 'placeOrder'])->name('checkout.placeOrder');
Route::get('/checkout/coupons', [CheckoutController::class, 'liveCoupons'])->name('checkout.coupons');
Route::post('/checkout/coupon', [CheckoutController::class, 'applyCoupon'])->name('checkout.applyCoupon');
Route::delete('/checkout/coupon', [CheckoutController::class, 'removeCoupon'])->name('checkout.removeCoupon');
Route::get('/order-confirmation/{orderCode}', [CheckoutController::class, 'confirmation'])->name('order.confirmation');

// 5. Payments
Route::get('/payment/gateway/{orderCode}', [PaymentController::class, 'showGateway'])->name('payment.gateway');
Route::post('/payment/gateway/{orderCode}', [PaymentController::class, 'processGatewayPayment'])->name('payment.gateway.process');
Route::get('/payment/bank/{orderCode}', [PaymentController::class, 'showBankTransfer'])->name('payment.bank');
Route::post('/payment/callback', [PaymentController::class, 'webhookCallback'])->name('payment.callback');

// 6. Customer Orders, Account Dashboard & Profile (Authenticated)
Route::middleware('auth')->group(function () {
    Route::get('/account', [AccountController::class, 'dashboard'])->name('account.dashboard');
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{orderCode}', [OrderController::class, 'show'])->name('orders.show');
    Route::post('/orders/{orderCode}/cancel', [OrderController::class, 'cancel'])->name('orders.cancel');
    Route::post('/orders/{orderCode}/return', [OrderController::class, 'requestReturn'])->name('orders.return');

    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::put('/profile', [ProfileController::class, 'updateProfile'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'changePassword'])->name('profile.password');
    Route::post('/profile/address', [ProfileController::class, 'storeAddress'])->name('profile.address.store');
    Route::delete('/profile/address/{id}', [ProfileController::class, 'deleteAddress'])->name('profile.address.destroy');
});

// 7. Admin & Staff Portal
Route::prefix('admin')->name('admin.')->middleware(['auth', AdminMiddleware::class])->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Products
    Route::get('/products', [AdminProductController::class, 'index'])->name('products.index');
    Route::get('/products/trash', [AdminProductController::class, 'trash'])->name('products.trash');
    Route::get('/products/create', [AdminProductController::class, 'create'])->name('products.create');
    Route::post('/products', [AdminProductController::class, 'store'])->name('products.store');
    Route::get('/products/{id}/edit', [AdminProductController::class, 'edit'])->name('products.edit');
    Route::put('/products/{id}', [AdminProductController::class, 'update'])->name('products.update');
    Route::delete('/products/{id}', [AdminProductController::class, 'destroy'])->name('products.destroy');
    Route::post('/products/{id}/restore', [AdminProductController::class, 'restore'])->name('products.restore');
    Route::delete('/products/{id}/force', [AdminProductController::class, 'forceDelete'])->name('products.forceDelete');
    Route::post('/products/{id}/toggle', [AdminProductController::class, 'toggleStatus'])->name('products.toggle');

    // Inventory & Transactions
    Route::get('/inventory', [AdminInventoryController::class, 'index'])->name('inventory.index');
    Route::get('/inventory/export', [AdminInventoryController::class, 'exportReport'])->name('inventory.export');
    Route::get('/inventory/transactions', [AdminInventoryController::class, 'transactions'])->name('inventory.transactions');
    Route::post('/inventory/{id}', [AdminInventoryController::class, 'updateStock'])->name('inventory.update');

    // Orders
    Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{orderCode}', [AdminOrderController::class, 'show'])->name('orders.show');
    Route::post('/orders/{orderCode}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.updateStatus');
    Route::post('/orders/{orderCode}/assign-shipper', [AdminOrderController::class, 'assignShipper'])->name('orders.assignShipper');

    // Coupons
    Route::get('/coupons', [AdminCouponController::class, 'index'])->name('coupons.index');
    Route::post('/coupons', [AdminCouponController::class, 'store'])->name('coupons.store');
    Route::post('/coupons/{id}/toggle', [AdminCouponController::class, 'toggle'])->name('coupons.toggle');

    // Users & Role Assignment (Admin only)
    Route::middleware('role:admin')->group(function () {
        Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
        Route::post('/users', [AdminUserController::class, 'store'])->name('users.store');
        Route::put('/users/{id}', [AdminUserController::class, 'update'])->name('users.update');
        Route::post('/users/{id}/toggle', [AdminUserController::class, 'toggleStatus'])->name('users.toggle');
        Route::post('/users/{id}/role', [AdminUserController::class, 'updateRole'])->name('users.updateRole');
    });

    // Suppliers
    Route::get('/suppliers', [AdminSupplierController::class, 'index'])->name('suppliers.index');
    Route::post('/suppliers', [AdminSupplierController::class, 'store'])->name('suppliers.store');
    Route::put('/suppliers/{id}', [AdminSupplierController::class, 'update'])->name('suppliers.update');
    Route::delete('/suppliers/{id}', [AdminSupplierController::class, 'destroy'])->name('suppliers.destroy');
    Route::post('/suppliers/{id}/restore', [AdminSupplierController::class, 'restore'])->name('suppliers.restore');

    // Warehouse Receipts Approval & Details
    Route::get('/warehouse/receipts', [AdminWarehouseReceiptController::class, 'index'])->name('warehouse.receipts.index');
    Route::get('/warehouse/imports/{id}', [AdminWarehouseReceiptController::class, 'showImport'])->name('warehouse.imports.show');
    Route::post('/warehouse/imports/{id}/approve', [AdminWarehouseReceiptController::class, 'approveImport'])->name('warehouse.imports.approve');
    Route::post('/warehouse/imports/{id}/complete', [AdminWarehouseReceiptController::class, 'completeImport'])->name('warehouse.imports.complete');
    Route::post('/warehouse/imports/{id}/reject', [AdminWarehouseReceiptController::class, 'rejectImport'])->name('warehouse.imports.reject');
    Route::get('/warehouse/exports/{id}', [AdminWarehouseReceiptController::class, 'showExport'])->name('warehouse.exports.show');
    Route::post('/warehouse/exports/{id}/approve', [AdminWarehouseReceiptController::class, 'approveExport'])->name('warehouse.exports.approve');
    Route::post('/warehouse/exports/{id}/complete', [AdminWarehouseReceiptController::class, 'completeExport'])->name('warehouse.exports.complete');
    Route::post('/warehouse/exports/{id}/reject', [AdminWarehouseReceiptController::class, 'rejectExport'])->name('warehouse.exports.reject');
    Route::get('/warehouse/audits/{id}', [AdminWarehouseReceiptController::class, 'showAudit'])->name('warehouse.audits.show');
    Route::post('/warehouse/audits/{id}/approve', [AdminWarehouseReceiptController::class, 'approveAudit'])->name('warehouse.audits.approve');
    Route::post('/warehouse/audits/{id}/reject', [AdminWarehouseReceiptController::class, 'rejectAudit'])->name('warehouse.audits.reject');

    // Activity Logs & Reports
    Route::get('/activity-logs', [AdminActivityLogController::class, 'index'])->name('activityLogs.index');
    Route::get('/reports', [AdminReportController::class, 'index'])->name('reports.index');

    // Banners
    Route::get('/banners', [AdminBannerController::class, 'index'])->name('banners.index');
    Route::post('/banners', [AdminBannerController::class, 'store'])->name('banners.store');
    Route::post('/banners/{id}/toggle', [AdminBannerController::class, 'toggle'])->name('banners.toggle');
    Route::delete('/banners/{id}', [AdminBannerController::class, 'destroy'])->name('banners.destroy');

    // Categories
    Route::get('/categories', [AdminCategoryController::class, 'index'])->name('categories.index');
    Route::post('/categories', [AdminCategoryController::class, 'store'])->name('categories.store');
    Route::post('/categories/{id}/image', [AdminCategoryController::class, 'updateImage'])->name('categories.image');
    Route::delete('/categories/{id}', [AdminCategoryController::class, 'destroy'])->name('categories.destroy');
    Route::post('/categories/{id}/restore', [AdminCategoryController::class, 'restore'])->name('categories.restore');
});

// 8. Seller Portal
Route::prefix('seller')->name('seller.')->middleware(['auth', 'seller'])->group(function () {
    Route::get('/', [SellerDashboardController::class, 'index'])->name('dashboard');

    // Products Management with SoftDeletes & Storage Uploads
    Route::get('/products', [SellerProductController::class, 'index'])->name('products.index')->middleware('permission:products.view');
    Route::get('/products/trash', [SellerProductController::class, 'trash'])->name('products.trash')->middleware('permission:products.manage');
    Route::get('/products/create', [SellerProductController::class, 'create'])->name('products.create')->middleware('permission:products.manage');
    Route::post('/products', [SellerProductController::class, 'store'])->name('products.store')->middleware('permission:products.manage');
    Route::get('/products/{id}/edit', [SellerProductController::class, 'edit'])->name('products.edit')->middleware('permission:products.manage');
    Route::put('/products/{id}', [SellerProductController::class, 'update'])->name('products.update')->middleware('permission:products.manage');
    Route::delete('/products/{id}/images/{imageId}', [SellerProductController::class, 'deleteGalleryImage'])->name('products.images.destroy')->middleware('permission:products.manage');
    Route::post('/products/{id}/images/{imageId}/primary', [SellerProductController::class, 'setPrimaryImage'])->name('products.images.primary')->middleware('permission:products.manage');
    Route::delete('/products/{id}', [SellerProductController::class, 'destroy'])->name('products.destroy')->middleware('permission:products.manage');
    Route::post('/products/{id}/restore', [SellerProductController::class, 'restore'])->name('products.restore')->middleware('permission:products.manage');
    Route::delete('/products/{id}/force', [SellerProductController::class, 'forceDelete'])->name('products.forceDelete')->middleware('permission:products.manage');
    Route::post('/products/{id}/toggle', [SellerProductController::class, 'toggleStatus'])->name('products.toggle')->middleware('permission:products.manage');

    // Orders Management with Map Pin, Direct Orders, Export Request & Status Flow
    Route::get('/orders', [SellerOrderController::class, 'index'])->name('orders.index')->middleware('permission:orders.view_all');
    Route::get('/orders/create', [SellerOrderController::class, 'create'])->name('orders.create')->middleware('permission:orders.create_direct');
    Route::post('/orders', [SellerOrderController::class, 'store'])->name('orders.store')->middleware('permission:orders.create_direct');
    Route::get('/orders/{orderCode}', [SellerOrderController::class, 'show'])->name('orders.show')->middleware('permission:orders.view_all');
    Route::put('/orders/{orderCode}/customer-info', [SellerOrderController::class, 'updateCustomerInfo'])->name('orders.updateCustomerInfo')->middleware('permission:orders.update_customer');
    Route::post('/orders/{orderCode}/payment-status', [SellerOrderController::class, 'updatePaymentStatus'])->name('orders.updatePaymentStatus')->middleware('permission:orders.payment_check');
    Route::post('/orders/{orderCode}/request-export', [SellerOrderController::class, 'requestExport'])->name('orders.requestExport')->middleware('permission:orders.request_export');
    Route::post('/orders/{orderCode}/status', [SellerOrderController::class, 'updateStatus'])->name('orders.updateStatus')->middleware('permission:orders.confirm');

    // Real-time Chat Inbox with Customers
    Route::get('/chat', [SellerChatController::class, 'index'])->name('chat.index')->middleware('permission:chat.manage');
    Route::post('/chat/{conversationId}/reply', [SellerChatController::class, 'reply'])->name('chat.reply')->middleware('permission:chat.manage');

    // Customer Reviews & Replies
    Route::get('/reviews', [SellerReviewController::class, 'index'])->name('reviews.index')->middleware('permission:reviews.reply');
    Route::post('/reviews/{id}/reply', [SellerReviewController::class, 'reply'])->name('reviews.reply')->middleware('permission:reviews.reply');

    // Coupons / Promotions Management
    Route::get('/coupons', [SellerCouponController::class, 'index'])->name('coupons.index')->middleware('permission:coupons.manage');
    Route::get('/coupons/trash', [SellerCouponController::class, 'trash'])->name('coupons.trash')->middleware('permission:coupons.manage');
    Route::post('/coupons', [SellerCouponController::class, 'store'])->name('coupons.store')->middleware('permission:coupons.manage');
    Route::post('/coupons/{id}/toggle', [SellerCouponController::class, 'toggle'])->name('coupons.toggle')->middleware('permission:coupons.manage');
    Route::delete('/coupons/{id}', [SellerCouponController::class, 'destroy'])->name('coupons.destroy')->middleware('permission:coupons.manage');
    Route::post('/coupons/{id}/restore', [SellerCouponController::class, 'restore'])->name('coupons.restore')->middleware('permission:coupons.manage');
});

// 8b. Warehouse Portal (Nhân viên kho & Admin)
Route::prefix('warehouse')->name('warehouse.')->middleware(['auth', 'warehouse'])->group(function () {
    Route::get('/', [WarehouseDashboardController::class, 'index'])->name('dashboard');
    Route::get('/inventory', [WarehouseInventoryController::class, 'index'])->name('inventory.index')->middleware('permission:inventory.view');
    Route::get('/inventory/export', [WarehouseInventoryController::class, 'exportReport'])->name('inventory.export')->middleware('permission:inventory.export_report');
    Route::post('/inventory/{id}/quality', [WarehouseInventoryController::class, 'updateQuality'])->name('inventory.quality')->middleware('permission:inventory.quality');
    Route::get('/transactions', [WarehouseInventoryController::class, 'transactions'])->name('transactions.index')->middleware('permission:inventory.transactions.view');

    Route::get('/imports', [WarehouseStockImportController::class, 'index'])->name('imports.index');
    Route::get('/imports/create', [WarehouseStockImportController::class, 'create'])->name('imports.create')->middleware('permission:warehouse.import.create');
    Route::post('/imports', [WarehouseStockImportController::class, 'store'])->name('imports.store')->middleware('permission:warehouse.import.create');
    Route::get('/imports/{id}', [WarehouseStockImportController::class, 'show'])->name('imports.show');
    Route::post('/imports/{id}/submit', [WarehouseStockImportController::class, 'submit'])->name('imports.submit')->middleware('permission:warehouse.import.create');
    Route::post('/imports/{id}/cancel', [WarehouseStockImportController::class, 'cancel'])->name('imports.cancel')->middleware('permission:warehouse.import.create');
    Route::post('/imports/{id}/complete', [WarehouseStockImportController::class, 'complete'])->name('imports.complete')->middleware('permission:warehouse.import.confirm');
    Route::delete('/imports/{id}', [WarehouseStockImportController::class, 'destroy'])->name('imports.destroy');

    Route::get('/exports', [WarehouseStockExportController::class, 'index'])->name('exports.index');
    Route::get('/exports/create', [WarehouseStockExportController::class, 'create'])->name('exports.create')->middleware('permission:warehouse.export.create');
    Route::post('/exports', [WarehouseStockExportController::class, 'store'])->name('exports.store')->middleware('permission:warehouse.export.create');
    Route::get('/exports/{id}', [WarehouseStockExportController::class, 'show'])->name('exports.show');
    Route::post('/exports/{id}/submit', [WarehouseStockExportController::class, 'submit'])->name('exports.submit')->middleware('permission:warehouse.export.create');
    Route::post('/exports/{id}/cancel', [WarehouseStockExportController::class, 'cancel'])->name('exports.cancel')->middleware('permission:warehouse.export.create');
    Route::post('/exports/{id}/complete', [WarehouseStockExportController::class, 'complete'])->name('exports.complete')->middleware('permission:warehouse.export.confirm');
    Route::delete('/exports/{id}', [WarehouseStockExportController::class, 'destroy'])->name('exports.destroy');

    Route::get('/audits', [WarehouseStockAuditController::class, 'index'])->name('audits.index');
    Route::get('/audits/create', [WarehouseStockAuditController::class, 'create'])->name('audits.create')->middleware('permission:warehouse.audit.create');
    Route::post('/audits', [WarehouseStockAuditController::class, 'store'])->name('audits.store')->middleware('permission:warehouse.audit.create');
    Route::get('/audits/{id}', [WarehouseStockAuditController::class, 'show'])->name('audits.show');
    Route::post('/audits/{id}/submit', [WarehouseStockAuditController::class, 'submit'])->name('audits.submit')->middleware('permission:warehouse.audit.create');
    Route::post('/audits/{id}/cancel', [WarehouseStockAuditController::class, 'cancel'])->name('audits.cancel')->middleware('permission:warehouse.audit.create');
    Route::delete('/audits/{id}', [WarehouseStockAuditController::class, 'destroy'])->name('audits.destroy');
});

// 8c. Shipper Portal (Nhân viên giao hoa & Admin)
Route::prefix('shipper')->name('shipper.')->middleware(['auth', 'shipper'])->group(function () {
    Route::get('/', [ShipperDashboardController::class, 'index'])->name('dashboard');
    Route::get('/orders', [ShipperOrderController::class, 'index'])->name('orders.index')->middleware('permission:shipper.orders.view');
    Route::get('/history', [ShipperOrderController::class, 'history'])->name('orders.history')->middleware('permission:shipper.orders.view');
    Route::get('/orders/{orderCode}', [ShipperOrderController::class, 'show'])->name('orders.show')->middleware('permission:shipper.orders.view');
    Route::post('/orders/{orderCode}/pickup', [ShipperOrderController::class, 'pickup'])->name('orders.pickup')->middleware('permission:shipper.orders.update');
    Route::post('/orders/{orderCode}/start-delivery', [ShipperOrderController::class, 'startDelivery'])->name('orders.startDelivery')->middleware('permission:shipper.orders.update');
    Route::post('/orders/{orderCode}/deliver', [ShipperOrderController::class, 'deliver'])->name('orders.deliver')->middleware('permission:shipper.orders.update');
    Route::post('/orders/{orderCode}/fail', [ShipperOrderController::class, 'fail'])->name('orders.fail')->middleware('permission:shipper.orders.update');
    Route::get('/profile', [ShipperProfileController::class, 'index'])->name('profile');
    Route::put('/profile', [ShipperProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ShipperProfileController::class, 'updatePassword'])->name('profile.password');
});

// /delivery/* alias for Shipper Portal
Route::prefix('delivery')->name('delivery.')->middleware(['auth', 'shipper'])->group(function () {
    Route::get('/', [ShipperDashboardController::class, 'index'])->name('dashboard');
    Route::get('/orders', [ShipperOrderController::class, 'index'])->name('orders.index')->middleware('permission:shipper.orders.view');
    Route::get('/history', [ShipperOrderController::class, 'history'])->name('orders.history')->middleware('permission:shipper.orders.view');
    Route::get('/orders/{orderCode}', [ShipperOrderController::class, 'show'])->name('orders.show')->middleware('permission:shipper.orders.view');
});

// 9. Live Chat & Review Customer APIs
Route::get('/chat/init', [ChatController::class, 'init'])->name('chat.init');
Route::get('/chat/messages/{conversationId}', [ChatController::class, 'messages'])->name('chat.messages');
Route::post('/chat/send', [ChatController::class, 'send'])->name('chat.send');
Route::get('/chat/unread-count', [ChatController::class, 'unreadCount'])->name('chat.unreadCount');
Route::post('/products/{productId}/reviews', [ReviewController::class, 'store'])->name('reviews.store')->middleware('auth');

// 10. Informational & Content Pages (About, Contact, News, Wishlist, Newsletter)
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::post('/contact', [PageController::class, 'submitContact'])->name('contact.submit');
Route::get('/news', [PageController::class, 'news'])->name('news');
Route::get('/news/{slug}', [PageController::class, 'newsDetail'])->name('news.show');
Route::get('/wishlist', [PageController::class, 'wishlist'])->name('wishlist');
Route::post('/newsletter/subscribe', [PageController::class, 'subscribe'])->name('newsletter.subscribe');

