<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    //
    public function index()
    {
        return view('admin.login');
    }

    public function member()
    {
        return view('login');
    }

    public function auth(Request $request)
    {
        $validation = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if (Auth::attempt($validation)) {
            if (Auth::user()->level == 'admin') {
                return redirect()->intended('administrator');
            } else {
                return redirect()->intended('/');
            }
        }

        return redirect()->back()->with('messages', 'Login unsuccesfully');
    }

    public function authMember(Request $request)
    {
        $validation = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if (Auth::attempt($validation)) {
            return redirect()->intended('/');
        }

        return redirect()->back()->with('messages', 'Login unsuccesfully');
    }

    public function logout()
    {
        Auth::logout();
        return redirect('/');
    }

    public function logoutMember()
    {
        Auth::logout();
        return redirect('/');
    }

    
}
