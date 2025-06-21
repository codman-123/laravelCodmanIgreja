<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{


    public function auth(Request $request)
    {
        $credentials = $request->only('email', 'password');
        if (Auth::attempt($credentials)) {
            $user = Auth::user();
            if($user->nivel_acesso_id != 4){
                return to_route('admin.menu.index', compact('user'));
            }
            return redirect()->route('painelUser.DashUserInicio');
        } 
    }

    public function login()
    {
        return view('admin.registo');
    }

    public function logout(Request $request)
    {
        $request->session()->invalidate();
        return to_route('auth.login');
    }
}
