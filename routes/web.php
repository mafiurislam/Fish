<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CustomerAccountController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PaymentVerificationController;
use App\Http\Controllers\QuickOrderController;

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminProductController;
use App\Http\Controllers\Admin\AdminCategoryController;
use App\Http\Controllers\Admin\AdminInventoryController;
use App\Http\Controllers\Admin\AdminOrderController;
use App\Http\Controllers\Admin\AdminCustomerController;
use App\Http\Controllers\Admin\AdminCouponController;
use App\Http\Controllers\Admin\AdminBannerController;
use App\Http\Controllers\Admin\AdminDeliveryController;
use App\Http\Controllers\Admin\AdminReportController;
use App\Http\Controllers\Admin\AdminStaffController;
use App\Http\Controllers\Admin\AdminSettingController;
use App\Http\Controllers\Admin\AdminActivityLogController;
use App\Http\Controllers\Admin\AdminProductImportExportController;
use App\Http\Controllers\Admin\AdminPaymentController;
use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AdminCredentialController;

// =========================================================================
// CUSTOMER-FACING STOREFRONT ROUTES
// =========================================================================

Route::get('/', [HomeController::class, 'index'])->name('home');

// Fallback routes to auto-restore & stream uploaded product/category media if a deploy clears public/uploads
Route::get('/uploads/products/{filename}', function (string $filename) {
    $filePath = \App\Support\PersistentStorage::restoreProductMediaIfBackedUp($filename);
    if (!$filePath || !is_file($filePath)) {
        abort(404);
    }
    return response()->file($filePath);
})->where('filename', '[A-Za-z0-9._-]+');

Route::get('/uploads/categories/{filename}', function (string $filename) {
    $filePath = \App\Support\PersistentStorage::restoreCategoryMediaIfBackedUp($filename);
    if (!$filePath || !is_file($filePath)) {
        abort(404);
    }
    return response()->file($filePath);
})->where('filename', '[A-Za-z0-9._-]+');

Route::get('/uploads/payments/{filename}', function (string $filename) {
    $filePath = \App\Support\PersistentStorage::restorePaymentMediaIfBackedUp($filename);
    if (!$filePath || !is_file($filePath)) {
        abort(404);
    }
    return response()->file($filePath);
})->where('filename', '[A-Za-z0-9._-]+');

// Catalog & Browsing
Route::get('/products', [CatalogController::class, 'index'])->name('products.index');
Route::get('/fresh-vegetables', [CatalogController::class, 'vegetables'])->name('products.vegetables');
Route::get('/fresh-fruits', [CatalogController::class, 'fruits'])->name('products.fruits');
Route::get('/categories/{slug}', [CatalogController::class, 'category'])->name('categories.show');
Route::get('/offers', [CatalogController::class, 'offers'])->name('products.offers');
Route::get('/products/{slug}', [CatalogController::class, 'show'])->name('products.show');
Route::get('/api/search-suggestions', [CatalogController::class, 'searchSuggestions'])->name('api.search.suggestions');

// Cart
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/update/{id}', [CartController::class, 'update'])->name('cart.update');
Route::post('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');
Route::post('/cart/coupon/apply', [CartController::class, 'applyCoupon'])->name('cart.coupon.apply');
Route::post('/cart/coupon/remove', [CartController::class, 'removeCoupon'])->name('cart.coupon.remove');
Route::get('/api/cart/summary', [CartController::class, 'apiSummary'])->name('api.cart.summary');

// Checkout
Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
Route::post('/checkout/process', [CheckoutController::class, 'process'])->name('checkout.process');
Route::get('/checkout/success/{order_number}', [CheckoutController::class, 'success'])->name('checkout.success');
Route::get('/api/check-pincode', [CheckoutController::class, 'checkPincode'])->name('api.check.pincode');
Route::post('/webhook/razorpay', [CheckoutController::class, 'razorpayWebhook'])->name('webhook.razorpay');

// Wishlist Toggle API
Route::post('/api/wishlist/toggle', [CustomerAccountController::class, 'toggleWishlist'])->name('api.wishlist.toggle');

// Customer Quick Login & Quick Order
Route::post('/customer/quick-login', [QuickOrderController::class, 'quickLogin'])->name('customer.quick-login');
Route::post('/customer/quick-order', [QuickOrderController::class, 'quickOrder'])->name('customer.quick-order');
Route::post('/customer/whatsapp-order', [QuickOrderController::class, 'buildWhatsAppOrder'])->name('customer.whatsapp-order');
Route::post('/customer/verify-upi-utr', [PaymentVerificationController::class, 'verifyUtr'])->name('customer.verify-upi-utr');
Route::post('/payment/razorpay/create-order', [PaymentVerificationController::class, 'createRazorpayOrder'])->name('payment.razorpay.create-order');

// Authentication
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Customer Account Dashboard (Protected)
Route::prefix('account')->middleware('auth')->name('account.')->group(function () {
    Route::get('/', [CustomerAccountController::class, 'dashboard'])->name('dashboard');
    Route::get('/profile', [CustomerAccountController::class, 'profile'])->name('profile');
    Route::post('/profile', [CustomerAccountController::class, 'updateProfile'])->name('profile.update');
    
    // Addresses
    Route::get('/addresses', [CustomerAccountController::class, 'addresses'])->name('addresses');
    Route::post('/addresses', [CustomerAccountController::class, 'storeAddress'])->name('addresses.store');
    Route::delete('/addresses/{address}', [CustomerAccountController::class, 'destroyAddress'])->name('addresses.destroy');
    Route::post('/addresses/{address}/default', [CustomerAccountController::class, 'setDefaultAddress'])->name('addresses.default');

    // Orders
    Route::get('/orders', [CustomerAccountController::class, 'orders'])->name('orders');
    Route::get('/orders/{order_number}', [CustomerAccountController::class, 'orderDetail'])->name('orders.show');
    Route::get('/orders/{order_number}/track', [CustomerAccountController::class, 'orderTracking'])->name('orders.track');
    Route::get('/orders/{order_number}/invoice', [CustomerAccountController::class, 'orderInvoice'])->name('orders.invoice');
    Route::post('/orders/{order_number}/cancel', [CustomerAccountController::class, 'cancelOrder'])->name('orders.cancel');
    Route::post('/orders/{order_number}/reorder', [CustomerAccountController::class, 'reorder'])->name('orders.reorder');

    // Wishlist
    Route::get('/wishlist', [CustomerAccountController::class, 'wishlist'])->name('wishlist');
});

// Informational & SEO
Route::get('/about', [PageController::class, 'about'])->name('page.about');
Route::get('/contact', [PageController::class, 'contact'])->name('page.contact');
Route::post('/contact', [PageController::class, 'submitContact'])->name('page.contact.submit');
Route::get('/faq', [PageController::class, 'faq'])->name('page.faq');
Route::get('/privacy-policy', [PageController::class, 'privacy'])->name('page.privacy');
Route::get('/terms-and-conditions', [PageController::class, 'terms'])->name('page.terms');
Route::get('/shipping-and-returns', [PageController::class, 'shipping'])->name('page.shipping');
Route::get('/sitemap.xml', [PageController::class, 'sitemap'])->name('page.sitemap');
Route::get('/robots.txt', [PageController::class, 'robots'])->name('page.robots');

// =========================================================================
// ADMIN AUTHENTICATION
// =========================================================================
Route::get('/admin/login', [AdminAuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'login'])->name('admin.login.post');
Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

// =========================================================================
// ADMIN PORTAL ROUTES (Staff & Admin Only)
// =========================================================================

Route::prefix('admin')->middleware(['auth', 'admin'])->name('admin.')->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Products
    Route::get('/products', [AdminProductController::class, 'index'])->name('products.index');
    Route::get('/products/create', [AdminProductController::class, 'create'])->name('products.create');
    Route::get('/products/media/csrf', fn () => response()->json(['token' => csrf_token()]))->name('products.media.csrf');
    Route::post('/products/media/upload', [AdminProductController::class, 'uploadMedia'])->name('products.media.upload');
    Route::post('/products', [AdminProductController::class, 'store'])->name('products.store');
    Route::get('/products/{product}/edit', [AdminProductController::class, 'edit'])->name('products.edit');
    Route::put('/products/{product}', [AdminProductController::class, 'update'])->name('products.update');
    Route::delete('/products/{product}', [AdminProductController::class, 'destroy'])->name('products.destroy');
    Route::post('/products/{product}/toggle-active', [AdminProductController::class, 'toggleActive'])->name('products.toggle-active');
    Route::post('/products/images/{image}/primary', [AdminProductController::class, 'setPrimaryImage'])->name('products.images.primary');
    Route::delete('/products/images/{image}', [AdminProductController::class, 'deleteImage'])->name('products.images.destroy');

    // Product CSV Bulk Import & Export
    Route::get('/products/import/view', [AdminProductImportExportController::class, 'showImport'])->name('products.import.view');
    Route::get('/products/import/template', [AdminProductImportExportController::class, 'downloadTemplate'])->name('products.import.template');
    Route::post('/products/import', [AdminProductImportExportController::class, 'import'])->name('products.import');
    Route::get('/products/export/csv', [AdminReportController::class, 'exportProductsCsv'])->name('products.export.csv');

    // Categories
    Route::get('/categories', [AdminCategoryController::class, 'index'])->name('categories.index');
    Route::get('/categories/create', [AdminCategoryController::class, 'create'])->name('categories.create');
    Route::post('/categories', [AdminCategoryController::class, 'store'])->name('categories.store');
    Route::get('/categories/{category}/edit', [AdminCategoryController::class, 'edit'])->name('categories.edit');
    Route::put('/categories/{category}', [AdminCategoryController::class, 'update'])->name('categories.update');
    Route::post('/categories/{category}/toggle-active', [AdminCategoryController::class, 'toggleActive'])->name('categories.toggle-active');
    Route::delete('/categories/{category}', [AdminCategoryController::class, 'destroy'])->name('categories.destroy');

    // Inventory & Stock
    Route::get('/inventory', [AdminInventoryController::class, 'index'])->name('inventory.index');
    Route::post('/inventory/adjust', [AdminInventoryController::class, 'adjust'])->name('inventory.adjust');
    Route::get('/inventory/logs', [AdminInventoryController::class, 'logs'])->name('inventory.logs');

    // Orders
    Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
    Route::post('/orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.status');
    Route::post('/orders/{order}/payment', [AdminOrderController::class, 'updatePaymentStatus'])->name('orders.payment');
    Route::post('/orders/{order}/payment-status', [AdminOrderController::class, 'updatePaymentStatus'])->name('orders.payment-status');
    Route::get('/orders/{order}/invoice', [AdminOrderController::class, 'invoice'])->name('orders.invoice');
    Route::get('/orders/{order}/packing-slip', [AdminOrderController::class, 'packingSlip'])->name('orders.packing-slip');
    Route::get('/orders/export/csv', [AdminReportController::class, 'exportOrdersCsv'])->name('orders.export.csv');

    // Customers
    Route::get('/customers', [AdminCustomerController::class, 'index'])->name('customers.index');
    Route::get('/customers/{customer}', [AdminCustomerController::class, 'show'])->name('customers.show');
    Route::post('/customers/{customer}/toggle', [AdminCustomerController::class, 'toggleActive'])->name('customers.toggle');

    // Payments & Transactions
    Route::get('/payments', [AdminPaymentController::class, 'index'])->name('payments.index');
    Route::post('/payments/settings', [AdminPaymentController::class, 'updateSettings'])->name('payments.settings');
    Route::post('/payments/{order}/status', [AdminPaymentController::class, 'updateStatus'])->name('payments.status');

    // Coupons
    Route::get('/coupons', [AdminCouponController::class, 'index'])->name('coupons.index');
    Route::get('/coupons/create', [AdminCouponController::class, 'create'])->name('coupons.create');
    Route::post('/coupons', [AdminCouponController::class, 'store'])->name('coupons.store');
    Route::get('/coupons/{coupon}/edit', [AdminCouponController::class, 'edit'])->name('coupons.edit');
    Route::put('/coupons/{coupon}', [AdminCouponController::class, 'update'])->name('coupons.update');
    Route::delete('/coupons/{coupon}', [AdminCouponController::class, 'destroy'])->name('coupons.destroy');

    // Banners & Website Content
    Route::get('/banners', [AdminBannerController::class, 'index'])->name('banners.index');
    Route::get('/banners/create', [AdminBannerController::class, 'create'])->name('banners.create');
    Route::post('/banners', [AdminBannerController::class, 'store'])->name('banners.store');
    Route::post('/banners/content', [AdminBannerController::class, 'saveContent'])->name('banners.content');
    Route::get('/banners/{banner}/edit', [AdminBannerController::class, 'edit'])->name('banners.edit');
    Route::put('/banners/{banner}', [AdminBannerController::class, 'update'])->name('banners.update');
    Route::delete('/banners/{banner}', [AdminBannerController::class, 'destroy'])->name('banners.destroy');

    // Delivery Zones & Slots
    Route::get('/delivery', [AdminDeliveryController::class, 'index'])->name('delivery.index');
    Route::post('/delivery/pincodes', [AdminDeliveryController::class, 'storePincode'])->name('delivery.pincodes.store');
    Route::put('/delivery/pincodes/{pincode}', [AdminDeliveryController::class, 'updatePincode'])->name('delivery.pincodes.update');
    Route::delete('/delivery/pincodes/{pincode}', [AdminDeliveryController::class, 'destroyPincode'])->name('delivery.pincodes.destroy');
    Route::post('/delivery/slots', [AdminDeliveryController::class, 'storeSlot'])->name('delivery.slots.store');
    Route::put('/delivery/slots/{slot}', [AdminDeliveryController::class, 'updateSlot'])->name('delivery.slots.update');
    Route::delete('/delivery/slots/{slot}', [AdminDeliveryController::class, 'destroySlot'])->name('delivery.slots.destroy');

    // Reports
    Route::get('/reports', [AdminReportController::class, 'index'])->name('reports.index');

    // Staff
    Route::get('/staff', [AdminStaffController::class, 'index'])->name('staff.index');
    Route::post('/staff', [AdminStaffController::class, 'store'])->name('staff.store');
    Route::put('/staff/{user}', [AdminStaffController::class, 'update'])->name('staff.update');
    Route::delete('/staff/{user}', [AdminStaffController::class, 'destroy'])->name('staff.destroy');

    // Settings
    Route::get('/settings', [AdminSettingController::class, 'index'])->name('settings.index');
    Route::post('/settings', [AdminSettingController::class, 'update'])->name('settings.update');

    // Admin Login Credentials & Security
    Route::get('/credentials', [AdminCredentialController::class, 'index'])->name('credentials.index');
    Route::post('/credentials', [AdminCredentialController::class, 'update'])->name('credentials.update');

    // Activity Logs
    Route::get('/activity', [AdminActivityLogController::class, 'index'])->name('activity.index');
});
