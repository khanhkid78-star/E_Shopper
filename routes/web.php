<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryProductController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\BrandProductController;

// Trang chủ
Route::get('/', [HomeController::class, 'index']);

Route::get('/trang-chu', [HomeController::class, 'index']);

Route::get('/dashboard', [AdminController::class, 'showDashboard']);
// Trang đăng nhập
Route::get('/admin', [AdminController::class, 'index']);

// Xử lý đăng nhập
Route::post('/admin-dashboard', [AdminController::class, 'dashboard']);

// Đăng xuất
Route::get('/logout', [AdminController::class, 'logout']);

// Trang sản phẩm
Route::get('/product', function () {
    return view('pages.product');
});

// Trang tin tức
Route::get('/news', function () {
    return view('pages.news');
});

// Trang liên hệ
Route::get('/contact', function () {
    return view('pages.contact');
});


// Hiển thị form thêm danh mục
Route::get('/add-category-product', [CategoryProductController::class, 'addCategoryProduct']);

// Hiển thị danh sách danh mục
Route::get('/all-category-product', [CategoryProductController::class, 'allCategoryProduct']);

// Lưu danh mục sản phẩm
Route::post('/save-category-product', [CategoryProductController::class, 'saveCategoryProduct']);

// Ẩn danh mục
Route::get('/unactive-category-product/{category_id}', [CategoryProductController::class, 'unactiveCategoryProduct']);

// Hiển thị danh mục
Route::get('/active-category-product/{category_id}',[CategoryProductController::class, 'activeCategoryProduct']);

Route::get('/add-brand-product', [BrandProductController::class, 'addBrandProduct']);

// Hiển thị danh sách thương hiệu
Route::get('/all-brand-product', [BrandProductController::class, 'allBrandProduct']);

// Lưu thương hiệu
Route::post('/save-brand-product', [BrandProductController::class, 'saveBrandProduct']);

// Ẩn thương hiệu
Route::get('/unactive-brand-product/{brand_product_id}', [BrandProductController::class, 'unactiveBrandProduct']);

// Hiển thị thương hiệu
Route::get('/active-brand-product/{brand_product_id}', [BrandProductController::class, 'activeBrandProduct']);

Route::get('/edit-brand-product/{brand_product_id}', [BrandProductController::class, 'editBrandProduct']);

// Xử lý cập nhật thương hiệu
Route::post('/update-brand-product/{brand_product_id}', [BrandProductController::class, 'updateBrandProduct']);

Route::delete('/delete-brand-product/{brand_product_id}', [BrandProductController::class, 'deleteBrandProduct']);
