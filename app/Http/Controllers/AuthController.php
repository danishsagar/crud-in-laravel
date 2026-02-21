<?php

namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

use Illuminate\Http\Request;

class AuthController extends Controller
{
public function registerForm(){
        return view("register");
    }

   public function register(Request $request){
    $request->validate([
        "name" => "required",
        "email" => "required|email|unique:users",
        "password" => "required|min:6",
    ]);
   
    User::create([
        "name"=> $request->name,
        "email"=> $request->email,
        "password"=> Hash::make($request->password),
    ]);

    return redirect("/login")->with("success", "Registration successful. Please login.");
}
    public function loginForm(){
        return view("login");
    }

    public function login(Request $request){
        $credentials = $request->only("email","password");

        if(Auth::attempt($credentials)){
            return redirect("/dashboard");
        }

        return back()->withErrors([
            "email" => "Invalid credentials"
        ]);
    }

    public function dashboard(){
        return view("dashboard");
    }

    public function logout(Request $request){
        Auth::logout();
        return redirect("/login");
    }
}
