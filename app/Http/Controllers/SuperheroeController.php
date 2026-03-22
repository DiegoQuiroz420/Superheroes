<?php

namespace App\Http\Controllers;

use App\Models\Superheroe;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SuperheroeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
    $superheroes = Superheroe::all();
    return view('superheroes.index', compact('superheroes'));
    $superheroe = Superheroe::findOrFail($id);
    return view('superheroes.show', compact('superheroe'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('superheroes.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nombre_real' => 'required|max:100',
            'nombre_heroe' => 'required|max:100',
            'foto' => 'required|url',
            'informacion' => 'required'
        ]);

        Superheroe::create($request->all());

        return redirect()->route('superheroes.index')
            ->with('success', 'Superhéroe creado correctamente 🦸‍♂️');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $superheroe = Superheroe::findOrFail($id);
        return view('superheroes.show', compact('superheroe'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $superheroe = Superheroe::findOrFail($id);
    return view('superheroes.edit', compact('superheroe'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'nombre_real' => 'required|max:100',
            'nombre_heroe' => 'required|max:100',
            'foto' => 'required|url',
            'informacion' => 'required'
        ]);

        $superheroe = Superheroe::findOrFail($id);
        $superheroe->update($request->all());

        return redirect()->route('superheroes.index')
            ->with('success', 'Superhéroe actualizado correctamente ✏️');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $superheroe = Superheroe::findOrFail($id);
    $superheroe->delete();

    return redirect()->route('superheroes.index');
    }
}
