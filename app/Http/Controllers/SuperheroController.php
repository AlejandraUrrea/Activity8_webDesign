<?php

namespace App\Http\Controllers;

use App\Models\Superhero;
use Illuminate\Http\Request;

class SuperheroController extends Controller
{
    // 1. LISTAR: Muestra todos los superhéroes
    public function index()
    {
        $superheroes = Superhero::all();
        return view('superheroes.index', compact('superheroes'));
    }

    // 2. FORMULARIO CREAR: Muestra la vista para registrar
    public function create()
    {
        return view('superheroes.create');
    }

    // 3. GUARDAR: Procesa los datos del formulario 'create'
    public function store(Request $request)
    {
        $request->validate([
            'real_name' => 'required',
            'hero_name' => 'required',
            'photo_url' => 'required|url',
            'additional_info' => 'required'
        ]);

        Superhero::create($request->all());
        return redirect()->route('superheroes.index')->with('success', 'Héroe registrado con éxito.');
    }

    // 4. VER DETALLE: Muestra la ficha de un solo héroe
    public function show(Superhero $superhero)
    {
        return view('superheroes.show', compact('superhero'));
    }

    // 5. FORMULARIO EDITAR: Muestra los datos actuales para cambiarlos
    public function edit(Superhero $superhero)
    {
        return view('superheroes.edit', compact('superhero'));
    }

    // 6. ACTUALIZAR: Procesa los datos del formulario 'edit'
    public function update(Request $request, Superhero $superhero)
    {
        $request->validate([
            'real_name' => 'required',
            'hero_name' => 'required',
            'photo_url' => 'required|url',
            'additional_info' => 'required'
        ]);

        $superhero->update($request->all());
        return redirect()->route('superheroes.index')->with('success', 'Héroe actualizado.');
    }

    // 7. ELIMINAR: Borra al héroe de la base de datos
    public function destroy(Superhero $superhero)
    {
        $superhero->delete();
        return redirect()->route('superheroes.index')->with('success', 'Héroe eliminado.');
    }
}