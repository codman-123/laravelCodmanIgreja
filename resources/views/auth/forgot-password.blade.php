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
<<<<<<< HEAD
            --hover-green: #20c997;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            background: linear-gradient(135deg, #e9f7ef 0%, #d4edda 100%);
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        .auth-container {
            max-width: 480px;
            width: 100%;
            background: #fff;
            padding: 3rem 2.5rem;
            border-radius: 25px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.1);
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
            transform: translateY(-5px);
            box-shadow: 0 30px 80px rgba(40, 167, 69, 0.2);
        }
        
        .logo {
            text-align: center;
            margin-bottom: 2rem;
            animation: fadeInDown 0.8s ease-out;
        }
        
        .logo-text {
            font-size: 2.2rem;
            background: linear-gradient(135deg, var(--primary-green), var(--hover-green));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            font-weight: 700;
            letter-spacing: 1px;
        }
        
        .logo-icon {
            color: var(--primary-green);
            font-size: 3rem;
            margin-bottom: 15px;
            animation: pulse 2s infinite;
        }
        
        .page-title {
            color: var(--primary-green);
            font-weight: 600;
            font-size: 1.5rem;
            text-align: center;
            margin-bottom: 0.5rem;
            animation: fadeInUp 0.8s ease-out 0.2s both;
        }
        
        .page-subtitle {
            color: #666;
            text-align: center;
            margin-bottom: 2rem;
            font-size: 0.95rem;
            animation: fadeInUp 0.8s ease-out 0.3s both;
        }
        
        .toggle-container {
            background: #f8f9fa;
            border-radius: 50px;
            padding: 8px;
            margin-bottom: 2rem;
            position: relative;
            animation: fadeInUp 0.8s ease-out 0.4s both;
        }
        
        .toggle-switch {
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: #fff;
            border-radius: 50px;
            padding: 4px;
            position: relative;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        
        .toggle-switch input[type="radio"] {
            display: none;
        }
        
        .toggle-switch label {
            flex: 1;
            text-align: center;
            padding: 12px 20px;
            cursor: pointer;
            z-index: 2;
            font-weight: 500;
            color: #666;
            transition: all 0.3s ease;
            border-radius: 50px;
            position: relative;
        }
        
        .toggle-switch .slider {
            position: absolute;
            top: 4px;
            left: 4px;
            width: calc(50% - 4px);
            height: calc(100% - 8px);
            background: linear-gradient(135deg, var(--primary-green), var(--hover-green));
            border-radius: 50px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            z-index: 1;
            box-shadow: 0 2px 8px rgba(40, 167, 69, 0.3);
        }
        
        .toggle-switch input#toggle-phone:checked ~ .slider {
            left: calc(50% + 2px);
        }
        
        .toggle-switch input#toggle-email:checked ~ label#label-email,
        .toggle-switch input#toggle-phone:checked ~ label#label-phone {
            color: #fff;
            font-weight: 600;
        }
        
        .form-group {
            margin-bottom: 1.5rem;
            animation: fadeInUp 0.8s ease-out 0.5s both;
        }
        
        .form-label {
            color: #333;
            font-weight: 500;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            font-size: 0.95rem;
        }
        
        .form-label i {
            margin-right: 8px;
            color: var(--primary-green);
            width: 16px;
        }
        
        .form-control {
            padding: 15px 18px;
            border-radius: 12px;
            border: 2px solid #e9ecef;
            transition: all 0.3s ease;
            font-size: 1rem;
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
        }
        
        .form-text {
            font-size: 0.85rem;
            color: #6c757d;
            margin-top: 8px;
        }
        
        .btn-green {
            background: linear-gradient(135deg, var(--primary-green), var(--hover-green));
            border: none;
            color: white;
            padding: 15px 20px;
            border-radius: 12px;
            font-weight: 600;
            font-size: 1rem;
            letter-spacing: 0.5px;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            animation: fadeInUp 0.8s ease-out 0.6s both;
        }
        
        .btn-green::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s;
        }
        
        .btn-green:hover::before {
            left: 100%;
        }
        
        .btn-green:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(40, 167, 69, 0.3);
        }
        
        .btn-green:active {
            transform: translateY(0);
        }
        
        .alert {
            border-radius: 12px;
            border: none;
            padding: 15px 20px;
            margin-bottom: 1.5rem;
            animation: slideInDown 0.5s ease-out;
        }
        
        .alert-success {
            background: linear-gradient(135deg, #d4edda, #c3e6cb);
            color: #155724;
        }
        
        .alert-danger {
            background: linear-gradient(135deg, #f8d7da, #f5c6cb);
            color: #721c24;
        }
        
        .links-container {
            margin-top: 2rem;
            animation: fadeInUp 0.8s ease-out 0.7s both;
        }
        
        .link-item {
            text-align: center;
            margin-bottom: 1rem;
        }
        
        .link-item:last-child {
            margin-bottom: 0;
        }
        
        .link-item a {
            color: var(--primary-green);
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            padding: 8px 16px;
            border-radius: 8px;
        }
        
        .link-item a:hover {
            color: var(--dark-green);
            background: rgba(40, 167, 69, 0.1);
            transform: translateX(5px);
        }
        
        .link-item a i {
            margin-right: 8px;
        }
        
        .invalid-feedback {
            color: #dc3545;
            font-size: 0.875rem;
            margin-top: 5px;
            display: block;
        }
        
        /* Animações */
        @keyframes fadeInDown {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        @keyframes slideInDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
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
                transform: scale(1.05);
            }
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
            
            .toggle-switch label {
                padding: 10px 15px;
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
            
            .toggle-container {
                margin-bottom: 1.5rem;
            }
            
            .toggle-switch {
                padding: 6px;
            }
            
            .toggle-switch label {
                padding: 8px 12px;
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
            
            .form-text {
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
            
            .toggle-switch label {
                padding: 6px 8px;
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
            width: 20px;
            height: 20px;
            margin: -10px 0 0 -10px;
            border: 2px solid transparent;
            border-top: 2px solid #fff;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
=======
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
>>>>>>> morgado_prod_v1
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
<<<<<<< HEAD
        <p class="text-center mb-4" style="color: #555;">Digite seu e-mail para receber o código de recuperação </p>
=======
        <p class="text-center mb-4" style="color: #555;">Digite seu e-mail para receber o link de recuperação</p>
>>>>>>> morgado_prod_v1
        @if(session('status'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i>
                {{ session('status') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
<<<<<<< HEAD
        
=======
>>>>>>> morgado_prod_v1
        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i>
                {{ $errors->first() }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
<<<<<<< HEAD
        
        <div class="toggle-container">
            <div id="toggle-method" class="toggle-switch">
                <input type="radio" id="toggle-email" name="method" value="email" checked>
                <label for="toggle-email" id="label-email">
                    <i class="fas fa-envelope me-2"></i>E-mail
                </label>
                <input type="radio" id="toggle-phone" name="method" value="phone">
                <label for="toggle-phone" id="label-phone">
                    <i class="fas fa-mobile-alt me-2"></i>Telefone
                </label>
                <span class="slider"></span>
            </div>
        </div>
        
        <form method="POST" id="recover-form" action="{{ route('auth.password.email') }}">
            @csrf
            <div id="email-group" class="form-group">
                <label for="email" class="form-label">
                    <i class="fas fa-envelope"></i>Endereço de E-mail
                </label>
                <input type="email" class="form-control @error('email') is-invalid @enderror" 
                       id="email" name="email" value="{{ old('email') }}" 
                       placeholder="Digite seu e-mail">
=======
        <form method="POST" action="{{ route('auth.password.email') }}">
            @csrf
            <div class="mb-3">
                <label for="email" class="form-label">
                    <i class="fas fa-envelope me-2"></i>Email
                </label>
                <input type="email" class="form-control @error('email') is-invalid @enderror" 
                       id="email" name="email" value="{{ old('email') }}" 
                       placeholder="Digite seu email" required autofocus>
>>>>>>> morgado_prod_v1
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
<<<<<<< HEAD
            
            <div id="phone-group" class="form-group" style="display:none;">
                <label for="telefone" class="form-label">
                    <i class="fas fa-mobile-alt"></i>Número de Telefone
                </label>
                <input type="tel" class="form-control @error('telefone') is-invalid @enderror" 
                       id="telefone" name="telefone" value="{{ old('telefone') }}" 
                       placeholder="Ex: +244912345678" pattern="^\+?[0-9]{8,15}$">
                <div class="form-text">
                    <i class="fas fa-info-circle me-1"></i>
                    Inclua o código do país. Exemplo: +244 para Angola
                </div>
                @error('telefone')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="d-grid">
                <button type="submit" class="btn btn-green" id="submit-btn">
                    <i class="fas fa-paper-plane me-2"></i>
                    Enviar
                </button>
            </div>
        </form>
        
        <div class="links-container">
            <div class="link-item">
                <a href="{{ route('auth.login') }}">
                    <i class="fas fa-arrow-left"></i>
                Voltar para o Login
            </a>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const emailRadio = document.getElementById('toggle-email');
            const phoneRadio = document.getElementById('toggle-phone');
            const emailGroup = document.getElementById('email-group');
            const phoneGroup = document.getElementById('phone-group');
            const form = document.getElementById('recover-form');
            const submitBtn = document.getElementById('submit-btn');

            function updateForm() {
                if (emailRadio.checked) {
                    emailGroup.style.display = 'block';
                    phoneGroup.style.display = 'none';
                    form.action = "{{ route('auth.password.email') }}";
                    
                    // Animar transição
                    emailGroup.style.animation = 'fadeInUp 0.5s ease-out';
                    setTimeout(() => {
                        emailGroup.style.animation = '';
                    }, 500);
                } else {
                    emailGroup.style.display = 'none';
                    phoneGroup.style.display = 'block';
                    form.action = "{{ route('password.email.phone') }}";
                    
                    // Animar transição
                    phoneGroup.style.animation = 'fadeInUp 0.5s ease-out';
                    setTimeout(() => {
                        phoneGroup.style.animation = '';
                    }, 500);
                }
            }

            // Adicionar loading state ao botão
            form.addEventListener('submit', function() {
                submitBtn.classList.add('btn-loading');
                submitBtn.disabled = true;
            });

            emailRadio.addEventListener('change', updateForm);
            phoneRadio.addEventListener('change', updateForm);
            
            // Inicializar
            updateForm();
            
            // Adicionar efeito de hover nos campos
            const inputs = document.querySelectorAll('.form-control');
            inputs.forEach(input => {
                input.addEventListener('focus', function() {
                    this.parentElement.style.transform = 'scale(1.02)';
                });
                
                input.addEventListener('blur', function() {
                    this.parentElement.style.transform = 'scale(1)';
                });
            });
        });
    </script>
=======
            <div class="d-grid mb-3">
                <button type="submit" class="btn btn-green">
                    <i class="fas fa-paper-plane me-2"></i>
                    Enviar Link de Recuperação
                </button>
            </div>
        </form>
        <div class="text-center mt-3">
            <a href="{{ route('auth.login') }}" class="text-success fw-bold">
                <i class="fas fa-arrow-left me-2"></i>
                Voltar para o Login
            </a>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
>>>>>>> morgado_prod_v1
</body>
</html> 