<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\AdminOrderController;


Route::get('/register', [AuthController::class, 'showRegister']);
Route::post('/register', [AuthController::class, 'register']);

Route::get('/login', [AuthController::class, 'showLogin']);
Route::post('/login', [AuthController::class, 'login']);

Route::get('/index', [MenuController::class, 'index']);


Route::get('/', function () {
    return view('opening');
});
Route::post('/stok/store', [MenuController::class, 'store'])->name('stok.store');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    });
});
Route::put('/stok/{id}', [MenuController::class, 'update'])->name('stok.update');
Route::delete('/stok/{id}', [MenuController::class, 'destroy'])->name('stok.destroy');

Route::post('/cart/add', [MenuController::class, 'addToCart'])->name('cart.add');
Route::post('/order', [MenuController::class, 'order'])->name('order.store')->middleware('auth');
Route::get('/order/history', [MenuController::class, 'historyJson'])
    ->name('orders.history');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [MenuController::class, 'adminIndex'])->name('index');

    Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::patch('/orders/{order}/confirm', [AdminOrderController::class, 'adminconfirm'])->name('orders.confirm');
});

Route::get('/user/profile', function () {
    return response()->json(auth()->user());
})->middleware('auth');

Route::get('/user/profile', [AuthController::class, 'profile']);


Route::post('/order/upload-payment', [AdminOrderController::class, 'uploadPayment'])
    ->name('order.upload.payment');

