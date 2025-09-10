<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login(Request $request)
    {
       $request->validate([
           'email' => 'required|email',
           'password' => 'required',
       ]);
       if(Auth::attempt($request->only('email', 'password'), $request->remember)){
         if(Auth::user()->role == 'customer') return redirect('/customer');
            return redirect('/dashboard');

       }
       return back()->withErrors([
           'email' => 'Invalid email or password',
       ])->onlyInput('email');
    }

    public function logout()
    {
        Auth::logout();
        return redirect('/login');
    }
}