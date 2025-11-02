<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\VideoController;
use App\Http\Controllers\VideoRequestController;
use App\Http\Controllers\CustomerController;
use App\Http\Middleware\CheckAdmin;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
Route::prefix('admin')->name('admin.')->middleware(['auth','admin'])->group(function () {
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('dashboard');

    // CRUD users
    Route::resource('users', UserController::class);

    // CRUD videos
    Route::resource('videos', VideoController::class);

    // list permintaan video
    Route::get('/requests', [VideoRequestController::class,'index'])->name('requests.index');
});


Route::middleware(['auth','customer'])->group(function(){
    Route::get('/customer/dashboard', function(){
        return view('customer.dashboard');
    })->name('customer.dashboard');
    Route::get('/customer/videos', [CustomerController::class,'videos']);
    Route::post('/customer/request-video', [CustomerController::class,'requestVideo']);
});


require __DIR__.'/auth.php';
