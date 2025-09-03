<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Igreja Graça - Login</title>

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
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .back-button {
            position: absolute;
            top: 20px;
            left: 20px;
            display: flex;
            align-items: center;
            color: var(--primary-green);
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
            z-index: 10;
        }

        .back-button:hover {
            color: var(--dark-green);
            transform: translateX(-3px);
        }

        .auth-container {
            max-width: 450px;
            width: 100%;
            background: #fff;
            padding: 2.5rem;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
            margin-top: 40px;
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

        .form-text {
            color: #777;
            font-size: 0.85rem;
        }

        .form-check-input:checked {
            background-color: var(--primary-green);
            border-color: var(--primary-green);
        }

        .social-login {
            margin-top: 20px;
            text-align: center;
        }

        .social-login-text {
            color: #777;
            margin-bottom: 15px;
            position: relative;
        }

        .social-login-text::before,
        .social-login-text::after {
            content: '';
            position: absolute;
            top: 50%;
            width: 30%;
            height: 1px;
            background-color: #e0e0e0;
        }

        .social-login-text::before {
            left: 0;
        }

        .social-login-text::after {
            right: 0;
        }

        .input-group-text {
            background-color: #f8f9fa;
            border-radius: 10px 0 0 10px;
            border-right: none;
        }

        .input-group .form-control {
            border-radius: 0 10px 10px 0;
        }

        .password-toggle {
            cursor: pointer;
            color: #777;
            transition: color 0.3s ease;
            padding: 0 15px;
            display: flex;
            align-items: center;
        }

        .password-toggle:hover {
            color: var(--primary-green);
        }

        .fade-in {
            animation: fadeIn 0.5s ease-in-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Melhorias de responsividade */
        @media (max-width: 768px) {
            .auth-container {
                padding: 2rem 1.5rem;
                margin-top: 30px;
            }

            .logo-text {
                font-size: 1.8rem;
            }

            .logo-icon {
                font-size: 2.2rem;
            }

            .btn-green, .form-control {
                padding: 14px 15px; /* Mais área de toque para dispositivos móveis */
            }
        }

        @media (max-width: 576px) {
            body {
                padding: 15px;
                display: block;
            }

            .back-button {
                position: relative;
                top: 0;
                left: 0;
                margin-bottom: 15px;
                justify-content: center;
                width: fit-content;
                margin: 0 auto 20px auto;
            }

            .auth-container {
                padding: 1.8rem 1.2rem;
                margin-top: 0;
                border-radius: 15px;
            }

            .logo {
                margin-bottom: 25px;
            }

            .logo-text {
                font-size: 1.7rem;
            }

            .logo-icon {
                font-size: 2rem;
                margin-bottom: 8px;
            }

            .social-login-text::before,
            .social-login-text::after {
                width: 25%;
            }

            .input-group-text, .password-toggle {
                padding: 0 12px;
            }

            /* Melhorias para inputs em mobile */
            .form-control {
                font-size: 16px; /* Previne zoom no iOS */
            }
        }

        @media (max-width: 400px) {
            .auth-container {
                padding: 1.5rem 1rem;
            }

            .logo-text {
                font-size: 1.5rem;
            }

            .logo-icon {
                font-size: 1.8rem;
            }

            .mb-3.d-flex.justify-content-between.align-items-center {
                flex-direction: column;
                gap: 10px;
                align-items: flex-start !important;
            }

            .social-login-text::before,
            .social-login-text::after {
                width: 22%;
            }
        }

        /* Para dispositivos muito pequenos (como iPhone 5/SE) */
        @media (max-width: 320px) {
            .auth-container {
                padding: 1.2rem 0.8rem;
            }

            .logo-text {
                font-size: 1.4rem;
            }

            .social-login-text::before,
            .social-login-text::after {
                width: 20%;
            }
        }

        /* Ajustes para orientação landscape em mobile */
        @media (max-height: 500px) and (orientation: landscape) {
            body {
                padding: 10px;
                align-items: flex-start;
            }

            .auth-container {
                margin-top: 50px;
                margin-bottom: 20px;
            }
        }
    </style>
</head>

<body>
    <a href="javascript:history.back()" class="back-button">
        <i class="fas fa-arrow-left me-2"></i>
        Voltar
    </a>

    <div class="auth-container">
        <div class="logo">
            <i class="fas fa-church logo-icon"></i>
            <div class="logo-text">Igreja Graça</div>
        </div>

        <!-- Login Form -->
        <div class="fade-in">
            <form method="POST" action="{{ route('auth.auth') }}">
                @csrf
                <div class="mb-3">
                    <label for="loginEmail" class="form-label">Email</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                        <input type="email" class="form-control" id="loginEmail" name="email" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label for="loginPassword" class="form-label">Senha</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-lock"></i></span>
                        <input type="password" class="form-control" id="loginPassword" name="password" required>
                        <span class="input-group-text password-toggle" onclick="togglePassword('loginPassword')">
                            <i class="fas fa-eye"></i>
                        </span>
                    </div>
                </div>
                <div class="mb-3 d-flex justify-content-between align-items-center">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="rememberMe" name="remember">
                        <label class="form-check-label" for="rememberMe">Lembrar-me</label>
                    </div>
                    <a href="{{ route('auth.forgot-password') }}" class="text-decoration-none" style="color: var(--primary-green);">
                        Esqueceu a senha?
                    </a>
                </div>
                <button type="submit" class="btn btn-green w-100 mb-3">Entrar</button>
            </form>

            <!-- Social Login -->
            <div class="social-login mt-4">
                <div class="social-login-text mb-3">ou entre com</div>
                <a href="{{ route('auth.google') }}" class="btn btn-green w-100 mb-3 d-flex align-items-center justify-content-center"
                   style="background-color: #4285F4; border: none; gap: 10px; font-weight: 500; font-size: 1rem;">
                    <img src="https://developers.google.com/identity/images/g-logo.png" alt="Google Logo"
                         style="width: 20px; height: 20px;">
                    <span>Entrar com Google</span>
                </a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Function to toggle password visibility
        function togglePassword(inputId) {
            const passwordInput = document.getElementById(inputId);
            const icon = event.currentTarget.querySelector('i');

            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }

        // Add animation when page loads
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.querySelector('.fade-in');
            form.classList.add('fade-in');
        });
    </script>
</body>
</html>
