<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
class AuthController extends Controller {
 public function login(Request $request) {
 $data=$request->validate(['email'=>'required|email','password'=>'required|string']);
 if(Auth::attempt($data)){ $request->session()->regenerate(); return redirect()->intended('/dashboard'); }
 return back()->withErrors(['email'=>'Invalid email or password.'])->onlyInput('email');
 }
 public function logout(Request $request){ Auth::logout(); $request->session()->invalidate(); $request->session()->regenerateToken(); return redirect('/login'); }
}
