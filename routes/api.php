<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CouponController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\OrdersController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\CartController;







Route::prefix('user')->group(function () {
    Route::post('/login', [UserController::class, 'userlogin']);
    Route::post('/register', [UserController::class, 'userRegister']);
    Route::get('/getUsers', [UserController::class, 'getAllUser']);
    Route::post('/getUserDeatils', [UserController::class, 'getUserDeatils']);
    Route::post('/update', [UserController::class, 'updateData']);
    Route::post('/changeName', [UserController::class, 'updateName']);
});
Route::prefix('doctor')->group(function () {
    Route::post('/addDoctor', [DoctorController::class, 'addDoctor']);
    Route::get('/getDoctor', [DoctorController::class, 'getAllDoctors']);
    Route::post('/getDoctorDeatils', [DoctorController::class, 'getDoctorDeatils']);
});
Route::prefix('article')->group(function () {
    Route::post('/favoriteArticles', [ArticleController::class, 'getArticlesWithFavorites']);
    Route::post('/addArticle', [ArticleController::class, 'addArticle']);
    Route::get('/getArticle', [ArticleController::class, 'getAllArticles']);
});
Route::prefix('favorite')->group(function () {
    Route::get('/getFavorite', [FavoriteController::class, 'getFavorite']);
    Route::post('/addFavorite', [FavoriteController::class, 'addFavorite']);
    Route::post('/isProductFavorite', [FavoriteController::class, 'isProductFavorite']);
    Route::post('/removeFavorite', [FavoriteController::class, 'removeFavorite']);
    Route::post('/favoriteProduct', [FavoriteController::class, 'favoriteProduct']);
    // Route::post('/removeFavoriteProduct', [FavoriteController::class, 'removeFavoriteProduct']);
});
Route::prefix('cart')->group(function () {
    Route::post('/getCart', [CartController::class, 'getProduct']);
    Route::post('/addCart', [CartController::class, 'addProduct']);
    Route::post('/removeCart', [CartController::class, 'removeProduct']);
    Route::post('/checkoutCart', [CartController::class, 'checkoutCart']);
    Route::post('/garbageIcon', [CartController::class, 'garbageIcon']);
    Route::post('/productQuantity', [CartController::class, 'productQuantity']);
});
Route::prefix('search')->group(function () {
    Route::post('/search', [SearchController::class, 'search']);
    Route::post('/productsSearch', [SearchController::class, 'productsSearch']);
});
Route::prefix('coupon')->group(function () {
    Route::post('/addCoupon', [CouponController::class, 'addCoupon']);
    Route::post('/findCoupon', [CouponController::class, 'findCoupon']);
    Route::get('/getCoupon', [CouponController::class, 'getAllProducts']);
});
Route::prefix('loaction')->group(function () {
    Route::post('/addLoaction', [LocationController::class, 'addLocation']);
});
Route::prefix('order')->group(function () {
    Route::post('/addOrder', [OrdersController::class, 'addOrder']);
});
Route::prefix('appointments')->group(function () {
    Route::post('/showAppointments', [AppointmentController::class, 'getDays']);
    Route::post('/addAppointments', [AppointmentController::class, 'getTimes']);
    Route::post('/bookAppointment', [AppointmentController::class, 'book']);
    Route::post('/getDoctorAppointments', [AppointmentController::class, 'getDoctorAppointments']);
    Route::post('/getNotification', [AppointmentController::class, 'getNotification']);
});
Route::prefix('product')->group(function () {
    Route::get('/getAllProducts', [ProductController::class, 'getAllProducts']);
    Route::get('/getOnSaleProducts', [ProductController::class, 'getOnSaleProducts']);
    Route::post('/addProduct', [ProductController::class, 'addProduct']);
    Route::post('/favoriteProduct', [ProductController::class, 'getProductsWithFavorites']);
    Route::get('/getSaleProducts', [ProductController::class, 'getSaleProducts']);
});
