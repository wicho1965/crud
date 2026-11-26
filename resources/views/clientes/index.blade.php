@extends('layouts.app')

@section('title', 'Clientes')

@section('content')
<div class="bg-white dark:bg-slate-900 border border-transparent dark:border-slate-800 rounded-xl shadow p-5 transition-colors">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-5">
        <div>
            <h1 class="text-xl font-bold text-slate-900 dark:text-white">Clientes</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400">Agenda base para registrar y ubicar contactos rápidamente.</p>
        </div>

        <form method="GET" action="{{ route('clientes.index') }}" class="flex gap-2">
            <input
                type="text"
                name="q"
                value="{{ $buscar }}"
                placeholder="Buscar nombre, empresa, correo..."
                class="border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-900 dark:text-slate-100 placeholder:text-slate-400 rounded-lg px-3 py-2 text-sm w-64 focus:outline-none focus:ring-2 focus:ring-sky-500"
            >
            <button type="submit" class="bg-slate-800 hover:bg-slate-900 dark:bg-sky-600 dark:hover:bg-sky-700 text-white px-4 py-2 rounded-lg text-sm font-medium">
                Buscar
            </button>
            @if ($buscar !== '')
                <a href="{{ route('clientes.index') }}" class="border border-slate-300 dark:border-slate-700 text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800 px-3 py-2 rounded-lg text-sm">
                    Limpiar
                </a>
            @endif
        </form>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse text-sm">
            <thead>
                <tr class="border-b border-slate-200 dark:border-slate-800 text-slate-500 dark:text-slate-400 uppercase text-xs">
                    <th class="py-3 px-3">Nombre</th>
                    <th class="py-3 px-3">Empresa / Rubro</th>
                    <th class="py-3 px-3">Contacto</th>
                    <th class="py-3 px-3 text-right">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                @forelse ($clientes as $cliente)
                    <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/60 transition-colors">
                        <td class="py-3 px-3 font-medium text-slate-900 dark:text-white">
                            <a href="{{ route('clientes.show', $cliente) }}" class="text-sky-700 dark:text-sky-400 hover:underline font-semibold">
                                {{ $cliente->nombre }}
                            </a>
                        </td>
                        <td class="py-3 px-3 text-slate-600 dark:text-slate-300">
                            <div>{{ $cliente->empresa ?: '—' }}</div>
                            @if ($cliente->rubro)
                                <div class="text-xs text-slate-400 dark:text-slate-500">{{ $cliente->rubro }}</div>
                            @endif
                        </td>
                        <td class="py-3 px-3 text-slate-600 dark:text-slate-300">
                            <div>{{ $cliente->telefono ?: '—' }}</div>
                            @if ($waFila = whatsapp_url($cliente->telefono))
                                <a href="{{ $waFila }}" target="_blank" rel="noopener noreferrer" class="text-xs text-emerald-600 dark:text-emerald-400 hover:underline">
                                    Abrir WhatsApp
                                </a>
                            @endif
                            <div class="text-xs text-slate-500 dark:text-slate-400">{{ $cliente->correo ?: '' }}</div>
                        </td>
                        <td class="py-3 px-3 text-right whitespace-nowrap">
                            <a href="{{ route('clientes.edit', $cliente) }}" class="text-sky-600 dark:text-sky-400 hover:underline font-medium mr-3">
                                Editar
                            </a>
                            <form action="{{ route('clientes.destroy', $cliente) }}" method="POST" class="inline" onsubmit="return confirm('¿Eliminar este cliente?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-rose-600 dark:text-rose-400 hover:underline font-medium">
                                    Eliminar
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="py-8 text-center text-slate-500 dark:text-slate-400">
                            No hay clientes registrados todavía. Haz clic en <strong>+ Nuevo cliente</strong> para agregar el primero.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $clientes->links() }}
    </div>
</div>
@endsection
