<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\ResetPasswordMail;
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

        // Gerar token único
        $token =  str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        // Salvar token no banco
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
            Mail::to($request->email)->send(new ResetPasswordMail($user,$token));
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
            'password' => 'required|min:8|confirmed',
        ],[
            "confirmed" => "A senha de confirmação e a senha não são iguais!"
        ]);


        $user = User::where('email',$email)->first();
        
        if (!$user) {
            return back()->withErrors(['email' => 'Usuário não encontrado.']);
        }

        // Atualizar senha
        $user->update([
            'password' => Hash::make($request->password)
        ]);

        // Remover token
        DB::table('password_reset_tokens')
            ->where('email', $email)
            ->delete();

        Auth::login($user);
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