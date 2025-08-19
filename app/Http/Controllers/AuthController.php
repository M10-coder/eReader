<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginUserRequest;
use App\Http\Requests\StoreUserRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class AuthController extends Controller
{

    public function showRegisterForm()
    {
        return view('auth.register');
    }

    public function storeUser(StoreUserRequest $request)
    {

        User::create($request->attributes());

        return redirect()->route('login')->with('success', 'Welcome to ReadNest');
    }

    public  function  showLoginForm()
    {
        return view('auth.login');
    }

    public function login(LoginUserRequest $request)
    {

        $user = $request->attributes();

        Log::info('login', ['error' => $user]);
        if(Auth::attempt($user)){
            $request->session()->regenerate();

            return redirect()->intended('home');
        }

        return back()->with('error', 'invalid credentials');
    }
}
