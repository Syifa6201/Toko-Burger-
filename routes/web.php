<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\BurgerController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\Admin\BurgerAdminController;
/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/

Route::get('/login', [AuthController::class, 'loginPage'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::get('/register', [AuthController::class, 'registerPage'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

Route::get('/logout', [AuthController::class, 'logout'])->name('logout');


/*
|--------------------------------------------------------------------------
| HALAMAN UMUM
|--------------------------------------------------------------------------
*/

// halaman awal langsung ke login
Route::get('/', function () {
    return redirect('/login');
});


/*
|--------------------------------------------------------------------------
| USER / PELANGGAN
|--------------------------------------------------------------------------
*/

Route::middleware(['checklogin'])->group(function () {

    Route::get('/home', [BurgerController::class, 'home'])->name('home');

    Route::get('/about', [BurgerController::class, 'about'])->name('about');

    Route::get('/menu', [BurgerController::class, 'menu'])->name('menu');

    Route::get('/cart', [OrderController::class, 'cart'])->name('cart');

    Route::post('/cart/add/{id}', [OrderController::class, 'addToCart'])->name('cart.add');

    Route::post('/cart/reduce/{id}', [OrderController::class, 'reduceCart'])->name('cart.reduce');

    Route::post('/cart/cancel', [OrderController::class, 'cancel'])->name('cart.cancel');

    Route::get('/payment', [OrderController::class, 'payment'])->name('payment');

    Route::post('/pay', [OrderController::class, 'pay'])->name('pay');

    Route::get('/orders', [OrderController::class, 'orders'])->name('orders');

    Route::post('/orders/review/{id}', [OrderController::class, 'review'])->name('orders.review');
    
});


/*
|--------------------------------------------------------------------------
| ADMIN
|--------------------------------------------------------------------------
*/


Route::middleware(['checklogin', 'admin'])->group(function () {

    Route::get('/admin/dashboard', [DashboardController::class, 'index']);

    // 🔥 TAMBAHAN REALTIME
    Route::get('/admin/dashboard/stats', [DashboardController::class, 'stats']);

    Route::get('/admin/burger', [BurgerAdminController::class, 'index']);
    Route::get('/admin/burger/create', [BurgerAdminController::class, 'create']);
    Route::post('/admin/burger/store', [BurgerAdminController::class, 'store']);
    Route::get('/admin/burger/edit/{id}', [BurgerAdminController::class, 'edit']);
    Route::post('/admin/burger/update/{id}', [BurgerAdminController::class, 'update']);
    Route::get('/admin/burger/delete/{id}', [BurgerAdminController::class, 'destroy']);
    Route::post('/admin/order/complete/{id}', [DashboardController::class, 'completeOrder']);
    Route::post('/admin/order/cancel/{id}', [DashboardController::class, 'cancelOrder']);
    Route::get('/admin/report', [DashboardController::class, 'report']);
    Route::get('/admin/report/export', [DashboardController::class, 'exportReport']);
    Route::get('/admin/payment-proof/{file}', [DashboardController::class, 'viewProof']);
    });
