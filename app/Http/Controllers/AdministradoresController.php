<?php

namespace App\Http\Controllers;

use App\Models\Administrador;
use Illuminate\Cache\RetrievesMultipleKeys;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

use function PHPSTORM_META\map;

class AdministradoresController extends Controller
{

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(
            Administrador::all()
        );
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'Nombre'=> 'required',
            'Apellido'=> 'required',
            'email'=> 'required|email',
            'contraseña'=> 'required'

        ]);

        if($validator->fails()){
            $data =[

                'message'=>'error en la validacion de los datos',
                'errors'=>$validator->errors(),
                'status'=>400
                
            ];
            return response()->json($data,400);
            
        }

        $nuevo_Administrador = new Administrador();
        $nuevo_Administrador->Nombre = $request->Nombre;
        $nuevo_Administrador->Apellido = $request->Apellido;
        $nuevo_Administrador->email = $request->email;
        $nuevo_Administrador->contraseña = $request->contraseña;
        $nuevo_Administrador->save();

         return response()->json([
            'Respuesta'=>'Creada con exito',
            'Codigo'=>'201'
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return response()->json(
            Administrador::find($id)
        );
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $adminEditar = Administrador::find($id);
        $adminEditar->Nombre = $request->nombre;
        $adminEditar->Apellido = $request->Apellido;
        $adminEditar->email = $request->email;
        $adminEditar->contraseña = $request->contraseña;
        $adminEditar->IconoPerfil = $request->IconoPerfil;
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
