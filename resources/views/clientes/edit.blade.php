@extends('layouts.app')

@section('title', 'Editar cliente')

@section('content')
<div class="max-w-2xl mx-auto bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-xl shadow p-6 transition-colors">
    <h1 class="text-xl font-bold text-slate-900 dark:text-white mb-4">Editar cliente</h1>

    @if ($errors->any())
        <div class="mb-4 rounded-lg bg-rose-100 dark:bg-rose-950 border border-rose-300 dark:border-rose-800 text-rose-900 dark:text-rose-200 px-4 py-3 text-sm">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('clientes.update', $cliente) }}" method="POST" class="space-y-4 text-sm">
        @csrf
        @method('PUT')

        <div>
            <label class="block font-medium text-slate-700 dark:text-slate-300 mb-1">Nombre *</label>
            <input
                type="text"
                name="nombre"
                value="{{ old('nombre', $cliente->nombre) }}"
                required
                class="w-full border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-900 dark:text-slate-100 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-sky-500"
            >
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block font-medium text-slate-700 dark:text-slate-300 mb-1">Empresa</label>
                <input
                    type="text"
                    name="empresa"
                    value="{{ old('empresa', $cliente->empresa) }}"
                    class="w-full border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-900 dark:text-slate-100 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-sky-500"
                >
            </div>
            <div>
                <label class="block font-medium text-slate-700 dark:text-slate-300 mb-1">Rubro</label>
                <input
                    type="text"
                    name="rubro"
                    value="{{ old('rubro', $cliente->rubro) }}"
                    class="w-full border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-900 dark:text-slate-100 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-sky-500"
                >
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block font-medium text-slate-700 dark:text-slate-300 mb-1">Teléfono</label>
                <input
                    type="text"
                    name="telefono"
                    value="{{ old('telefono', $cliente->telefono) }}"
                    class="w-full border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-900 dark:text-slate-100 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-sky-500"
                >
            </div>
            <div>
                <label class="block font-medium text-slate-700 dark:text-slate-300 mb-1">Correo</label>
                <input
                    type="email"
                    name="correo"
                    value="{{ old('correo', $cliente->correo) }}"
                    class="w-full border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-900 dark:text-slate-100 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-sky-500"
                >
            </div>
        </div>

        <div>
            <label class="block font-medium text-slate-700 dark:text-slate-300 mb-1">Notas</label>
            <textarea
                name="notas"
                rows="3"
                class="w-full border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-900 dark:text-slate-100 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-sky-500"
            >{{ old('notas', $cliente->notas) }}</textarea>
        </div>

        <div class="flex justify-end gap-2 pt-2">
            <a href="{{ route('clientes.index') }}" class="border border-slate-300 dark:border-slate-700 text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-800 px-4 py-2 rounded-lg transition-colors">
                Cancelar
            </a>
            <button type="submit" class="bg-sky-600 hover:bg-sky-700 text-white px-4 py-2 rounded-lg font-medium transition-colors">
                Actualizar cliente
            </button>
        </div>
    </form>
</div>
@endsection
