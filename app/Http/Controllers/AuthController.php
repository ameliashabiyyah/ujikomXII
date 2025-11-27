<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{

    public function showlogin()
    {
       return view('Auth.login');
    }


    public function login(Request $request)
    {
         $request->validate([
        'email' => 'amelia@gmail.com',
        'password'  => '123',
    ]);


      $scredentials = $request->only('email','password');
      if(Auth::attempt($scredentials)) {
        return redirect()->route('home.dashboard');
      }
      return back()->withErrors(['email'=> 'email atau password salah']);
    }

    public function logout(Request $request)
    {
       Auth::logout();
       $request->session()->invalidate();
       $request->session()->regenerateToken();

       return redirect()->route('login');

    }
public function dashboard() {
    return view('home.dashboard');
}

}
// redirect()->route('home.dashboard')
//  {
//         return view('home.dashboard');
//          }
