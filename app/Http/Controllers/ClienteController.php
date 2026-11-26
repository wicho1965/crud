<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use Illuminate\Http\Request;

class ClienteController extends Controller
{
    public function show(Cliente $cliente)
    {
        $seguimientos = $cliente->seguimientos()
            ->orderByRaw("CASE WHEN estado = 'pendiente' THEN 0 ELSE 1 END")
            ->orderBy('fecha_compromiso', 'asc')
            ->get();

        return view('clientes.show', compact('cliente', 'seguimientos'));
    }

    public function index(Request $request)
    {
        $buscar = trim((string) $request->query('q', ''));

        $clientes = Cliente::query()
            ->when($buscar !== '', function ($query) use ($buscar) {
                $termino = '%' . $buscar . '%';
                $query->where(function ($sub) use ($termino) {
                    $sub->where('nombre', 'ilike', $termino)
                        ->orWhere('empresa', 'ilike', $termino)
                        ->orWhere('correo', 'ilike', $termino)
                        ->orWhere('rubro', 'ilike', $termino);
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('clientes.index', compact('clientes', 'buscar'));
    }

    public function create()
    {
        return view('clientes.create');
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'nombre'  => ['required', 'string', 'max:150'],
            'empresa' => ['nullable', 'string', 'max:150'],
            'telefono'=> ['nullable', 'string', 'max:50'],
            'correo'  => ['nullable', 'email', 'max:150'],
            'rubro'   => ['nullable', 'string', 'max:120'],
            'notas'   => ['nullable', 'string'],
        ]);

        Cliente::create($datos);

        return redirect()
            ->route('clientes.index')
            ->with('success', 'Cliente creado correctamente.');
    }

    public function edit(Cliente $cliente)
    {
        return view('clientes.edit', compact('cliente'));
    }

    public function update(Request $request, Cliente $cliente)
    {
        $datos = $request->validate([
            'nombre'  => ['required', 'string', 'max:150'],
            'empresa' => ['nullable', 'string', 'max:150'],
            'telefono'=> ['nullable', 'string', 'max:50'],
            'correo'  => ['nullable', 'email', 'max:150'],
            'rubro'   => ['nullable', 'string', 'max:120'],
            'notas'   => ['nullable', 'string'],
        ]);

        $cliente->update($datos);

        return redirect()
            ->route('clientes.index')
            ->with('success', 'Cliente actualizado correctamente.');
    }

    public function destroy(Cliente $cliente)
    {
        $cliente->delete();

        return redirect()
            ->route('clientes.index')
            ->with('success', 'Cliente eliminado.');
    }
}
