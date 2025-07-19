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
        ]);

        $user = User::where('telefone', $request->telefone)->first();
        $code = rand(100000, 999999);

        // Salva o código na tabela de tokens
        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $user->email],
            [
                'token' => Hash::make($code),
                'created_at' => Carbon::now(),
                'method' => 'phone',
            ]
        );

        // Envia o código por SMS
        $sms = new SmsService();
        $telefoneFormatado = $sms->formatAngolaPhoneNumber($user->telefone);
        $sms->sendVerificationCode($telefoneFormatado, $code);

        return redirect()->route('password.reset.phone')->with(['telefone' => $user->telefone]);
    }

    // Mostra o formulário para inserir o código e nova senha
    public function showResetPhoneForm(Request $request)
    {
        $telefone = session('telefone', $request->input('telefone'));
        return view('auth.reset-password-phone', compact('telefone'));
    }

    // Redefine a senha
    public function resetPassword(Request $request)
    {
        $request->validate([
            'telefone' => 'required|exists:users,telefone',
            'code' => 'required',
            'password' => 'required|confirmed|min:6',
        ]);

        $user = User::where('telefone', $request->telefone)->first();
        $tokenData = DB::table('password_reset_tokens')->where('email', $user->email)->first();

        if (!$tokenData || !Hash::check($request->code, $tokenData->token)) {
            return back()->withErrors(['code' => 'Código inválido!']);
        }

        // Atualiza a senha
        $user->password = Hash::make($request->password);
        $user->save();

        // Remove o token
        DB::table('password_reset_tokens')->where('email', $user->email)->delete();

        return redirect()->route('login')->with('status', 'Senha redefinida com sucesso!');
    }
} 