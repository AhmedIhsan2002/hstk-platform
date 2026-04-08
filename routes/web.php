<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\TeacherMiddleware;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\Auth\SocialiteController;
use App\Http\Controllers\GiftController;
use App\Http\Controllers\MarketingController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\CartController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// الصفحة الرئيسية
Route::get('/', function () {
    return view('pages.index');
})->name('home');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth'])->name('dashboard');

// صفحات الموقع (متاحة للجميع)
Route::view('/videos', 'pages.videos')->name('videos');
Route::view('/books', 'pages.books')->name('books');
Route::view('/sels', 'pages.sels')->name('sels');
Route::view('/gifts', 'pages.gifts')->name('gifts');
Route::post('/gift/store', [GiftController::class, 'store'])->name('gift.store');

// مسارات السلة (متاحة للجميع)
Route::get('/cart', [CartController::class, 'index'])->name('cart');
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::get('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');
Route::get('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');

// هداياي (محتاج تسجيل دخول)
Route::get('/my-gifts', function() {
    $gifts = App\Models\Gift::where('user_id', auth()->id())
                            ->latest()
                            ->paginate(10);
    return view('pages.my-gifts', compact('gifts'));
})->middleware('auth')->name('my-gifts');

// صفحة التسجيل كمسوق
Route::get('/marketing/register', function () {
    return view('pages.marketing-register');
})->name('marketing.register');

Route::post('/marketing/register', [App\Http\Controllers\MarketingController::class, 'register'])->name('marketing.register.store');

// تسجيل المعلمين (متاح للجميع)
Route::get('/teacher/register', [TeacherController::class, 'showRegisterForm'])->name('teacher.register');
Route::post('/teacher/register', [TeacherController::class, 'register']);

// مسارات المصادقة الاجتماعية (متاحة للجميع)
Route::get('/auth/google', [SocialiteController::class, 'redirectToGoogle'])->name('auth.google');
Route::get('/auth/google/callback', [SocialiteController::class, 'handleGoogleCallback']);
Route::get('/auth/apple', [SocialiteController::class, 'redirectToApple'])->name('auth.apple');
Route::get('/auth/apple/callback', [SocialiteController::class, 'handleAppleCallback']);

// المسارات المحمية (تحتاج تسجيل دخول فقط)
Route::middleware(['auth'])->group(function () {
    // مسارات الطلبات
    Route::get('/checkout', [OrderController::class, 'checkout'])->name('checkout');
    Route::post('/order/place', [OrderController::class, 'placeOrder'])->name('order.place');
    Route::get('/order/success/{order}', [OrderController::class, 'success'])->name('order.success');
    Route::get('/orders', [OrderController::class, 'index'])->name('orders');
    Route::get('/order/{order}', [OrderController::class, 'show'])->name('order.show');

    // مسارات المعلم (تحتاج تسجيل دخول ومعلم)
    Route::middleware([TeacherMiddleware::class])->group(function () {
        Route::get('/teacher/dashboard', [TeacherController::class, 'dashboard'])->name('teacher.dashboard');
    });

    // مسار المسوق
    Route::get('/marketer/dashboard', [MarketingController::class, 'dashboard'])->name('marketer.dashboard');

    Route::get('/order/payment/{order}', [OrderController::class, 'paymentForm'])->name('order.payment');
Route::post('/order/payment/{order}', [OrderController::class, 'uploadReceipt'])->name('order.upload');
});
// مسارات الأدمن
// Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
//     Route::get('/dashboard', [App\Http\Controllers\Admin\AdminController::class, 'dashboard'])->name('dashboard');

//     // مسارات الطلبات
//     Route::get('/orders', [App\Http\Controllers\Admin\OrderController::class, 'index'])->name('orders');
//     Route::get('/orders/{order}', [App\Http\Controllers\Admin\OrderController::class, 'show'])->name('order.show');
//     Route::post('/orders/{order}/status', [App\Http\Controllers\Admin\OrderController::class, 'updateStatus'])->name('order.status');

//     // مسارات الباقاتe
//    // مسارات الباقات (هذي ناقصة عندك)
//     Route::resource('courses', App\Http\Controllers\Admin\CourseController::class)->names([
//         'index' => 'courses',
//         'create' => 'courses.create',
//         'store' => 'courses.store',
//         'show' => 'courses.show',
//         'edit' => 'courses.edit',
//         'update' => 'courses.update',
//         'destroy' => 'courses.destroy',
//     ]);

//       Route::resource('videos', App\Http\Controllers\Admin\VideoController::class)->names([
//         'index' => 'videos',
//         'create' => 'videos.create',
//         'store' => 'videos.store',
//         'show' => 'videos.show',
//         'edit' => 'videos.edit',
//         'update' => 'videos.update',
//         'destroy' => 'videos.destroy',
//     ]);
//     // مسارات المستخدمين
//     Route::get('/users', [App\Http\Controllers\Admin\UserController::class, 'index'])->name('users');
// });
// نظام المصادقة (اللي أنشأه Breeze)
require __DIR__.'/auth.php';
