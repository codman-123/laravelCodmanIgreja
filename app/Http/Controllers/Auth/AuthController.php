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
            if($user->nivel_acesso_id == "1"){
                // presidente
                return redirect()->route('admin.menu.index');
            }
            if($user->nivel_acesso_id == "2"){
                // secretário
                return redirect()->route('admin.menu.secretario');
            }
            if($user->nivel_acesso_id == "3"){
                // professor
                return redirect()->route('admin.menu.professor');

            }
            if($user->nivel_acesso_id == "4") {
                // aluno
                return redirect()->route('aluno.dashboard');
            }
            if($user->nivel_acesso_id == "5") {
                // membro
                return redirect()->route('membro.dashboard');
            }
        }else {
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
