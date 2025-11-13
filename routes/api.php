<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{

    UserController, RoleController, CompanyController, 
    CategoryController, ProductController, ServiceController, 
    OrderController, DeliveryController, VehicleController, CartController
};

Route::apiResource('users', UserController::class);
Route::apiResource('roles', RoleController::class);
Route::apiResource('companies', CompanyController::class);
Route::apiResource('categories', CategoryController::class);
Route::apiResource('products', ProductController::class);
Route::apiResource('services', ServiceController::class);
Route::apiResource('orders', OrderController::class);
Route::apiResource('deliveries', DeliveryController::class);
Route::apiResource('vehicles', VehicleController::class);
Route::apiResource('carts', CartController::class);


/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
