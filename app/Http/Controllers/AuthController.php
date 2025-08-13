<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUserRequest;
use App\Models\User;
use Illuminate\Http\Request;

class AuthController extends Controller
{

    public function showRegisterForm()
    {
        return view('auth.register');
    }

    public function storeUser(StoreUserRequest $request)
    {

        User::create($request->attributes());

        return redirect()->route('login')->with(['Welcome to App']);
    }

    public  function  showLoginForm()
    {

    }
}
