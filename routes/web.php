
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

// HOME PAGE
Route::view('/', 'welcome')->name('home');

// IMPORT PRODUCTS AND IMAGES
Route::get('/import-images', [ProductController::class, 'importFromFolder'])
    ->name('products.import');

// SHOP AND PRODUCT CRUD
Route::resource('products', ProductController::class);
