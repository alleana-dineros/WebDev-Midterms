<?php

use App\Http\Controllers\BlogController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

// Users
Route::get('/users', [UserController::class,'userView'])->name('user');
Route::post('/users', [UserController::class, 'userSave'])->name('user.userSave');

// BLogs
Route::get('/blogs', [BlogController::class, 'blogList'])->name('blog.list'); 
Route::get('/blogs/create', [BlogController::class,'create'])->name('blog.create'); 
Route::post('/blogs', [BlogController::class, 'blogSave'])-> name('blog.blogSave'); 

// Fallback
Route::fallback(function(){
    return redirect()->route('user');
});

