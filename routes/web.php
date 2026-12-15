<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MemberController;
use App\Models\Member;
Route::get('/',fn()=>redirect('/dashboard'));
Route::middleware('guest')->group(function(){ Route::view('/login','auth.login')->name('login'); Route::post('/login',[AuthController::class,'login'])->middleware('throttle:10,1'); });
Route::middleware('auth')->group(function(){
 Route::get('/dashboard',fn()=>view('dashboard',['members'=>Member::orderBy('id')->get()]))->name('dashboard');
 Route::resource('members',MemberController::class)->except('show');
 Route::post('/logout',[AuthController::class,'logout']);
});
