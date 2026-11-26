@extends('layouts.app')

@section('title', 'Dashboard y Agenda')

@section('content')
@php
    $totalTareas = $resumen['vencidos'] + $resumen['hoy'] + $resumen['futuros'] + $resumen['completados'];
    $porcentajeCumplimiento = $totalTareas > 0 ? round(($resumen['completados'] / $totalTareas) * 100) : 0;
@endphp

<div class="space-y-6">
    {{-- Encabezado --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 dark:text-white">Panel Principal</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400">
                Resumen comercial y agenda del {{ \Carbon\Carbon::parse($hoy)->format('d/m/Y') }}.
            </p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('clientes.index') }}" class="text-sm bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-800 text-slate-700 dark:text-slate-200 px-3.5 py-2 rounded-lg transition-colors">
                Ver clientes
            </a>
            <a href="{{ route('clientes.create') }}" class="text-sm bg-sky-600 hover:bg-sky-700 text-white px-3.5 py-2 rounded-lg font-medium transition-colors">
                + Nuevo cliente
            </a>
        </div>
    </div>

    {{-- 4 Tarjetas KPI superiores --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-xl p-4 shadow-sm">
            <div class="text-xs font-medium uppercase tracking-wider text-slate-500 dark:text-slate-400">Clientes activos</div>
            <div class="mt-1 text-2xl font-bold text-slate-900 dark:text-white">{{ $resumen['clientes'] }}</div>
            <div class="mt-1 text-xs text-slate-400">Base registrada</div>
        </div>

        <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-xl p-4 shadow-sm">
            <div class="text-xs font-medium uppercase tracking-wider text-rose-600 dark:text-rose-400">Vencidos</div>
            <div class="mt-1 text-2xl font-bold text-rose-600 dark:text-rose-400">{{ $resumen['vencidos'] }}</div>
            <div class="mt-1 text-xs text-slate-400">Requieren atención</div>
        </div>

        <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-xl p-4 shadow-sm">
            <div class="text-xs font-medium uppercase tracking-wider text-sky-600 dark:text-sky-400">Para hoy</div>
            <div class="mt-1 text-2xl font-bold text-sky-600 dark:text-sky-400">{{ $resumen['hoy'] }}</div>
            <div class="mt-1 text-xs text-slate-400">Compromisos del día</div>
        </div>

        <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-xl p-4 shadow-sm">
            <div class="text-xs font-medium uppercase tracking-wider text-emerald-600 dark:text-emerald-400">Completados</div>
            <div class="mt-1 text-2xl font-bold text-emerald-600 dark:text-emerald-400">{{ $resumen['completados'] }}</div>
            <div class="mt-1 text-xs text-slate-400">{{ $porcentajeCumplimiento }}% del total</div>
        </div>
    </div>

    {{-- Contenido principal: Dashboard Izquierda (1/3) + Agenda Derecha (2/3) --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Columna izquierda: Dashboard con gráfico y barra de avance --}}
        <div class="space-y-6">
            <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-xl shadow p-5 transition-colors">
                <h2 class="text-base font-bold text-slate-900 dark:text-white mb-1">Estado de seguimientos</h2>
                <p class="text-xs text-slate-500 dark:text-slate-400 mb-4">Distribución general de tareas</p>

                @if ($totalTareas > 0)
                    <div class="relative h-56 flex items-center justify-center">
                        <canvas id="seguimientosChart"></canvas>
                    </div>

                    {{-- Barra de progreso de cumplimiento --}}
                    <div class="mt-5 pt-4 border-t border-slate-100 dark:border-slate-800">
                        <div class="flex justify-between text-xs font-medium mb-1.5">
                            <span class="text-slate-600 dark:text-slate-300">Tasa de cumplimiento</span>
                            <span class="text-emerald-600 dark:text-emerald-400">{{ $porcentajeCumplimiento }}%</span>
                        </div>
                        <div class="w-full bg-slate-200 dark:bg-slate-800 rounded-full h-2">
                            <div class="bg-emerald-500 h-2 rounded-full transition-all duration-300" style="width: {{ $porcentajeCumplimiento }}%"></div>
                        </div>
                    </div>

                    {{-- Desglose rápido --}}
                    <div class="mt-4 space-y-2 text-xs text-slate-600 dark:text-slate-300">
                        <div class="flex justify-between">
                            <span class="flex items-center gap-2"><span class="w-2.5 h-2.5 rounded-full bg-rose-500"></span>Vencidos</span>
                            <span class="font-semibold">{{ $resumen['vencidos'] }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="flex items-center gap-2"><span class="w-2.5 h-2.5 rounded-full bg-sky-500"></span>Para hoy</span>
                            <span class="font-semibold">{{ $resumen['hoy'] }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="flex items-center gap-2"><span class="w-2.5 h-2.5 rounded-full bg-amber-400"></span>Próximos</span>
                            <span class="font-semibold">{{ $resumen['futuros'] }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="flex items-center gap-2"><span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>Completados</span>
                            <span class="font-semibold">{{ $resumen['completados'] }}</span>
                        </div>
                    </div>
                @else
                    <div class="py-10 text-center text-xs text-slate-500 dark:text-slate-400">
                        Agrega tu primer seguimiento a un cliente para ver el gráfico de avance aquí.
                    </div>
                @endif
            </div>
        </div>

        {{-- Columna derecha: Listas de Vencidos y Hoy --}}
        <div class="lg:col-span-2 space-y-6">
            {{-- Pendientes vencidos --}}
            <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-xl shadow p-5 border-l-4 border-l-rose-500 transition-colors">
                <h2 class="text-base font-bold text-rose-700 dark:text-rose-400 mb-3">
                    Vencidos ({{ $vencidos->count() }})
                </h2>

                @forelse ($vencidos as $item)
                    <div class="py-3 border-t border-slate-100 dark:border-slate-800 first:border-t-0 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 text-sm">
                        <div>
                            <div class="flex items-center gap-2 flex-wrap">
                                <span class="font-semibold text-slate-900 dark:text-white">{{ $item->titulo }}</span>
                                <span class="text-xs bg-rose-100 dark:bg-rose-950 text-rose-800 dark:text-rose-300 border border-transparent dark:border-rose-800 px-2 py-0.5 rounded-full font-medium">
                                    Venció el {{ $item->fecha_compromiso->format('d/m/Y') }}
                                </span>
                            </div>
                            <div class="text-slate-600 dark:text-slate-300 mt-0.5">
                                Cliente:
                                <a href="{{ route('clientes.show', $item->cliente) }}" class="text-sky-700 dark:text-sky-400 hover:underline font-medium">
                                    {{ $item->cliente->nombre }}
                                </a>
                                @if ($item->cliente->empresa)
                                    <span class="text-slate-400 dark:text-slate-500">({{ $item->cliente->empresa }})</span>
                                @endif
                            </div>
                            @if ($item->detalle)
                                <p class="text-slate-500 dark:text-slate-400 text-xs mt-1">{{ $item->detalle }}</p>
                            @endif
                        </div>

                        <form action="{{ route('seguimientos.toggle', $item) }}" method="POST" class="shrink-0">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white text-xs px-3 py-1.5 rounded-lg font-medium transition-colors">
                                Marcar listo
                            </button>
                        </form>
                    </div>
                @empty
                    <p class="text-sm text-slate-500 dark:text-slate-400 py-2">No tienes seguimientos vencidos.</p>
                @endforelse
            </div>

            {{-- Compromisos de hoy --}}
            <div id="hoy-seccion" class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-xl shadow p-5 border-l-4 border-l-sky-500 transition-colors">
                <h2 class="text-base font-bold text-slate-900 dark:text-white mb-3">
                    Para hoy ({{ $paraHoy->count() }})
                </h2>

                @forelse ($paraHoy as $item)
                    <div class="py-3 border-t border-slate-100 dark:border-slate-800 first:border-t-0 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 text-sm">
                        <div>
                            <div class="flex items-center gap-2 flex-wrap">
                                <span class="font-semibold text-slate-900 dark:text-white">{{ $item->titulo }}</span>
                                <span class="text-xs bg-sky-100 dark:bg-sky-950 text-sky-800 dark:text-sky-300 border border-transparent dark:border-sky-800 px-2 py-0.5 rounded-full font-medium">
                                    Hoy
                                </span>
                            </div>
                            <div class="text-slate-600 dark:text-slate-300 mt-0.5">
                                Cliente:
                                <a href="{{ route('clientes.show', $item->cliente) }}" class="text-sky-700 dark:text-sky-400 hover:underline font-medium">
                                    {{ $item->cliente->nombre }}
                                </a>
                                @if ($item->cliente->empresa)
                                    <span class="text-slate-400 dark:text-slate-500">({{ $item->cliente->empresa }})</span>
                                @endif
                            </div>
                            @if ($item->detalle)
                                <p class="text-slate-500 dark:text-slate-400 text-xs mt-1">{{ $item->detalle }}</p>
                            @endif
                        </div>

                        <form action="{{ route('seguimientos.toggle', $item) }}" method="POST" class="shrink-0">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white text-xs px-3 py-1.5 rounded-lg font-medium transition-colors">
                                Marcar listo
                            </button>
                        </form>
                    </div>
                @empty
                    <p class="text-sm text-slate-500 dark:text-slate-400 py-2">No hay seguimientos programados para hoy.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>

@if ($totalTareas > 0)
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const ctx = document.getElementById('seguimientosChart');
            if (!ctx) return;

            const isDark = document.documentElement.classList.contains('dark');

            const chart = new Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels: ['Vencidos', 'Para hoy', 'Próximos', 'Completados'],
                    datasets: [{
                        data: [
                            {{ $resumen['vencidos'] }},
                            {{ $resumen['hoy'] }},
                            {{ $resumen['futuros'] }},
                            {{ $resumen['completados'] }}
                        ],
                        backgroundColor: [
                            '#f43f5e', // rose-500
                            '#0ea5e9', // sky-500
                            '#fbbf24', // amber-400
                            '#10b981'  // emerald-500
                        ],
                        borderColor: isDark ? '#0f172a' : '#ffffff',
                        borderWidth: 3,
                        hoverOffset: 4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '68%',
                    plugins: {
                        legend: {
                            display: false
                        }
                    }
                }
            });

            document.getElementById('theme-toggle')?.addEventListener('click', function () {
                const darkNow = document.documentElement.classList.contains('dark');
                chart.data.datasets[0].borderColor = darkNow ? '#0f172a' : '#ffffff';
                chart.update();
            });
        });
    </script>
@endif
@endsection
