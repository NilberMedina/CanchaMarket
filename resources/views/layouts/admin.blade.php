<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>{{ config('app.name', 'CanchaMarket') }} — Control Central</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Space+Mono:wght@400;700&family=Syne:wght@600;800&display=swap" rel="stylesheet">
    @yield('styles')
 
    <link rel="stylesheet" href="{{ asset('css/admin.b.css') }}" />
</head>
<body>
 
    {{-- ── TOP NAV ── --}}
    <nav class="admin-topnav">
        <a class="brand" href="{{ url('/admin') }}">
            <i class="fas fa-shield-alt"></i>
            CanchaMarket
            <span class="badge-ctrl">CTRL</span>
        </a>
        <div class="divider"></div>
        <ul class="topnav-links">
            <li><a href="{{ url('/admin') }}" class="active"><i class="fas fa-th-large icon"></i>Panel</a></li>
            <li><a href="#"><i class="fas fa-users icon"></i>Usuarios</a></li>
            <li><a href="#"><i class="fas fa-futbol icon"></i>Canchas</a></li>
            <li><a href="#"><i class="fas fa-calendar-check icon"></i>Reservas</a></li>
            <li>
                <a href="#">
                    <i class="fas fa-bell icon"></i>Alertas
                    <span class="alert-dot"></span>
                </a>
            </li>
            <li><a href="#"><i class="fas fa-chart-line icon"></i>Reportes</a></li>
            <li><a href="#"><i class="fas fa-cogs icon"></i>Sistema</a></li>
        </ul>
        <div class="topnav-right">
            <div class="status-pill">Sistema Operativo</div>
            @auth
            <div class="user-chip">
                <div class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</div>
                <span>{{ auth()->user()->name }}</span>
            </div>
            <form method="POST" action="{{ url('/logout') }}">
                @csrf
                <button class="btn-logout" type="submit"><i class="fas fa-sign-out-alt me-1"></i>Salir</button>
            </form>
            @endauth
        </div>
    </nav>
 
    <div class="admin-wrapper">
        {{-- ── SIDEBAR ── --}}
        <aside class="admin-sidebar">
            <div class="sidebar-section">
                <div class="sidebar-label">Principal</div>
                <a href="{{ url('/admin') }}" class="sidebar-link active">
                    <span class="icon"><i class="fas fa-th-large"></i></span>Dashboard
                </a>
                <a href="#" class="sidebar-link">
                    <span class="icon"><i class="fas fa-chart-bar"></i></span>Estadísticas
                </a>
                <a href="#" class="sidebar-link">
                    <span class="icon"><i class="fas fa-bell"></i></span>Notificaciones
                    <span class="sidebar-badge">3</span>
                </a>
            </div>
            <div class="sidebar-section">
                <div class="sidebar-label">Gestión</div>
                <a href="#" class="sidebar-link">
                    <span class="icon"><i class="fas fa-users"></i></span>Usuarios
                </a>
                <a href="#" class="sidebar-link">
                    <span class="icon"><i class="fas fa-user-tie"></i></span>Dueños / Socios
                </a>
                <a href="#" class="sidebar-link">
                    <span class="icon"><i class="fas fa-futbol"></i></span>Canchas
                </a>
                <a href="#" class="sidebar-link">
                    <span class="icon"><i class="fas fa-calendar-alt"></i></span>Reservas
                </a>
                <a href="#" class="sidebar-link">
                    <span class="icon"><i class="fas fa-tags"></i></span>Tarifas y Precios
                </a>
            </div>
            <div class="sidebar-section">
                <div class="sidebar-label">Finanzas</div>
                <a href="#" class="sidebar-link">
                    <span class="icon"><i class="fas fa-dollar-sign"></i></span>Ingresos
                </a>
                <a href="#" class="sidebar-link">
                    <span class="icon"><i class="fas fa-percentage"></i></span>Comisiones
                </a>
                <a href="#" class="sidebar-link">
                    <span class="icon"><i class="fas fa-file-invoice"></i></span>Facturas
                </a>
            </div>
            <div class="sidebar-section">
                <div class="sidebar-label">Seguridad & Sistema</div>
                <a href="#" class="sidebar-link">
                    <span class="icon"><i class="fas fa-history"></i></span>Logs de Actividad
                </a>
                <a href="#" class="sidebar-link">
                    <span class="icon"><i class="fas fa-shield-alt"></i></span>Auditoría
                </a>
                <a href="#" class="sidebar-link">
                    <span class="icon"><i class="fas fa-database"></i></span>Respaldos
                </a>
                <a href="#" class="sidebar-link">
                    <span class="icon"><i class="fas fa-sliders-h"></i></span>Configuración
                </a>
            </div>
        </aside>
 
        {{-- ── CONTENIDO ── --}}
        <main class="admin-main">
            @yield('content')
        </main>
    </div>
 
    {{-- ── FOOTER ── --}}
    <footer class="admin-footer">
        <div>
            <strong style="color: var(--cm-accent)">CanchaMarket</strong>
            <span class="ms-2" style="background:var(--cm-border);padding:1px 8px;border-radius:3px;font-size:0.65rem">v1.0.2</span>
        </div>
        <div>
            <a href="#" class="me-3"><i class="fas fa-code-branch me-1"></i>Logs</a>
            <a href="#" class="me-3"><i class="fas fa-database me-1"></i>Backup</a>
            <a href="#"><i class="fas fa-shield-alt me-1"></i>Privacidad</a>
        </div>
        <div>&copy; {{ date('Y') }} CanchaMarket. Control Total.</div>
    </footer>
 
    @stack('scripts')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</body>
</html>