<?php
use App\Models\Product;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

// ── Public ────────────────────────────────────────────────────────────────────
Route::get('/', fn() => view('home', ['products' => Product::take(4)->get()]));
Route::view('/cart', 'cart');

Route::get('/login',    [AuthController::class, 'showLogin']);
Route::post('/login',   [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister']);
Route::post('/register',[AuthController::class, 'register']);
Route::get('/logout',   [AuthController::class, 'logout']);

// ── Products (public) ─────────────────────────────────────────────────────────
Route::get('/products',        [ProductController::class, 'index']);
Route::get('/products/search', [ProductController::class, 'search']);
Route::get('/products/{id}',   [ProductController::class, 'show']);

// ── Authenticated ─
Route::post('/products/{id}/review', [ReviewController::class, 'store']);
Route::get('/dashboard',             [DashboardController::class, 'index']);
Route::get('/orders',                [OrderController::class, 'index']);
Route::get('/order/{id}',            [OrderController::class, 'show']);
Route::post('/checkout',             [OrderController::class, 'checkout']);
Route::get('/profile',               [ProfileController::class, 'show']);
Route::post('/profile/upload-avatar',[ProfileController::class, 'uploadAvatar']);
Route::get('/change-password',       [AuthController::class, 'showChangePassword']);
Route::post('/change-password',      [AuthController::class, 'changePassword']);

Route::get('/debug-info', function () {
    return response()->json([
        'php_version'     => phpversion(),
        'laravel_version' => app()->version(),
        'db_host'         => env('DB_HOST'),
        'db_name'         => env('DB_DATABASE'),
        'app_key'         => env('APP_KEY'),
        'debug_mode'      => env('APP_DEBUG'),
        'admin_email'     => env('ADMIN_EMAIL'),
    ]);
});
