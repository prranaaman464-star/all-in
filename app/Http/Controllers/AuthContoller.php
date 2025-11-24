<?php

namespace App\Http\Controllers;

use App\Mail\WelcomeMail;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class AuthContoller extends Controller
{
    public function registerForm(){
        return view('auth.register');
    }

    public function register(Request $request){
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email',
            'password' => 'required',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password)
        ]);

        return redirect()->route('login');
    }

    public function loginForm(){
        return view('auth.login');
    }


    public function login(Request $request){
        $request->validate([
            'email' => 'required',
            'password' => 'required',
        ]);

        $datacheck = $request->only('email','password');

        if(!Auth::attempt($datacheck)){
            return back()->with('error','Login Details In correct');
        }

        Mail::to(Auth::user()->email)->queue(new WelcomeMail(Auth::user()));

        return view('dashboard');
    }

    public function logout(){

        Auth::logout();
        return view('auth.login');
    }
}
