<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión - Maderería el Fresno</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --color-primary: #3A5A40;
            --color-secondary: #588157;
            --color-accent: #A3B18A;
            --color-light: #DAD7CD;
            --color-white: #FFFFFF;
            --color-text: #333333;
            --color-border: #E0E0E0;
            --transition: all 0.3s ease;
        }

        body {
            font-family: 'Montserrat', sans-serif;
            background-color: var(--color-white);
            color: var(--color-text);
            line-height: 1.6;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .auth-container {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 2rem 1rem;
        }

        .auth-card {
            width: 100%;
            max-width: 500px;
            border: none;
            border-radius: 12px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.08);
            overflow: hidden;
            margin: 2rem 0;
        }

        .auth-header {
            background-color: var(--color-primary);
            color: var(--color-white);
            padding: 1.5rem;
            text-align: center;
        }

        .auth-header h2 {
            font-family: 'Playfair Display', serif;
            font-weight: 700;
            margin: 0;
            font-size: 1.8rem;
        }

        .auth-body {
            padding: 2rem;
            background-color: var(--color-white);
        }

        .brand-logo {
            text-align: center;
            margin-bottom: 2rem;
        }

        .brand-logo img {
            height: 80px;
            width: auto;
            margin-bottom: 1rem;
        }

        .brand-name {
            font-family: 'Playfair Display', serif;
            font-weight: 700;
            color: var(--color-primary);
            font-size: 2.2rem;
            margin-bottom: 0.5rem;
        }

        .brand-tagline {
            color: var(--color-secondary);
            font-weight: 500;
            letter-spacing: 1px;
            font-size: 0.9rem;
            text-transform: uppercase;
        }

        .form-label {
            font-weight: 600;
            color: var(--color-primary);
            margin-bottom: 0.5rem;
            font-size: 0.95rem;
        }

        .form-control {
            padding: 0.75rem 1rem;
            border-radius: 8px;
            border: 1px solid var(--color-border);
            transition: var(--transition);
            font-size: 0.95rem;
        }

        .form-control:focus {
            border-color: var(--color-secondary);
            box-shadow: 0 0 0 0.25rem rgba(88, 129, 87, 0.25);
        }

        .btn-primary {
            background-color: var(--color-primary);
            border: none;
            padding: 0.75rem;
            font-weight: 600;
            border-radius: 8px;
            transition: var(--transition);
        }

        .btn-primary:hover {
            background-color: var(--color-secondary);
            transform: translateY(-2px);
        }

        .btn-outline-primary {
            border: 1px solid var(--color-primary);
            color: var(--color-primary);
            background-color: transparent;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            transition: var(--transition);
        }

        .btn-outline-primary:hover {
            background-color: var(--color-primary);
            color: var(--color-white);
        }

        .text-link {
            color: var(--color-secondary);
            font-weight: 600;
            text-decoration: none;
        }

        .text-link:hover {
            color: var(--color-primary);
            text-decoration: underline;
        }

        .password-toggle {
            cursor: pointer;
            background-color: var(--color-white);
            border: 1px solid var(--color-border);
            border-left: none;
            display: flex;
            align-items: center;
            padding: 0 0.75rem;
            border-radius: 0 8px 8px 0;
        }

        .password-toggle i {
            color: var(--color-secondary);
        }

        .invalid-feedback {
            font-size: 0.85rem;
        }

        .form-check-input:checked {
            background-color: var(--color-primary);
            border-color: var(--color-primary);
        }

        .form-check-label {
            color: var(--color-text);
            font-size: 0.9rem;
        }

        footer {
            padding: 1.5rem;
            text-align: center;
            color: var(--color-text);
            font-size: 0.9rem;
            background-color: var(--color-light);
        }

        .social-links {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-top: 1rem;
        }

        .social-link {
            color: var(--color-primary);
            font-size: 1.1rem;
            transition: var(--transition);
        }

        .social-link:hover {
            color: var(--color-secondary);
            transform: translateY(-2px);
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .auth-container {
                padding: 1rem;
            }
            
            .auth-card {
                margin: 1rem 0;
            }
            
            .auth-body {
                padding: 1.5rem;
            }
            
            .brand-name {
                font-size: 1.8rem;
            }
        }

        @media (max-width: 576px) {
            .auth-header h2 {
                font-size: 1.5rem;
            }
            
            .brand-logo img {
                height: 60px;
            }
            
            .brand-name {
                font-size: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <div class="auth-container">
        <div class="brand-logo">
            <img src="{{ asset('fresno/fresno.png') }}" alt="Maderería el Fresno">
            <h1 class="brand-name">Maderería el Fresno</h1>
            <p class="brand-tagline">Calidad y tradición en maderas</p>
        </div>

        <div class="auth-card">
            <div class="auth-header">
                <h2>Iniciar Sesión</h2>
            </div>
            
            <div class="auth-body">
                @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-exclamation-circle me-2"></i>
                        <div>Credenciales incorrectas. Por favor intente nuevamente.</div>
                        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                </div>
                @endif

                <form method="POST" action="{{ route('login') }}">
                    @csrf
                    
                    <div class="mb-3">
                        <label for="correo_electronico" class="form-label">Correo Electrónico</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                            <input type="email" 
                                   class="form-control @error('correo_electronico') is-invalid @enderror" 
                                   id="correo_electronico" 
                                   name="correo_electronico" 
                                   value="{{ old('correo_electronico') }}" 
                                   required 
                                   autofocus>
                            @error('correo_electronico')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Contraseña</label>
                        <div class="input-group">
                            <input type="password" 
                                   class="form-control @error('password') is-invalid @enderror" 
                                   id="password" 
                                   name="password" 
                                   required>
                            <span class="password-toggle" id="togglePassword">
                                <i class="fas fa-eye"></i>
                            </span>
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3 form-check d-flex justify-content-between align-items-center">
                        <div>
                            <input type="checkbox" class="form-check-input" id="remember" name="remember">
                            <label class="form-check-label" for="remember">Recordar sesión</label>
                        </div>
                        <a href="{{ route('password.request') }}" class="text-link">¿Olvidaste tu contraseña?</a>
                    </div>

                    <div class="d-grid mb-4">
                        <button type="submit" class="btn btn-primary py-2">
                            <i class="fas fa-sign-in-alt me-2"></i> Ingresar
                        </button>
                    </div>
                    <a href="{{ route('auth.google') }}" class="btn btn-outline-secondary w-100 mb-3 py-2">
    <i class="fab fa-google me-2"></i> Iniciar sesión con Google
</a>

<div class="position-relative text-center my-3">
    <span class="bg-white px-2 text-muted">O</span>
</div>
                    <div class="text-center pt-2">
                        <p class="mb-0">¿No tienes una cuenta? 
                            <a href="{{ route('register') }}" class="text-link">Regístrate aquí</a>
                        </p>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <footer>
        <p>© 2025 Maderería el Fresno. Todos los derechos reservados.</p>
        <div class="social-links">
            <a href="#" class="social-link" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
            <a href="#" class="social-link" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
            <a href="#" class="social-link" aria-label="WhatsApp"><i class="fab fa-whatsapp"></i></a>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const togglePassword = document.getElementById('togglePassword');
            const passwordInput = document.getElementById('password');
            
            if (togglePassword && passwordInput) {
                togglePassword.addEventListener('click', function() {
                    const icon = this.querySelector('i');
                    
                    if (passwordInput.type === 'password') {
                        passwordInput.type = 'text';
                        icon.classList.replace('fa-eye', 'fa-eye-slash');
                    } else {
                        passwordInput.type = 'password';
                        icon.classList.replace('fa-eye-slash', 'fa-eye');
                    }
                });
            }
        });
    </script>
</body>
</html>