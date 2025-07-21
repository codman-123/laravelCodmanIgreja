<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\ResetPaqsswordMail;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PasswordResetController extends Controller
{

    public $email = "";
    public function showForgotPasswordForm()
    {
        return view('auth.forgot-password');
    }

    public function sendResetLinkEmail(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
        ],[
            "exists" => "Email Inválido!",
        ]);

        $user = User::where('email', $request->email)->first();
        
        if (!$user) {
            return back()->withErrors(['email' => 'Email não encontrado.']);
        }

        $token =  str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $request->email],
            [
                'email' => $request->email,
                'token' => $token,
                'created_at' => now()
            ]
        );
        Cache::put('email', $request->email);
        // Enviar email
        try {
           // Mail::to($request->email)->send(new ResetPasswordMail($user,$token));
            Log::info('Email de recuperação de senha enviado', ['email' => $request->email]);
            return to_route('auth.verify.token');
        } catch (\Exception $e) {
        
            Log::error('Erro ao enviar email de recuperação', [
                'email' => $request->email,
                'error' => $e->getMessage()
            ]);
            
            return back()->withErrors(['email' => 'Erro ao enviar email. Tente novamente.']);
        }
    }

    public function showResetPasswordForm()
    {
        return view('auth.reset-password');
    }

    public function resetPassword(Request $request)
    {
        $email = Cache::get("email");
        $request->validate([
            'token' => 'required',
            'email' => 'required|email|exists:users,email',
            'password' => [
                'required',
                'min:8',
                'confirmed',
                'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]/'
            ],
        ], [
            'password.regex' => 'A senha deve conter pelo menos uma letra maiúscula, uma minúscula, um número e um caractere especial.',
            'password.confirmed' => 'As senhas não coincidem.',
            'password.min' => 'A senha deve ter pelo menos 8 caracteres.',
            'email.exists' => 'Email não encontrado no sistema.',
        ]);

        try {
            $resetToken = DB::table('password_reset_tokens')
                ->where('email', $request->email)
                ->where('token', $request->token)
                ->where('created_at', '>', now()->subHours(24))
                ->first();

            if (!$resetToken) {
                return back()->withErrors(['email' => 'Token inválido ou expirado.']);
            }

            $user = User::where('email', $request->email)->first();
            
            if (!$user) {
                return back()->withErrors(['email' => 'Usuário não encontrado.']);
            }

            // Atualizar senha
            $user->update([
                'password' => Hash::make($request->password)
            ]);

            // Remover token
            DB::table('password_reset_tokens')
                ->where('email', $request->email)
                ->delete();

            Log::info('Senha redefinida com sucesso via email', ['email' => $request->email]);

            return redirect()->route('auth.login')
                ->with('success', 'Senha redefinida com sucesso!');
                
        } catch (\Exception $e) {
            Log::error('Erro ao redefinir senha via email', [
                'email' => $request->email,
                'error' => $e->getMessage()
            ]);
            
            return back()->withErrors(['error' => 'Erro interno. Tente novamente.']);
        }
    }
} 