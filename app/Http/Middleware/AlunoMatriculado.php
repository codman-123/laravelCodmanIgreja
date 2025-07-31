<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Matricula;

class AlunoMatriculado
{
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();

        // Só permite acesso se for aluno (nivel_acesso_id = 4) e estiver matriculado
        if (
            !$user ||
            $user->nivel_acesso_id != 4 ||
            !Matricula::where('user_id', $user->id)->exists()
        ) {
            Auth::logout();
            return redirect()->route('auth.login')->with('error', 'Acesso restrito ao painel do aluno. Faça login como aluno matriculado.');
        }

        return $next($request);
    }
}
