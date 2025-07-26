<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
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
            font-size: 1.1rem;
            text-align: center;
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
        .phone-info {
            background: var(--light-green);
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            text-align: center;
        }
        @media (max-width: 576px) {
            .auth-container {
                padding: 1.5rem;
                margin: 0 15px;
            }
            .logo-text {
                font-size: 1.75rem;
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
        <p class="text-center mb-4" style="color: #555;">Digite o código enviado para o seu telefone</p>
        
        @if(session('status'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i>
                {{ session('status') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('telefone'))
            <div class="phone-info">
                <i class="fas fa-mobile-alt me-2"></i>
                <strong>Telefone:</strong> {{ session('telefone') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i>
                {{ $errors->first() }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <form method="POST" action="{{ route('password.verify.code') }}">
            @csrf
            <input type="hidden" name="telefone" value="{{ session('telefone') }}">
            
            <div class="mb-4">
                <label for="code" class="form-label">
                    <i class="fas fa-key me-2"></i>Código de Verificação
                </label>
                <input type="text" class="form-control @error('code') is-invalid @enderror" 
                       id="code" name="code" value="{{ old('code') }}" 
                       placeholder="000000" maxlength="6" required autofocus>
                <small class="form-text text-muted">Digite o código de 6 dígitos enviado por SMS</small>
                @error('code')
                    <div class="invalid-feedback">{{ $message }}</div>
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
            <a href="{{ route('auth.forgot-password') }}" class="text-success fw-bold">
                <i class="fas fa-arrow-left me-2"></i>
                Voltar
            </a>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Auto-focus no campo de código
        document.getElementById('code').focus();
        
        // Formatar código automaticamente
        document.getElementById('code').addEventListener('input', function(e) {
            this.value = this.value.replace(/[^0-9]/g, '').substring(0, 6);
        });
    </script>
</body>
</html> 