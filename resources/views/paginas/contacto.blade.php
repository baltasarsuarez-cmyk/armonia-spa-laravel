@extends('layouts.app')

@section('titulo', 'Contacto y Ubicación - Armonía Spa')

@section('contenido')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm border-0 p-4">
            <h2 class="fw-bold mb-3">Contacto y Ubicación</h2>
            <p class="text-muted">Estamos para asesorarte y ayudarte a encontrar el tratamiento ideal.</p>
            <ul class="list-group list-group-flush mb-4">
                <li class="list-group-item"><strong>Dirección:</strong> Av. Siempreviva 742, Centro</li>
                <li class="list-group-item"><strong>Teléfono / WhatsApp:</strong> +54 9 11 5555-1234</li>
                <li class="list-group-item"><strong>Email:</strong> turnos@armoniaspa.com</li>
                <li class="list-group-item"><strong>Horarios de atención:</strong> Lunes a Sábados de 09:00 a 20:00 hs</li>
            </ul>
            <a href="{{ route('turnos.create') }}" class="btn btn-spa">Agendar mi Turno Ahora</a>
        </div>
    </div>
</div>
@endsection