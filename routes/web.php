<?php

use App\Http\Controllers\CartController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\FurnitureController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES
|--------------------------------------------------------------------------
*/

// Homepage
Route::get('/', [FurnitureController::class, 'publicGallery'])->name('welcome');

// Public Submissions (Rate-Limited)
Route::middleware('throttle:10,1')->group(function () {
    Route::post('/comment/{id}', [CommentController::class, 'store'])->name('comment.store');
    Route::post('/testimonial/store', [FurnitureController::class, 'storeTestimonial'])->name('testimonial.store');
});

/*
|--------------------------------------------------------------------------
| AUTHENTICATED USER ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified'])->group(function () {
    // Cart
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');

    // Profile Settings
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| ADMIN ROUTES (Requires Verified Login + Admin Middleware)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified', 'admin'])->group(function () {

    // The Admin Dashboard
    Route::get('/dashboard', [FurnitureController::class, 'index'])->name('dashboard');

    // Inventory Management (CRUD + Quick Stock Update)
    Route::post('/furniture', [FurnitureController::class, 'store'])->name('furniture.store');
    Route::get('/furniture/{id}/edit', [FurnitureController::class, 'edit'])->name('furniture.edit');
    Route::put('/furniture/{id}', [FurnitureController::class, 'update'])->name('furniture.update');
    Route::patch('/furniture/{id}/stock', [FurnitureController::class, 'updateStock'])->name('furniture.stock');
    Route::delete('/furniture/{id}', [FurnitureController::class, 'destroy'])->name('furniture.destroy');

    // Website Updates (Blog / Workshop)
    Route::post('/admin/post', [FurnitureController::class, 'storePost'])->name('post.store');
    Route::put('/admin/post/{id}', [FurnitureController::class, 'updatePost'])->name('post.update');
    Route::delete('/admin/post/{id}', [FurnitureController::class, 'destroyPost'])->name('post.destroy');

    // Inquiry Management
    Route::post('/comment/{comment}/reply', [CommentController::class, 'reply'])->name('comment.reply');
    Route::delete('/comment/{comment}', [CommentController::class, 'destroy'])->name('comment.destroy');

    // Testimonial Moderation
    Route::patch('/admin/testimonials/{id}/approve', [FurnitureController::class, 'approveTestimonial'])->name('admin.testimonials.approve');
    Route::delete('/admin/testimonials/{id}', [FurnitureController::class, 'destroyTestimonial'])->name('admin.testimonials.delete');

    // Super Admin User Management
    Route::middleware('superadmin')->group(function () {
        Route::get('/admin/users', [FurnitureController::class, 'manageUsers'])->name('admin.users');
        Route::post('/admin/users/{id}/toggle', [FurnitureController::class, 'toggleAdmin'])->name('admin.toggle');
    });

    // Storage Link Helper (restrict to local/staging or remove after initial deploy)
    Route::get('/setup-storage', function () {
        Artisan::call('storage:link');
        return 'Storage link created successfully!';
    })->name('admin.setup-storage');
});

require __DIR__ . '/auth.php';
