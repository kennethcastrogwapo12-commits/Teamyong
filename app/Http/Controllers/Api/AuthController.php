<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
class AuthController extends Controller {
 public function login(Request $r){ $d=$r->validate(['email'=>'required|email','password'=>'required|string']); $u=User::where('email',$d['email'])->first(); if(!$u || !Hash::check($d['password'],$u->password)) return response()->json(['message'=>'Invalid email or password.'],401); return response()->json(['token'=>$u->createToken('teamyong-mobile')->plainTextToken,'user'=>['id'=>$u->id,'name'=>$u->name]]); }
 public function me(Request $r){ return response()->json(['id'=>$r->user()->id,'name'=>$r->user()->name]); }
 public function logout(Request $r){ $r->user()->currentAccessToken()->delete(); return response()->json(['message'=>'Logged out']); }
}
