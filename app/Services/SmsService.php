<?php

namespace App\Services;

use Twilio\Rest\Client;

class SmsService
{
    public function sendVerificationCode($phoneNumber, $code)
    {
        $message = "Seu código de verificação da Igreja Graça é: {$code}. Válido por 10 minutos.";
        return $this->sendSms($phoneNumber, $message);
    }

    public function sendSms($phoneNumber, $message)
    {
        $sid = env('TWILIO_SID');
        $token = env('TWILIO_TOKEN');
        $from = env('TWILIO_FROM');

        \Log::info('Tentando enviar SMS para: ' . $phoneNumber);
        \Log::info('Credenciais - SID: ' . $sid . ', FROM: ' . $from);

        $client = new Client($sid, $token);

        try {
            $result = $client->messages->create($phoneNumber, [
                'from' => $from,
                'body' => $message
            ]);
            \Log::info('SMS enviado com sucesso para: ' . $phoneNumber . ', SID: ' . $result->sid);
            return true;
        } catch (\Exception $e) {
            \Log::error('Erro ao enviar SMS: ' . $e->getMessage());
            \Log::error('Detalhes do erro: ' . $e->getCode() . ' - ' . $e->getFile() . ':' . $e->getLine());
            return false;
        }
    }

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