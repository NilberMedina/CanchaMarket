<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>{{ config('app.name', 'CanchaMarket') }} — Panel Dueño</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @yield('styles')
    <style>
        :root {
            --ow-primary:   #2563eb;
            --ow-accent:    #7c3aed;
            --ow-success:   #059669;
            --ow-warning:   #d97706;
            --ow-danger:    #dc2626;
            --ow-muted:     #64748b;
            --sidebar-w:    260px;
        }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #f0f4ff; }
        .brand-icon {
            width: 32px; height: 32px; border-radius: 8px;
            background: linear-gradient(135deg, var(--ow-primary), var(--ow-accent));
        }
        .sidebar-icon {
            width: 30px; height: 30px; border-radius: 8px;
            background: #f1f5f9; flex-shrink: 0;
            transition: background 0.15s;
        }
        .sidebar-link:hover .sidebar-icon,
        .sidebar-link.active .sidebar-icon {
            background: #dbeafe; color: var(--ow-primary);
        }
        .notif-dot {
            position: absolute; top: 4px; right: 6px;
            width: 7px; height: 7px;
            background: var(--ow-danger); border-radius: 50%;
            border: 2px solid #fff;
        }
        .owner-sidebar {
            width: var(--sidebar-w);
            top: 56px; /* altura del navbar */
        }
        @media (max-width: 768px) {
            .owner-sidebar { display: none !important; }
            .topnav-links  { display: none !important; }
        }
    </style>
</head>
<body>

{{-- ── TOP NAV ── --}}
<nav class="navbar bg-white border-bottom fixed-top px-3" style="height:56px;">
    <a class="navbar-brand d-flex align-items-center gap-2 fw-bold text-primary text-decoration-none"
       href="{{ url('/owner') }}">
        <div class="brand-icon d-flex align-items-center justify-content-center text-white"
             style="font-size:.85rem;">
            <i class="fas fa-store"></i>
        </div>
        CanchaMarket
        <span class="badge rounded-pill" style="font-size:.6rem;background:#eff6ff;color:var(--ow-primary);border:1px solid #bfdbfe;">
            SOCIO
        </span>
    </a>

    <div class="vr mx-2 d-none d-md-block"></div>

    {{-- Links centrales --}}
    <ul class="topnav-links nav d-none d-md-flex gap-1 flex-grow-1">
        <li class="nav-item">
            <a class="nav-link active d-flex align-items-center gap-1 rounded-2 px-3 py-1"
               href="{{ url('/owner') }}" style="font-size:.82rem;">
                <i class="fas fa-home"></i> Inicio
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link text-secondary d-flex align-items-center gap-1 rounded-2 px-3 py-1"
               href="#" style="font-size:.82rem;">
                <i class="fas fa-futbol"></i> Mis Canchas
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link text-secondary d-flex align-items-center gap-1 rounded-2 px-3 py-1"
               href="#" style="font-size:.82rem;">
                <i class="fas fa-calendar-alt"></i> Agenda
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link text-secondary d-flex align-items-center gap-1 rounded-2 px-3 py-1"
               href="#" style="font-size:.82rem;">
                <i class="fas fa-money-bill-wave"></i> Ingresos
            </a>
        </li>
        <li class="nav-item position-relative">
            <a class="nav-link text-secondary d-flex align-items-center gap-1 rounded-2 px-3 py-1"
               href="#" style="font-size:.82rem;">
                <i class="fas fa-bell"></i> Avisos
                <span class="notif-dot"></span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link text-secondary d-flex align-items-center gap-1 rounded-2 px-3 py-1"
               href="#" style="font-size:.82rem;">
                <i class="fas fa-headset"></i> Soporte
            </a>
        </li>
    </ul>

    {{-- Derecha: avatar + logout --}}
    <div class="d-flex align-items-center gap-2 ms-auto">
        @auth
        <div class="d-flex align-items-center gap-2 border rounded-3 px-2 py-1 bg-light"
             style="font-size:.8rem;font-weight:600;cursor:pointer;">
            <div class="brand-icon d-flex align-items-center justify-content-center text-white"
                 style="width:28px;height:28px;font-size:.68rem;font-weight:800;">
                {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
            </div>
            {{ auth()->user()->name }}
        </div>
        <form method="POST" action="{{ url('/logout') }}" class="m-0">
            @csrf
            <button type="submit"
                    class="btn btn-sm btn-outline-secondary"
                    style="font-size:.78rem;">
                <i class="fas fa-sign-out-alt me-1"></i>Salir
            </button>
        </form>
        @endauth
    </div>
</nav>

{{-- ── WRAPPER ── --}}
<div class="d-flex" style="margin-top:56px; min-height:calc(100vh - 56px);">

    {{-- ── SIDEBAR ── --}}
    <aside class="owner-sidebar position-fixed start-0 bottom-0 bg-white border-end overflow-y-auto p-3"
           style="width:var(--sidebar-w); z-index:1030;">

        {{-- General --}}
        <div class="mb-4">
            <p class="text-uppercase text-muted fw-semibold px-2 mb-1"
               style="font-size:.62rem;letter-spacing:1.8px;">General</p>

            <a href="{{ url('/owner') }}"
               class="sidebar-link d-flex align-items-center gap-2 rounded-3 px-2 py-2 text-decoration-none mb-1
                      {{ request()->is('owner') ? 'active fw-bold text-primary bg-primary bg-opacity-10' : 'text-secondary' }}"
               style="font-size:.83rem;">
                <span class="sidebar-icon d-flex align-items-center justify-content-center"
                      style="font-size:.8rem;"><i class="fas fa-th-large"></i></span>
                Panel Principal
            </a>

            <a href="{{ url('/owner/estadisticas') }}"
               class="sidebar-link d-flex align-items-center gap-2 rounded-3 px-2 py-2 text-decoration-none mb-1
                      {{ request()->is('owner/estadisticas*') ? 'active fw-bold text-primary bg-primary bg-opacity-10' : 'text-secondary' }}"
               style="font-size:.83rem;">
                <span class="sidebar-icon d-flex align-items-center justify-content-center"
                      style="font-size:.8rem;"><i class="fas fa-chart-pie"></i></span>
                Estadísticas
            </a>

            <a href="{{ url('/owner/notificaciones') }}"
               class="sidebar-link d-flex align-items-center gap-2 rounded-3 px-2 py-2 text-decoration-none mb-1
                      {{ request()->is('owner/notificaciones*') ? 'active fw-bold text-primary bg-primary bg-opacity-10' : 'text-secondary' }}"
               style="font-size:.83rem;">
                <span class="sidebar-icon d-flex align-items-center justify-content-center"
                      style="font-size:.8rem;"><i class="fas fa-bell"></i></span>
                Notificaciones
                <span class="badge rounded-pill ms-auto" style="background:var(--ow-warning);font-size:.62rem;">2</span>
            </a>
        </div>

        {{-- Mis Instalaciones --}}
        <div class="mb-4">
            <p class="text-uppercase text-muted fw-semibold px-2 mb-1"
               style="font-size:.62rem;letter-spacing:1.8px;">Mis Instalaciones</p>

            <a href="{{ url('/owner/canchas') }}"
               class="sidebar-link d-flex align-items-center gap-2 rounded-3 px-2 py-2 text-decoration-none mb-1
                      {{ request()->is('owner/canchas*') ? 'active fw-bold text-primary bg-primary bg-opacity-10' : 'text-secondary' }}"
               style="font-size:.83rem;">
                <span class="sidebar-icon d-flex align-items-center justify-content-center"
                      style="font-size:.8rem;"><i class="fas fa-futbol"></i></span>
                Mis Canchas
                <span class="badge rounded-pill ms-auto" style="background:var(--ow-success);font-size:.62rem;">4</span>
            </a>

            <a href="{{ url('/owner/canchas/create') }}"
               class="sidebar-link d-flex align-items-center gap-2 rounded-3 px-2 py-2 text-decoration-none mb-1
                      {{ request()->is('owner/canchas/create*') ? 'active fw-bold text-primary bg-primary bg-opacity-10' : 'text-secondary' }}"
               style="font-size:.83rem;">
                <span class="sidebar-icon d-flex align-items-center justify-content-center"
                      style="font-size:.8rem;"><i class="fas fa-plus-circle"></i></span>
                Agregar Cancha
            </a>

            <a href="{{ url('/owner/galeria') }}"
               class="sidebar-link d-flex align-items-center gap-2 rounded-3 px-2 py-2 text-decoration-none mb-1
                      {{ request()->is('owner/galeria*') ? 'active fw-bold text-primary bg-primary bg-opacity-10' : 'text-secondary' }}"
               style="font-size:.83rem;">
                <span class="sidebar-icon d-flex align-items-center justify-content-center"
                      style="font-size:.8rem;"><i class="fas fa-image"></i></span>
                Galería de Fotos
            </a>

            <a href="{{ url('/owner/ubicacion') }}"
               class="sidebar-link d-flex align-items-center gap-2 rounded-3 px-2 py-2 text-decoration-none mb-1
                      {{ request()->is('owner/ubicacion*') ? 'active fw-bold text-primary bg-primary bg-opacity-10' : 'text-secondary' }}"
               style="font-size:.83rem;">
                <span class="sidebar-icon d-flex align-items-center justify-content-center"
                      style="font-size:.8rem;"><i class="fas fa-map-marker-alt"></i></span>
                Ubicación y Mapa
            </a>
        </div>

        {{-- Reservas --}}
        <div class="mb-4">
            <p class="text-uppercase text-muted fw-semibold px-2 mb-1"
               style="font-size:.62rem;letter-spacing:1.8px;">Reservas</p>

            <a href="{{ url('/owner/reservas') }}"
               class="sidebar-link d-flex align-items-center gap-2 rounded-3 px-2 py-2 text-decoration-none mb-1
                      {{ request()->is('owner/reservas*') ? 'active fw-bold text-primary bg-primary bg-opacity-10' : 'text-secondary' }}"
               style="font-size:.83rem;">
                <span class="sidebar-icon d-flex align-items-center justify-content-center"
                      style="font-size:.8rem;"><i class="fas fa-calendar-check"></i></span>
                Reservas Activas
            </a>

            <a href="{{ url('/owner/agenda') }}"
               class="sidebar-link d-flex align-items-center gap-2 rounded-3 px-2 py-2 text-decoration-none mb-1
                      {{ request()->is('owner/agenda*') ? 'active fw-bold text-primary bg-primary bg-opacity-10' : 'text-secondary' }}"
               style="font-size:.83rem;">
                <span class="sidebar-icon d-flex align-items-center justify-content-center"
                      style="font-size:.8rem;"><i class="fas fa-calendar-alt"></i></span>
                Agenda Semanal
            </a>

            <a href="{{ url('/owner/historial') }}"
               class="sidebar-link d-flex align-items-center gap-2 rounded-3 px-2 py-2 text-decoration-none mb-1
                      {{ request()->is('owner/historial*') ? 'active fw-bold text-primary bg-primary bg-opacity-10' : 'text-secondary' }}"
               style="font-size:.83rem;">
                <span class="sidebar-icon d-flex align-items-center justify-content-center"
                      style="font-size:.8rem;"><i class="fas fa-history"></i></span>
                Historial
            </a>

            <a href="{{ url('/owner/horarios') }}"
               class="sidebar-link d-flex align-items-center gap-2 rounded-3 px-2 py-2 text-decoration-none mb-1
                      {{ request()->is('owner/horarios*') ? 'active fw-bold text-primary bg-primary bg-opacity-10' : 'text-secondary' }}"
               style="font-size:.83rem;">
                <span class="sidebar-icon d-flex align-items-center justify-content-center"
                      style="font-size:.8rem;"><i class="fas fa-clock"></i></span>
                Horarios y Turnos
            </a>
        </div>

        {{-- Finanzas --}}
        <div class="mb-4">
            <p class="text-uppercase text-muted fw-semibold px-2 mb-1"
               style="font-size:.62rem;letter-spacing:1.8px;">Finanzas</p>

            <a href="{{ url('/owner/ingresos') }}"
               class="sidebar-link d-flex align-items-center gap-2 rounded-3 px-2 py-2 text-decoration-none mb-1
                      {{ request()->is('owner/ingresos*') ? 'active fw-bold text-primary bg-primary bg-opacity-10' : 'text-secondary' }}"
               style="font-size:.83rem;">
                <span class="sidebar-icon d-flex align-items-center justify-content-center"
                      style="font-size:.8rem;"><i class="fas fa-dollar-sign"></i></span>
                Mis Ingresos
            </a>

            <a href="{{ url('/owner/comisiones') }}"
               class="sidebar-link d-flex align-items-center gap-2 rounded-3 px-2 py-2 text-decoration-none mb-1
                      {{ request()->is('owner/comisiones*') ? 'active fw-bold text-primary bg-primary bg-opacity-10' : 'text-secondary' }}"
               style="font-size:.83rem;">
                <span class="sidebar-icon d-flex align-items-center justify-content-center"
                      style="font-size:.8rem;"><i class="fas fa-percentage"></i></span>
                Comisiones
            </a>

            <a href="{{ url('/owner/facturacion') }}"
               class="sidebar-link d-flex align-items-center gap-2 rounded-3 px-2 py-2 text-decoration-none mb-1
                      {{ request()->is('owner/facturacion*') ? 'active fw-bold text-primary bg-primary bg-opacity-10' : 'text-secondary' }}"
               style="font-size:.83rem;">
                <span class="sidebar-icon d-flex align-items-center justify-content-center"
                      style="font-size:.8rem;"><i class="fas fa-file-invoice-dollar"></i></span>
                Facturación
            </a>
        </div>

        {{-- Mi Negocio --}}
        <div class="mb-4">
            <p class="text-uppercase text-muted fw-semibold px-2 mb-1"
               style="font-size:.62rem;letter-spacing:1.8px;">Mi Negocio</p>

            <a href="{{ url('/owner/resenas') }}"
               class="sidebar-link d-flex align-items-center gap-2 rounded-3 px-2 py-2 text-decoration-none mb-1
                      {{ request()->is('owner/resenas*') ? 'active fw-bold text-primary bg-primary bg-opacity-10' : 'text-secondary' }}"
               style="font-size:.83rem;">
                <span class="sidebar-icon d-flex align-items-center justify-content-center"
                      style="font-size:.8rem;"><i class="fas fa-star"></i></span>
                Reseñas
            </a>

            <a href="{{ url('/owner/tarifas') }}"
               class="sidebar-link d-flex align-items-center gap-2 rounded-3 px-2 py-2 text-decoration-none mb-1
                      {{ request()->is('owner/tarifas*') ? 'active fw-bold text-primary bg-primary bg-opacity-10' : 'text-secondary' }}"
               style="font-size:.83rem;">
                <span class="sidebar-icon d-flex align-items-center justify-content-center"
                      style="font-size:.8rem;"><i class="fas fa-tags"></i></span>
                Tarifas y Precios
            </a>

            <a href="{{ url('/owner/configuracion') }}"
               class="sidebar-link d-flex align-items-center gap-2 rounded-3 px-2 py-2 text-decoration-none mb-1
                      {{ request()->is('owner/configuracion*') ? 'active fw-bold text-primary bg-primary bg-opacity-10' : 'text-secondary' }}"
               style="font-size:.83rem;">
                <span class="sidebar-icon d-flex align-items-center justify-content-center"
                      style="font-size:.8rem;"><i class="fas fa-cog"></i></span>
                Configuración
            </a>
        </div>
    </aside>

    {{-- ── MAIN ── --}}
    <main class="flex-grow-1 p-4" style="margin-left:var(--sidebar-w);">
        @yield('content')
    </main>
</div>

{{-- ── FOOTER ── --}}
<footer class="d-flex align-items-center justify-content-between bg-white border-top px-4 py-2"
        style="margin-left:var(--sidebar-w); font-size:.73rem; color:var(--ow-muted);">
    <div class="d-flex align-items-center gap-2">
        <strong style="color:var(--ow-primary)">CanchaMarket</strong>
        <span class="badge bg-light border text-muted" style="font-size:.65rem;">v1.0.2</span>
    </div>
    <div class="d-flex gap-3">
        <a href="#" class="text-muted text-decoration-none"><i class="fas fa-book me-1"></i>Manual del Socio</a>
        <a href="#" class="text-muted text-decoration-none"><i class="fab fa-whatsapp me-1"></i>Soporte Comercial</a>
        <a href="#" class="text-muted text-decoration-none"><i class="fas fa-shield-alt me-1"></i>Privacidad</a>
    </div>
    <div>&copy; {{ date('Y') }} CanchaMarket. Panel de Socios.</div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>