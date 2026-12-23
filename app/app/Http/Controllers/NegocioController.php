<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Negocio;
use Illuminate\Http\Request;

class NegocioController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $negocios = Negocio::with('categoria')->get();
        return view('negocios.index', compact('negocios'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categorias = Categoria::all();
        return view('negocios.create', compact('categorias'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $datos = $request->validate([
            'categoria_id' => 'required|exists:categorias,id',
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'direccion' => 'nullable|string|max:255',
            'ciudad' => 'nullable|string|max:255',
            'codigo_postal' => 'nullable|string|max:20',
            'telefono' => 'nullable|string|max:20',
            'email_contacto' => 'nullable|email|max:255',
        ]);

        $datos['usuario_id'] = auth()->id();

        Negocio::create($datos);

        return redirect()->route('negocios.index')->with('success', 'Negocio creado correctamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Negocio $negocio)
    {
        return view('negocios.show', compact('negocio'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Negocio $negocio)
    {
        $categorias = Categoria::all();
        return view('negocios.edit', compact('negocio', 'categorias'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Negocio $negocio)
    {
        $datos = $request->validate([
            'categoria_id' => 'required|exists:categorias,id',
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'direccion' => 'nullable|string|max:255',
            'ciudad' => 'nullable|string|max:255',
            'codigo_postal' => 'nullable|string|max:20',
            'telefono' => 'nullable|string|max:20',
            'email_contacto' => 'nullable|email|max:255',
        ]);

        $negocio->update($datos);

        return redirect()->route('negocios.index')->with('success', 'Negocio actualizado correctamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Negocio $negocio)
    {
        $negocio->delete();

        return redirect()->route('negocios.index')->with('success', 'Negocio eliminado correctamente.');
    }
}
