<?php

namespace App\Http\Controllers;

use App\Models\AdminPaciente;
use Illuminate\Http\Request;
use Monolog\Handler\ElasticsearchHandler;

class AdminPacienteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(
            AdminPaciente::all()
        );
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $nueAdminPaciente = new AdminPaciente();
        $nueAdminPaciente->Paciente_idPaciente = $request->Paciente_idPaciente;
        $nueAdminPaciente->Administrador_IdAdministrador = $request->Administrador_IdAdministrador;
        $nueAdminPaciente->Descripcion = $request->Descripcion;
        $nueAdminPaciente->save();
         return response()->json([
            'Respuesta'=>'Entrada creada con exito',
            'Codigo'=>'201'
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return response()->json(
            AdminPaciente::find($id)
        );
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $editaradminPaciente = AdminPaciente::where('Administrador_IdAdministrador', $id)
            ->where('Paciente_idPaciente', $request->Paciente_idPaciente);

        if ($editaradminPaciente) {
            $editaradminPaciente->update([
                'Descripcion' => $request->Descripcion
            ]);
            return response()->json(
                ['respuesta' => 'se actualizo con exito', 'registro' => $editaradminPaciente]
            );
        }else{
            return response()->json([
                'respuesta'=>'algo salio mal'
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
