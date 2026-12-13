
<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\SubcategoryController;
use App\Http\Controllers\StoreController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymobWebhookController;

// ========================================
// 1. Public Routes
// ========================================

Route::get('/', function () {
    return view('landing.home');
})->name('home');


// ========================================
// 2. Guest Routes
// ========================================

Route::middleware('guest')->group(function () {

    Route::controller(AuthController::class)->group(function () {

        Route::get('/register', 'showRegister')->name('register');
        Route::post('/register', 'register')->name('register.store');

        Route::get('/login', 'showLogin')->name('login');
        Route::post('/login', 'login')->name('login.store');

    });

    // Forgot Password
    Route::controller(ForgotPasswordController::class)->group(function () {

        Route::get('/forgot-password', 'showLinkRequestForm')
            ->name('password.request');

        Route::post('/forgot-password', 'sendResetLinkEmail')
            ->name('password.email');

    });

    // Reset Password
    Route::controller(ResetPasswordController::class)->group(function () {

        Route::get('/reset-password/{token}', 'showResetForm')
            ->name('password.reset');

        Route::post('/reset-password', 'reset')
            ->name('password.update');

    });

    Route::get('/password-reset-link-sent', function () {
        return view('auth.password-link-sent');
    })->name('password.sent');

});


// ========================================
// 3. Authenticated Routes
// ========================================

Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

});


// ========================================
// 4. Admin Routes
// ========================================

Route::middleware(['auth', 'admin'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::resource('products', ProductController::class)
        ->only([
            'index',
            'create',
            'store',
            'edit',
            'update',
            'destroy'
        ]);

    Route::resource('categories', CategoryController::class);

    Route::resource('subcategories', SubcategoryController::class)
        ->only([
            'index',
            'create',
            'store',
            'edit',
            'update',
            'destroy'
        ]);

});


// ========================================
// 5. Store Routes
// ========================================

Route::prefix('store')
    ->name('store.')
    ->controller(StoreController::class)
    ->group(function () {

        Route::get('/', 'index')->name('home');

        Route::get('/products', 'products')->name('products.index');

        Route::get('/categories/{category}', 'showCategory')
            ->name('categories.show');

        Route::get('/products/{id}', 'show')
            ->name('products.show');

    });


// ========================================
// 6. Cart Routes
// ========================================

Route::prefix('store/cart')
    ->name('cart.')
    ->middleware('auth')
    ->controller(CartController::class)
    ->group(function () {

        Route::get('/', 'index')->name('index');

        Route::post('/add/{product}', 'add')->name('add');

        Route::patch('/update/{id}', 'update')->name('update');

        Route::delete('/remove/{id}', 'remove')->name('remove');

    });


// ========================================
// 7. Checkout Routes
// ========================================

Route::prefix('store/checkout')
    ->name('checkout.')
    ->middleware('auth')
    ->controller(CheckoutController::class)
    ->group(function () {

        // Checkout page
        Route::get('/', 'index')->name('index');

        // Cash on Delivery
        Route::post('/place-order', 'store')->name('store');

        // Paymob - Card and Wallet
        Route::post('/online', 'storeOnline')
            ->name('online');

<<<<<<< HEAD
        // Paymob return URL
=======
        // Paymob browser return (display only; webhook confirms payment)
>>>>>>> origin/main
        Route::get('/payment-result', 'paymentResult')
            ->name('payment-result');

        // Retry failed online payment
        Route::post('/{id}/retry-payment', 'retryPayment')
            ->whereNumber('id')
            ->name('retry-payment');

        // Order success page
        Route::get('/success/{id}', 'show')
            ->name('success');

    });


// ========================================
// 8. Paymob Webhook
// ========================================

// Paymob server notification.
// Keep outside auth middleware.
Route::post(
    '/paymob/webhook',
    [PaymobWebhookController::class, 'handle']
)->name('paymob.webhook');


// ========================================
// 9. Customer Orders Routes
// ========================================

Route::prefix('store/orders')
    ->name('store.orders.')
    ->middleware('auth')
    ->controller(OrderController::class)
    ->group(function () {

        Route::get('/', 'index')->name('index');

        Route::get('/{order}', 'show')->name('show');

    });
