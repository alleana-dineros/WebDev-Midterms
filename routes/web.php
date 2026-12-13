<?php

use App\Http\Controllers\BlogController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\TrashController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

// Users
Route::get('/users', [UserController::class,'userView'])->name('user');
Route::post('/users', [UserController::class, 'userSave'])->name('user.userSave');
Route::delete('/users/{id}', [UserController::class, 'destroy'])->name('user.destroy'); //softdelete user tas punta trash

// BLogs
Route::get('/blogs', [BlogController::class, 'blogList'])->name('blog.list'); 
Route::get('/blogs/create', [BlogController::class,'create'])->name('blog.create'); 
Route::post('/blogs', [BlogController::class, 'blogSave'])-> name('blog.blogSave'); 
Route::get('/blogs/{id}', [BlogController::class, 'show'])->name('blog.show');
Route::delete('/blogs/{id}', [BlogController::class, 'destroy'])->name('blog.destroy');

//Comments
Route::post('/blogs/{id}/comments', [CommentController::class, 'store'])->name('comment.store');
Route::delete('/comments/{id}', [CommentController::class, 'destroy'])->name('comment.destroy'); //softdeletelang

//Trash
Route::get('/trash', [TrashController::class, 'index'])->name('trash.index');
//restore and perma delete for users
Route::patch('/trash/users/{id}/restore', [TrashController::class, 'restoreUser'])->name('trash.user.restore');
Route::delete('/trash/users/{id}/force', [TrashController::class, 'forceDeleteUser'])->name('trash.user.force');
//restore and perma delete for blogs
Route::patch('/trash/blogs/{id}/restore', [TrashController::class, 'restoreBlog'])->name('trash.blog.restore');
Route::delete('/trash/blogs/{id}/force', [TrashController::class, 'forceDeleteBlog'])->name('trash.blog.force');

// Fallback
Route::fallback(function(){
    return redirect()->route('user');
});

