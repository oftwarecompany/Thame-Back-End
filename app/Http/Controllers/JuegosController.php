<?php

namespace App\Http\Controllers;

use App\Models\Juego;
use App\Models\PacienteJuego;
use Illuminate\Http\Request;

class JuegosController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $juegos = Juego::with('JuegoMultimedia')->get();
        return response()->json($juegos
        );
         return response()->json([
            'Respuesta'=>'Entrada creada con exito',
            'Codigo'=>'201'
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $nuevoJuego = New Juego();
        $nuevoJuego->Nombre = $request->Nombre;
        $nuevoJuego->save();
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $juego = Juego::with('JuegoMultimedia')->find($id);
        return response()->json($juego);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
