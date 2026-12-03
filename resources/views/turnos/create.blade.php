@extends('layouts.app')

@section('titulo', 'Reservar Turno - Armonía Spa')

@section('contenido')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card shadow-sm border-0 p-4">
            <h2 class="fw-bold mb-3">Reservar Nuevo Turno</h2>

            <form action="{{ route('turnos.store') }}" method="POST" novalidate>
                @csrf

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Nombre completo *</label>
                        <input type="text" name="nombre_cliente" class="form-control @error('nombre_cliente') is-invalid @enderror" value="{{ old('nombre_cliente') }}" required>
                        @error('nombre_cliente')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Correo electrónico *</label>
                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Teléfono *</label>
                        <input type="text" name="telefono" class="form-control @error('telefono') is-invalid @enderror" value="{{ old('telefono') }}" required>
                        @error('telefono')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Fecha *</label>
                        <input type="date" name="fecha" class="form-control @error('fecha') is-invalid @enderror" min="{{ date('Y-m-d') }}" value="{{ old('fecha') }}" required>
                        @error('fecha')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Hora *</label>
                        <input type="time" name="hora" class="form-control @error('hora') is-invalid @enderror" value="{{ old('hora') }}" required>
                        @error('hora')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Cantidad de personas (1 a 10) *</label>
                        <input type="number" name="cantidad_personas" class="form-control @error('cantidad_personas') is-invalid @enderror" min="1" max="10" value="{{ old('cantidad_personas', 1) }}" required>
                        @error('cantidad_personas')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-semibold">Seleccioná los servicios (mínimo 1) *</label>
                        <div class="row g-2 border rounded p-3 bg-light @error('servicios') border-danger @enderror">
                            @foreach ($servicios as $servicio)
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="servicios[]" value="{{ $servicio->id }}" id="serv_{{ $servicio->id }}"
                                            {{ in_array($servicio->id, old('servicios', [])) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="serv_{{ $servicio->id }}">
                                            {{ $servicio->nombre }} <small class="text-muted">(${{ number_format($servicio->precio, 0, ',', '.') }})</small>
                                        </label>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        @error('servicios')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-semibold">Observaciones (opcional)</label>
                        <textarea name="observaciones" rows="3" class="form-control @error('observaciones') is-invalid @enderror" placeholder="Alergias, preferencias o comentarios...">{{ old('observaciones') }}</textarea>
                        @error('observaciones')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mt-4 d-flex justify-content-end gap-2">
                    <a href="{{ route('turnos.index') }}" class="btn btn-outline-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-spa">Confirmar Reserva</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection