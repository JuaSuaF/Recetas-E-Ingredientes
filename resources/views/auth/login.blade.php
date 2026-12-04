@extends('layouts.app')

@section('content')
<!-- Contenedor general con fondo suave miel/crema -->
<div class="d-flex justify-content-center align-items-center w-100 position-relative" style="min-height: 100vh; background: linear-gradient(135deg, #fcf9f2 0%, #fef3c7 50%, #fef9e7 100%); overflow: hidden;">
    
    <!-- Círculos decorativos sutiles en el fondo -->
    <div style="position: absolute; top: -100px; left: -100px; width: 400px; height: 400px; background: rgba(251, 191, 36, 0.08); border-radius: 50%; filter: blur(60px); pointer-events: none;"></div>
    <div style="position: absolute; bottom: -100px; right: -100px; width: 500px; height: 500px; background: rgba(245, 158, 11, 0.06); border-radius: 50%; filter: blur(80px); pointer-events: none;"></div>

    <!-- Recuadro principal más ancho y espacioso -->
    <div class="container" style="z-index: 2;">
        <div class="row justify-content-center w-100 mx-0">
            <div class="col-md-7 col-lg-5">
                <div class="card shadow-lg border-0 overflow-hidden position-relative" style="min-height: 560px; background: transparent; border-radius: 24px;">
                    
                    <!-- Imagen de fondo visible en todo el recuadro -->
                    <img src="https://images.unsplash.com/photo-1543339308-43e59d6b73a6?q=80&w=800&auto=format&fit=crop" 
                         alt="Fondo Recetas" 
                         class="position-absolute w-100 h-100" 
                         style="top: 0; left: 0; object-fit: cover; z-index: 1;">

                    <!-- Capa cristalina sutil para dar contraste perfecto -->
                    <div class="position-absolute w-100 h-100" 
                         style="top: 0; left: 0; background: rgba(255, 255, 255, 0.38); backdrop-filter: blur(5px); z-index: 2;"></div>

                    <!-- Contenido del formulario con más espacio interior -->
                    <div class="card-body p-4 p-md-5 position-relative" style="z-index: 3;">
                        
                        <!-- Encabezado de texto -->
                        <div class="text-center mb-4">
                            <h2 class="font-weight-bold" style="font-size: 1.9rem; color: #78350f; text-shadow: 0 1px 2px rgba(255,255,255,0.9);">¡Bienvenido de nuevo!</h2>
                            <p class="font-weight-bold mb-0" style="color: #92400e; font-size: 1rem; text-shadow: 0 1px 2px rgba(255,255,255,0.9);">Ingresa a Recetas e Ingredientes</p>
                        </div>

                        <form method="POST" action="{{ route('login') }}">
                            @csrf

                            <!-- Campo de Correo Electrónico Grande y Moderno -->
                            <div class="form-group mb-4">
                                <label for="email" class="form-label font-weight-bold" style="color: #78350f; font-size: 0.95rem;">Correo electrónico</label>
                                <div class="input-group shadow-sm" style="border-radius: 12px; overflow: hidden;">
                                    <span class="input-group-text bg-white border-0 px-3 text-muted" style="font-size: 1.1rem;"><i class="fas fa-envelope"></i></span>
                                    <input id="email" type="email" class="form-control border-0 py-3 @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus placeholder="tucorreo@ejemplo.com" style="font-size: 1rem; background-color: rgba(255, 255, 255, 0.95);">
                                </div>
                                @error('email')
                                    <span class="invalid-feedback d-block bg-white p-2 rounded-2 mt-2 shadow-sm font-weight-bold" role="alert" style="color: #dc3545; font-size: 0.85rem;">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <!-- Campo de Contraseña Grande y Moderno -->
                            <div class="form-group mb-4">
                                <label for="password" class="form-label font-weight-bold" style="color: #78350f; font-size: 0.95rem;">Contraseña</label>
                                <div class="input-group shadow-sm" style="border-radius: 12px; overflow: hidden;">
                                    <span class="input-group-text bg-white border-0 px-3 text-muted" style="font-size: 1.1rem;"><i class="fas fa-lock"></i></span>
                                    <input id="password" type="password" class="form-control border-0 py-3 @error('password') is-invalid @enderror" name="password" required autocomplete="current-password" placeholder="••••••••" style="font-size: 1rem; background-color: rgba(255, 255, 255, 0.95);">
                                </div>
                                @error('password')
                                    <span class="invalid-feedback d-block bg-white p-2 rounded-2 mt-2 shadow-sm font-weight-bold" role="alert" style="color: #dc3545; font-size: 0.85rem;">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <!-- Recordar sesión -->
                            <div class="form-group mb-4 d-flex justify-content-between align-items-center">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }} style="width: 1.1em; height: 1.1em; cursor: pointer;">
                                    <label class="form-check-label font-weight-bold ms-1" style="color: #78350f; font-size: 0.9rem; cursor: pointer;" for="remember">
                                        Recordarme
                                    </label>
                                </div>
                            </div>

                            <!-- Botón de Acceso Robusto y Llamativo -->
                            <div class="form-group mb-0 d-grid">
                                <button type="submit" class="btn btn-block py-3 font-weight-bold text-white shadow-lg" style="background: linear-gradient(45deg, #d97706, #b45309); border: none; border-radius: 12px; font-size: 1.05rem; letter-spacing: 0.5px;">
                                    Ingresar al sistema
                                </button>
                            </div>

                            <!-- Enlace de recuperar contraseña -->
                            @if (Route::has('password.request'))
                                <div class="text-center mt-4">
                                    <a class="text-decoration-none font-weight-bold" style="color: #78350f; font-size: 0.9rem; text-shadow: 0 1px 1px rgba(255,255,255,0.9);" href="{{ route('password.request') }}">
                                        ¿Olvidaste tu contraseña?
                                    </a>
                                </div>
                            @endif
                        </form>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection