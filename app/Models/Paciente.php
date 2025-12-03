<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Paciente extends Model
{
    protected $table = "pacientes";

    //Si tu llave primaria no se llama "id" tendrás que indicarle el nombre manualmente con este código
    protected $primaryKey = "idPaciente";
}