@extends('layouts.app')
 
@section('content')
<link rel="stylesheet" href="{{ asset('css/user.css') }}"> 
{{-- HERO --}}
<div class="dash-hero">
    <div>
        <h2>¡Hola, <span>{{ explode(' ', auth()->user()->name)[0] }}</span>! 👋</h2>
        <p>¿Listo para jugar hoy? Encuentra tu cancha ideal y reserva en segundos.</p>
    </div>
    <a href="#" class="hero-btn"><i class="fas fa-search"></i>Buscar Canchas</a>
</div>
 
{{-- STATS --}}
<div class="stats-row">
    <div class="stat-card">
        <div class="stat-icon" style="background:#dcfce7;color:var(--cl-green)"><i class="fas fa-calendar-check"></i></div>
        <div>
            <div class="stat-label">Reservas Activas</div>
            <div class="stat-value">2</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:#fef3c7;color:#d97706"><i class="fas fa-history"></i></div>
        <div>
            <div class="stat-label">Total Jugadas</div>
            <div class="stat-value">18</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:#ede9fe;color:#7c3aed"><i class="fas fa-heart"></i></div>
        <div>
            <div class="stat-label">Favoritos</div>
            <div class="stat-value">5</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:#fff7ed;color:var(--cl-orange)"><i class="fas fa-star"></i></div>
        <div>
            <div class="stat-label">Reseñas Dadas</div>
            <div class="stat-value">7</div>
        </div>
    </div>
</div>
 
<div class="row g-3">
 
    {{-- RESERVAS + CANCHAS --}}
    <div class="col-lg-8">
 
        {{-- PROMO --}}
        <div class="promo-banner">
            <div class="promo-icon">🎉</div>
            <div>
                <div class="promo-text">¡Reserva antes de las 10am y obtén 10% de descuento!</div>
                <div class="promo-sub">Válido de lunes a viernes en canchas seleccionadas.</div>
            </div>
            <a href="#" class="promo-btn">Ver oferta</a>
        </div>
 
        {{-- MIS RESERVAS --}}
        <div class="panel">
            <div class="panel-header">
                <div class="panel-title"><i class="fas fa-calendar-alt"></i> Mis Próximas Reservas</div>
                <a href="#" class="panel-link">Ver historial <i class="fas fa-arrow-right ms-1"></i></a>
            </div>
            <div class="reserva-row">
                <div class="res-date">
                    <span class="day">08</span>
                    <span class="month">Jun</span>
                </div>
                <div class="res-info">
                    <div class="res-nombre">⚽ Cancha 1 — Complejo Los Andes</div>
                    <div class="res-detalle"><i class="fas fa-map-marker-alt me-1"></i>Av. Ejército 320, Arequipa</div>
                </div>
                <div class="res-hora">08:00 – 09:00</div>
                <span class="res-status s-confirmed">Confirmada</span>
                <div class="res-actions">
                    <a href="#" class="btn-small"><i class="fas fa-eye me-1"></i>Ver</a>
                    <a href="#" class="btn-small danger"><i class="fas fa-times me-1"></i>Cancelar</a>
                </div>
            </div>
            <div class="reserva-row">
                <div class="res-date">
                    <span class="day">12</span>
                    <span class="month">Jun</span>
                </div>
                <div class="res-info">
                    <div class="res-nombre">⚽ Cancha 3 — Sport Center Cayma</div>
                    <div class="res-detalle"><i class="fas fa-map-marker-alt me-1"></i>Cayma, Arequipa</div>
                </div>
                <div class="res-hora">18:00 – 19:00</div>
                <span class="res-status s-pending">Pendiente</span>
                <div class="res-actions">
                    <a href="#" class="btn-small"><i class="fas fa-eye me-1"></i>Ver</a>
                    <a href="#" class="btn-small danger"><i class="fas fa-times me-1"></i>Cancelar</a>
                </div>
            </div>
            <div class="reserva-row">
                <div class="res-date" style="background:#f3f4f6">
                    <span class="day" style="color:#9ca3af">01</span>
                    <span class="month" style="color:#9ca3af">Jun</span>
                </div>
                <div class="res-info">
                    <div class="res-nombre" style="color:var(--cl-muted)">⚽ Cancha 2 — Complejo Norte</div>
                    <div class="res-detalle"><i class="fas fa-map-marker-alt me-1"></i>Zamácola, Arequipa</div>
                </div>
                <div class="res-hora" style="color:var(--cl-muted)">10:00 – 11:00</div>
                <span class="res-status s-past">Jugada</span>
                <div class="res-actions">
                    <a href="#" class="btn-small"><i class="fas fa-star me-1"></i>Reseñar</a>
                </div>
            </div>
        </div>
 
        {{-- CANCHAS SUGERIDAS --}}
        <div class="panel">
            <div class="panel-header">
                <div class="panel-title"><i class="fas fa-map-marker-alt"></i> Canchas Cerca de Ti</div>
                <a href="#" class="panel-link">Ver todas <i class="fas fa-arrow-right ms-1"></i></a>
            </div>
            <div class="canchas-grid">
                <div class="cancha-card">
                    <div class="cancha-thumb">⚽</div>
                    <div class="cancha-body">
                        <div class="cancha-nombre">Cancha 1 Los Andes</div>
                        <div class="cancha-meta"><i class="fas fa-map-marker-alt me-1"></i>Av. Ejército · 0.3 km</div>
                        <div class="cancha-footer">
                            <div class="cancha-precio">S/80<span style="font-size:0.65rem;font-weight:600;color:var(--cl-muted)">/hr</span></div>
                            <div class="cancha-stars">★ 4.9</div>
                        </div>
                        <a href="#" class="btn-reservar">Reservar ahora</a>
                    </div>
                </div>
                <div class="cancha-card">
                    <div class="cancha-thumb">🏟️</div>
                    <div class="cancha-body">
                        <div class="cancha-nombre">Sport Center Cayma</div>
                        <div class="cancha-meta"><i class="fas fa-map-marker-alt me-1"></i>Cayma · 1.2 km</div>
                        <div class="cancha-footer">
                            <div class="cancha-precio">S/70<span style="font-size:0.65rem;font-weight:600;color:var(--cl-muted)">/hr</span></div>
                            <div class="cancha-stars">★ 4.7</div>
                        </div>
                        <a href="#" class="btn-reservar">Reservar ahora</a>
                    </div>
                </div>
                <div class="cancha-card">
                    <div class="cancha-thumb">🌿</div>
                    <div class="cancha-body">
                        <div class="cancha-nombre">Grass Natural JLByR</div>
                        <div class="cancha-meta"><i class="fas fa-map-marker-alt me-1"></i>Miraflores · 2.0 km</div>
                        <div class="cancha-footer">
                            <div class="cancha-precio">S/90<span style="font-size:0.65rem;font-weight:600;color:var(--cl-muted)">/hr</span></div>
                            <div class="cancha-stars">★ 4.8</div>
                        </div>
                        <a href="#" class="btn-reservar">Reservar ahora</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
 
    {{-- SIDEBAR DERECHO --}}
    <div class="col-lg-4">
 
        {{-- PERFIL --}}
        <div class="panel mb-3">
            <div class="profile-box">
                <div class="profile-av">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</div>
                <div class="profile-name">{{ auth()->user()->name }}</div>
                <div class="profile-email">{{ auth()->user()->email }}</div>
                <span class="profile-badge">⚽ Jugador Activo</span>
            </div>
            <div class="quick-list">
                <a href="#" class="quick-link-item">
                    <div class="ql-icon"><i class="fas fa-user-cog"></i></div>
                    Editar Perfil
                    <i class="fas fa-chevron-right arrow"></i>
                </a>
                <a href="#" class="quick-link-item">
                    <div class="ql-icon"><i class="fas fa-calendar-check"></i></div>
                    Mis Reservas
                    <i class="fas fa-chevron-right arrow"></i>
                </a>
                <a href="#" class="quick-link-item">
                    <div class="ql-icon"><i class="fas fa-heart"></i></div>
                    Mis Favoritos
                    <i class="fas fa-chevron-right arrow"></i>
                </a>
                <a href="#" class="quick-link-item">
                    <div class="ql-icon"><i class="fas fa-star"></i></div>
                    Mis Reseñas
                    <i class="fas fa-chevron-right arrow"></i>
                </a>
                <a href="#" class="quick-link-item">
                    <div class="ql-icon"><i class="fab fa-whatsapp"></i></div>
                    Soporte WhatsApp
                    <i class="fas fa-chevron-right arrow"></i>
                </a>
            </div>
        </div>
 
        {{-- BANNER DUEÑO --}}
        <div style="background:linear-gradient(135deg,#1d4ed8,#7c3aed);border-radius:16px;padding:1.25rem;color:#fff;text-align:center;">
            <div style="font-size:2rem;margin-bottom:0.5rem">🏟️</div>
            <div style="font-family:'Poppins',sans-serif;font-weight:800;font-size:0.95rem;margin-bottom:0.4rem">¿Tienes una cancha?</div>
            <div style="font-size:0.78rem;opacity:0.8;margin-bottom:1rem;font-weight:500">Publícala gratis y empieza a ganar con CanchaMarket.</div>
            <a href="#" style="background:#fff;color:#1d4ed8;border-radius:8px;padding:7px 16px;font-size:0.8rem;font-weight:800;text-decoration:none;display:inline-block;transition:all 0.15s">
                Publicar mi Cancha
            </a>
        </div>
 
    </div>
</div>
@endsection