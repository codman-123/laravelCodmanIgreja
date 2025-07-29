<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Facades\Log;

class SocialiteController extends Controller
{
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();
            
            // Verificar se o usuário já existe
            $user = User::where('email', $googleUser->email)->first();
            
            if (!$user) {
                // Criar novo usuário
                $user = User::create([
                    'name' => $googleUser->name,
                    'email' => $googleUser->email,
                    'password' => Hash::make(uniqid()), // Senha aleatória
                    'nivel_acesso_id' => 4, // Aluno por padrão
                    'status' => 'ativo',
                    'google_id' => $googleUser->id,
                    'email_verified_at' => now(), // Email já verificado pelo Google
                ]);
                
                Log::info('Novo usuário criado via Google OAuth', [
                    'email' => $googleUser->email,
                    'name' => $googleUser->name
                ]);
            } else {
                // Atualizar google_id se não existir
                if (!$user->google_id) {
                    $user->update(['google_id' => $googleUser->id]);
                }
            }
            
            // Fazer login
            Auth::login($user);
            
            // Redirecionar baseado no nível de acesso
            if ($user->nivel_acesso_id == 1) {
                return redirect()->route('admin.menu.index');
            } elseif ($user->nivel_acesso_id == 2) {
                return redirect()->route('admin.menu.index');
            } elseif ($user->nivel_acesso_id == 3) {
                return redirect()->route('admin.menu.index');
            } else {
                return redirect()->route('aluno.dashboard');
            }
            
        } catch (\Exception $e) {
            Log::error('Erro no callback do Google OAuth', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return redirect()->route('auth.login')
                ->withErrors(['error' => 'Erro ao fazer login com Google. Tente novamente.']);
        }
    }
} 