<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function register(Request $request){

    }

    public function auth(Request $request){
        
    }

    public function login(){
        return view('admin.registo');
    }

    public function logout(Request $request){
        $request->session()->invalidate();
        return to_route('auth.login.show');
    }
}
