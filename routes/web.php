<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\BoardController as AdminBoardController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\ForumController;
use App\Http\Controllers\BoardController;
use App\Http\Controllers\TopicController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ForumController::class, 'index'])->name('forum.index');

Route::get('/board/{board:slug}', [BoardController::class, 'show'])->name('board.show');

Route::resource('topics', TopicController::class);

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::resource('boards', AdminBoardController::class);
    Route::resource('users', AdminUserController::class);
});
