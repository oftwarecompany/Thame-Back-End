<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PacienteJuego extends Model
{
    protected $table ='paciente_juegos';
    public $primaryKey = 'Paciente_idPaciente';
    public $timestamps = false;
    protected $fillable = [
    'Paciente_idPaciente',
    'Juegos_idJuegos',
    'Puntaje',
    // ... otros campos
];
}
