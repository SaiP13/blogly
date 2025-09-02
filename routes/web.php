<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\LikeController;
use Illuminate\Support\Facades\Auth;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', [PostController::class, 'index'])->name('home');

Route::resource('posts', PostController::class)->middleware('auth')->except(['show']);
Route::get('blog/{post:slug}', [PostController::class, 'show'])->name('posts.show');
Route::patch('posts/{post}/toggle-status', [PostController::class, 'toggleStatus'])->name('posts.toggle-status')->middleware('auth');
Route::post('comments', [CommentController::class, 'store'])->name('comments.store')->middleware('auth');
Route::delete('comments/{comment}', [CommentController::class, 'destroy'])->name('comments.destroy')->middleware('auth');
Route::post('likes', [LikeController::class, 'store'])->name('likes.store')->middleware('auth');
Route::delete('likes/{like}', [LikeController::class, 'destroy'])->name('likes.destroy')->middleware('auth');

// Profile routes
Route::get('profile/edit', [App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit')->middleware('auth');
Route::put('profile/update', [App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update')->middleware('auth');

// Static pages
Route::get('privacy-policy', function () {
    return view('pages.privacy');
})->name('privacy');

Route::get('terms-of-service', function () {
    return view('pages.terms');
})->name('terms');

Route::get('contact-us', function () {
    return view('pages.contact');
})->name('contact');

Route::get('readme', function () {
    return view('pages.readme');
})->name('readme');

Auth::routes();
