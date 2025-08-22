<?php

namespace App\Http\Controllers;

// use App\Http\Controllers\Controller;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
   public function register(){
    return view('auth.register');
   }

   public function registerPost(Request $request){
    $request->validate([
        'name' => 'required',
        'email' => 'required',
        'password' => 'required|confirmed|min:6'
    ]);

    $user = User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => Hash::make($request->password)
    ]);

    auth()->login($user);

    return redirect()->route('dashboard')->with('success', 'User Register Successfully!');
   }

   public function dashboard(Request $request){
    return view('dashboard');
   }

   public function logout(){
    auth()->logout();
    return redirect()->route('login');
   }

   public function login(){
    return view('auth.login');
   }

   public function loginPost(Request $request){
    $request->validate([
        'email' => 'required|email',
        'password' => 'required'
    ]);
    if(auth()->attempt(['email'=>$request->email, 'password'=>$request->password])){
        return redirect()->route('dashboard')->with('success', 'User Login Successfully!');
    }

    return back()->with('error', 'Username or password are wrong.');

   }
}

