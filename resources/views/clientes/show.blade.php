@extends('layouts.app')

@section('title', $cliente->nombre)

@section('content')
<div class="mb-4 flex items-center justify-between gap-3">
    <a href="{{ route('clientes.index') }}" class="text-sm text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white">
        &larr; Volver a clientes
    </a>
    <a href="{{ route('clientes.edit', $cliente) }}" class="text-sm bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-800 text-slate-700 dark:text-slate-200 px-3 py-1.5 rounded-lg transition-colors">
        Editar datos del cliente
    </a>
</div>

@if ($errors->any())
    <div class="mb-4 rounded-lg bg-rose-100 dark:bg-rose-950 border border-rose-300 dark:border-rose-800 text-rose-900 dark:text-rose-200 px-4 py-3 text-sm">
        <ul class="list-disc list-inside">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    {{-- Columna izquierda: Datos del cliente --}}
    <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-xl shadow p-5 h-fit space-y-3 text-sm transition-colors">
        <div>
            <h1 class="text-xl font-bold text-slate-900 dark:text-white">{{ $cliente->nombre }}</h1>
            <p class="text-slate-500 dark:text-slate-400">{{ $cliente->empresa ?: 'Sin empresa' }}</p>
            @if ($cliente->rubro)
                <span class="inline-block mt-1 bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 text-xs px-2.5 py-0.5 rounded-full">
                    {{ $cliente->rubro }}
                </span>
            @endif
        </div>

        <div class="border-t border-slate-100 dark:border-slate-800 pt-3 space-y-1.5 text-slate-700 dark:text-slate-300">
            <div><span class="text-slate-400 dark:text-slate-500">Teléfono:</span> <span class="font-medium">{{ $cliente->telefono ?: '—' }}</span></div>
            <div><span class="text-slate-400 dark:text-slate-500">Correo:</span> <span class="font-medium">{{ $cliente->correo ?: '—' }}</span></div>
        </div>

        @php
            $waUrl = whatsapp_url($cliente->telefono, "Hola {$cliente->nombre}, te escribo para hacer seguimiento.");
        @endphp

        @if ($waUrl)
            <div class="pt-1">
                <a
                    href="{{ $waUrl }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-medium px-3 py-2 rounded-lg transition-colors"
                >
                    <span>WhatsApp</span>
                    <span>&rarr;</span>
                </a>
            </div>
        @endif

        <div class="border-t border-slate-100 dark:border-slate-800 pt-3">
            <div class="text-xs uppercase text-slate-400 dark:text-slate-500 font-semibold mb-1">Notas generales</div>
            <p class="text-slate-700 dark:text-slate-300 whitespace-pre-line">{{ $cliente->notas ?: 'Sin notas registradas.' }}</p>
        </div>
    </div>

    {{-- Columna derecha: Nuevo seguimiento + Historial --}}
    <div class="lg:col-span-2 space-y-6">
        <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-xl shadow p-5 transition-colors">
            <h2 class="text-base font-bold text-slate-900 dark:text-white mb-3">Nuevo seguimiento / tarea</h2>

            <form action="{{ route('seguimientos.store', $cliente) }}" method="POST" class="space-y-3 text-sm">
                @csrf

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div class="sm:col-span-2">
                        <label class="block font-medium text-slate-700 dark:text-slate-300 mb-1">Título o acción *</label>
                        <input
                            type="text"
                            name="titulo"
                            value="{{ old('titulo') }}"
                            required
                            placeholder="Ej: Enviar cotización, Llamar para confirmar"
                            class="w-full border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-900 dark:text-slate-100 placeholder:text-slate-400 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-sky-500"
                        >
                    </div>
                    <div>
                        <label class="block font-medium text-slate-700 dark:text-slate-300 mb-1">Fecha compromiso *</label>
                        <input
                            type="date"
                            name="fecha_compromiso"
                            value="{{ old('fecha_compromiso', now()->toDateString()) }}"
                            required
                            class="w-full border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-900 dark:text-slate-100 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-sky-500"
                        >
                    </div>
                </div>

                <div>
                    <label class="block font-medium text-slate-700 dark:text-slate-300 mb-1">Detalle / contexto</label>
                    <textarea
                        name="detalle"
                        rows="2"
                        placeholder="Puntos conversados, montos, acuerdos..."
                        class="w-full border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-900 dark:text-slate-100 placeholder:text-slate-400 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-sky-500"
                    >{{ old('detalle') }}</textarea>
                </div>

                <div class="flex justify-end">
                    <button type="submit" class="bg-sky-600 hover:bg-sky-700 text-white px-4 py-2 rounded-lg font-medium transition-colors">
                        + Guardar seguimiento
                    </button>
                </div>
            </form>
        </div>

        <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-xl shadow p-5 transition-colors">
            <h2 class="text-base font-bold text-slate-900 dark:text-white mb-3">Historial de seguimientos ({{ $seguimientos->count() }})</h2>

            <div class="divide-y divide-slate-100 dark:divide-slate-800">
                @forelse ($seguimientos as $item)
                    @php
                        $esCompletado = $item->estado === 'completado';
                        $esVencido = ! $esCompletado && $item->fecha_compromiso->isPast() && ! $item->fecha_compromiso->isToday();
                    @endphp
                    <div class="py-3 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 text-sm">
                        <div>
                            <div class="flex items-center gap-2 flex-wrap">
                                <span class="font-semibold {{ $esCompletado ? 'line-through text-slate-400 dark:text-slate-500' : 'text-slate-900 dark:text-white' }}">
                                    {{ $item->titulo }}
                                </span>

                                @if ($esCompletado)
                                    <span class="text-xs bg-emerald-100 dark:bg-emerald-950 text-emerald-800 dark:text-emerald-300 border border-transparent dark:border-emerald-800 px-2 py-0.5 rounded-full font-medium">
                                        Completado
                                    </span>
                                @elseif ($esVencido)
                                    <span class="text-xs bg-rose-100 dark:bg-rose-950 text-rose-800 dark:text-rose-300 border border-transparent dark:border-rose-800 px-2 py-0.5 rounded-full font-medium">
                                        Vencido ({{ $item->fecha_compromiso->format('d/m/Y') }})
                                    </span>
                                @else
                                    <span class="text-xs bg-amber-100 dark:bg-amber-950 text-amber-800 dark:text-amber-300 border border-transparent dark:border-amber-800 px-2 py-0.5 rounded-full font-medium">
                                        {{ $item->fecha_compromiso->format('d/m/Y') }}
                                    </span>
                                @endif
                            </div>

                            @if ($item->detalle)
                                <p class="text-slate-600 dark:text-slate-400 mt-1 whitespace-pre-line">{{ $item->detalle }}</p>
                            @endif
                        </div>

                        <div class="flex items-center gap-3 shrink-0">
                            <form action="{{ route('seguimientos.toggle', $item) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="text-xs border border-slate-300 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-800 text-slate-700 dark:text-slate-200 px-2.5 py-1.5 rounded-lg font-medium transition-colors">
                                    {{ $esCompletado ? 'Reabrir' : 'Marcar listo' }}
                                </button>
                            </form>

                            <form action="{{ route('seguimientos.destroy', $item) }}" method="POST" onsubmit="return confirm('¿Eliminar este seguimiento?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs text-rose-600 dark:text-rose-400 hover:underline">
                                    Borrar
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <p class="py-6 text-center text-slate-500 dark:text-slate-400 text-sm">
                        Aún no hay seguimientos registrados para este cliente.
                    </p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
