@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="mb-4">
        <h1 class="mb-2">Buscar Canchas</h1>
        <p class="text-muted">Encuentra la cancha perfecta para tu deporte favorito</p>
    </div>

    <div class="row">
        <!-- Sidebar de Filtros -->
        <div class="col-lg-3 mb-4">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="card-title mb-4">
                        <i class="bi bi-funnel"></i> Filtros
                    </h5>

                    <form method="GET" action="{{ route('canchas.index') }}" id="filterForm">
                        <!-- Búsqueda por texto -->
                        <div class="mb-4">
                            <label class="form-label fw-bold">Buscar Cancha</label>
                            <input type="text" class="form-control" name="search" 
                                   placeholder="Nombre o ubicación..." 
                                   value="{{ request('search') }}">
                        </div>

                        <!-- Tipo de Deporte -->
                        <div class="mb-4">
                            <label class="form-label fw-bold">Tipo de Deporte</label>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="sport_type" 
                                       value="Fútbol 11" id="sport1"
                                       {{ in_array('Fútbol 11', (array)request('sport_type', [])) ? 'checked' : '' }}>
                                <label class="form-check-label" for="sport1">Fútbol 11</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="sport_type" 
                                       value="Fútbol 7" id="sport2"
                                       {{ in_array('Fútbol 7', (array)request('sport_type', [])) ? 'checked' : '' }}>
                                <label class="form-check-label" for="sport2">Fútbol 7</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="sport_type" 
                                       value="Básquet" id="sport3"
                                       {{ in_array('Básquet', (array)request('sport_type', [])) ? 'checked' : '' }}>
                                <label class="form-check-label" for="sport3">Básquet</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="sport_type" 
                                       value="Vóley" id="sport4"
                                       {{ in_array('Vóley', (array)request('sport_type', [])) ? 'checked' : '' }}>
                                <label class="form-check-label" for="sport4">Vóley</label>
                            </div>
                        </div>

                        <!-- Tipo de Grass -->
                        <div class="mb-4">
                            <label class="form-label fw-bold">Tipo de Grass</label>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="grass_type" 
                                       value="Sintético" id="grass1"
                                       {{ request('grass_type') === 'Sintético' ? 'checked' : '' }}>
                                <label class="form-check-label" for="grass1">Sintético</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="grass_type" 
                                       value="Natural" id="grass2"
                                       {{ request('grass_type') === 'Natural' ? 'checked' : '' }}>
                                <label class="form-check-label" for="grass2">Natural</label>
                            </div>
                        </div>

                        <!-- Disponibilidad -->
                        <div class="mb-4">
                            <label class="form-label fw-bold">Disponibilidad</label>
                            <select class="form-select" name="availability">
                                <option value="">Todas</option>
                                <option value="1" {{ request('availability') === '1' ? 'selected' : '' }}>
                                    Disponible
                                </option>
                                <option value="0" {{ request('availability') === '0' ? 'selected' : '' }}>
                                    Ocupada
                                </option>
                                <option value="2" {{ request('availability') === '2' ? 'selected' : '' }}>
                                    Mantenimiento
                                </option>
                            </select>
                        </div>

                        <!-- Rango de Precio -->
                        <div class="mb-4">
                            <label class="form-label fw-bold">Precio por Hora</label>
                            <div class="row g-2">
                                <div class="col-6">
                                    <input type="number" class="form-control" name="price_min" 
                                           placeholder="Mín" value="{{ request('price_min') }}" 
                                           step="5" min="0">
                                </div>
                                <div class="col-6">
                                    <input type="number" class="form-control" name="price_max" 
                                           placeholder="Máx" value="{{ request('price_max') }}" 
                                           step="5" min="0">
                                </div>
                            </div>
                        </div>

                        <!-- Servicios -->
                        <div class="mb-4">
                            <label class="form-label fw-bold">Servicios</label>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="services[]" 
                                       value="illumination" id="service1"
                                       {{ in_array('illumination', (array)request('services', [])) ? 'checked' : '' }}>
                                <label class="form-check-label" for="service1">Iluminación</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="services[]" 
                                       value="dressing_rooms" id="service2"
                                       {{ in_array('dressing_rooms', (array)request('services', [])) ? 'checked' : '' }}>
                                <label class="form-check-label" for="service2">Vestuarios</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="services[]" 
                                       value="parking" id="service3"
                                       {{ in_array('parking', (array)request('services', [])) ? 'checked' : '' }}>
                                <label class="form-check-label" for="service3">Estacionamiento</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="services[]" 
                                       value="stands" id="service4"
                                       {{ in_array('stands', (array)request('services', [])) ? 'checked' : '' }}>
                                <label class="form-check-label" for="service4">Tribunas</label>
                            </div>
                        </div>

                        <!-- Botones -->
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-search"></i> Buscar
                            </button>
                            <a href="{{ route('canchas.index') }}" class="btn btn-secondary">
                                <i class="bi bi-arrow-clockwise"></i> Limpiar Filtros
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Resultados -->
        <div class="col-lg-9">
            <!-- Información de resultados -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h5>{{ $canchas->total() }} canchas encontradas</h5>
                </div>
                <div>
                    <label for="sort_by" class="form-label me-2">Ordenar por:</label>
                    <select class="form-select d-inline-block w-auto" id="sort_by" name="sort_by" 
                            onchange="updateSort(this.value)">
                        <option value="name" {{ request('sort_by') === 'name' ? 'selected' : '' }}>
                            Nombre
                        </option>
                        <option value="price_per_hour" {{ request('sort_by') === 'price_per_hour' ? 'selected' : '' }}>
                            Precio (menor a mayor)
                        </option>
                        <option value="rating" {{ request('sort_by') === 'rating' ? 'selected' : '' }}>
                            Calificación
                        </option>
                        <option value="distance" {{ request('sort_by') === 'distance' ? 'selected' : '' }}>
                            Distancia
                        </option>
                    </select>
                </div>
            </div>

            <!-- Grid de Canchas -->
            <div class="row g-4">
                @forelse($canchas as $cancha)
                    <div class="col-md-6 col-lg-4">
                        <div class="card h-100 shadow-sm hover-shadow" style="cursor: pointer; transition: all 0.3s;">
                            <div class="card-body">
                                <!-- Encabezado de la cancha -->
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <h6 class="card-title mb-0">{{ $cancha->name }}</h6>
                                    <span class="badge bg-{{ $cancha->availability_status == 1 ? 'success' : ($cancha->availability_status == 0 ? 'danger' : 'warning') }}">
                                        {{ $cancha->availability_label }}
                                    </span>
                                </div>

                                <!-- Ubicación -->
                                <p class="small text-muted mb-3">
                                    <i class="bi bi-geo-alt"></i> {{ $cancha->address }}
                                </p>

                                <!-- Información de deporte y grass -->
                                <div class="mb-3">
                                    <span class="badge bg-light text-dark me-2">{{ $cancha->sport_type }}</span>
                                    <span class="badge bg-light text-dark">{{ $cancha->grass_type }}</span>
                                </div>

                                <!-- Precio -->
                                <div class="mb-3">
                                    <p class="h5 text-primary mb-0">$ {{ number_format($cancha->price_per_hour, 0) }}<span class="h6 text-muted">/h</span></p>
                                </div>

                                <!-- Calificación -->
                                @if($cancha->rating)
                                    <p class="small mb-3">
                                        <i class="bi bi-star-fill text-warning"></i>
                                        {{ $cancha->rating_badge }}
                                    </p>
                                @endif

                                <!-- Servicios -->
                                <div class="mb-3">
                                    <div class="small">
                                        @if($cancha->has_lighting)
                                            <span class="badge bg-info me-1">💡 Luz</span>
                                        @endif
                                        @if($cancha->has_dressing_rooms)
                                            <span class="badge bg-info me-1">👕 Vestuarios</span>
                                        @endif
                                        @if($cancha->has_parking)
                                            <span class="badge bg-info me-1">🅿️ Estacionamiento</span>
                                        @endif
                                        @if($cancha->has_stands)
                                            <span class="badge bg-info">📺 Tribunas</span>
                                        @endif
                                    </div>
                                </div>

                                <!-- Botón Ver Detalles -->
                                <a href="{{ route('canchas.show', $cancha) }}" class="btn btn-sm btn-outline-primary w-100">
                                    Ver Detalles
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="alert alert-info text-center" role="alert">
                            <i class="bi bi-info-circle"></i>
                            No se encontraron canchas que cumplan con los criterios de búsqueda.
                        </div>
                    </div>
                @endforelse
            </div>

            <!-- Paginación -->
            @if($canchas->hasPages())
                <div class="mt-4">
                    {{ $canchas->appends(request()->query())->links() }}
                </div>
            @endif
        </div>
    </div>
</div>

<style>
    .hover-shadow:hover {
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
        transform: translateY(-2px);
    }

    .card {
        border: none;
    }

    .badge {
        font-size: 0.75rem;
    }
</style>

<script>
    function updateSort(value) {
        const form = document.createElement('form');
        form.method = 'GET';
        form.action = '{{ route("canchas.index") }}';
        
        // Copiar filtros actuales
        const filterForm = document.getElementById('filterForm');
        const formData = new FormData(filterForm);
        
        for (let [key, value] of formData.entries()) {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = key;
            input.value = value;
            form.appendChild(input);
        }
        
        // Agregar ordenamiento
        const sortInput = document.createElement('input');
        sortInput.type = 'hidden';
        sortInput.name = 'sort_by';
        sortInput.value = value;
        form.appendChild(sortInput);
        
        document.body.appendChild(form);
        form.submit();
    }
</script>
@endsection
