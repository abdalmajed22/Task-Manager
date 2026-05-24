<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\UserController;

use Illuminate\Support\Facades\Route;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');



Route::post('register',[UserController::class,'register']);
Route::post('login',[UserController::class,'login']);
Route::post('logout',[UserController::class,'logout'])->middleware('auth:sanctum');


Route::middleware('auth:sanctum')->group(function()
{

Route::apiResource('tasks',TaskController::class);

Route::get('task/all',[TaskController::class,'gettaskall'])->middleware('checkuser');

Route::get('user',[UserController::class,'GetUser']);

Route::put('profile/{id}',[ProfileController::class,'update']);
Route::post('profile',[ProfileController::class,'store']);
Route::get('profile/{id}',[ProfileController::class,'show']);
Route::get('user/{id}/profile',[UserController::class,'getProfile']);

Route::get('user/{id}/task',[UserController::class,'getTasks']);
Route::get('task/{id}/user',[TaskController::class,'getUser']);


Route::post('task/{id}/favorites',[TaskController::class,'addfavoriteTotask']);
Route::delete('task/{id}/favorites',[TaskController::class,'removefavorites']);
Route::get('task/favorites',[TaskController::class,'getFavoriteTasks']);




Route::get('task/ordered',[TaskController::class,'gettaskordered']);

Route::post('task/{id}/categories',[TaskController::class,'addcategoriesTask']);
Route::get('task/{id}/categories',[TaskController::class,'getCategories']);
Route::get('categories/{id}/task',[TaskController::class,'getCategoriesTask']);

});

