<?php

use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\Frontend\Author\ProductController as AuthorProductController;
use App\Http\Controllers\Frontend\Author\SalesController as AuthorSalesController;
use App\Http\Controllers\Frontend\AuthorApplicationController;
use App\Http\Controllers\Frontend\BlogController;
use App\Http\Controllers\Frontend\CartController;
use App\Http\Controllers\Frontend\CheckoutController;
use App\Http\Controllers\Frontend\ContactController;
use App\Http\Controllers\Frontend\DashboardController;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\NewsletterController;
use App\Http\Controllers\Frontend\ProductController;
use App\Http\Controllers\Frontend\ProfileController;
use App\Http\Controllers\Frontend\PurchaseController;
use App\Http\Controllers\Frontend\ReviewController;
use App\Http\Controllers\Frontend\TestDepositController;
use App\Http\Controllers\Frontend\TestGatewayController;
use App\Http\Controllers\Frontend\WalletController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');

Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{post}', [BlogController::class, 'show'])->name('blog.show');

Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->middleware('throttle:5,1')->name('contact.store');

Route::post('/newsletter', [NewsletterController::class, 'store'])->middleware('throttle:6,1')->name('newsletter.subscribe');
Route::get('/newsletter/unsubscribe/{token}', [NewsletterController::class, 'unsubscribe'])->name('newsletter.unsubscribe');

Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/{product}', [CartController::class, 'store'])->name('cart.store');
Route::delete('/cart/{product}', [CartController::class, 'destroy'])->name('cart.destroy');

Route::middleware('auth')->prefix('checkout')->name('checkout.')->group(function () {
    Route::get('/', [CheckoutController::class, 'show'])->name('show');
    Route::post('/', [CheckoutController::class, 'store'])->name('store');
    Route::get('/{order}/success', [CheckoutController::class, 'success'])->name('success');
    Route::get('/{order}/cancel', [CheckoutController::class, 'cancel'])->name('cancel');
    Route::get('/{order}/test-gateway', [TestGatewayController::class, 'show'])->name('test-gateway');
    Route::post('/{order}/test-gateway', [TestGatewayController::class, 'process'])->name('test-gateway.process');
});

Route::get('/locale/{locale}', function (string $locale) {
    abort_unless(array_key_exists($locale, \App\Http\Middleware\SetLocale::SUPPORTED), 404);
    session(['locale' => $locale]);

    return back();
})->name('locale.switch');

// User dashboard (buyers + authors).
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/purchases', [PurchaseController::class, 'index'])->name('dashboard.purchases');
    Route::get('/dashboard/become-author', [AuthorApplicationController::class, 'show'])->name('author-application.show');
    Route::post('/dashboard/become-author', [AuthorApplicationController::class, 'store'])->middleware('throttle:5,1')->name('author-application.store');

    Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/password', [PasswordController::class, 'update'])->name('password.update');
    Route::post('/products/{product}/reviews', [ReviewController::class, 'store'])->middleware('throttle:10,1')->name('reviews.store');

    // Wallet: top-ups for everyone, withdrawals for authors.
    Route::prefix('dashboard/wallet')->name('wallet.')->group(function () {
        Route::get('/', [WalletController::class, 'index'])->name('index');
        Route::post('/deposit', [WalletController::class, 'deposit'])->middleware('throttle:10,1')->name('deposit');
        Route::get('/deposit/{transaction}/success', [WalletController::class, 'depositSuccess'])->name('deposit.success');
        Route::get('/deposit/{transaction}/cancel', [WalletController::class, 'depositCancel'])->name('deposit.cancel');
        Route::get('/deposit/{transaction}/test-gateway', [TestDepositController::class, 'show'])->name('test-gateway');
        Route::post('/deposit/{transaction}/test-gateway', [TestDepositController::class, 'process'])->name('test-gateway.process');
        Route::post('/withdraw', [WalletController::class, 'withdraw'])->middleware(['author', 'throttle:5,1'])->name('withdraw');
    });

    // Seller area.
    Route::middleware('author')->prefix('dashboard')->name('author.')->group(function () {
        Route::resource('products', AuthorProductController::class)->except('show');
        Route::get('sales', [AuthorSalesController::class, 'index'])->name('sales');
    });
});

require __DIR__.'/auth.php';
