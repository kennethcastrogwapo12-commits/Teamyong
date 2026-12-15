<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\MemberController;
use App\Http\Controllers\Api\AuthController;
Route::post('/login',[AuthController::class,'login'])->middleware('throttle:10,1');
Route::get('/members',[MemberController::class,'index']);
Route::get('/members/{member}',[MemberController::class,'show']);
Route::middleware('auth:sanctum')->group(function(){
 Route::get('/me',[AuthController::class,'me']);
 Route::post('/logout',[AuthController::class,'logout']);
 Route::post('/members',[MemberController::class,'store']);
 Route::put('/members/{member}',[MemberController::class,'update']);
 Route::delete('/members/{member}',[MemberController::class,'destroy']);
 Route::post('/members/{member}/photo',[MemberController::class,'photo']);
});
