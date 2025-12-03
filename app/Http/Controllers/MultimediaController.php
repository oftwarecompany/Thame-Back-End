<?php

namespace App\Http\Controllers;

use App\Models\Multimedia;
use Illuminate\Http\Request;
use Psy\Command\EditCommand;

class MultimediaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(
            Multimedia::all()
        );
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $multi = new Multimedia();
        $multi->Tipo = $request->Tipo;
        $multi->Ubicacion = $request->Ubicacion;
        $multi->save();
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
            Multimedia::find($id)
        );
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $editar_multimedia = Multimedia::find($id);
        $editar_multimedia->Tipo = $request->Tipo;
        $editar_multimedia->Ubicacion = $request->Ubicacion;
        $editar_multimedia->save();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
