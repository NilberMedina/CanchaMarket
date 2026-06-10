@extends('layouts.app')

@section('content')
<div class="container">
    <!-- Botón de volver -->
    <div class="mb-3">
        <a href="{{ route('canchas.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Volver a resultados
        </a>
    </div>

    <div class="row">
        <!-- Información principal -->
        <div class="col-lg-8">
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <!-- Encabezado -->
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <h1>{{ $cancha->name }}</h1>
                            <p class="text-muted mb-0">
                                <i class="bi bi-geo-alt"></i> {{ $cancha->address }}
                                @if($cancha->distance)
                                    - {{ number_format($cancha->distance, 2) }} km
                                @endif
                            </p>
                        </div>
                        <span class="badge bg-{{ $cancha->availability_status == 1 ? 'success' : ($cancha->availability_status == 0 ? 'danger' : 'warning') }} p-2">
                            {{ $cancha->availability_label }}
                        </span>
                    </div>

                    <!-- Descripción -->
                    @if($cancha->description)
                        <p class="text-muted mb-4">{{ $cancha->description }}</p>
                    @endif

                    <!-- Información básica -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h5>Tipo de Deporte</h5>
                            <p class="badge bg-primary p-2">{{ $cancha->sport_type }}</p>
                        </div>
                        <div class="col-md-6">
                            <h5>Tipo de Grass</h5>
                            <p class="badge bg-success p-2">{{ $cancha->grass_type }}</p>
                        </div>
                    </div>

                    <!-- Precio -->
                    <div class="alert alert-info mb-4">
                        <h3 class="text-primary mb-0">
                            $ {{ number_format($cancha->price_per_hour, 0) }} <span class="h5 text-muted">/hora</span>
                        </h3>
                    </div>

                    <!-- Calificación -->
                    @if($cancha->rating)
                        <div class="mb-4">
                            <h5>Calificación de Usuarios</h5>
                            <div>
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="bi bi-star-fill {{ $i <= $cancha->rating ? 'text-warning' : 'text-secondary' }}"></i>
                                @endfor
                                <span class="ms-2">{{ $cancha->rating }}/5 ({{ $cancha->reviews_count }} reseñas)</span>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Servicios disponibles -->
            <div class="card shadow-sm">
                <div class="card-header bg-light">
                    <h5 class="mb-0">Servicios Disponibles</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <i class="bi bi-{{ $cancha->has_lighting ? 'check-circle-fill text-success' : 'x-circle text-secondary' }}"></i>
                                Iluminación
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <i class="bi bi-{{ $cancha->has_dressing_rooms ? 'check-circle-fill text-success' : 'x-circle text-secondary' }}"></i>
                                Vestuarios
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <i class="bi bi-{{ $cancha->has_parking ? 'check-circle-fill text-success' : 'x-circle text-secondary' }}"></i>
                                Estacionamiento
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <i class="bi bi-{{ $cancha->has_stands ? 'check-circle-fill text-success' : 'x-circle text-secondary' }}"></i>
                                Tribunas
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Barra lateral -->
        <div class="col-lg-4">
            <div class="card shadow-sm sticky-top">
                <div class="card-body">
                    <h5 class="card-title mb-4">Información de Contacto</h5>
                    
                    @if($cancha->latitude && $cancha->longitude)
                        <p class="mb-3">
                            <strong>Ubicación GPS:</strong><br>
                            {{ $cancha->latitude }}, {{ $cancha->longitude }}
                        </p>
                    @endif

                    <button class="btn btn-primary w-100 mb-2">
                        <i class="bi bi-calendar-event"></i> Reservar Ahora
                    </button>
                    <button class="btn btn-outline-secondary w-100 mb-2">
                        <i class="bi bi-chat-left-text"></i> Contactar
                    </button>
                    <button class="btn btn-outline-secondary w-100">
                        <i class="bi bi-heart"></i> Guardar
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
