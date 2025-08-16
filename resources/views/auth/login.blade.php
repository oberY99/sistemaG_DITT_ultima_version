<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistema de Gestión de Innovación DITT</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #2563eb 0%, #6d28d9 50%, #f97316 100%);
            background-size: 400% 400%;
            animation: gradientShift 15s ease infinite; /* Suavizado la animación */
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        @keyframes gradientShift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .main-container {
            display: flex;
            flex-direction: row;
            width: 100%;
            max-width: 1400px;
            height: 100vh;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15); /* Sombra más sutil */
        }

        .left-half {
            width: 50%;
            background: linear-gradient(135deg, rgba(37, 99, 235, 0.85) 0%, rgba(109, 40, 217, 0.85) 50%, rgba(249, 115, 22, 0.85) 100%);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 50px; /* Más padding para espacio negativo */
            position: relative;
            overflow: hidden;
        }

        .left-half::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.08), transparent);
            animation: pulse 6s ease-in-out infinite; /* Suavizado */
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); opacity: 0.4; }
            50% { transform: scale(1.1); opacity: 0.7; }
        }

        .logo-3d {
            width: 70%; /* Reducido para más espacio */
            max-width: 350px;
            height: 250px;
            margin-bottom: 30px;
            perspective: 1000px;
        }

        .logo-3d img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            transform-style: preserve-3d;
            animation: cubeRotate 6s ease-in-out infinite; /* Velocidad reducida de 3s a 6s (mitad) */
        }

        @keyframes cubeRotate {
            0% { transform: rotateY(0deg) rotateX(0deg) translateZ(15px); }
            25% { transform: rotateY(20deg) rotateX(10deg) translateZ(25px); }
            50% { transform: rotateY(-20deg) rotateX(-10deg) translateZ(15px); }
            75% { transform: rotateY(10deg) rotateX(5deg) translateZ(20px); }
            100% { transform: rotateY(0deg) rotateX(0deg) translateZ(15px); }
        }

        .innovation-title {
            color: #ffffff;
            font-size: 36px; /* Más grande para impacto */
            font-weight: 700;
            text-align: center;
            margin-bottom: 15px;
            text-shadow: 0 1px 5px rgba(0, 0, 0, 0.3); /* Sombra más sutil */
        }

        .innovation-subtitle {
            color: rgba(255, 255, 255, 0.9);
            font-size: 16px; /* Reducido de 18px a 16px para que sea más pequeño */
            font-family: 'Poppins', sans-serif;
            font-style: italic; /* Cursiva basada en Poppins */
            text-align: center;
            margin-bottom: 40px;
            font-weight: 400;
            animation: textDistortion 12s ease-in-out infinite; /* Animación más lenta a 12 segundos */
        }

        @keyframes textDistortion {
            0% { transform: scale(1) rotate(0deg); }
            25% { transform: scale(1.05) rotate(1deg); }
            50% { transform: scale(1) rotate(-1deg); }
            75% { transform: scale(1.05) rotate(1deg); }
            100% { transform: scale(1) rotate(0deg); }
        }

        .dashboard-preview {
            width: 100%;
            max-width: 400px;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
            gap: 20px;
        }

        .dash-card {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(12px);
            border-radius: 16px;
            padding: 20px;
            text-align: center;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }

        .dash-card:hover {
            transform: translateY(-4px);
        }

        .dash-number {
            color: #ffffff;
            font-size: 30px;
            font-weight: 600;
        }

        .dash-label {
            color: rgba(255, 255, 255, 0.75);
            font-size: 14px;
            font-weight: 400;
        }

        .right-half {
            width: 50%;
            background: rgba(255, 255, 255); /* Más opaco para profesionalismo */
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-form {
            width: 100%;
            max-width: 420px;
            padding: 30px;
            background: #ffffff;
            border-radius: 16px;
        }

        .system-title {
            color: #1e40af;
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 10px;
            background: linear-gradient(135deg, #2563eb, #6d28d9);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            text-align: center;
        }

        .system-subtitle {
            color: #475569;
            font-size: 14px;
            text-align: center;
            margin-bottom: 25px;
            font-weight: 400;
        }

        .form-group {
            margin-bottom: 18px;
            text-align: left;
        }

        .form-label {
            display: block;
            color: #1e293b;
            font-size: 13px;
            font-weight: 500;
            margin-bottom: 6px;
        }

        .form-input {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #e0e7ff;
            border-radius: 8px;
            font-size: 14px;
            background: #f8fafc;
            transition: all 0.3s ease;
        }

        .form-input:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 2px rgba(59, 130, 246, 0.2);
            background: #ffffff;
        }

        .form-input.error {
            border-color: #ef4444;
            background: #fef2f2;
        }

        .login-button {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #3b82f6 0%, #8b5cf6 100%);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
        }

        .login-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(59, 130, 246, 0.4);
        }

        .error-message {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #dc2626;
            padding: 10px 12px;
            border-radius: 6px;
            font-size: 12px;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
        }

        .error-icon {
            margin-right: 6px;
        }

        .remember-section {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 20px;
        }

        .checkbox-wrapper {
            display: flex;
            align-items: center;
        }

        .checkbox {
            width: 16px;
            height: 16px;
            margin-right: 8px;
            accent-color: #3b82f6;
            cursor: pointer;
        }

        .checkbox-label {
            color: #64748b;
            font-size: 12px;
            font-weight: 400;
        }

        .footer-text {
            text-align: center;
            color: #94a3b8;
            font-size: 12px;
            margin-top: 20px;
            font-weight: 400;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .main-container {
                flex-direction: column;
                height: auto;
                border-radius: 0;
            }

            .left-half, .right-half {
                width: 100%;
                height: auto;
                padding: 40px 20px;
            }

            .logo-3d {
                height: 180px;
            }

            .innovation-title {
                font-size: 28px;
            }

            .innovation-subtitle {
                font-size: 14px; /* Ajuste responsivo */
            }

            @keyframes cubeRotate {
                0% { transform: rotateY(0deg) rotateX(0deg) translateZ(10px); }
                25% { transform: rotateY(8deg) rotateX(4deg) translateZ(12px); }
                50% { transform: rotateY(-8deg) rotateX(-4deg) translateZ(10px); }
                75% { transform: rotateY(4deg) rotateX(2deg) translateZ(11px); }
                100% { transform: rotateY(0deg) rotateX(0deg) translateZ(10px); }
            }
        }
    </style>
</head>
<body>
    <div class="main-container">
        <div class="left-half">
            <div class="logo-3d">
                <img src="{{ asset('images/inicio/logo-ditt.png') }}" alt="Logo Innovación DITT">
            </div>
            <h2 class="innovation-title">Innovación hacia el Futuro</h2> <!-- Agregado emoji para calidez -->
            <p class="innovation-subtitle">Transformando ideas en realidades que mejoran vidas</p>
            <div class="dashboard-preview">
                <div class="dash-card">
                    <div class="dash-number">156</div>
                    <div class="dash-label">Ideas Registradas</div>
                </div>
                <div class="dash-card">
                    <div class="dash-number">42</div>
                    <div class="dash-label">Proyectos Activos</div>
                </div>
                <div class="dash-card">
                    <div class="dash-number">28</div>
                    <div class="dash-label">Usuarios Innovadores</div>
                </div>
            </div>
        </div>
        <div class="right-half">
            <div class="login-form">
                <h1 class="system-title">Sistema de Gestión de Innovación</h1>
                <p class="system-subtitle">Ingresa a tu cuenta para impulsar la innovación</p>

                @if ($errors->any())
                    <div class="error-message">
                        <span class="error-icon">⚠️</span>
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}" id="loginForm">
                    @csrf
                    
                    <div class="form-group">
                        <label for="username" class="form-label">Usuario</label>
                        <input 
                            type="text" 
                            id="username"
                            name="username" 
                            class="form-input {{ $errors->has('username') ? 'error' : '' }}"
                            value="{{ old('username') }}" 
                            required
                            autocomplete="username"
                            placeholder="Ingresa tu usuario"
                        >
                    </div>

                    <div class="form-group">
                        <label for="password" class="form-label">Contraseña</label>
                        <input 
                            type="password" 
                            id="password"
                            name="password" 
                            class="form-input"
                            required
                            autocomplete="current-password"
                            placeholder="Ingresa tu contraseña"
                        >
                    </div>

                    <div class="remember-section">
                        <div class="checkbox-wrapper">
                            <input type="checkbox" id="remember" name="remember" class="checkbox">
                            <label for="remember" class="checkbox-label">Recordarme</label>
                        </div>
                    </div>

                    <button type="submit" class="login-button" id="loginBtn">
                        Iniciar Sesión
                    </button>
                </form>

                <div class="footer-text">
                    © 2026 DITT - Todos los derechos reservados
                </div>
            </div>
        </div>
    </div>

    <script>
        // Enhanced form handling
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            const button = document.getElementById('loginBtn');
            const form = this;
            
            form.classList.add('loading');
            button.textContent = 'Iniciando sesión...';
            
            setTimeout(() => {
                if (form.classList.contains('loading')) {
                    form.classList.remove('loading');
                    button.textContent = 'Iniciar Sesión';
                }
            }, 5000);
        });

        // Add focus effects to inputs
        const inputs = document.querySelectorAll('.form-input');
        inputs.forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.style.transform = 'translateY(-2px)';
            });
            
            input.addEventListener('blur', function() {
                this.parentElement.style.transform = 'translateY(0)';
            });
        });

        // Auto-focus first input
        document.addEventListener('DOMContentLoaded', function() {
            const firstInput = document.getElementById('username');
            if (firstInput && !firstInput.value) {
                firstInput.focus();
            }
        });
    </script>
</body>
</html>