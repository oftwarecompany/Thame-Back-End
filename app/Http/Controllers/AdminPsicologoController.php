<?php

namespace App\Http\Controllers;

use App\Models\AdminPsicologo;
use Illuminate\Http\Request;

class AdminPsicologoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(
            AdminPsicologo::all()
        );
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $nuevoAdminPsicologo = New AdminPsicologo();
        $nuevoAdminPsicologo->Psicologo_idPsicologo = $request->Psicologo_idPsicologo;
        $nuevoAdminPsicologo->Administrador_IdAdministrador = $request->Administrador_IdAdministrador;
        $nuevoAdminPsicologo->Descripcion = $request->Descripcion;
        $nuevoAdminPsicologo->save();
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
            AdminPsicologo::find($id)
        );
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $editaradminPsicologo = AdminPsicologo::where('Administrador_IdAdministrador', $id)
            ->where('Psicologo_idPsicologo', $request->Psicologo_idPsicologo);

        if ($editaradminPsicologo) {
            $editaradminPsicologo->update([
                'Descripcion' => $request->Descripcion
            ]);
            return response()->json(
                ['respuesta' => 'se actualizo con exito', 'registro' => $editaradminPsicologo]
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
