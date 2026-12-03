@extends('layouts.app')

@section('titulo', 'Nuestros Servicios - Armonía Spa')

@section('contenido')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold mb-0">Carta de Servicios</h2>
    <a href="{{ route('turnos.create') }}" class="btn btn-spa">Reservar Turno</a>
</div>

<div class="row g-4">
    @foreach ($servicios as $servicio)
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 shadow-sm border-0">
                <div class="card-body d-flex flex-column">
                    <span class="badge bg-success-subtle text-success align-self-start mb-2">{{ $servicio->categoria }}</span>
                    <h5 class="card-title fw-bold">{{ $servicio->nombre }}</h5>
                    <p class="card-text text-muted flex-grow-1">{{ $servicio->descripcion }}</p>
                    <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                        <span class="fs-5 fw-bold text-dark">${{ number_format($servicio->precio, 2, ',', '.') }}</span>
                        <a href="{{ route('turnos.create') }}" class="btn btn-sm btn-outline-success">Elegir</a>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>
@endsection