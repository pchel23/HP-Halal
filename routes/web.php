<?php

use App\Http\Controllers\Controller;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Middleware\SaveBackUrl;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RatingController;
use Illuminate\Support\Facades\Route;

//пути для обычного пользователя
Route::get('/', [HomeController::class, 'index'])->name('index');
Route::get('/authorization', [HomeController::class, 'authorization'])->name('authorization');
Route::post('/login', [HomeController::class, 'login'])->name('login');
Route::get('/registration', [HomeController::class, 'registration'])->name('registration');
Route::post('/user_create', [HomeController::class, 'user_create'])->name('user_create');
Route::get('/verify-email', [HomeController::class, 'showVerifyForm'])->name('verify.form');
Route::post('/verify-email', [HomeController::class, 'verifyCode'])->name('verify.code');
Route::post('/verify-email/resend', [HomeController::class, 'resendCode'])->name('verify.resend');
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'profile'])->name('user.profile');
    Route::get('/profile/edit', [HomeController::class, 'edit_profile'])->name('profile_edit.edit');
    Route::put('/profile/update', [ProfileController::class, 'update_profile'])->name('profile_edit.update');
    Route::post('/profile/logout', [HomeController::class, 'logout'])->name('logout');
});

Route::middleware('auth')->group(function () {
    // Общие действия с корзиной и заказом
    Route::post('/cart/add', [CartController::class, 'add_cart'])->name('cart.add');
    Route::post('/cart/update', [CartController::class, 'updateAmount'])->name('cart.update');
    Route::post('/cart/delete', [CartController::class, 'deleteItem'])->name('cart.delete');
    Route::post('/cart/point', [CartController::class, 'checkout'])->name('cart.checkout');
    Route::post('/cart/orders', [OrderController::class, 'create'])->name('order.create');
    //отзыв
    Route::get('/orders/{order}/review', [ProfileController::class, 'createReview'])->name('reviews.create');
    Route::post('/orders/{order}/review', [ProfileController::class, 'storeReview'])->name('reviews.store');

    // Страница корзины пользователя
    Route::get('/cart', [CartController::class, 'cart'])->name('user.cart');
});

Route::middleware(['auth', 'role:worker,employee,admin'])->group(function () {
    // Страницы сотрудника
    Route::get('/worker/orders', [OrderController::class, 'workerOrders'])->name('worker.orders');
    Route::get('/worker/cart', [CartController::class, 'cart'])->name('worker.cart');
    Route::get('/worker/menu', [HomeController::class, 'workerMenu'])->name('worker.menu');
    Route::get('/worker/rating', [RatingController::class, 'rating'])->name('worker.rating');

    //смена статуса заказа
    Route::patch('/orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.updateStatus');
});

Route::middleware(['auth', 'role:admin'])->group(function () {
    //пути для админа, вызов страничек со списком данных CRUD системы
    Route::get('/admin', [AdminController::class, 'index'])->name('admin.index');
    Route::get('/admin/category', [AdminController::class, 'category'])->name('admin.categories');
    Route::get('/admin/point', [AdminController::class, 'point'])->name('admin.points');
    Route::get('/admin/addon', [AdminController::class, 'addons'])->name('admin.addons');
    Route::get('/admin/employee', [AdminController::class, 'employee'])->name('admin.employee');
    Route::get('/admin/product', [AdminController::class, 'product'])->name('admin.products');

    //пути для админа, только страницы с формами, для кнопки назад!!
    Route::middleware([SaveBackUrl::class])->group(function () {
        Route::get('/admin/category/form_add', [AdminController::class, 'form_category'])->name('form_category');
        Route::get('/admin/category/{id}/edit', [AdminController::class, 'edit_category'])->name('admin.category.edit');

        Route::get('/admin/point/form_add', [AdminController::class, 'form_point'])->name('form_point');
        Route::get('/admin/point/{id}/edit', [AdminController::class, 'edit_point'])->name('admin.point.edit');

        Route::get('/admin/addon/form_add', [AdminController::class, 'form_addon'])->name('form_addon');
        Route::get('/admin/addon/{id}/edit', [AdminController::class, 'edit_addon'])->name('admin.addon.edit');

        Route::get('/admin/employee/form_add', [AdminController::class, 'form_employee'])->name('form_employee');
        Route::get('/admin/employee/{id}/edit', [AdminController::class, 'edit_employee'])->name('admin.employee.edit');

        Route::get('/admin/product/form_add', [AdminController::class, 'form_product'])->name('form_product');
        Route::get('/admin/product/{id}/edit', [AdminController::class, 'edit_product'])->name('admin.product.edit');

        Route::get('/admin/report', [AdminController::class, 'report'])->name('admin.report');
        Route::get('/admin/report/pdf', [AdminController::class, 'downloadReportPdf'])->name('admin.report.pdf');
        Route::get('/admin/statistic', [AdminController::class, 'statistic'])->name('admin.statistic');
    });

    //пути для админа, запрос CRUD системы для категорий
    Route::post('/admin/category', [AdminController::class, 'add_category'])->name('admin.category.store');
    Route::put('/admin/category/{id}', [AdminController::class, 'update_category'])->name('admin.category.update');
    Route::delete('/admin/category/{id}', [AdminController::class, 'delete_category'])->name('admin.category.delete');
    Route::patch('/admin/categories/{id}/restore', [AdminController::class, 'restore_category'])->name('admin.category.restore');


    //пути для админа, запрос CRUD системы для торговых точек
    Route::post('/admin/point', [AdminController::class, 'add_point'])->name('admin.point.store');
    Route::put('/admin/point/{id}', [AdminController::class, 'update_point'])->name('admin.point.update');
    Route::delete('/admin/point/{id}', [AdminController::class, 'delete_point'])->name('admin.point.delete');
    Route::patch('/admin/points/{id}/restore', [AdminController::class, 'restore_point'])->name('admin.point.restore');

    //пути для админа, запрос CRUD системы для дополнений
    Route::post('/admin/addon', [AdminController::class, 'add_addon'])->name('admin.addon.store');
    Route::put('/admin/addon/{id}', [AdminController::class, 'update_addon'])->name('admin.addon.update');
    Route::delete('/admin/addon/{id}', [AdminController::class, 'delete_addon'])->name('admin.addon.delete');
    Route::patch('/admin/addons/{id}/restore', [AdminController::class, 'restore_addon'])->name('admin.addon.restore');


    //пути для админа, запрос CRUD системы для сотрудников
    Route::post('/admin/employee', [AdminController::class, 'add_employee'])->name('admin.employee.store');
    Route::put('/admin/employee/{id}', [AdminController::class, 'update_employee'])->name('admin.employee.update');
    Route::delete('/admin/employee/{id}', [AdminController::class, 'delete_employee'])->name('admin.employee.delete');
    Route::patch('/admin/employee/{id}/restore', [AdminController::class, 'restore_employee'])->name('admin.employee.restore');

    //пути для админа, запрос CRUD системы для продуктов
    Route::post('/admin/product', [AdminController::class, 'add_product'])->name('admin.product.store');
    Route::put('/admin/product/{id}', [AdminController::class, 'update_product'])->name('admin.product.update');
    Route::delete('/admin/product/{id}', [AdminController::class, 'delete_product'])->name('admin.product.delete');
    Route::patch('/admin/products/{id}/restore', [AdminController::class, 'restore_product'])->name('admin.product.restore');
});
