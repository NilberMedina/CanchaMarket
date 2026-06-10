@extends('layouts.admin')
@section('content')
<link rel="stylesheet" href="{{ asset('css/admin.css') }}"> 
{{-- PAGE HEADER --}}
<div class="page-header">
    <div>
        <div class="page-title">Control <span>Central</span></div>
        <div class="page-subtitle">
            Bienvenido de nuevo, {{ auth()->user()->name }} &mdash; Panel Administrador
        </div>
    </div>
    <div class="datetime-badge">
        <i class="far fa-clock me-1"></i>
        {{ now()->format('d M Y, H:i') }}
    </div>
</div>
 
{{-- KPI CARDS --}}
<div class="kpi-grid">
    <div class="kpi-card" style="--accent-color: var(--cm-accent)">
        <div class="kpi-label">Usuarios Totales</div>
        <div class="kpi-value">1,284</div>
        <div class="kpi-change change-up">
            <i class="fas fa-arrow-up"></i> +12% este mes
        </div>
        <i class="fas fa-users kpi-icon"></i>
    </div>
 
    <div class="kpi-card" style="--accent-color: var(--cm-accent2)">
        <div class="kpi-label">Reservas Hoy</div>
        <div class="kpi-value">47</div>
        <div class="kpi-change change-up">
            <i class="fas fa-arrow-up"></i> +8 vs ayer
        </div>
        <i class="fas fa-calendar-check kpi-icon"></i>
    </div>
 
    <div class="kpi-card" style="--accent-color: var(--cm-success)">
        <div class="kpi-label">Ingresos del Mes</div>
        <div class="kpi-value">S/9,840</div>
        <div class="kpi-change change-up">
            <i class="fas fa-arrow-up"></i> +22% vs mes anterior
        </div>
        <i class="fas fa-dollar-sign kpi-icon"></i>
    </div>
 
    <div class="kpi-card" style="--accent-color: var(--cm-warning)">
        <div class="kpi-label">Canchas Activas</div>
        <div class="kpi-value">34</div>
        <div class="kpi-change change-down">
            <i class="fas fa-arrow-down"></i> 2 en revisión
        </div>
        <i class="fas fa-futbol kpi-icon"></i>
    </div>
 
    <div class="kpi-card" style="--accent-color: var(--cm-danger)">
        <div class="kpi-label">Alertas Pendientes</div>
        <div class="kpi-value">3</div>
        <div class="kpi-change" style="color: var(--cm-warning)">
            <i class="fas fa-exclamation-triangle"></i> Requieren atención
        </div>
        <i class="fas fa-bell kpi-icon"></i>
    </div>
</div>
 
{{-- MAIN GRID --}}
<div class="row g-3">
 
    {{-- USUARIOS RECIENTES --}}
    <div class="col-lg-8">
        <div class="panel">
            <div class="panel-header">
                <div class="panel-title">
                    <i class="fas fa-users"></i> Usuarios Recientes
                </div>
                <a href="#" class="panel-action">Ver todos <i class="fas fa-arrow-right ms-1"></i></a>
            </div>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Usuario</th>
                        <th>Rol</th>
                        <th>Estado</th>
                        <th>Registro</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>
                            <div style="font-weight:600">Carlos Mamani</div>
                            <div style="font-size:0.68rem;color:var(--cm-muted)">c.mamani@email.com</div>
                        </td>
                        <td><span class="role-badge role-owner">DUEÑO</span></td>
                        <td><span class="status-dot dot-active"></span>Activo</td>
                        <td style="color:var(--cm-muted)">03 Jun 2025</td>
                        <td>
                            <a href="#" style="color:var(--cm-accent);font-size:0.75rem;text-decoration:none">
                                <i class="fas fa-edit"></i>
                            </a>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <div style="font-weight:600">Ana Torres</div>
                            <div style="font-size:0.68rem;color:var(--cm-muted)">a.torres@email.com</div>
                        </td>
                        <td><span class="role-badge role-cliente">CLIENTE</span></td>
                        <td><span class="status-dot dot-active"></span>Activo</td>
                        <td style="color:var(--cm-muted)">02 Jun 2025</td>
                        <td>
                            <a href="#" style="color:var(--cm-accent);font-size:0.75rem;text-decoration:none">
                                <i class="fas fa-edit"></i>
                            </a>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <div style="font-weight:600">Juan Quispe</div>
                            <div style="font-size:0.68rem;color:var(--cm-muted)">j.quispe@email.com</div>
                        </td>
                        <td><span class="role-badge role-admin">ADMIN</span></td>
                        <td><span class="status-dot dot-pending"></span>Pendiente</td>
                        <td style="color:var(--cm-muted)">01 Jun 2025</td>
                        <td>
                            <a href="#" style="color:var(--cm-accent);font-size:0.75rem;text-decoration:none">
                                <i class="fas fa-edit"></i>
                            </a>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <div style="font-weight:600">María López</div>
                            <div style="font-size:0.68rem;color:var(--cm-muted)">m.lopez@email.com</div>
                        </td>
                        <td><span class="role-badge role-cliente">CLIENTE</span></td>
                        <td><span class="status-dot dot-inactive"></span>Inactivo</td>
                        <td style="color:var(--cm-muted)">30 May 2025</td>
                        <td>
                            <a href="#" style="color:var(--cm-accent);font-size:0.75rem;text-decoration:none">
                                <i class="fas fa-edit"></i>
                            </a>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
 
    {{-- COLUMNA DERECHA --}}
    <div class="col-lg-4">
 
        {{-- ESTADO DEL SISTEMA --}}
        <div class="panel mb-3">
            <div class="panel-header">
                <div class="panel-title">
                    <i class="fas fa-server"></i> Estado del Sistema
                </div>
            </div>
            <div class="sys-row">
                <div class="sys-label">CPU</div>
                <div class="sys-bar-track"><div class="sys-bar-fill" style="width:34%;background:var(--cm-success)"></div></div>
                <div class="sys-pct">34%</div>
            </div>
            <div class="sys-row">
                <div class="sys-label">Memoria</div>
                <div class="sys-bar-track"><div class="sys-bar-fill" style="width:61%;background:var(--cm-warning)"></div></div>
                <div class="sys-pct">61%</div>
            </div>
            <div class="sys-row">
                <div class="sys-label">Disco</div>
                <div class="sys-bar-track"><div class="sys-bar-fill" style="width:22%;background:var(--cm-success)"></div></div>
                <div class="sys-pct">22%</div>
            </div>
            <div class="sys-row">
                <div class="sys-label">Red</div>
                <div class="sys-bar-track"><div class="sys-bar-fill" style="width:78%;background:var(--cm-accent)"></div></div>
                <div class="sys-pct">78%</div>
            </div>
        </div>
 
        {{-- ACCIONES RÁPIDAS --}}
        <div class="panel mb-3">
            <div class="panel-header">
                <div class="panel-title">
                    <i class="fas fa-bolt"></i> Acciones Rápidas
                </div>
            </div>
            <div class="quick-actions">
                <a href="#" class="quick-btn"><i class="fas fa-user-plus"></i>Nuevo Usuario</a>
                <a href="#" class="quick-btn"><i class="fas fa-futbol"></i>Nueva Cancha</a>
                <a href="#" class="quick-btn"><i class="fas fa-file-export"></i>Exportar CSV</a>
                <a href="#" class="quick-btn"><i class="fas fa-database"></i>Backup BD</a>
                <a href="#" class="quick-btn"><i class="fas fa-ban"></i>Bloquear User</a>
                <a href="#" class="quick-btn"><i class="fas fa-envelope"></i>Enviar Aviso</a>
            </div>
        </div>
 
    </div>
 
    {{-- ACTIVIDAD RECIENTE --}}
    <div class="col-12">
        <div class="panel">
            <div class="panel-header">
                <div class="panel-title">
                    <i class="fas fa-history"></i> Actividad Reciente del Sistema
                </div>
                <a href="#" class="panel-action">Ver logs completos <i class="fas fa-arrow-right ms-1"></i></a>
            </div>
            <div class="activity-item">
                <div class="activity-icon" style="background:rgba(34,197,94,0.1);color:var(--cm-success)">
                    <i class="fas fa-check"></i>
                </div>
                <div>
                    <div>Reserva <strong style="color:var(--cm-text)">#RES-4821</strong> confirmada para la Cancha 5 — Complejo Los Andes</div>
                    <div class="activity-time"><i class="far fa-clock me-1"></i>Hace 5 minutos</div>
                </div>
            </div>
            <div class="activity-item">
                <div class="activity-icon" style="background:rgba(249,115,22,0.1);color:var(--cm-accent)">
                    <i class="fas fa-user"></i>
                </div>
                <div>
                    <div>Nuevo dueño registrado: <strong style="color:var(--cm-text)">Carlos Mamani</strong> — pendiente verificación</div>
                    <div class="activity-time"><i class="far fa-clock me-1"></i>Hace 23 minutos</div>
                </div>
            </div>
            <div class="activity-item">
                <div class="activity-icon" style="background:rgba(239,68,68,0.1);color:var(--cm-danger)">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
                <div>
                    <div>Intento de acceso fallido en <strong style="color:var(--cm-text)">admin@canchamarket.com</strong> — IP: 190.40.12.55</div>
                    <div class="activity-time"><i class="far fa-clock me-1"></i>Hace 1 hora</div>
                </div>
            </div>
            <div class="activity-item">
                <div class="activity-icon" style="background:rgba(59,130,246,0.1);color:var(--cm-accent2)">
                    <i class="fas fa-database"></i>
                </div>
                <div>
                    <div>Backup automático completado exitosamente — <strong style="color:var(--cm-text)">48 MB</strong> respaldados</div>
                    <div class="activity-time"><i class="far fa-clock me-1"></i>Hace 3 horas</div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection