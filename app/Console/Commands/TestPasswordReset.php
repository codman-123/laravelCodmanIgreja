<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Services\SmsService;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class TestPasswordReset extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'test:password-reset {method=email} {identifier?}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Testa o sistema de recuperação de senha';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $method = $this->argument('method');
        $identifier = $this->argument('identifier');

        if (!$identifier) {
            // Buscar um usuário para testar
            $user = User::first();
            if (!$user) {
                $this->error('Nenhum usuário encontrado no banco de dados.');
                return 1;
            }
            
            $identifier = $method === 'email' ? $user->email : $user->telefone;
            $this->info("Usando usuário: {$user->name} {$user->sobrenome}");
        }

        $this->info("Testando recuperação de senha por: {$method}");
        $this->info("Identificador: {$identifier}");

        // Verificar se o usuário existe
        if ($method === 'email') {
            $user = User::where('email', $identifier)->first();
        } else {
            $user = User::where('telefone', $identifier)->first();
        }

        if (!$user) {
            $this->error("Usuário não encontrado com {$method}: {$identifier}");
            return 1;
        }

        // Gerar código de verificação
        $verificationCode = str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);
        
        $this->info("Código gerado: {$verificationCode}");

        // Salvar código no banco
        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $identifier],
            [
                'email' => $identifier,
                'token' => $verificationCode,
                'created_at' => now(),
                'method' => $method
            ]
        );

        $this->info("Código salvo no banco de dados.");

        // Enviar código
        if ($method === 'email') {
            try {
                Mail::send('emails.reset-password', [
                    'code' => $verificationCode, 
                    'user' => $user,
                    'method' => 'email'
                ], function($message) use($identifier){
                    $message->to($identifier);
                    $message->subject('Código de Recuperação de Senha - Igreja Graça (TESTE)');
                });
                
                $this->info("Email de teste enviado para: {$identifier}");
            } catch (\Exception $e) {
                $this->error("Erro ao enviar email: " . $e->getMessage());
            }
        } else {
            $smsService = new SmsService();
            $fullPhoneNumber = '+244' . $identifier;
            $smsService->sendVerificationCode($fullPhoneNumber, $verificationCode);
            $this->info("SMS de teste enviado para: {$fullPhoneNumber}");
        }

        $this->info("Teste concluído com sucesso!");
        $this->info("Para verificar o código, use: php artisan tinker --execute=\"echo DB::table('password_reset_tokens')->where('email', '{$identifier}')->first()->token;\"");
        
        return 0;
    }
}
