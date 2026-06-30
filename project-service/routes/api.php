<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\MenuController;
use App\Http\Controllers\RecipeController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::apiResource('menus', MenuController::class);

Route::apiResource('recipes', RecipeController::class);

Route::get(
    '/recipe-by-menu/{menuId}',
    [RecipeController::class, 'recipeByMenu']
);

