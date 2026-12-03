<?php

namespace App\Http\Controllers;

use App\Models\Servicio;
use App\Models\Turno;
use Illuminate\Http\Request;

class TurnoController extends Controller
{
    public function index()
    {
        $turnos = Turno::with('servicios')
            ->orderBy('fecha', 'asc')
            ->orderBy('hora', 'asc')
            ->get();

        return view('turnos.index', compact('turnos'));
    }

    public function create()
    {
        $servicios = Servicio::orderBy('nombre')->get();
        return view('turnos.create', compact('servicios'));
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'nombre_cliente'    => 'required|string|max:120',
            'email'             => 'required|email|max:120',
            'telefono'          => 'required|string|max:30',
            'fecha'             => 'required|date|after_or_equal:today',
            'hora'              => 'required',
            'cantidad_personas' => 'required|integer|min:1|max:10',
            'observaciones'     => 'nullable|string|max:500',
            'servicios'         => 'required|array|min:1',
            'servicios.*'       => 'exists:servicios,id',
        ]);

        $turno = Turno::create([
            'nombre_cliente'    => $datos['nombre_cliente'],
            'email'             => $datos['email'],
            'telefono'          => $datos['telefono'],
            'fecha'             => $datos['fecha'],
            'hora'              => $datos['hora'],
            'cantidad_personas' => $datos['cantidad_personas'],
            'observaciones'     => $datos['observaciones'] ?? null,
        ]);

        $turno->servicios()->attach($datos['servicios']);

        return redirect()->route('turnos.index')
            ->with('exito', '¡Turno reservado correctamente!');
    }

    public function destroy(Turno $turno)
    {
        $turno->delete();

        return redirect()->route('turnos.index')
            ->with('exito', 'El turno fue cancelado.');
    }
}