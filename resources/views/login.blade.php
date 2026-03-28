<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Tianguá Piscinas</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background-color: #0a0a0a;
            color: #ffffff;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }

        .login-container {
            width: 100%;
            max-width: 468px;
        }

        .theme-toggle {
            position: absolute;
            top: 30px;
            right: 30px;
            background: none;
            border: none;
            cursor: pointer;
            font-size: 24px;
            color: #666;
            transition: color 0.3s;
        }

        .theme-toggle:hover {
            color: #999;
        }

        .logo-section {
            text-align: center;
            margin-bottom: 48px;
        }

        .logo {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            margin-bottom: 32px;
        }

        .logo-icon {
            width: 48px;
            height: 48px;
            background: linear-gradient(135deg, #00d4ff 0%, #0099cc 100%);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            font-weight: bold;
            color: #0a0a0a;
        }

        .logo-text {
            font-size: 24px;
            font-weight: 600;
            color: #ffffff;
            letter-spacing: -0.5px;
        }

        .welcome-title {
            font-size: 32px;
            font-weight: 700;
            color: #ffffff;
            margin-bottom: 12px;
            letter-spacing: -1px;
        }

        .welcome-subtitle {
            font-size: 16px;
            color: #888888;
            font-weight: 400;
        }

        .form-group {
            margin-bottom: 24px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-size: 14px;
            font-weight: 500;
            color: #ffffff;
        }

        .input-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-icon {
            position: absolute;
            left: 16px;
            font-size: 18px;
            color: #666;
            pointer-events: none;
        }

        .form-group input {
            width: 100%;
            padding: 12px 16px 12px 48px;
            background-color: #1a1a1a;
            border: 1px solid #333333;
            border-radius: 8px;
            color: #ffffff;
            font-size: 14px;
            transition: border-color 0.3s;
        }

        .form-group input::placeholder {
            color: #666666;
        }

        .form-group input:focus {
            outline: none;
            border-color: #00d4ff;
            box-shadow: 0 0 0 3px rgba(0, 212, 255, 0.1);
        }

        .password-group {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 8px;
        }

        .password-group label {
            margin-bottom: 0;
        }

        .forgot-password {
            font-size: 12px;
            color: #00d4ff;
            text-decoration: none;
            transition: color 0.3s;
        }

        .forgot-password:hover {
            color: #00ffff;
            text-decoration: underline;
        }

        .toggle-password {
            position: absolute;
            right: 16px;
            background: none;
            border: none;
            cursor: pointer;
            color: #666;
            font-size: 18px;
            transition: color 0.3s;
        }

        .toggle-password:hover {
            color: #999;
        }

        .login-button {
            width: 100%;
            padding: 14px;
            margin-top: 32px;
            background: linear-gradient(135deg, #00d4ff 0%, #0099cc 100%);
            border: none;
            border-radius: 8px;
            color: #0a0a0a;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            letter-spacing: 0.5px;
        }

        .login-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(0, 212, 255, 0.3);
        }

        .login-button:active {
            transform: translateY(0);
        }

        .signup-section {
            text-align: center;
            margin-top: 24px;
            font-size: 14px;
            color: #888888;
        }

        .signup-section a {
            color: #00d4ff;
            text-decoration: none;
            transition: color 0.3s;
        }

        .signup-section a:hover {
            color: #00ffff;
            text-decoration: underline;
        }

        .error-message {
            color: #ff4444;
            font-size: 12px;
            margin-top: 6px;
            display: none;
        }

        .form-group.error .error-message {
            display: block;
        }

        .form-group.error input {
            border-color: #ff4444;
        }
    </style>
</head>
<body>
    <button class="theme-toggle" onclick="toggleTheme()" title="Alternar tema">
        🌙
    </button>

    <div class="login-container">
        <div class="logo-section">
            <div class="logo">
                <div class="logo-icon">💧</div>
                <div class="logo-text">Tianguá Piscinas</div>
            </div>
            <h1 class="welcome-title">Bem-vindo de volta</h1>
            <p class="welcome-subtitle">Entre com suas credenciais para acessar o sistema</p>
        </div>

        <form id="loginForm" method="POST" action="{{ route('login') }}" onsubmit="return validateForm()">
            @csrf

            <!-- Email Field -->
            <div class="form-group">
                <label for="email">E-mail</label>
                <div class="input-wrapper">
                    <span class="input-icon">✉️</span>
                    <input 
                        type="email" 
                        id="email" 
                        name="email" 
                        placeholder="seu@email.com"
                        value="{{ old('email') }}"
                        required
                    >
                </div>
                @error('email')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <!-- Password Field -->
            <div class="form-group">
                <div class="password-group">
                    <label for="password">Senha</label>
                    <a href="{{ route('password.request') }}" class="forgot-password">Esqueceu a senha?</a>
                </div>
                <div class="input-wrapper">
                    <span class="input-icon">🔒</span>
                    <input 
                        type="password" 
                        id="password" 
                        name="password" 
                        placeholder="••••••••"
                        required
                    >
                    <button type="button" class="toggle-password" onclick="togglePassword()">👁️</button>
                </div>
                @error('password')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <!-- Login Button -->
            <button type="submit" class="login-button">Entrar</button>
        </form>

        <!-- Sign Up Section -->
        <div class="signup-section">
            Não tem uma conta? <a href="{{ route('contact') }}">Entre em contato</a>
        </div>
    </div>

    <script>
        function togglePassword() {
            const passwordField = document.getElementById('password');
            const toggleBtn = document.querySelector('.toggle-password');
            
            if (passwordField.type === 'password') {
                passwordField.type = 'text';
                toggleBtn.textContent = '🙈';
            } else {
                passwordField.type = 'password';
                toggleBtn.textContent = '👁️';
            }
        }

        function toggleTheme() {
            const currentTheme = localStorage.getItem('theme') || 'dark';
            const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
            localStorage.setItem('theme', newTheme);
            applyTheme(newTheme);
        }

        function applyTheme(theme) {
            const body = document.body;
            const themeToggle = document.querySelector('.theme-toggle');
            
            if (theme === 'light') {
                body.style.backgroundColor = '#ffffff';
                body.style.color = '#0a0a0a';
                document.querySelector('.logo-text').style.color = '#0a0a0a';
                document.querySelector('.welcome-title').style.color = '#0a0a0a';
                document.querySelectorAll('.form-group label').forEach(el => {
                    el.style.color = '#0a0a0a';
                });
                document.querySelectorAll('.form-group input').forEach(el => {
                    el.style.backgroundColor = '#f5f5f5';
                    el.style.borderColor = '#cccccc';
                    el.style.color = '#0a0a0a';
                });
                document.querySelectorAll('.form-group input::placeholder').forEach(el => {
                    el.style.color = '#999999';
                });
                themeToggle.textContent = '☀️';
            } else {
                body.style.backgroundColor = '#0a0a0a';
                body.style.color = '#ffffff';
                document.querySelector('.logo-text').style.color = '#ffffff';
                document.querySelector('.welcome-title').style.color = '#ffffff';
                document.querySelectorAll('.form-group label').forEach(el => {
                    el.style.color = '#ffffff';
                });
                document.querySelectorAll('.form-group input').forEach(el => {
                    el.style.backgroundColor = '#1a1a1a';
                    el.style.borderColor = '#333333';
                    el.style.color = '#ffffff';
                });
                themeToggle.textContent = '🌙';
            }
        }

        function validateForm() {
            const form = document.getElementById('loginForm');
            const email = form.email.value.trim();
            const password = form.password.value.trim();
            let isValid = true;

            // Reset error states
            document.querySelectorAll('.form-group.error').forEach(el => {
                el.classList.remove('error');
            });

            // Validate email
            if (!email) {
                document.querySelector('.form-group input[type="email"]').parentElement.parentElement.classList.add('error');
                isValid = false;
            } else if (!isValidEmail(email)) {
                document.querySelector('.form-group input[type="email"]').parentElement.parentElement.classList.add('error');
                isValid = false;
            }

            // Validate password
            if (!password) {
                document.querySelector('.form-group input[type="password"]').parentElement.parentElement.classList.add('error');
                isValid = false;
            }

            return isValid;
        }

        function isValidEmail(email) {
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            return emailRegex.test(email);
        }

        // Apply saved theme on page load
        document.addEventListener('DOMContentLoaded', function() {
            const savedTheme = localStorage.getItem('theme') || 'dark';
            applyTheme(savedTheme);
        });
    </script>
</body>
</html>
