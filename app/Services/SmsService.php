<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;

class SmsService
{
    /**
     * Simula o envio de SMS (apenas mostra o código na tela)
     */
    public function sendSms($phoneNumber, $message)
    {
        // Apenas registrar no log para fins de auditoria
        Log::info('Código de verificação gerado (SMS simulado)', [
            'telefone' => $phoneNumber,
            'mensagem' => $message,
            'timestamp' => now()
        ]);

        return true; // Sempre retorna true para indicar "sucesso"
    }

    /**
     * Envia código de verificação por SMS (simulado)
     */
    public function sendVerificationCode($phoneNumber, $code)
    {
        $message = "Seu código de verificação da Igreja Graça é: {$code}. Válido por 10 minutos.";
        
        return $this->sendSms($phoneNumber, $message);
    }

    /**
     * Formata número de telefone para Angola
     */
    public function formatAngolaPhoneNumber($phoneNumber)
    {
        // Remove todos os caracteres não numéricos
        $phoneNumber = preg_replace('/[^0-9]/', '', $phoneNumber);
        
        // Se começar com 244, mantém como está
        if (strpos($phoneNumber, '244') === 0) {
            return '+' . $phoneNumber;
        }
        
        // Se começar com 9 e tiver 9 dígitos, adiciona +244
        if (strlen($phoneNumber) === 9 && $phoneNumber[0] === '9') {
            return '+244' . $phoneNumber;
        }
        
        // Se já tem +244, mantém como está
        if (strpos($phoneNumber, '+244') === 0) {
            return $phoneNumber;
        }
        
        // Caso contrário, assume que é um número angolano e adiciona +244
        return '+244' . $phoneNumber;
    }
} 