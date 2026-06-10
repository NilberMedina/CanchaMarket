@extends('layouts.owner')
 
@section('content')
<link rel="stylesheet" href="{{ asset('css/owner.css') }}">
{{-- HEADER --}}
<div class="page-header">
    <div>
        <div class="greeting">
            Hola, <span>{{ auth()->user()->name }}</span> 👋
        </div>
        <div class="greeting-sub">
            Aquí está el resumen de tu negocio hoy — {{ now()->format('d \d\e F, Y') }}
        </div>
    </div>
    <div class="header-actions">
        <a href="#" class="btn-owner-outline"><i class="fas fa-download"></i>Exportar</a>
        <a href="#" class="btn-owner-primary"><i class="fas fa-plus"></i>Nueva Cancha</a>
    </div>
</div>
 
{{-- BANNER BIENVENIDA --}}
<div class="welcome-banner">
    <div class="left">
        <h4><i class="fas fa-rocket me-2"></i>¡Tu negocio va viento en popa esta semana!</h4>
        <p>Tienes 4 canchas activas y 12 reservas confirmadas para hoy. Sigue así, estás entre los mejores socios.</p>
    </div>
    <a href="#" class="banner-btn"><i class="fas fa-chart-line me-1"></i>Ver reporte completo</a>
</div>
 
{{-- KPI CARDS --}}
<div class="kpi-grid">
    <div class="kpi-card">
        <div class="kpi-icon-box" style="background:#dbeafe;color:var(--ow-primary)">
            <i class="fas fa-calendar-check"></i>
        </div>
        <div class="kpi-label">Reservas Hoy</div>
        <div class="kpi-value">12</div>
        <div class="kpi-change up"><i class="fas fa-arrow-up"></i> +3 vs ayer</div>
    </div>
 
    <div class="kpi-card">
        <div class="kpi-icon-box" style="background:#dcfce7;color:var(--ow-success)">
            <i class="fas fa-dollar-sign"></i>
        </div>
        <div class="kpi-label">Ingresos Hoy</div>
        <div class="kpi-value">S/840</div>
        <div class="kpi-change up"><i class="fas fa-arrow-up"></i> +18% vs ayer</div>
    </div>
 
    <div class="kpi-card">
        <div class="kpi-icon-box" style="background:#ede9fe;color:var(--ow-accent)">
            <i class="fas fa-futbol"></i>
        </div>
        <div class="kpi-label">Canchas Activas</div>
        <div class="kpi-value">4</div>
        <div class="kpi-change flat"><i class="fas fa-minus"></i> Sin cambios</div>
    </div>
 
    <div class="kpi-card">
        <div class="kpi-icon-box" style="background:#fef3c7;color:var(--ow-warning)">
            <i class="fas fa-star"></i>
        </div>
        <div class="kpi-label">Valoración Media</div>
        <div class="kpi-value">4.8</div>
        <div class="kpi-change up"><i class="fas fa-arrow-up"></i> +0.2 este mes</div>
    </div>
 
    <div class="kpi-card">
        <div class="kpi-icon-box" style="background:#fee2e2;color:var(--ow-danger)">
            <i class="fas fa-times-circle"></i>
        </div>
        <div class="kpi-label">Cancelaciones</div>
        <div class="kpi-value">1</div>
        <div class="kpi-change down"><i class="fas fa-arrow-up"></i> +1 vs ayer</div>
    </div>
</div>
 
{{-- FILA PRINCIPAL --}}
<div class="row g-3">
 
    {{-- AGENDA HOY --}}
    <div class="col-lg-7">
        <div class="panel">
            <div class="panel-header">
                <div class="panel-title">
                    <div class="title-icon"><i class="fas fa-calendar-day"></i></div>
                    Agenda de Hoy
                </div>
                <a href="#" class="panel-action">Ver semana <i class="fas fa-arrow-right ms-1"></i></a>
            </div>
            <div class="reserva-item">
                <div class="hora-box">
                    <span class="hora">08:00</span>
                    <span class="turno">1 hr</span>
                </div>
                <div class="reserva-info">
                    <div class="reserva-nombre">Rodrigo Apaza</div>
                    <div class="reserva-detalle"><i class="fas fa-futbol me-1"></i>Cancha 1 — Grass Sintético</div>
                </div>
                <span class="status-pill pill-confirmed">Confirmado</span>
                <div class="reserva-monto">S/80</div>
            </div>
            <div class="reserva-item">
                <div class="hora-box">
                    <span class="hora">10:00</span>
                    <span class="turno">2 hrs</span>
                </div>
                <div class="reserva-info">
                    <div class="reserva-nombre">Club Deportivo Sur</div>
                    <div class="reserva-detalle"><i class="fas fa-futbol me-1"></i>Cancha 3 — Losa</div>
                </div>
                <span class="status-pill pill-confirmed">Confirmado</span>
                <div class="reserva-monto">S/140</div>
            </div>
            <div class="reserva-item">
                <div class="hora-box">
                    <span class="hora">13:00</span>
                    <span class="turno">1 hr</span>
                </div>
                <div class="reserva-info">
                    <div class="reserva-nombre">Luis Condori</div>
                    <div class="reserva-detalle"><i class="fas fa-futbol me-1"></i>Cancha 2 — Grass Natural</div>
                </div>
                <span class="status-pill pill-pending">Pendiente</span>
                <div class="reserva-monto">S/90</div>
            </div>
            <div class="reserva-item">
                <div class="hora-box">
                    <span class="hora">16:00</span>
                    <span class="turno">1 hr</span>
                </div>
                <div class="reserva-info">
                    <div class="reserva-nombre">Grupo Amigos FC</div>
                    <div class="reserva-detalle"><i class="fas fa-futbol me-1"></i>Cancha 1 — Grass Sintético</div>
                </div>
                <span class="status-pill pill-confirmed">Confirmado</span>
                <div class="reserva-monto">S/80</div>
            </div>
            <div class="reserva-item">
                <div class="hora-box">
                    <span class="hora">19:00</span>
                    <span class="turno">1 hr</span>
                </div>
                <div class="reserva-info">
                    <div class="reserva-nombre">Marco Huanca</div>
                    <div class="reserva-detalle"><i class="fas fa-futbol me-1"></i>Cancha 4 — Indoor</div>
                </div>
                <span class="status-pill pill-cancelled">Cancelado</span>
                <div class="reserva-monto" style="color:var(--ow-muted);text-decoration:line-through">S/70</div>
            </div>
        </div>
    </div>
 
    {{-- COLUMNA DERECHA --}}
    <div class="col-lg-5">
 
        {{-- MIS CANCHAS --}}
        <div class="panel mb-3">
            <div class="panel-header">
                <div class="panel-title">
                    <div class="title-icon"><i class="fas fa-futbol"></i></div>
                    Mis Canchas
                </div>
                <a href="#" class="panel-action">Gestionar <i class="fas fa-arrow-right ms-1"></i></a>
            </div>
            <div class="cancha-card">
                <div class="cancha-thumb">⚽</div>
                <div>
                    <div class="cancha-name">Cancha 1</div>
                    <div class="cancha-meta">Grass Sintético · 7 vs 7</div>
                </div>
                <div class="cancha-ocupacion">
                    <div class="ocupacion-pct">85%</div>
                    <div class="ocupacion-bar"><div class="ocupacion-fill" style="width:85%"></div></div>
                </div>
            </div>
            <div class="cancha-card">
                <div class="cancha-thumb">🌿</div>
                <div>
                    <div class="cancha-name">Cancha 2</div>
                    <div class="cancha-meta">Grass Natural · 11 vs 11</div>
                </div>
                <div class="cancha-ocupacion">
                    <div class="ocupacion-pct">60%</div>
                    <div class="ocupacion-bar"><div class="ocupacion-fill" style="width:60%;background:var(--ow-warning)"></div></div>
                </div>
            </div>
            <div class="cancha-card">
                <div class="cancha-thumb">🏟️</div>
                <div>
                    <div class="cancha-name">Cancha 3</div>
                    <div class="cancha-meta">Losa · 5 vs 5</div>
                </div>
                <div class="cancha-ocupacion">
                    <div class="ocupacion-pct">92%</div>
                    <div class="ocupacion-bar"><div class="ocupacion-fill" style="width:92%;background:var(--ow-success)"></div></div>
                </div>
            </div>
            <div class="cancha-card">
                <div class="cancha-thumb">🏠</div>
                <div>
                    <div class="cancha-name">Cancha 4</div>
                    <div class="cancha-meta">Indoor · Fútbol Sala</div>
                </div>
                <div class="cancha-ocupacion">
                    <div class="ocupacion-pct">40%</div>
                    <div class="ocupacion-bar"><div class="ocupacion-fill" style="width:40%;background:var(--ow-danger)"></div></div>
                </div>
            </div>
        </div>
 
        {{-- ACCIONES RAPIDAS --}}
        <div class="panel mb-3">
            <div class="panel-header">
                <div class="panel-title">
                    <div class="title-icon"><i class="fas fa-bolt"></i></div>
                    Acciones Rápidas
                </div>
            </div>
            <div class="quick-grid">
                <a href="#" class="quick-item"><i class="fas fa-calendar-plus"></i>Nueva Reserva</a>
                <a href="#" class="quick-item"><i class="fas fa-edit"></i>Editar Horarios</a>
                <a href="#" class="quick-item"><i class="fas fa-tags"></i>Cambiar Tarifas</a>
                <a href="#" class="quick-item"><i class="fas fa-image"></i>Subir Fotos</a>
                <a href="#" class="quick-item"><i class="fas fa-file-export"></i>Reporte PDF</a>
                <a href="#" class="quick-item"><i class="fab fa-whatsapp"></i>Soporte</a>
            </div>
        </div>
 
    </div>
 
    {{-- INGRESOS SEMANA --}}
    <div class="col-lg-7">
        <div class="panel">
            <div class="panel-header">
                <div class="panel-title">
                    <div class="title-icon"><i class="fas fa-chart-bar"></i></div>
                    Ingresos esta Semana
                </div>
                <span style="font-size:0.72rem;color:var(--ow-muted);font-weight:600">Total: <strong style="color:var(--ow-success)">S/4,280</strong></span>
            </div>
            <div class="chart-bars">
                <div class="bar-col">
                    <div class="bar-val">S/480</div>
                    <div class="bar-fill" style="height:55%"></div>
                    <div class="bar-label">Lun</div>
                </div>
                <div class="bar-col">
                    <div class="bar-val">S/620</div>
                    <div class="bar-fill" style="height:70%"></div>
                    <div class="bar-label">Mar</div>
                </div>
                <div class="bar-col">
                    <div class="bar-val">S/390</div>
                    <div class="bar-fill" style="height:45%"></div>
                    <div class="bar-label">Mié</div>
                </div>
                <div class="bar-col">
                    <div class="bar-val">S/710</div>
                    <div class="bar-fill" style="height:82%"></div>
                    <div class="bar-label">Jue</div>
                </div>
                <div class="bar-col">
                    <div class="bar-val">S/840</div>
                    <div class="bar-fill today" style="height:97%"></div>
                    <div class="bar-label" style="color:var(--ow-accent);font-weight:700">Hoy</div>
                </div>
                <div class="bar-col">
                    <div class="bar-val" style="color:var(--ow-muted)">—</div>
                    <div class="bar-fill" style="height:4%;opacity:0.2"></div>
                    <div class="bar-label">Sáb</div>
                </div>
                <div class="bar-col">
                    <div class="bar-val" style="color:var(--ow-muted)">—</div>
                    <div class="bar-fill" style="height:4%;opacity:0.2"></div>
                    <div class="bar-label">Dom</div>
                </div>
            </div>
        </div>
    </div>
 
    {{-- ÚLTIMAS RESEÑAS --}}
    <div class="col-lg-5">
        <div class="panel">
            <div class="panel-header">
                <div class="panel-title">
                    <div class="title-icon"><i class="fas fa-star"></i></div>
                    Últimas Reseñas
                </div>
                <a href="#" class="panel-action">Ver todas <i class="fas fa-arrow-right ms-1"></i></a>
            </div>
            <div class="resena-item">
                <div class="resena-header">
                    <div class="resena-user">Rodrigo A.</div>
                    <div class="stars">★★★★★ <span style="color:var(--ow-muted);font-size:0.65rem">5.0</span></div>
                </div>
                <div class="resena-text">Excelente cancha, muy bien mantenida y puntual con los horarios. ¡Volvemos la próxima semana!</div>
            </div>
            <div class="resena-item">
                <div class="resena-header">
                    <div class="resena-user">María T.</div>
                    <div class="stars">★★★★<span style="color:#e2e8f0">★</span> <span style="color:var(--ow-muted);font-size:0.65rem">4.0</span></div>
                </div>
                <div class="resena-text">Muy buena atención. El grass estaba un poco desgastado en un sector, pero en general muy recomendable.</div>
            </div>
            <div class="resena-item">
                <div class="resena-header">
                    <div class="resena-user">Club Sur FC</div>
                    <div class="stars">★★★★★ <span style="color:var(--ow-muted);font-size:0.65rem">5.0</span></div>
                </div>
                <div class="resena-text">Instalaciones de primera. El vestuario limpio y la iluminación nocturna es perfecta. 100% recomendado.</div>
            </div>
        </div>
    </div>
 
</div>
@endsection