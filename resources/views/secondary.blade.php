@extends('layouts.app')

@section('content')
<div class="card shadow-sm">
    <div class="card-body">
        <h1 class="card-title">Segunda Página</h1>
        <p class="card-text">Esta vista es la segunda plantilla Blade del frontend. Puedes usarla para mostrar un formulario, una tabla de datos o información adicional.</p>

        <div class="row gy-3">
            <div class="col-md-6">
                <div class="bg-light border rounded p-4">
                    <h5>Estado de las canchas</h5>
                    <p>Las canchas están disponibles, ocupadas o en mantenimiento según el horario configurado.</p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="bg-light border rounded p-4">
                    <h5>Formulario de contacto</h5>
                    <form>
                        <div class="mb-3">
                            <label for="name" class="form-label">Nombre</label>
                            <input type="text" class="form-control" id="name" placeholder="Tu nombre">
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Correo</label>
                            <input type="email" class="form-control" id="email" placeholder="correo@ejemplo.com">
                        </div>
                        <div class="mb-3">
                            <label for="message" class="form-label">Mensaje</label>
                            <textarea class="form-control" id="message" rows="3"></textarea>
                        </div>
                        <button type="submit" class="btn btn-success">Enviar</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
