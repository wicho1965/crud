<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\Seguimiento;
use Illuminate\Http\Request;

class SeguimientoController extends Controller
{
    public function store(Request $request, Cliente $cliente)
    {
        $datos = $request->validate([
            'titulo'           => ['required', 'string', 'max:180'],
            'detalle'          => ['nullable', 'string'],
            'fecha_compromiso' => ['required', 'date'],
        ]);

        $cliente->seguimientos()->create([
            'titulo'           => $datos['titulo'],
            'detalle'          => $datos['detalle'] ?? null,
            'fecha_compromiso' => $datos['fecha_compromiso'],
            'estado'           => 'pendiente',
        ]);

        return back()->with('success', 'Seguimiento agregado al cliente.');
    }

    public function toggleEstado(Seguimiento $seguimiento)
    {
        $nuevoEstado = $seguimiento->estado === 'completado' ? 'pendiente' : 'completado';

        $seguimiento->update([
            'estado' => $nuevoEstado,
        ]);

        return back()->with('success', 'Estado del seguimiento actualizado.');
    }

    public function destroy(Seguimiento $seguimiento)
    {
        $seguimiento->delete();

        return back()->with('success', 'Seguimiento eliminado.');
    }
}
