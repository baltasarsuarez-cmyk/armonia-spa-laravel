@extends('layouts.app')

@section('titulo', 'Inicio - Armonía Spa')

@section('contenido')
<div class="p-5 mb-4 bg-white rounded-3 shadow-sm text-center">
    <h1 class="display-5 fw-bold text-success">Bienvenido a Armonía Spa</h1>
    <p class="col-md-8 fs-5 mx-auto text-muted">
        Un espacio pensado para renovar tu cuerpo y mente. Descubrí nuestros tratamientos faciales, masajes terapéuticos y circuitos de relajación.
    </p>
    <div class="d-flex justify-content-center gap-3 mt-4">
        <a href="{{ route('paginas.servicios') }}" class="btn btn-outline-success btn-lg">Ver Servicios</a>
        <a href="{{ route('turnos.create') }}" class="btn btn-spa btn-lg">Reservar un Turno</a>
    </div>
</div>

<div class="row g-4 text-center">
    <div class="col-md-4">
        <div class="card h-100 border-0 shadow-sm p-3">
            <div class="card-body">
                <h5 class="card-title fw-bold">Masajes & Bienestar</h5>
                <p class="card-text text-muted">Técnicas descontracturantes, piedras calientes y aromaterapia personalizada.</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100 border-0 shadow-sm p-3">
            <div class="card-body">
                <h5 class="card-title fw-bold">Estética Facial y Corporal</h5>
                <p class="card-text text-muted">Tratamientos revitalizantes con productos naturales de primera calidad.</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100 border-0 shadow-sm p-3">
            <div class="card-body">
                <h5 class="card-title fw-bold">Reserva Online Rápida</h5>
                <p class="card-text text-muted">Combiná varios servicios en un mismo turno y gestioná tu visita fácilmente.</p>
            </div>
        </div>
    </div>
</div>
@endsection