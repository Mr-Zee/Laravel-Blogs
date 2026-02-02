<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicBlogController;
use App\Http\Controllers\User\BlogController as UserBlogController;
use App\Http\Controllers\Admin\BlogController as AdminBlogController;
use Illuminate\Http\Request;

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');


Route::get('/', [PublicBlogController::class, 'home'])->name('home');
Route::get('/blogs/{blog}', [PublicBlogController::class, 'show'])->name('blogs.show');

Route::middleware('auth')->group(function () {

    Route::middleware('role:user')->prefix('user')->name('user.')->group(function () {
        Route::get('/blogs', [UserBlogController::class, 'index'])->name('blogs.index');
        Route::get('/blogs/create', [UserBlogController::class, 'create'])->name('blogs.create');
        Route::post('/blogs', [UserBlogController::class, 'store'])->name('blogs.store');
        Route::get('/blogs/{blog}/edit', [UserBlogController::class, 'edit'])->name('blogs.edit');
        Route::put('/blogs/{blog}', [UserBlogController::class, 'update'])->name('blogs.update');
        Route::delete('/blogs/{blog}', [UserBlogController::class, 'destroy'])->name('blogs.destroy');
    });

   Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/blogs', [AdminBlogController::class, 'index'])->name('blogs.index');
    Route::get('/blogs/{blog}', [AdminBlogController::class, 'show'])->name('blogs.show');
    Route::patch('/blogs/{blog}/status', [AdminBlogController::class, 'updateStatus'])->name('blogs.status');
});


});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

require __DIR__.'/auth.php';
