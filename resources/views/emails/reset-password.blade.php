<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recuperação de Senha - Igreja Graça</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            background: linear-gradient(135deg, #43b97f 0%, #7be3a6 100%);
            color: white;
            padding: 30px;
            text-align: center;
            border-radius: 10px 10px 0 0;
        }
        .content {
            background: #f8f9fa;
            padding: 30px;
            border-radius: 0 0 10px 10px;
        }
        .btn {
            display: inline-block;
            background: linear-gradient(135deg, #43b97f 0%, #7be3a6 100%);
            color: white;
            padding: 15px 30px;
            text-decoration: none;
            border-radius: 25px;
            font-weight: bold;
            margin: 20px 0;
        }
        .btn:hover {
            background: linear-gradient(135deg, #3a9f6f 0%, #6bc893 100%);
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #ddd;
            color: #666;
            font-size: 14px;
        }
        .warning {
            background: #fff3cd;
            border: 1px solid #ffeaa7;
            color: #856404;
            padding: 15px;
            border-radius: 5px;
            margin: 20px 0;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>🔄 Recuperação de Senha</h1>
        <p>Olá, {{ $user->name }}!</p>
<<<<<<< HEAD
        <p>O seu Código de Redifinição é :  {{ $code }}</p>
        <p>Use este código para puder alterar as suas credenciais e voltar a ter acesso ao sistema</p>
=======
>>>>>>> morgado_prod_v1
    </div>
    
    <div class="content">
        <p>Você solicitou a recuperação de senha para sua conta na <strong>Igreja Graça</strong>.</p>
        
<<<<<<< HEAD
        <p>Para Confirmar o código de verificação , clique no botão abaixo:</p>
        
        <div style="text-align: center;">
            <a href="{{ route('auth.verify.token') }}" class="btn">
                🔑 Verificar Código 
=======
        <p>Para redefinir sua senha, clique no botão abaixo:</p>
        
        <div style="text-align: center;">
            <a href="{{ url('/auth/reset-password/' . $token) }}" class="btn">
                🔑 Redefinir Senha
>>>>>>> morgado_prod_v1
            </a>
        </div>
        
        <div class="warning">
            <strong>⚠️ Importante:</strong>
            <ul style="margin: 10px 0; padding-left: 20px;">
<<<<<<< HEAD
                <li>Este Código é válido por 15 min</li>
=======
                <li>Este link é válido por 24 horas</li>
>>>>>>> morgado_prod_v1
                <li>Se você não solicitou esta recuperação, ignore este email</li>
                <li>Nunca compartilhe este link com outras pessoas</li>
            </ul>
        </div>
        
        <p>Se o botão não funcionar, copie e cole o link abaixo no seu navegador:</p>
        <p style="word-break: break-all; background: #e9ecef; padding: 10px; border-radius: 5px; font-size: 12px;">
<<<<<<< HEAD
            {{ route('auth.verify.token') }}
        </p>
        
        <p>Após a verificação do código poderá alterar a sua senha, você poderá fazer login normalmente.</p>
=======
            {{ url('/auth/reset-password/' . $token) }}
        </p>
        
        <p>Após redefinir sua senha, você poderá fazer login normalmente.</p>
>>>>>>> morgado_prod_v1
    </div>
    
    <div class="footer">
        <p>Este email foi enviado automaticamente pelo sistema da Igreja Graça.</p>
<<<<<<< HEAD
        <p>Se você tiver dúvidas, entre em contato connosco.</p>
=======
        <p>Se você tiver dúvidas, entre em contato conosco.</p>
>>>>>>> morgado_prod_v1
        <p>© {{ date('Y') }} Igreja Graça. Todos os direitos reservados.</p>
    </div>
</body>
</html> 