<?php

namespace App\Http\Controllers;

use App\Models\Paciente;
use Illuminate\Http\Request;

class PacientesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(
            Paciente::all()
        );
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $nuevo_paciente = new Paciente;
        $nuevo_paciente->Nombre = $request->nombre;
        $nuevo_paciente->Apellido = $request->apellido;
        $nuevo_paciente->email = $request->email;
        $nuevo_paciente->FechaRegistro = $request->FechaRegistro;
        $nuevo_paciente->NivelTAS_20 = $request->NivelTAS_20;
        $nuevo_paciente->Psicologo_idPsicologo = $request->Psicologo_idPsicologo;
        $nuevo_paciente->Contraseña = $request->Contraseña;
        $nuevo_paciente->IconoPerfil = $request->IconoPerfil;
        $nuevo_paciente->save();
        

        return response()->json([
            'Respuesta' => 'Entrada creada con exito',
            'Codigo' => '201'
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return response()->json(
            Paciente::find($id)
        );
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $paciente_editar = Paciente::find($id);
        $paciente_editar->Nombre = $request->nombre;
        $paciente_editar->Apellido = $request->apellido;
        $paciente_editar->email = $request->email;
        $paciente_editar->FechaRegistro = $request->FechaRegistro;
        $paciente_editar->NivelTAS_20 = $request->NivelTAS_20;
        $paciente_editar->Psicologo_idPsicologo = $request->Psicologo_idPsicologo;
        $paciente_editar->Contraseña = $request->Contraseña;
        $paciente_editar->IconoPerfil = $request->IconoPerfil;
        $paciente_editar->save();

        return response()->json($paciente_editar);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $paciente_eliminar = Paciente::find($id);
        $paciente_eliminar->delete();

        return response()->json(true);
    }



    // En caso de requerir una ruta para un caso muy especifico, hacer esto
    // public function peticionExotica(){
    //     return response()->json(
    //         'Respuesta exotica'
    //     );
    // }
}
