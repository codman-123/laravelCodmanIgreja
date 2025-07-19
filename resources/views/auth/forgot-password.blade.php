<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Recuperar Senha - Igreja Graça</title>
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
        <h4 class="text-center mb-4" style="color: var(--primary-green); font-weight: 600;">Recuperar Senha</h4>
        <p class="text-center mb-4" style="color: #555;">Digite seu e-mail para receber o link de recuperação</p>
        @if(session('status'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i>
                {{ session('status') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i>
                {{ $errors->first() }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        <form method="POST" action="{{ route('auth.password.email') }}" id="form-email">
            @csrf
            <div class="mb-3">
                <label for="email" class="form-label">
                    <i class="fas fa-envelope me-2"></i>Email
                </label>
                <input type="email" class="form-control @error('email') is-invalid @enderror" 
                       id="email" name="email" value="{{ old('email') }}" 
                       placeholder="Digite seu email">
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="d-grid mb-3">
                <button type="submit" class="btn btn-green">
                    <i class="fas fa-paper-plane me-2"></i>
                    Enviar Link de Recuperação
                </button>
            </div>
        </form>
        <form method="POST" action="{{ route('password.email.phone') }}" id="form-phone">
            @csrf
            <div class="mb-3">
                <label for="telefone" class="form-label">
                    <i class="fas fa-mobile-alt me-2"></i>Telefone
                </label>
                <input type="tel" class="form-control @error('telefone') is-invalid @enderror" 
                       id="telefone" name="telefone" value="{{ old('telefone') }}" 
                       placeholder="Ex: +244912345678" pattern="^\+?[0-9]{8,15}$" required>
                <small class="form-text text-muted">Inclua o código do país. Exemplo: +244 para Angola</small>
                @error('telefone')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="d-grid mb-3">
                <button type="submit" class="btn btn-green">
                    <i class="fas fa-paper-plane me-2"></i>
                    Enviar Código por Telefone
                </button>
            </div>
        </form>
        <div class="text-center mt-2">
            <a href="{{ route('password.request.phone') }}" class="text-success fw-bold">
                <i class="fas fa-mobile-alt me-2"></i>
                Recuperar senha pelo telefone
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
</body>
</html> 