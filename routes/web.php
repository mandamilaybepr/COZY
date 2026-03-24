<?php
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PostController;
Route::redirect('/', 'posts');

Route::resource('posts', PostController::class);


//sécurisation
Route::middleware('guest')->group(function(){
Route::view('/register', 'auth.register') ->name('register');
Route::post('/register', [AuthController::class, 'register']);

Route::view('/login', 'auth.login') ->name('login');
Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware('auth')->group(function(){
Route::get('/dashboard', [DashboardController::class,'index'])->name('dashboard');
Route::put('/profile/update', [DashboardController::class, 'updateProfile'])->name('profile.update');

//logout
Route::post('/logout', [AuthController::class,'logout'])->name('logout');
});

//publicationnde l'user
Route::get('/{user}/posts',[DashboardController::class, 'userPosts'])->name('posts.user');
