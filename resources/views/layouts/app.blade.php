<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>{{ config('app.name', 'CanchaMarket') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700;800;900&family=Poppins:wght@600;700;800&display=swap" rel="stylesheet">
    @yield('styles')
<link rel="stylesheet" href="{{ asset('css/user.b.css') }}">
</head>
<body>
 
    @unless (View::hasSection('is_login'))
    {{-- ── NAV ── --}}
    <nav class="cl-topnav">
        <div class="inner">
            <a class="cl-brand" href="{{ url('/') }}">
                <div class="ball"><i class="fas fa-futbol"></i></div>
                <span>CanchaMarket</span>
            </a>
 
            <ul class="cl-nav-links">
                <li><a href="{{ url('/') }}" class="active"><i class="fas fa-home"></i>Inicio</a></li>
                <li><a href="#"><i class="fas fa-search"></i>Buscar Canchas</a></li>
                <li><a href="#"><i class="fas fa-map-marker-alt"></i>Cerca de Mí</a></li>
                @auth
                    <li><a href="{{ url('/dashboard') }}"><i class="fas fa-calendar-alt"></i>Mis Reservas <span class="nav-badge">2</span></a></li>
                    <li><a href="#"><i class="fas fa-heart"></i>Favoritos</a></li>
                @endauth
                <li><a href="#"><i class="fas fa-question-circle"></i>Ayuda</a></li>
            </ul>
 
            <div class="cl-nav-right">
                @guest
                    <a href="{{ url('/login') }}" class="btn-nav-login"><i class="fas fa-sign-in-alt me-1"></i>Ingresar</a>
                    <a href="{{ url('/register') }}" class="btn-nav-register"><i class="fas fa-user-plus me-1"></i>Registrarse</a>
                @else
                    <div class="cl-user-pill">
                        <div class="av">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</div>
                        {{ explode(' ', auth()->user()->name)[0] }}
                    </div>
                    <form method="POST" action="{{ url('/logout') }}">
                        @csrf
                        <button class="btn-nav-logout" type="submit"><i class="fas fa-sign-out-alt me-1"></i>Salir</button>
                    </form>
                @endguest
                <button class="cl-toggler"><i class="fas fa-bars"></i></button>
            </div>
        </div>
    </nav>
    @endunless
 
    {{-- ── CONTENIDO ── --}}
    @if (View::hasSection('is_login'))
        @yield('content')
    @else
        <main class="cl-main">
            @yield('content')
        </main>
    @endif
 
    {{-- ── FOOTER ── --}}
    @unless (View::hasSection('is_login'))
    <footer class="cl-footer">
        <div class="f-inner">
            <div class="f-top">
                {{-- Columna marca --}}
                <div>
                    <a class="f-brand" href="{{ url('/') }}">
                        <i class="fas fa-futbol" style="color:var(--cl-orange)"></i>
                        CanchaMarket
                    </a>
                    <p class="f-desc">La plataforma más fácil para reservar canchas deportivas en Perú. Encuentra, reserva y juega en minutos.</p>
                    <div class="f-socials mt-3">
                        <a href="#" class="social-btn"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="social-btn"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="social-btn"><i class="fab fa-tiktok"></i></a>
                        <a href="#" class="social-btn"><i class="fab fa-whatsapp"></i></a>
                    </div>
                </div>
 
                {{-- Canchas --}}
                <div>
                    <div class="f-col-title">Explorar</div>
                    <a href="#" class="f-link"><i class="fas fa-futbol"></i>Canchas de Fútbol</a>
                    <a href="#" class="f-link"><i class="fas fa-basketball-ball"></i>Básquet</a>
                    <a href="#" class="f-link"><i class="fas fa-table-tennis"></i>Tenis de Mesa</a>
                    <a href="#" class="f-link"><i class="fas fa-map-marker-alt"></i>Por Zona</a>
                    <a href="#" class="f-link"><i class="fas fa-star"></i>Mejor Valoradas</a>
                </div>
 
                {{-- Cuenta --}}
                <div>
                    <div class="f-col-title">Mi Cuenta</div>
                    <a href="#" class="f-link"><i class="fas fa-calendar-check"></i>Mis Reservas</a>
                    <a href="#" class="f-link"><i class="fas fa-heart"></i>Favoritos</a>
                    <a href="#" class="f-link"><i class="fas fa-user-cog"></i>Mi Perfil</a>
                    <a href="#" class="f-link"><i class="fas fa-history"></i>Historial</a>
                </div>
 
                {{-- Ayuda --}}
                <div>
                    <div class="f-col-title">Ayuda</div>
                    <a href="#" class="f-link"><i class="fab fa-whatsapp"></i>Soporte WhatsApp</a>
                    <a href="#" class="f-link"><i class="fas fa-question-circle"></i>Preguntas Frecuentes</a>
                    <a href="#" class="f-link"><i class="fas fa-store"></i>Publica tu Cancha</a>
                    <a href="#" class="f-link"><i class="fas fa-book"></i>Libro de Reclamaciones</a>
                </div>
            </div>
 
            <div class="f-bottom">
                <div>&copy; {{ date('Y') }} CanchaMarket. Todos los derechos reservados.</div>
                <div>
                    <a href="#">Términos y Condiciones</a>
                    <a href="#">Política de Privacidad</a>
                    <a href="#">Cookies</a>
                </div>
            </div>
        </div>
    </footer>
    @endunless
 
    @stack('scripts')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</body>
</html>