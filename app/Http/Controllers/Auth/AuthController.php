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
            if ($user->status !== 'ativo') {
                Auth::logout();
                return redirect()->route('auth.login')->withErrors(['error' => 'Sua conta está inativa. Fale com o administrador.']);
            }
            view()->share('user', $user);
            return redirect()->route('admin.menu.index', compact('user'));
        } else if (Auth::guard('aluno')->attempt($credentials)) {
            $user = Auth::guard('aluno')->user();
            if ($user->status !== 'ativo') {
                Auth::guard('aluno')->logout();
                return redirect()->route('auth.login')->withErrors(['error' => 'Sua conta está inativa. Fale com o administrador.']);
            }
            view()->share('user', $user);
            return redirect()->route('painelUser.DashUserInicio', compact('user'));
        } else {
            return redirect()->route('auth.login')->withErrors(['error' => 'Credenciais inválidas.']);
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
