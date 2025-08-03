<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Services\SmsService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class ForgotPasswordPhoneController extends Controller
{
    // Mostra o formulário para informar o telefone
    public function showForgotPhoneForm()
    {
        return view('auth.forgot-password-phone');
    }

    // Envia o código de redefinição por SMS
    public function sendResetCode(Request $request)
    {
        $request->validate([
            'telefone' => 'required|exists:users,telefone',
        ],[
            "exists" => "Este número de telefone é inválido",
        ]);

        $user = User::where('telefone', $request->telefone)->first();
        $code = rand(100000, 999999);

        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $user->email],
            [
                'token' => Hash::make($code),
                'created_at' => Carbon::now(),
                'method' => 'phone',
            ]
        );

        $sms = new SmsService();
        $telefoneFormatado = $sms->formatAngolaPhoneNumber($user->telefone);
        $sms->sendVerificationCode($telefoneFormatado, $code);

        return redirect()->route('password.reset.phone')->with([
            'telefone' => $user->telefone,
            'status' => 'Código enviado para o seu telefone!'
        ]);
    }

    // Mostra o formulário para inserir o código e nova senha
    public function showResetPhoneForm(Request $request)
    {
        $telefone = session('telefone', $request->input('telefone'));
        return view('auth.reset-password-phone', compact('telefone'));
    }

    public function verifyCode(Request $request)
    {
        $request->validate([
            'telefone' => 'required|exists:users,telefone',
            'code' => 'required',
        ]);

        $user = User::where('telefone', $request->telefone)->first();
        $tokenData = DB::table('password_reset_tokens')->where('email', $user->email)->first();

        if (!$tokenData || !Hash::check($request->code, $tokenData->token)) {
            return back()->withErrors(['code' => 'Código inválido!']);
        }

        // Código válido, redirecionar para tela de nova senha
        return redirect()->route('password.new-password')->with([
            'telefone' => $request->telefone,
            'verified_code' => $request->code,
            'status' => 'Código verificado com sucesso!'
        ]);
    }

    public function showNewPasswordForm()
    {
        if (!session('telefone') || !session('verified_code')) {
            return redirect()->route('auth.forgot-password')->withErrors(['error' => 'Sessão inválida. Tente novamente.']);
        }
        
        return view('auth.new-password');
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'telefone' => 'required|exists:users,telefone',
            'code' => 'required',
            'password' => [
                'required',
                'confirmed',
                'min:8',
                'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]/'
            ],
        ], [
            'password.regex' => 'A senha deve conter pelo menos uma letra maiúscula, uma minúscula, um número e um caractere especial.',
            'password.confirmed' => 'As senhas não coincidem.',
            'password.min' => 'A senha deve ter pelo menos 8 caracteres.',
            'telefone.exists' => 'Telefone não encontrado no sistema.',
        ]);

        try {
            $user = User::where('telefone', $request->telefone)->first();
            
            if (!$user) {
                return back()->withErrors(['telefone' => 'Usuário não encontrado.']);
            }

            $tokenData = DB::table('password_reset_tokens')->where('email', $user->email)->first();

            if (!$tokenData) {
                return back()->withErrors(['code' => 'Código expirado. Solicite um novo código.']);
            }

            if (!Hash::check($request->code, $tokenData->token)) {
                return back()->withErrors(['code' => 'Código inválido!']);
            }

            // Verificar se o token não expirou (10 minutos)
            if (Carbon::parse($tokenData->created_at)->addMinutes(10)->isPast()) {
                DB::table('password_reset_tokens')->where('email', $user->email)->delete();
                return back()->withErrors(['code' => 'Código expirado. Solicite um novo código.']);
            }

            // Atualiza a senha
            $user->password = Hash::make($request->password);
            $user->save();

            // Remove o token
            DB::table('password_reset_tokens')->where('email', $user->email)->delete();

            // Limpa a sessão
            $request->session()->forget(['telefone', 'verified_code']);

            Log::info('Senha redefinida com sucesso via telefone', ['telefone' => $request->telefone]);

            return redirect()->route('auth.login')->with('status', 'Senha redefinida com sucesso!');
            
        } catch (\Exception $e) {
            Log::error('Erro ao redefinir senha via telefone', [
                'telefone' => $request->telefone,
                'error' => $e->getMessage()
            ]);
            
            return back()->withErrors(['error' => 'Erro interno. Tente novamente.']);
        }
    }
} 