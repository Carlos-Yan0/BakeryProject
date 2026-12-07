<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

#temp route to obtain the csrf token
if(app()->islocal()){
    Route::get('/dev/csrf-token', function (Request $request){
        return response()->json([
            'token' => $request->session()->token(),
        ]);
    });
}


#login
Route::view('/', 'login')->name('login');

Route::post('/', [UserController::class, 'authenticate'])
->name('user.authenticate');

#register
Route::view('/register', 'register')
->middleware(['auth', 'can:isManager'])
->name('register');

#logout
Route::post('/logout', [UserController::class, 'logout'])
->name('logout');


#home
Route::view('/home', 'home')
->middleware('auth')
->name('home');


//Product Routes
Route::get('/products', [ProductController::class, 'index'])
->middleware(['auth', 'can:isStock_clerk'])
->name('products.index');

Route::post('/products', [ProductController::class, 'store'])
->middleware(['auth', 'can:isStock_clerk'])
->name('products.store');

Route::delete('/products/{id}', [ProductController::class, 'destroy'])
->middleware(['auth', 'can:isStock_clerk'])
->name('products.delete');


Route::put('/products/{id}', [ProductController::class, 'update'])
->middleware(['auth', 'can:isStock_clerk'])
->name('products.update');

//Category Routes

Route::get('/categories', [CategoryController::class, 'index'])
->middleware(['auth', 'can:isStock_clerk'])
->name('categories.index');

Route::post('/categories', [CategoryController::class, 'store'])
->middleware(['auth', 'can:isStock_clerk'])
->name('categories.store');

Route::delete('/categories/{id}', [CategoryController::class, 'destroy'])
->middleware(['auth', 'can:isStock_clerk'])
->name('categories.delete');

Route::put('/categories/{id}', [CategoryController::class, 'update'])
->middleware(['auth', 'can:isStock_clerk'])
->name('categories.update');

//order Routes
Route::view('/pos', 'orders.pos')
->middleware(['auth', 'can:isCashier'])
->name('pos.index');

Route::get('/orders', [OrderController::class, 'index'])
->middleware(['auth', 'can:isCashier'])
->name('orders.index');

Route::post('/pos', [OrderController::class, 'store'])
->middleware(['auth', 'can:isCashier'])
->name('pos.store');

//user Routes
Route::get('/users', [UserController::class, 'index'])
->middleware(['auth', 'can:isManager'])
->name('users');

Route::post('/users/create', [UserController::class, 'store'])
->middleware(['auth', 'can:isManager'])
->name('user.store');

Route::put('/users/{id}', [UserController::class, 'update'])
->middleware(['auth', 'can:isManager'])
->name('user.update');

Route::post('/users/{id}', [UserController::class, 'state'])
->middleware(['auth', 'can:isManager'])
->name('user.state');