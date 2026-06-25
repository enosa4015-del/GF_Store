<?php

use Illuminate\Support\Facades\Route;

// ====== Guest Routes ======
Route::get('/', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

// Products
Route::get('/products', [App\Http\Controllers\ProductController::class, 'index'])->name('products.index');
Route::get('/products/{slug}', [App\Http\Controllers\ProductController::class, 'show'])->name('products.show');

// ====== Auth Routes (Guest) ======
Route::middleware('guest')->group(function () {
    Route::get('/register', [App\Http\Controllers\Auth\RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [App\Http\Controllers\Auth\RegisterController::class, 'register']);
    Route::get('/login', [App\Http\Controllers\Auth\LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [App\Http\Controllers\Auth\LoginController::class, 'login']);

    // Forgot password using verification code
    Route::get('/forgot-password', [App\Http\Controllers\Auth\ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
    Route::post('/forgot-password', [App\Http\Controllers\Auth\ForgotPasswordController::class, 'sendResetCode'])->name('password.email');
    Route::get('/reset-password', [App\Http\Controllers\Auth\ForgotPasswordController::class, 'showResetForm'])->name('password.reset');
    Route::post('/reset-password', [App\Http\Controllers\Auth\ForgotPasswordController::class, 'reset'])->name('password.update');

    // Admin forgot password
    Route::get('/admin/forgot-password', [App\Http\Controllers\Auth\AdminForgotPasswordController::class, 'showLinkRequestForm'])->name('admin.password.request');
    Route::post('/admin/forgot-password', [App\Http\Controllers\Auth\AdminForgotPasswordController::class, 'sendResetCode'])->name('admin.password.email');
    Route::get('/admin/reset-password', [App\Http\Controllers\Auth\AdminForgotPasswordController::class, 'showResetForm'])->name('admin.password.reset');
    Route::post('/admin/reset-password', [App\Http\Controllers\Auth\AdminForgotPasswordController::class, 'reset'])->name('admin.password.update');
});

// ====== Cart Routes (Guest + Auth) ======
Route::get('/cart', [App\Http\Controllers\User\CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add', [App\Http\Controllers\User\CartController::class, 'add'])->name('cart.add');
Route::post('/cart/update/{itemId}', [App\Http\Controllers\User\CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/remove/{itemId}', [App\Http\Controllers\User\CartController::class, 'remove'])->name('cart.remove');
Route::get('/cart/count', [App\Http\Controllers\User\CartController::class, 'getCount'])->name('cart.count');
Route::post('/cart/coupon', [App\Http\Controllers\User\CartController::class, 'applyCoupon'])->name('cart.coupon');

// ====== Authenticated User Routes ======
Route::middleware(['auth', 'user.active'])->group(function () {
    // Logout
    Route::post('/logout', [App\Http\Controllers\Auth\LoginController::class, 'logout'])->name('logout');

    // Checkout
    Route::get('/checkout', [App\Http\Controllers\User\CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout', [App\Http\Controllers\User\CheckoutController::class, 'store'])->name('checkout.store');

    // User Dashboard
    Route::prefix('user')->name('user.')->group(function () {
        Route::get('/dashboard', [App\Http\Controllers\User\ProfileController::class, 'dashboard'])->name('dashboard');
        Route::get('/profile', [App\Http\Controllers\User\ProfileController::class, 'edit'])->name('profile');
        Route::post('/profile', [App\Http\Controllers\User\ProfileController::class, 'update']);
        Route::post('/profile/password', [App\Http\Controllers\User\ProfileController::class, 'updatePassword'])->name('profile.password');

        // Addresses
        Route::get('/addresses', [App\Http\Controllers\User\ProfileController::class, 'addresses'])->name('addresses');
        Route::post('/addresses', [App\Http\Controllers\User\ProfileController::class, 'storeAddress']);

        // Orders
        Route::get('/orders', [App\Http\Controllers\User\OrderController::class, 'index'])->name('orders');
        Route::get('/orders/{id}', [App\Http\Controllers\User\OrderController::class, 'show'])->name('orders.show');
        Route::post('/orders/{id}/cancel', [App\Http\Controllers\User\OrderController::class, 'cancel'])->name('orders.cancel');

        // Reviews
        Route::get('/reviews', [App\Http\Controllers\User\ReviewController::class, 'index'])->name('reviews');
        Route::post('/reviews', [App\Http\Controllers\User\ReviewController::class, 'store'])->name('reviews.store');
    });
});

// ====== Admin Routes ======
Route::prefix('admin')->name('admin.')->group(function () {
    // Admin Auth
    Route::get('/login', [App\Http\Controllers\Admin\AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [App\Http\Controllers\Admin\AuthController::class, 'login']);
    Route::get('/register', [App\Http\Controllers\Admin\AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [App\Http\Controllers\Admin\AuthController::class, 'register']);

    Route::middleware('admin.auth')->group(function () {
        Route::post('/logout', [App\Http\Controllers\Admin\AuthController::class, 'logout'])->name('logout');

        // Dashboard
        Route::get('/dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');

        // Products
        Route::get('/products', [App\Http\Controllers\Admin\ProductController::class, 'index'])->name('products.index');
        Route::get('/products/create', [App\Http\Controllers\Admin\ProductController::class, 'create'])->name('products.create');
        Route::post('/products', [App\Http\Controllers\Admin\ProductController::class, 'store'])->name('products.store');
        Route::get('/products/{id}/edit', [App\Http\Controllers\Admin\ProductController::class, 'edit'])->name('products.edit');
        Route::put('/products/{id}', [App\Http\Controllers\Admin\ProductController::class, 'update'])->name('products.update');
        Route::delete('/products/{id}', [App\Http\Controllers\Admin\ProductController::class, 'destroy'])->name('products.destroy');
        Route::delete('/products/image/{imageId}', [App\Http\Controllers\Admin\ProductController::class, 'deleteImage'])->name('products.image.delete');

        // Categories
        Route::get('/categories', [App\Http\Controllers\Admin\CategoryController::class, 'index'])->name('categories.index');
        Route::post('/categories', [App\Http\Controllers\Admin\CategoryController::class, 'store'])->name('categories.store');
        Route::put('/categories/{id}', [App\Http\Controllers\Admin\CategoryController::class, 'update'])->name('categories.update');
        Route::delete('/categories/{id}', [App\Http\Controllers\Admin\CategoryController::class, 'destroy'])->name('categories.destroy');

        // Orders
        Route::get('/orders', [App\Http\Controllers\Admin\OrderController::class, 'index'])->name('orders.index');
        Route::get('/orders/{id}', [App\Http\Controllers\Admin\OrderController::class, 'show'])->name('orders.show');
        Route::post('/orders/{id}/status', [App\Http\Controllers\Admin\OrderController::class, 'updateStatus'])->name('orders.status');

        // Admins Management
        Route::get('/admins', [App\Http\Controllers\Admin\AdminManagementController::class, 'index'])->name('admins.index');
        Route::get('/admins/create', [App\Http\Controllers\Admin\AdminManagementController::class, 'create'])->name('admins.create');
        Route::post('/admins', [App\Http\Controllers\Admin\AdminManagementController::class, 'store'])->name('admins.store');
        Route::get('/admins/{id}/edit', [App\Http\Controllers\Admin\AdminManagementController::class, 'edit'])->name('admins.edit');
        Route::put('/admins/{id}', [App\Http\Controllers\Admin\AdminManagementController::class, 'update'])->name('admins.update');
        Route::delete('/admins/{id}', [App\Http\Controllers\Admin\AdminManagementController::class, 'destroy'])->name('admins.destroy');
        Route::post('/admins/{id}/toggle-status', [App\Http\Controllers\Admin\AdminManagementController::class, 'toggleStatus'])->name('admins.toggle-status');
        // Admin change password
        Route::get('/change-password', [App\Http\Controllers\Auth\AdminForgotPasswordController::class, 'showChangePasswordForm'])->name('change-password');
        Route::post('/change-password', [App\Http\Controllers\Auth\AdminForgotPasswordController::class, 'changePassword']);

        // Cakes
        Route::get('/cakes', [App\Http\Controllers\Admin\CakeController::class, 'index'])->name('cakes');
        Route::get('/cakes/create', [App\Http\Controllers\Admin\CakeController::class, 'create'])->name('cakes.create');
        Route::post('/cakes', [App\Http\Controllers\Admin\CakeController::class, 'store'])->name('cakes.store');
        Route::get('/cakes/{id}/edit', [App\Http\Controllers\Admin\CakeController::class, 'edit'])->name('cakes.edit');
        Route::put('/cakes/{id}', [App\Http\Controllers\Admin\CakeController::class, 'update'])->name('cakes.update');
        Route::delete('/cakes/{id}', [App\Http\Controllers\Admin\CakeController::class, 'destroy'])->name('cakes.destroy');

        // Users
        Route::get('/users', [App\Http\Controllers\Admin\UserController::class, 'index'])->name('users.index');
        Route::get('/users/{id}', [App\Http\Controllers\Admin\UserController::class, 'show'])->name('users.show');
        Route::post('/users/{id}/toggle-status', [App\Http\Controllers\Admin\UserController::class, 'toggleStatus'])->name('users.toggle-status');

        // Reviews
        Route::get('/reviews', [App\Http\Controllers\Admin\ReviewController::class, 'index'])->name('reviews.index');
        Route::post('/reviews/{id}/approve', [App\Http\Controllers\Admin\ReviewController::class, 'approve'])->name('reviews.approve');
        Route::delete('/reviews/{id}', [App\Http\Controllers\Admin\ReviewController::class, 'destroy'])->name('reviews.destroy');

        // ====== Factory / Production Routes (Factory Manager + Super Admin only) ======
        Route::prefix('factory')->name('factory.')->middleware('factory.auth')->group(function () {
            // Factory Dashboard
            Route::get('/dashboard', [App\Http\Controllers\Admin\Factory\DashboardController::class, 'index'])->name('dashboard');

            // Factory Orders (Custom Orders)
            Route::get('/orders', [App\Http\Controllers\Admin\Factory\OrderController::class, 'index'])->name('orders.index');
            Route::get('/orders/{id}', [App\Http\Controllers\Admin\Factory\OrderController::class, 'show'])->name('orders.show');
            Route::post('/orders/{id}/convert', [App\Http\Controllers\Admin\Factory\OrderController::class, 'convertToFactory'])->name('orders.convert');
            Route::post('/orders/{id}/status', [App\Http\Controllers\Admin\Factory\OrderController::class, 'updateStatus'])->name('orders.status');
            Route::post('/orders/{id}/assign', [App\Http\Controllers\Admin\Factory\OrderController::class, 'assignAdmin'])->name('orders.assign');

            // Production Orders
            Route::get('/production', [App\Http\Controllers\Admin\Factory\ProductionOrderController::class, 'index'])->name('production.index');
            Route::get('/production/{id}', [App\Http\Controllers\Admin\Factory\ProductionOrderController::class, 'show'])->name('production.show');
            Route::post('/production/{id}/status', [App\Http\Controllers\Admin\Factory\ProductionOrderController::class, 'updateStatus'])->name('production.status');
            Route::post('/production/{id}/notes', [App\Http\Controllers\Admin\Factory\ProductionOrderController::class, 'updateNotes'])->name('production.notes');
            Route::post('/production/{id}/attachments', [App\Http\Controllers\Admin\Factory\ProductionOrderController::class, 'uploadAttachments'])->name('production.attachments');
            Route::delete('/production/{id}/attachments/{index}', [App\Http\Controllers\Admin\Factory\ProductionOrderController::class, 'deleteAttachment'])->name('production.attachments.delete');
            Route::post('/production/bulk-status', [App\Http\Controllers\Admin\Factory\ProductionOrderController::class, 'bulkUpdateStatus'])->name('production.bulk-status');

            // Notifications
            Route::get('/notifications', [App\Http\Controllers\Admin\Factory\NotificationController::class, 'index'])->name('notifications');
            Route::post('/notifications/{id}/read', [App\Http\Controllers\Admin\Factory\NotificationController::class, 'markAsRead'])->name('notifications.read');
            Route::post('/notifications/read-all', [App\Http\Controllers\Admin\Factory\NotificationController::class, 'markAllAsRead'])->name('notifications.read-all');

            // API Routes (AJAX)
            Route::get('/api/stats', [App\Http\Controllers\Admin\Factory\ProductionOrderController::class, 'getStats'])->name('api.stats');
            Route::get('/api/late-orders', [App\Http\Controllers\Admin\Factory\ProductionOrderController::class, 'getLateOrders'])->name('api.late');
            Route::get('/api/notifications/count', [App\Http\Controllers\Admin\Factory\NotificationController::class, 'getUnreadCount'])->name('api.notifications.count');
        });
    });
});
