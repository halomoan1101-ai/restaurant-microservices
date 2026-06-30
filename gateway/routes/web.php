<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MenuController;

Route::view('/', 'login');

Route::post('/login', [AuthController::class, 'login']);

Route::get('/register', function () {
    return view('register');
});

Route::post('/register', [AuthController::class, 'register']);

Route::view('/dashboard', 'dashboard')
    ->middleware('auth.token');
Route::get('/logout', [AuthController::class, 'logout']);
Route::view('/inventory', 'inventory')
    ->middleware('auth.token');

Route::get('/menu',
    [MenuController::class, 'index']
)->middleware('auth.token');

Route::get('/menu/create',
    [MenuController::class, 'create']
)->middleware('auth.token');

Route::post('/menu/store',
    [MenuController::class, 'store']
)->middleware('auth.token');
    
Route::get('/menu/edit/{id}',
    [MenuController::class, 'edit']
)->middleware('auth.token');

Route::post('/menu/update/{id}',
    [MenuController::class, 'update']
)->middleware('auth.token');

Route::get('/menu/delete/{id}',
    [MenuController::class, 'destroy']);

Route::get('/recipe/{id}',
    [MenuController::class, 'recipe']);

Route::get('/recipe/create/{menuId}',
    [MenuController::class, 'createRecipe']);

Route::post('/recipe/store',
    [MenuController::class, 'storeRecipe']);    