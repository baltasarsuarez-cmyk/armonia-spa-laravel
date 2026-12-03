@extends('layouts.app')

@section('titulo', 'Turnos Agendados - Armonía Spa')

@section('contenido')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold mb-0">Turnos Agendados ({{ $turnos->count() }})</h2>
    <a href="{{ route('turnos.create') }}" class="btn btn-spa">+ Nuevo Turno</a>
</div>

@if ($turnos->isEmpty())
    <div class="alert alert-info">Todavía no hay turnos registrados.</div>
@else
    <div class="table-responsive bg-white rounded shadow-sm">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-dark">
                <tr>
                    <th>Fecha y Hora</th>
                    <th>Cliente</th>
                    <th>Contacto</th>
                    <th>Personas</th>
                    <th>Servicios Contratados</th>
                    <th>Total</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($turnos as $turno)
                    <tr>
                        <td>
                            <strong>{{ $turno->fecha->format('d/m/Y') }}</strong><br>
                            <small class="text-muted">{{ substr($turno->hora, 0, 5) }} hs</small>
                        </td>
                        <td>
                            {{ $turno->nombre_cliente }}
                            @if ($turno->observaciones)
                                <br><small class="text-muted fst-italic">"{{ $turno->observaciones }}"</small>
                            @endif
                        </td>
                        <td>
                            <small>{{ $turno->email }}<br>{{ $turno->telefono }}</small>
                        </td>
                        <td><span class="badge bg-secondary">{{ $turno->cantidad_personas }} pers.</span></td>
                        <td>
                            @foreach ($turno->servicios as $servicio)
                                <span class="badge bg-success-subtle text-success border border-success-subtle mb-1">
                                    {{ $servicio->nombre }}
                                </span>
                            @endforeach
                        </td>
                        <td class="fw-bold">
                            ${{ number_format($turno->servicios->sum('precio'), 2, ',', '.') }}
                        </td>
                        <td>
                            <form action="{{ route('turnos.destroy', $turno) }}" method="POST" onsubmit="return confirm('¿Seguro que querés cancelar este turno?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Cancelar</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif
@endsection