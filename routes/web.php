<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\CategoryController;
use Inertia\Inertia;
use App\Models\Thread;
use App\Models\User;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ThreadController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\FollowController;
use App\Http\Controllers\NotificationsController;
use App\Http\Controllers\TagController;
use App\Http\Controllers\UserController;
use App\Http\Middleware\AdminMiddleware;

Route::get('/', [ThreadController::class, 'index'])->name('home');


// Route::get('/dashboard', function () {
//     return Inertia::render('Dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {

    //thread routes
Route::get('/threads/{thread:slug}',[ThreadController::class,'show'])->name('threads.show');
Route::get('/newthread',[ThreadController::class,'create'])->name('thread.create');
Route::post('/thread',[ThreadController::class,'store'])->name('thread.store');
Route::delete('/thread/{thread}/delete',[ThreadController::class,'destroy'])->name('thread.destroy');
Route::get('/thread/{thread:slug}/edit',[ThreadController::class,'edit'])->name('thread.edit');
Route::put('/thread/{thread:slug}/update',[ThreadController::class,'update'])->name('thread.update');

// Comment routes
Route::post('/comments', [CommentController::class, 'store'])->name('comments.store');
Route::put('/comments/{comment}', [CommentController::class, 'update'])->name('comments.update');
Route::delete('/comments/{comment}', [CommentController::class, 'destroy'])->name('comments.destroy');

//profiledeatil routes
Route::get('/profile/{user}', [UserController::class, 'show'])->name('profile.show');
//toggle follow
Route::post('/toggleFollow/{user}',[FollowController::class,'toggleFollow'])->name('follow.toggle');

//get notification
Route::get('/notifications',[NotificationsController::class,'index']);
Route::post('/notifications/mark-all-read',[NotificationsController::class,'markAllAsRead']);
Route::post('/notifications/{id}/mark-read',[NotificationsController::class,'markAsRead']);
Route::delete('/notifications/{id}',[NotificationsController::class,'delete']);
Route::delete('/notifications',[NotificationsController::class,'clearAll']);

// Legacy route for backward compatibility
Route::post('/notification/read',function(){
    Auth::user()->unreadNotifications->markAsRead();
    return ['status'=>'ok'];
});



    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(AdminMiddleware::class)->group(function(){
    Route::get('/admin/dashboard',[AdminController::class,'index'])->name('dashboard');
    Route::get('/admin/categories',[CategoryController::class,'showCategories'])->name('categories.show');
    Route::get('/admin/category/create',[CategoryController::class,'create'])->name('category.create');
    Route::get('/admin/category/{category:slug}/edit',[CategoryController::class,'edit'])->name('category.edit');
    Route::post('/admin/category/store',[CategoryController::class,'store'])->name('category.store');
    Route::put('/admin/category/{category}/update',[CategoryController::class,'update'])->name('category.update');
    Route::delete('/admin/category/{category}/delete',[CategoryController::class,'delete'])->name('category.delete');
    Route::get('/admin/threads',[AdminController::class,'show'])->name('admin.threads');
    Route::get('/admin/users',[UserController::class,'index'])->name('admin.users');
    Route::put('/admin/user/{user}/toggle-promote',[AdminController::class,'toggle'])->name('togglePromote');
    Route::get('/admin/tags',[TagController::class,'index'])->name('admin.tags');
    Route::get('/admin/tag/create',[TagController::class,'create'])->name('tag.create');
    Route::get('/admin/tag/{tag:slug}/edit',[TagController::class,'edit'])->name('tag.edit');
    Route::post('/admin/tag/store',[TagController::class,'store'])->name('tag.store');
    Route::put('/admin/tag/{tag}/update',[TagController::class,'update'])->name('tag.update');
    Route::delete('/admin/tag/{tag}/delete',[TagController::class,'delete'])->name('tag.delete');


});

require __DIR__.'/auth.php';

