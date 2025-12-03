<?php

namespace App\Http\Controllers;

use App\Models\PacienteJuego;
use Illuminate\Http\Request;
use ReturnTypeWillChange;
use SebastianBergmann\Environment\Console;

class PacienteJuegosController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(
            PacienteJuego::all()
        );
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $nuevoPacienteJuego = new PacienteJuego();
        $nuevoPacienteJuego->Paciente_idPaciente = $request->Paciente_idPaciente;
        $nuevoPacienteJuego->Juegos_idJuegos = $request->Juegos_idJuegos;
        $nuevoPacienteJuego->Puntaje = $request->Puntaje;
        $nuevoPacienteJuego->save();
    }

    /**
     * Display the specified resource.
     * mandar un patch en vez de un post
     */
    public function show(string $id)
    {
        return response()->json(
            PacienteJuego::find($id)
        );
    }

    /**
     * Update the specified resource in storage.
     */
public function update(Request $request, string $id)
    {
        $consulta = PacienteJuego::where('Juegos_idJuegos', $request->Juegos_idJuegos)
            ->where('Paciente_idPaciente', $id);
           
        $registro = $consulta->first();
        
        if ($registro) {
            $consulta->update([
                "Puntaje" => $request->Puntaje,
            ]);
            return response()->json([
            'Respuesta'=>'Entrada editada con exito',
            'Codigo'=>'200'
        ]);
        } else {
            $nuevoRegistro = new PacienteJuego();
            $nuevoRegistro->Paciente_idPaciente = $id;
            $nuevoRegistro->Juegos_idJuegos = $request->Juegos_idJuegos;
            $nuevoRegistro->Puntaje = $request->Puntaje;
            $nuevoRegistro->save();
             return response()->json([
            'Respuesta'=>'Entrada creada con exito',
            'Codigo'=>'201'
        ]);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
