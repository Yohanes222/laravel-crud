<?php

use App\Models\Product;
use GuzzleHttp\Middleware;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;

// Route::resource('products', ProductController::class)
// ->middleware('auth');

Route::resource('products', ProductController::class)->only(['index', 'show']);

Route::resource('products', ProductController::class)
    ->except(['index', 'show'])
    ->middleware('auth');

// Route::get('/index', [ProductController::class, 'index'])
//     ->name('products.index');

// Route::get('/create', [ProductController::class, 'create'])
//     ->middleware('auth')
//     ->name('products.create');

// Route::get('/edit/{id}', [ProductController::class, 'edit'])
//     ->middleware('auth')
//     ->name('products.edit');

// Route::delete('/destroy/{id}', [ProductController::class, 'destroy'])
//     ->middleware('auth')
//     ->name('products.destroy');

// Route::get('/products/{id}', [ProductController::class, 'show'])
//     ->name('products.show');

Route::get('/about',function() {
    return view('about');
})->name('about');

Route::get('/', [ProductController::class, 'index'])
    ->name('home');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
