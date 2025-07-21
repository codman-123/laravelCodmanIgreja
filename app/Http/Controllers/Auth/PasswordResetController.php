<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PasswordResetController extends Controller
{
    public function showForgotPasswordForm()
    {
        return view('auth.forgot-password');
    }

    public function sendResetLinkEmail(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
        ]);

        $user = User::where('email', $request->email)->first();
        
        if (!$user) {
            return back()->withErrors(['email' => 'Email não encontrado.']);
        }

        // Gerar token único
        $token = Str::random(64);
        
        // Salvar token no banco
        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $request->email],
            [
                'email' => $request->email,
                'token' => $token,
                'created_at' => now()
            ]
        );

        // Enviar email
        try {
            Mail::send('emails.reset-password', ['token' => $token, 'user' => $user], function($message) use($request){
                $message->to($request->email);
                $message->subject('Recuperação de Senha - Igreja Graça');
            });

            Log::info('Email de recuperação de senha enviado', ['email' => $request->email]);
            
            return back()->with('success', 'Email de recuperação enviado com sucesso!');
        } catch (\Exception $e) {
            Log::error('Erro ao enviar email de recuperação', [
                'email' => $request->email,
                'error' => $e->getMessage()
            ]);
            
            return back()->withErrors(['email' => 'Erro ao enviar email. Tente novamente.']);
        }
    }

    public function showResetPasswordForm($token)
    {
        $resetToken = DB::table('password_reset_tokens')
            ->where('token', $token)
            ->where('created_at', '>', now()->subHours(24))
            ->first();

        if (!$resetToken) {
            return redirect()->route('auth.login')
                ->withErrors(['error' => 'Token inválido ou expirado.']);
        }

        return view('auth.reset-password', ['token' => $token]);
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|min:8|confirmed',
        ]);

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

        Log::info('Senha redefinida com sucesso', ['email' => $request->email]);

        return redirect()->route('auth.login')
            ->with('success', 'Senha redefinida com sucesso!');
    }

    public function showVerifyCodeForm(){
        
        session()->flash("email",session('email'));
        return view("auth.verify-code");
    }

    public function verifyCode(Request $request){
        $email = Cache::get("email");    
        $passwordReset = DB::table('password_reset_tokens')
            ->where('email',$email)->first();
        $dataActual = Carbon::parse($passwordReset->created_at);
        $diferenca = $dataActual->diffInMinutes(now());
        if(round($diferenca) > 15){
            return back()->with("erro","Código Expirado Solicite outro Código!");
        }
        $verifyCode = DB::table('password_reset_tokens')
            ->where('email', $email)->where('token', $request->code)->first();
        if(!$verifyCode){
            return back()->with("erro","Código Inválido , Verifique o Código e Tente Novamente");
        }
        session()->flash("email",$email);
        return to_route('auth.password.reset');
    }
} 