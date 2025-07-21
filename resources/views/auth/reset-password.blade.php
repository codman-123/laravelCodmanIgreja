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
    <title>Nova Senha - Igreja Graça</title>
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
            --hover-green: #20c997;
            --success-green: #198754;
            --danger-red: #dc3545;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            background: linear-gradient(135deg, #e9f7ef 0%, #d4edda 100%);
            font-family: 'Poppins', sans-serif;
=======
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Redefinir Senha - Igreja Graça</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
>>>>>>> morgado_prod_v1
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
<<<<<<< HEAD
            padding: 15px;
        }
        
        .auth-container {
            max-width: 450px;
            width: 100%;
            background: #fff;
            padding: 2.5rem 2rem;
            border-radius: 20px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.1);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }
        
        .auth-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--primary-green), var(--hover-green));
        }
        
        .auth-container:hover {
            transform: translateY(-3px);
            box-shadow: 0 20px 50px rgba(40, 167, 69, 0.15);
        }
        
        .logo {
            text-align: center;
            margin-bottom: 1.5rem;
            animation: fadeInDown 0.8s ease-out;
        }
        
        .logo-text {
            font-size: 2rem;
            background: linear-gradient(135deg, var(--primary-green), var(--hover-green));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            font-weight: 700;
            letter-spacing: 0.5px;
        }
        
        .logo-icon {
            color: var(--primary-green);
            font-size: 2.5rem;
            margin-bottom: 10px;
            animation: pulse 2s infinite;
        }
        
        .page-title {
            color: var(--primary-green);
            font-weight: 600;
            font-size: 1.4rem;
            text-align: center;
            margin-bottom: 0.5rem;
            animation: fadeInUp 0.8s ease-out 0.2s both;
        }
        
        .page-subtitle {
            color: #666;
            text-align: center;
            margin-bottom: 1.5rem;
            font-size: 0.9rem;
            animation: fadeInUp 0.8s ease-out 0.3s both;
        }
        
        .form-group {
            margin-bottom: 1.2rem;
            animation: fadeInUp 0.8s ease-out 0.4s both;
        }
        
        .form-label {
            color: #333;
            font-weight: 500;
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            font-size: 0.9rem;
        }
        
        .form-label i {
            margin-right: 6px;
            color: var(--primary-green);
            width: 14px;
        }
        
        .form-control {
            padding: 12px 15px;
            border-radius: 10px;
            border: 2px solid #e9ecef;
            transition: all 0.3s ease;
            font-size: 0.95rem;
            background: #f8f9fa;
        }
        
        .form-control:focus {
            border-color: var(--primary-green);
            box-shadow: 0 0 0 0.2rem rgba(40, 167, 69, 0.15);
            background: #fff;
            outline: none;
        }
        
        .form-control::placeholder {
            color: #adb5bd;
            font-size: 0.9rem;
        }
        
        .input-group-text {
            background: transparent;
            border: 2px solid #e9ecef;
            border-left: none;
            cursor: pointer;
            transition: all 0.3s ease;
            color: #6c757d;
            padding: 12px 15px;
        }
        
        .input-group-text:hover {
            background: rgba(40, 167, 69, 0.1);
            color: var(--primary-green);
        }
        
        .input-group .form-control {
            border-right: none;
        }
        
        .btn.btn-green {
            background-color: #28a745 !important;
            background: #28a745 !important;
            border: none !important;
            color: white !important;
            padding: 12px 20px;
            border-radius: 10px;
            font-weight: 600;
            font-size: 0.95rem;
            letter-spacing: 0.5px;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            animation: fadeInUp 0.8s ease-out 0.5s both;
            width: 100%;
        }
        
        .btn.btn-green::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s;
        }
        
        .btn.btn-green:hover::before {
            left: 100%;
        }
        
        .btn.btn-green:hover:not(:disabled) {
            background-color: #218838 !important;
            background: #218838 !important;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(40, 167, 69, 0.3);
        }
        
        .btn.btn-green:disabled {
            background-color: #6c757d !important;
            background: #6c757d !important;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }
        
        .btn.btn-green:active {
            transform: translateY(0);
        }
        
        .password-requirements {
            background: var(--light-green);
            padding: 15px;
            border-radius: 12px;
            margin-top: 1.2rem;
            font-size: 0.85rem;
            border: 2px solid transparent;
            transition: all 0.3s ease;
            animation: fadeInUp 0.8s ease-out 0.6s both;
        }
        
        .password-requirements.valid {
            border-color: var(--success-green);
            background: #d1e7dd;
        }
        
        .requirements-title {
            font-weight: 600;
            color: #333;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            font-size: 0.9rem;
        }
        
        .requirements-title i {
            margin-right: 6px;
            color: var(--primary-green);
        }
        
        .requirement {
            margin-bottom: 6px;
            padding: 3px 0;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            font-size: 0.8rem;
        }
        
        .requirement i {
            margin-right: 6px;
            width: 14px;
            text-align: center;
            transition: all 0.3s ease;
        }
        
        .requirement.valid {
            color: var(--success-green);
            font-weight: 500;
        }
        
        .requirement.valid i {
            color: var(--success-green);
            animation: checkmark 0.5s ease-out;
        }
        
        .requirement.invalid {
            color: var(--danger-red);
        }
        
        .requirement.invalid i {
            color: var(--danger-red);
        }
        
        .password-strength {
            margin-top: 12px;
            padding: 8px;
            border-radius: 6px;
            text-align: center;
            font-weight: 500;
            opacity: 0;
            transition: all 0.3s ease;
            font-size: 0.8rem;
        }
        
        .password-strength.show {
            opacity: 1;
        }
        
        .password-strength.weak {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .password-strength.medium {
            background: #fff3cd;
            color: #856404;
            border: 1px solid #ffeaa7;
        }
        
        .password-strength.strong {
            background: #d1e7dd;
            color: #0f5132;
            border: 1px solid #badbcc;
        }
        
        .alert {
            border-radius: 10px;
            border: none;
            padding: 12px 15px;
            margin-bottom: 1.2rem;
            animation: slideInDown 0.5s ease-out;
            font-size: 0.9rem;
        }
        
        .alert-danger {
            background: linear-gradient(135deg, #f8d7da, #f5c6cb);
            color: #721c24;
        }
        
        .links-container {
            margin-top: 1.5rem;
            animation: fadeInUp 0.8s ease-out 0.7s both;
        }
        
        .link-item {
            text-align: center;
        }
        
        .link-item a {
            color: var(--primary-green);
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 0.9rem;
        }
        
        .link-item a:hover {
            color: var(--dark-green);
            background: rgba(40, 167, 69, 0.1);
            transform: translateX(-3px);
        }
        
        .link-item a i {
            margin-right: 6px;
        }
        
        .invalid-feedback {
            color: var(--danger-red);
            font-size: 0.8rem;
            margin-top: 4px;
            display: block;
            animation: shake 0.5s ease-out;
        }
        
        /* Animações */
        @keyframes fadeInDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        @keyframes slideInDown {
            from {
                opacity: 0;
                transform: translateY(-15px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        @keyframes pulse {
            0%, 100% {
                transform: scale(1);
            }
            50% {
                transform: scale(1.03);
            }
        }
        
        @keyframes checkmark {
            0% {
                transform: scale(0);
            }
            50% {
                transform: scale(1.2);
            }
            100% {
                transform: scale(1);
            }
        }
        
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-3px); }
            75% { transform: translateX(3px); }
        }
        
        /* Loading state */
        .btn-loading {
            position: relative;
            color: transparent !important;
        }
        
        .btn-loading::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 18px;
            height: 18px;
            margin: -9px 0 0 -9px;
            border: 2px solid transparent;
            border-top: 2px solid #fff;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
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
            
            .password-requirements {
                padding: 12px;
                font-size: 0.8rem;
            }
            
            .requirement {
                font-size: 0.75rem;
            }
            
            .requirements-title {
                font-size: 0.85rem;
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
            
            .password-requirements {
                padding: 10px;
                font-size: 0.75rem;
            }
            
            .requirement {
                font-size: 0.7rem;
            }
            
            .requirements-title {
                font-size: 0.8rem;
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
            
            .password-requirements {
                padding: 8px;
                font-size: 0.7rem;
            }
            
            .requirement {
                font-size: 0.65rem;
            }
            
            .requirements-title {
                font-size: 0.75rem;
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
            }
            
            .password-requirements {
                margin-top: 1rem;
            }
=======
        }
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
        }
        .card-header {
            background: linear-gradient(135deg, #43b97f 0%, #7be3a6 100%);
            color: white;
            border-radius: 15px 15px 0 0 !important;
            text-align: center;
            padding: 2rem;
        }
        .btn-primary {
            background: linear-gradient(135deg, #43b97f 0%, #7be3a6 100%);
            border: none;
            border-radius: 25px;
            padding: 12px 30px;
            font-weight: 600;
        }
        .btn-primary:hover {
            background: linear-gradient(135deg, #3a9f6f 0%, #6bc893 100%);
            transform: translateY(-2px);
        }
        .form-control {
            border-radius: 10px;
            border: 2px solid #e9ecef;
            padding: 12px 15px;
        }
        .form-control:focus {
            border-color: #43b97f;
            box-shadow: 0 0 0 0.2rem rgba(67, 185, 127, 0.25);
        }
        .password-toggle {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #6c757d;
        }
        .password-toggle:hover {
            color: #43b97f;
>>>>>>> morgado_prod_v1
        }
    </style>
</head>
<body>
<<<<<<< HEAD
    <div class="auth-container">
        <div class="logo">
            <i class="fas fa-church logo-icon"></i>
            <div class="logo-text">Igreja Graça</div>
                    </div>
        
        <h1 class="page-title">Nova Senha</h1>
        <p class="page-subtitle">Digite sua nova senha segura</p>
        
=======
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-4">
                <div class="card">
                    <div class="card-header">
                        <h4 class="mb-0">
                            <i class="fas fa-key me-2"></i>
                            Redefinir Senha
                        </h4>
                        <p class="mb-0 mt-2">Digite sua nova senha</p>
                    </div>
                    <div class="card-body p-4">
>>>>>>> morgado_prod_v1
                        @if($errors->any())
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <i class="fas fa-exclamation-circle me-2"></i>
                                {{ $errors->first() }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

<<<<<<< HEAD
        <form method="POST" action="{{ route('password.update.phone') }}" id="password-form">
                            @csrf
                            
                                
                                
                            
                            <div class="mb-3">
                                <label for="password" class="form-label">
                    <i class="fas fa-lock"></i>Nova Senha
                                </label>
                <div class="input-group">
                    <input type="text" class="form-control @error('password') is-invalid @enderror" 
                           id="password" name="password" value="{{ old('password') }}" 
                           placeholder="Digite sua nova senha" required>
                    <span class="input-group-text" onclick="togglePassword('password')">
                        <i class="fas fa-eye" id="password-icon"></i>
                    </span>
=======
                        <form method="POST" action="{{ route('auth.password.update') }}">
                            @csrf
                            <input type="hidden" name="token" value="{{ $token }}">
                            
                            <div class="mb-3">
                                <label for="email" class="form-label">
                                    <i class="fas fa-envelope me-2"></i>Email
                                </label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                       id="email" name="email" value="{{ old('email') }}" 
                                       placeholder="Digite seu email" required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label">
                                    <i class="fas fa-lock me-2"></i>Nova Senha
                                </label>
                                <div class="position-relative">
                                    <input type="password" class="form-control @error('password') is-invalid @enderror" 
                                           id="password" name="password" placeholder="Digite sua nova senha" required>
                                    <i class="fas fa-eye password-toggle" onclick="togglePassword('password')"></i>
>>>>>>> morgado_prod_v1
                                </div>
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

<<<<<<< HEAD
            <div class="form-group">
                                <label for="password_confirmation" class="form-label">
                    <i class="fas fa-lock"></i>Confirmar Senha
                                </label>
                <div class="input-group">
                    <input type="text" class="form-control" 
                                           id="password_confirmation" name="password_confirmation" 
                                           placeholder="Confirme sua nova senha" required>
                    <span class="input-group-text" onclick="togglePassword('password_confirmation')">
                        <i class="fas fa-eye" id="password_confirmation-icon"></i>
                    </span>
                                </div>
                            </div>

            <div class="d-grid">
                <button type="submit" class="btn btn-green" id="submit-btn" disabled 
                        style="background-color: #28a745 !important; border: none !important; color: white !important;">
                                    <i class="fas fa-save me-2"></i>
                    Salvar Nova Senha
                                </button>
                            </div>
                        </form>

        <div class="password-requirements" id="password-requirements">
            <div class="requirements-title">
                <i class="fas fa-shield-alt"></i>
                Critérios de Segurança
            </div>
            <div class="requirement" id="length-req">
                <i class="fas fa-circle"></i> Mínimo 8 caracteres
            </div>
            <div class="requirement" id="uppercase-req">
                <i class="fas fa-circle"></i> Pelo menos 1 letra maiúscula
            </div>
            <div class="requirement" id="lowercase-req">
                <i class="fas fa-circle"></i> Pelo menos 1 letra minúscula
            </div>
            <div class="requirement" id="number-req">
                <i class="fas fa-circle"></i> Pelo menos 1 número
            </div>
            <div class="requirement" id="special-req">
                <i class="fas fa-circle"></i> Pelo menos 1 caractere especial (!@#$%^&*)
                    </div>
            <div class="password-strength" id="password-strength"></div>
                </div>

        <div class="links-container">
            <div class="link-item">
                <a href="{{ route('auth.login') }}">
                    <i class="fas fa-arrow-left"></i>
                    Voltar para o Login
                </a>
=======
                            <div class="mb-3">
                                <label for="password_confirmation" class="form-label">
                                    <i class="fas fa-lock me-2"></i>Confirmar Nova Senha
                                </label>
                                <div class="position-relative">
                                    <input type="password" class="form-control" 
                                           id="password_confirmation" name="password_confirmation" 
                                           placeholder="Confirme sua nova senha" required>
                                    <i class="fas fa-eye password-toggle" onclick="togglePassword('password_confirmation')"></i>
                                </div>
                            </div>

                            <div class="d-grid mb-3">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save me-2"></i>
                                    Redefinir Senha
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
>>>>>>> morgado_prod_v1
            </div>
        </div>
    </div>

<<<<<<< HEAD
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function togglePassword(fieldId) {
            const field = document.getElementById(fieldId);
            const icon = document.getElementById(fieldId + '-icon');
            
            if (field.type === 'text') {
                field.type = 'password';
                icon.className = 'fas fa-eye';
            } else {
                field.type = 'text';
                icon.className = 'fas fa-eye-slash';
            }
        }

        function getPasswordStrength(password) {
            let score = 0;
            
            if (password.length >= 8) score += 1;
            if (/[A-Z]/.test(password)) score += 1;
            if (/[a-z]/.test(password)) score += 1;
            if (/[0-9]/.test(password)) score += 1;
            if (/[!@#$%^&*]/.test(password)) score += 1;
            
            if (score <= 2) return 'weak';
            if (score <= 3) return 'medium';
            return 'strong';
        }

        function updatePasswordStrength(password) {
            const strengthDiv = document.getElementById('password-strength');
            const strength = getPasswordStrength(password);
            
            if (password.length === 0) {
                strengthDiv.className = 'password-strength';
                strengthDiv.textContent = '';
                return;
            }
            
            strengthDiv.className = `password-strength show ${strength}`;
            
            switch(strength) {
                case 'weak':
                    strengthDiv.innerHTML = '<i class="fas fa-exclamation-triangle me-2"></i>Senha Fraca';
                    break;
                case 'medium':
                    strengthDiv.innerHTML = '<i class="fas fa-minus-circle me-2"></i>Senha Média';
                    break;
                case 'strong':
                    strengthDiv.innerHTML = '<i class="fas fa-check-circle me-2"></i>Senha Forte';
                    break;
            }
        }

        function validatePassword() {
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('password_confirmation').value;
            const submitBtn = document.getElementById('submit-btn');
            const requirementsDiv = document.getElementById('password-requirements');
            
            // Critérios de validação
            const hasLength = password.length >= 8;
            const hasUppercase = /[A-Z]/.test(password);
            const hasLowercase = /[a-z]/.test(password);
            const hasNumber = /[0-9]/.test(password);
            const hasSpecial = /[!@#$%^&*]/.test(password);
            const passwordsMatch = password === confirmPassword && password.length > 0;
            
            // Atualizar indicadores visuais
            updateRequirement('length-req', hasLength);
            updateRequirement('uppercase-req', hasUppercase);
            updateRequirement('lowercase-req', hasLowercase);
            updateRequirement('number-req', hasNumber);
            updateRequirement('special-req', hasSpecial);
            
            // Atualizar força da senha
            updatePasswordStrength(password);
            
            // Atualizar estilo do container de requisitos
            const allValid = hasLength && hasUppercase && hasLowercase && hasNumber && hasSpecial;
            if (allValid) {
                requirementsDiv.classList.add('valid');
            } else {
                requirementsDiv.classList.remove('valid');
            }
            
            // Habilitar/desabilitar botão
            const isValid = allValid && passwordsMatch;
            submitBtn.disabled = !isValid;
            
            // Adicionar efeito visual ao botão
            if (isValid) {
                submitBtn.style.animation = 'pulse 0.5s ease-out';
                setTimeout(() => {
                    submitBtn.style.animation = '';
                }, 500);
            }
        }

        function updateRequirement(elementId, isValid) {
            const element = document.getElementById(elementId);
            const icon = element.querySelector('i');
            
            if (isValid) {
                element.className = 'requirement valid';
                icon.className = 'fas fa-check-circle';
            } else {
                element.className = 'requirement invalid';
                icon.className = 'fas fa-circle';
            }
        }

        // Event listeners
        document.getElementById('password').addEventListener('input', validatePassword);
        document.getElementById('password_confirmation').addEventListener('input', validatePassword);
        
        // Adicionar loading state ao formulário
        document.getElementById('password-form').addEventListener('submit', function() {
            const submitBtn = document.getElementById('submit-btn');
            submitBtn.classList.add('btn-loading');
            submitBtn.disabled = true;
        });
        
        // Adicionar efeitos de hover nos campos
        const inputs = document.querySelectorAll('.form-control');
        inputs.forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.style.transform = 'scale(1.01)';
            });
            
            input.addEventListener('blur', function() {
                this.parentElement.style.transform = 'scale(1)';
            });
        });
        
        // Inicializar validação
        validatePassword();
=======
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function togglePassword(inputId) {
            const input = document.getElementById(inputId);
            const icon = input.nextElementSibling;
            
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }
>>>>>>> morgado_prod_v1
    </script>
</body>
</html> 