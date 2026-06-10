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
            <div class="brand-logo">
                <i class="fas fa-user-plus"></i>
            </div>
            <p class="brand-name">CanchaMarket</p>
            <p class="brand-tag">Crea tu cuenta gratis</p>
        </div>
 
        {{-- Card --}}
        <div class="auth-card">
 
            {{-- Badges --}}
            <div class="sports-row">
                <div class="sport-badge"><i class="fas fa-futbol"></i> Fútbol</div>
                <div class="sport-badge"><i class="fas fa-basketball-ball"></i> Básquet</div>
                <div class="sport-badge"><i class="fas fa-table-tennis"></i> Pádel</div>
                <div class="sport-badge"><i class="fas fa-volleyball-ball"></i> Vóley</div>
            </div>
 
            <h2 class="auth-title">Crear una cuenta</h2>
            <p class="auth-subtitle mb-3">Únete y reserva canchas en minutos</p>
 
            {{-- Errores --}}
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
            <form method="POST" action="{{ url('/register') }}">
                @csrf
 
                <div class="mb-1">
                    <label for="name" class="form-label">
                        <i class="fas fa-user me-1" style="color:#2ea02e"></i> Nombre completo
                    </label>
                    <div class="input-group-icon">
                        <i class="fas fa-user icon-left"></i>
                        <input
                            type="text"
                            class="form-control"
                            id="name"
                            name="name"
                            value="{{ old('name') }}"
                            placeholder="Tu nombre completo"
                            required
                            autofocus>
                    </div>
                </div>
 
                <div class="mb-1">
                    <label for="email" class="form-label">
                        <i class="fas fa-envelope me-1" style="color:#2ea02e"></i> Correo electrónico
                    </label>
                    <div class="input-group-icon">
                        <i class="fas fa-envelope icon-left"></i>
                        <input
                            type="email"
                            class="form-control"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="tucorreo@email.com"
                            required>
                    </div>
                </div>
 
                <div class="mb-1">
                    <label for="password" class="form-label">
                        <i class="fas fa-lock me-1" style="color:#2ea02e"></i> Contraseña
                    </label>
                    <div class="input-group-icon">
                        <i class="fas fa-lock icon-left"></i>
                        <input
                            type="password"
                            class="form-control"
                            id="password"
                            name="password"
                            placeholder="Mínimo 8 caracteres"
                            required
                            oninput="checkStrength(this.value)">
                    </div>
                    <div class="strength-bar"><div class="strength-fill" id="strength-fill"></div></div>
                    <p class="strength-label" id="strength-label"></p>
                </div>
 
                {{-- Hints de contraseña --}}
                <ul class="pwd-hints list-unstyled" id="pwd-hints">
                    <li class="no" id="hint-len">8 caracteres como mínimo</li>
                    <li class="no" id="hint-upper">Una letra mayúscula</li>
                    <li class="no" id="hint-num">Un número</li>
                </ul>
 
                <div class="mb-1">
                    <label for="password_confirmation" class="form-label">
                        <i class="fas fa-shield-alt me-1" style="color:#2ea02e"></i> Confirmar contraseña
                    </label>
                    <div class="input-group-icon">
                        <i class="fas fa-shield-alt icon-left"></i>
                        <input
                            type="password"
                            class="form-control"
                            id="password_confirmation"
                            name="password_confirmation"
                            placeholder="Repite tu contraseña"
                            required>
                    </div>
                </div>
 
                <div class="mb-3"></div>
 
                <button type="submit" class="btn btn-cancha-green">
                    <i class="fas fa-user-plus me-2"></i> Crear mi cuenta
                </button>
            </form>
 
            <div class="auth-divider">o</div>
 
            <div class="auth-switch">
                ¿Ya tienes cuenta?
                <a href="{{ url('/login') }}">Inicia sesión aquí</a>
            </div>
        </div>
    </div>
</div>
 
@push('scripts')
<script>
function checkStrength(val) {
    const fill   = document.getElementById('strength-fill');
    const label  = document.getElementById('strength-label');
    const hLen   = document.getElementById('hint-len');
    const hUpper = document.getElementById('hint-upper');
    const hNum   = document.getElementById('hint-num');
 
    const hasLen   = val.length >= 8;
    const hasUpper = /[A-Z]/.test(val);
    const hasNum   = /[0-9]/.test(val);
 
    hLen.className   = hasLen   ? 'ok' : 'no';
    hUpper.className = hasUpper ? 'ok' : 'no';
    hNum.className   = hasNum   ? 'ok' : 'no';
 
    const score = [hasLen, hasUpper, hasNum].filter(Boolean).length;
 
    const map = {
        0: { w: '0%',    bg: '#eee',    txt: '' },
        1: { w: '33%',   bg: '#e53935', txt: 'Contraseña débil' },
        2: { w: '66%',   bg: '#fb8c00', txt: 'Contraseña media' },
        3: { w: '100%',  bg: '#43a047', txt: 'Contraseña fuerte ✓' },
    };
 
    fill.style.width      = map[score].w;
    fill.style.background = map[score].bg;
    label.textContent     = map[score].txt;
    label.style.color     = map[score].bg;
}
</script>
@endpush
@endsection