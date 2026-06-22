<?php
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;

Route::get('/', [AdminController::class, 'index']);
Route::get('/buttons', [AdminController::class, 'buttons']);
Route::get('/cards', [AdminController::class, 'cards']);
Route::get('/utilities-color', [AdminController::class, 'utilitiesColor']);
Route::get('/utilities-border', [AdminController::class, 'utilitiesBorder']);
Route::get('/charts', [AdminController::class, 'charts']);
Route::get('/tables', [AdminController::class, 'tables']);
Route::get('/utilities-animation', [AdminController::class, 'animation']);
Route::get('/utilities-other', [AdminController::class, 'other']);
Route::get('/404', [AdminController::class, 'error404']);
Route::get('/blank', [AdminController::class, 'blank']);
Route::get('/login', [AdminController::class, 'login']);
Route::get('/forgot-password', [AdminController::class, 'forgotPass']);
Route::get('/register', [AdminController::class, 'register']);