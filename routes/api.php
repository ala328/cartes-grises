<?php 
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\{OwnerController,VehicleController,CarteGriseController};

Route::post('/register',[AuthController::class,'register']);
Route::post('/login',[AuthController::class,'login']);

Route::middleware('auth:sanctum')->group(function(){
    Route::post('/logout',[AuthController::class,'logout']);
    Route::apiResource('owners',OwnerController::class);
    Route::apiResource('vehicles',VehicleController::class);
    Route::apiResource('cartes-grises',CarteGriseController::class);
});
