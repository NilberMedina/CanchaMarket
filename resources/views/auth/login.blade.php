@extends('layouts.app')
 
@section('is_login', true)
@section('styles')
<link rel="stylesheet" href="{{ asset('css/auth.css') }}">
@endsection
 
@section('content')
<div class="auth-bg">
    <div class="field-lines"></div>
    <div class="field-circle"></div>
 
    <div class="container-fluid">
        {{-- Marca --}}
        <div class="brand-wrap">
            <div class="brand-logo" style="background: linear-gradient(135deg, #e65c00, #ff6b00);">
                <i class="fas fa-futbol"></i>
            </div>
            <p class="brand-name">CanchaMarket</p>
            <p class="brand-tag">Reserva tu cancha al instante</p>
        </div>
 
        {{-- Card --}}
        <div class="auth-card">
 
            {{-- Badges --}}
            <div class="sports-row">
                <div class="sport-badge"><i class="fas fa-futbol" style="color:#ff6b00"></i> Fútbol</div>
                <div class="sport-badge"><i class="fas fa-basketball-ball" style="color:#ff6b00"></i> Básquet</div>
                <div class="sport-badge"><i class="fas fa-table-tennis" style="color:#ff6b00"></i> Pádel</div>
                <div class="sport-badge"><i class="fas fa-volleyball-ball" style="color:#ff6b00"></i> Vóley</div>
            </div>
 
            <h2 class="auth-title">¡Bienvenido de vuelta!</h2>
            <p class="auth-subtitle mb-3">Ingresa para reservar tu cancha favorita</p>
 
 
            {{-- Errores de Validación de Bootstrap --}}
            @if ($errors->any())
                <div class="alert alert-danger rounded-3 py-2 px-3 mb-3">
                    <i class="fas fa-exclamation-circle me-1"></i>
                    <ul class="mb-0 ps-3">
                        @foreach ($errors->all() as $error)
                            <li style="font-size:.82rem">{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
 
            {{-- Formulario --}}
            <form method="POST" action="{{ url('/login') }}">
                @csrf
 
                <div class="mb-2">
                    <label for="email" class="form-label">
                        <i class="fas fa-envelope me-1" style="color:#ff6b00"></i> Correo electrónico
                    </label>
                    <div class="input-group-icon">
                        <i class="fas fa-envelope icon-left" style="color:#ff6b00"></i>
                        <input
                            type="email"
                            class="form-control"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="tucorreo@email.com"
                            required
                            autofocus>
                    </div>
                </div>
 
                <div class="mb-2">
                    <label for="password" class="form-label">
                        <i class="fas fa-lock me-1" style="color:#ff6b00"></i> Contraseña
                    </label>
                    <div class="input-group-icon">
                        <i class="fas fa-lock icon-left" style="color:#ff6b00"></i>
                        <input
                            type="password"
                            class="form-control"
                            id="password"
                            name="password"
                            placeholder="••••••••"
                            required>
                    </div>
                </div>
 
                {{-- Checkbox optimizado con Bootstrap --}}
                <div class="form-check mb-3 mt-2 ms-1">
                    <input type="checkbox" class="form-check-input" id="remember" name="remember" style="accent-color:#ff6b00">
                    <label class="form-check-label" for="remember" style="font-size:.82rem; color:#666; user-select: none;">
                        Recordarme en este dispositivo
                    </label>
                </div>
 
                <button type="submit" class="btn btn-cancha">
                    <i class="fas fa-sign-in-alt me-2"></i> Entrar al campo
                </button>
            </form>
 
            <div class="auth-divider">o</div>
 
            <div class="auth-switch">
                ¿Primera vez aquí?
                <a href="{{ url('/register') }}">Regístrate </a>
            </div>
        </div>
    </div>
</div>
@endsection