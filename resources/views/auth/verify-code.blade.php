<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
<<<<<<< HEAD
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#28a745">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
=======
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
>>>>>>> morgado_prod_v1
    <title>Verificar Código - Igreja Graça</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-green: #28a745;
            --dark-green: #218838;
            --light-green: #e9f7ef;
        }
        body {
            background-color: var(--light-green);
            font-family: 'Poppins', sans-serif;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .auth-container {
            max-width: 450px;
            width: 100%;
            margin: 0 auto;
            background: #fff;
            padding: 2.5rem;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
        }
        .auth-container:hover {
            box-shadow: 0 15px 40px rgba(40, 167, 69, 0.15);
        }
        .logo {
            text-align: center;
            margin-bottom: 30px;
        }
        .logo-text {
            font-size: 2rem;
            color: var(--primary-green);
            font-weight: 700;
            letter-spacing: 0.5px;
        }
        .logo-icon {
            color: var(--primary-green);
            font-size: 2.5rem;
            margin-bottom: 10px;
        }
        .form-label {
            color: #555;
            font-weight: 500;
            margin-bottom: 8px;
        }
        .form-control {
            padding: 12px 15px;
            border-radius: 10px;
            border: 1px solid #e0e0e0;
            transition: all 0.3s ease;
            text-align: center;
            font-size: 1.2rem;
            font-weight: 600;
            letter-spacing: 2px;
        }
        .form-control:focus {
            border-color: var(--primary-green);
            box-shadow: 0 0 0 0.25rem rgba(40, 167, 69, 0.25);
        }
        .btn-green {
            background-color: var(--primary-green);
            border: none;
            color: white;
            padding: 12px 15px;
            border-radius: 10px;
            font-weight: 500;
            letter-spacing: 0.5px;
            transition: all 0.3s ease;
        }
        .btn-green:hover {
            background-color: var(--dark-green);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(40, 167, 69, 0.3);
        }
        .btn-green:active {
            transform: translateY(0);
        }
        .code-input {
            max-width: 200px;
            margin: 0 auto;
        }
        .resend-link {
            color: var(--primary-green);
            text-decoration: none;
            font-weight: 500;
        }
        .resend-link:hover {
            color: var(--dark-green);
            text-decoration: underline;
        }
        .code-display {
            background: linear-gradient(135deg, var(--primary-green), var(--dark-green));
            color: white;
            padding: 20px;
            border-radius: 15px;
            text-align: center;
            margin: 20px 0;
            box-shadow: 0 5px 15px rgba(40, 167, 69, 0.3);
        }
        .code-number {
            font-size: 2.5rem;
            font-weight: bold;
            letter-spacing: 5px;
            font-family: 'Courier New', monospace;
            margin: 10px 0;
        }
        .code-info {
            font-size: 0.9rem;
            opacity: 0.9;
        }
<<<<<<< HEAD
        /* Responsividade */
        @media (max-width: 768px) {
            body {
                padding: 10px;
            }
            
            .auth-container {
                padding: 2rem 1.5rem;
                max-width: 100%;
                margin: 0 5px;
            }
            
            .logo-text {
                font-size: 1.8rem;
            }
            
            .logo-icon {
                font-size: 2.5rem;
            }
            
            .page-title {
                font-size: 1.3rem;
            }
            
            .page-subtitle {
                font-size: 0.9rem;
            }
            
            .form-control {
                padding: 12px 15px;
                font-size: 0.9rem;
            }
            
            .input-group-text {
                padding: 12px 15px;
            }
            
            .btn-green {
                padding: 12px 15px;
                font-size: 0.9rem;
            }
            
            .alert {
                padding: 12px 15px;
                font-size: 0.9rem;
            }
            
            .link-item a {
                padding: 8px 12px;
                font-size: 0.9rem;
            }
        }
        
        @media (max-width: 576px) {
            body {
                padding: 5px;
            }
            
            .auth-container {
                padding: 1.5rem 1rem;
                margin: 0 2px;
                border-radius: 15px;
            }
            
            .logo-text {
                font-size: 1.6rem;
            }
            
            .logo-icon {
                font-size: 2.2rem;
            }
            
            .page-title {
                font-size: 1.2rem;
            }
            
            .page-subtitle {
                font-size: 0.85rem;
            }
            
            .form-control {
                padding: 10px 12px;
                font-size: 0.85rem;
            }
            
            .input-group-text {
                padding: 10px 12px;
            }
            
            .btn-green {
                padding: 10px 15px;
                font-size: 0.85rem;
            }
            
            .alert {
                padding: 10px 12px;
                font-size: 0.85rem;
            }
            
            .link-item a {
                padding: 6px 10px;
                font-size: 0.85rem;
            }
        }
        
        @media (max-width: 400px) {
            .auth-container {
                padding: 1.2rem 0.8rem;
            }
            
            .logo-text {
                font-size: 1.5rem;
            }
            
            .logo-icon {
                font-size: 2rem;
            }
            
            .page-title {
                font-size: 1.1rem;
            }
            
            .page-subtitle {
                font-size: 0.8rem;
            }
            
            .form-control {
                padding: 8px 10px;
                font-size: 0.8rem;
            }
            
            .input-group-text {
                padding: 8px 10px;
            }
            
            .btn-green {
                padding: 8px 12px;
                font-size: 0.8rem;
            }
            
            .alert {
                padding: 8px 10px;
                font-size: 0.8rem;
            }
            
            .link-item a {
                padding: 5px 8px;
                font-size: 0.8rem;
            }
        }
        
        /* Orientação landscape em mobile */
        @media (max-width: 768px) and (orientation: landscape) {
            body {
                padding: 5px;
            }
            
            .auth-container {
                padding: 1.5rem 1rem;
                max-width: 90%;
            }
            
            .logo {
                margin-bottom: 1rem;
            }
            
            .logo-text {
                font-size: 1.5rem;
            }
            
            .logo-icon {
                font-size: 2rem;
                margin-bottom: 8px;
=======
        @media (max-width: 576px) {
            .auth-container {
                padding: 1.5rem;
                margin: 0 15px;
            }
            .logo-text {
                font-size: 1.75rem;
>>>>>>> morgado_prod_v1
            }
        }
    </style>
</head>
<body>
    <div class="auth-container">
        <div class="logo">
            <i class="fas fa-church logo-icon"></i>
            <div class="logo-text">Igreja Graça</div>
        </div>
        <h4 class="text-center mb-4" style="color: var(--primary-green); font-weight: 600;">Verificar Código</h4>
<<<<<<< HEAD
        <p class="text-center mb-4" style="color: #555;">Digite o código de 6 dígitos enviado para o seu Email</p>
=======
        <p class="text-center mb-4" style="color: #555;">Digite o código de 6 dígitos enviado para você</p>
>>>>>>> morgado_prod_v1
        
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i>
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            
            @php
                // Extrair código da mensagem de sucesso
<<<<<<< HEAD
                if (preg_match('Código: (\d{6})/', session('success'), $matches)) {
=======
                if (preg_match('/Código: (\d{6})/', session('success'), $matches)) {
>>>>>>> morgado_prod_v1
                    $displayCode = $matches[1];
                }
            @endphp
            
            @if(isset($displayCode))
                <div class="code-display">
                    <div><i class="fas fa-mobile-alt me-2"></i>Seu código de verificação:</div>
                    <div class="code-number">{{ $displayCode }}</div>
                    <div class="code-info">
<<<<<<< HEAD
                        <i class="fas fa-clock me-1"></i>Válido por 15 minutos
=======
                        <i class="fas fa-clock me-1"></i>Válido por 10 minutos
>>>>>>> morgado_prod_v1
                    </div>
                </div>
            @endif
        @endif
        
        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i>
                {{ $errors->first() }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

<<<<<<< HEAD
        <form method="POST" action="{{ route('auth.verify.code')}}" id="verifyForm">
            @csrf
            <div class="mb-4">
                @if(session("erro"))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-circle me-2"></i>
                        {{ session("erro") }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                <input type="hidden" class="form-control" 
                                       id="email" name="email" value="{{ session('email') }}" 
                                         >
=======
        <form method="POST" action="{{ route('auth.password.verify') }}" id="verifyForm">
            @csrf
            <div class="mb-4">
>>>>>>> morgado_prod_v1
                <label for="code" class="form-label text-center d-block">
                    <i class="fas fa-key me-2"></i>Código de Verificação
                </label>
                <div class="code-input">
                    <input type="text" class="form-control @error('code') is-invalid @enderror" 
                           id="code" name="code" value="{{ old('code') }}" 
                           placeholder="000000" maxlength="6" autocomplete="off" autofocus>
                </div>
                @error('code')
                    <div class="invalid-feedback text-center">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-grid mb-3">
                <button type="submit" class="btn btn-green">
                    <i class="fas fa-check me-2"></i>
                    Verificar Código
                </button>
            </div>
        </form>
        
        <div class="text-center mt-3">
            <p class="mb-2" style="color: #666; font-size: 0.9rem;">
                Não recebeu o código?
            </p>
<<<<<<< HEAD
            <a href="{{ route('auth.forgot-password') }}" class="resend-link">
=======
            <a href="{{ route('auth.password.request') }}" class="resend-link">
>>>>>>> morgado_prod_v1
                <i class="fas fa-redo me-2"></i>
                Solicitar novo código
            </a>
        </div>
        
        <div class="text-center mt-3">
            <a href="{{ route('auth.login') }}" class="text-success fw-bold">
                <i class="fas fa-arrow-left me-2"></i>
                Voltar para o Login
            </a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const codeInput = document.getElementById('code');
            
            // Permitir apenas números
            codeInput.addEventListener('input', function(e) {
                let value = e.target.value.replace(/\D/g, '');
                if (value.length > 6) {
                    value = value.substring(0, 6);
                }
                e.target.value = value;
            });
            
            // Auto-submit quando 6 dígitos forem digitados
            codeInput.addEventListener('keyup', function(e) {
                if (this.value.length === 6) {
                    document.getElementById('verifyForm').submit();
                }
            });
            
            // Focar no input automaticamente
            codeInput.focus();
        });
    </script>
</body>
</html> 