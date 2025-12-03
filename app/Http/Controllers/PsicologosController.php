<?php

namespace App\Http\Controllers;

use App\Models\Psicologo;
use Illuminate\Http\Request;

class PsicologosController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(
            Psicologo::all()
        );
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $nuevoPsicologo = New Psicologo();
        $nuevoPsicologo->Nombre = $request->Nombre;
        $nuevoPsicologo->Apellido = $request->Apellido;
        $nuevoPsicologo->Licencia = $request->Licencia;
        $nuevoPsicologo->NumeroTelefonico = $request->NumeroTelefonico;
        $nuevoPsicologo->PerfilProfesional = $request->PerfilProfesional;
        $nuevoPsicologo->contraseña = $request->contraseña;
        $nuevoPsicologo->FotoPerfil = $request->FotoPerfil;
        $nuevoPsicologo->save();
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return response()->json(
            Psicologo::find($id) 
        );
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $editarPsicologo = Psicologo::find($id);
        $editarPsicologo->Nombre = $request->Nombre;
        $editarPsicologo->Apellido = $request->Apellido;
        $editarPsicologo->Licencia = $request->Licencia;
        $editarPsicologo->NumeroTelefonico = $request->NumeroTelefonico;
        $editarPsicologo->PerfilProfesional = $request->PerfilProfesional;
        $editarPsicologo->contraseña = $request->contraseña;
        $editarPsicologo->FotoPerfil = $request->FotoPerfil;
        $editarPsicologo->save();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
