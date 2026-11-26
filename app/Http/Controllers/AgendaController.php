<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\Seguimiento;

class AgendaController extends Controller
{
    public function index()
    {
        $hoy = now()->toDateString();

        $vencidos = Seguimiento::with('cliente')
            ->where('estado', 'pendiente')
            ->whereDate('fecha_compromiso', '<', $hoy)
            ->orderBy('fecha_compromiso', 'asc')
            ->get();

        $paraHoy = Seguimiento::with('cliente')
            ->where('estado', 'pendiente')
            ->whereDate('fecha_compromiso', '=', $hoy)
            ->orderBy('id', 'asc')
            ->get();

        // Métricas generales para las tarjetas y el gráfico
        $totalClientes = Cliente::count();
        $totalCompletados = Seguimiento::where('estado', 'completado')->count();
        $totalFuturos = Seguimiento::where('estado', 'pendiente')
            ->whereDate('fecha_compromiso', '>', $hoy)
            ->count();

        $resumen = [
            'clientes'    => $totalClientes,
            'vencidos'    => $vencidos->count(),
            'hoy'         => $paraHoy->count(),
            'futuros'     => $totalFuturos,
            'completados' => $totalCompletados,
        ];

        return view('agenda.index', compact('vencidos', 'paraHoy', 'hoy', 'resumen'));
    }
}
