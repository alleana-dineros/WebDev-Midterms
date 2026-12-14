<?php

use App\Http\Controllers\BlogController;
use App\Http\Controllers\BlogUserController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Users
Route::prefix('users')->group(function(){
    Route::get('/', [BlogUserController::class, 'list'])->name('user.list'); 
    Route::get('/create', [BlogUserController::class, 'create'])->name('user.create'); 
    Route::post('/', [BlogUserController::class, 'save'])->name('user.save'); 
    Route::get('/{id}/edit', [BlogUserController::class, 'edit'])->name('user.edit'); 
    Route::put('/{id}', [BlogUserController::class, 'update'])->name('user.update'); 
    Route::delete('/{id}', [BlogUserController::class, 'delete'])->name('user.delete'); 
});

// Blogs
Route::get('/blogs', [BlogController::class, 'blogList'])->name('blog.list'); 
Route::get('/blogs/create', [BlogController::class,'create'])->name('blog.create'); 
Route::post('/blogs', [BlogController::class, 'blogSave'])-> name('blog.blogSave'); 


// Fallback
Route::fallback(function(){
    return redirect()->route('user.list');
});
