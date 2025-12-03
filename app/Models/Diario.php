<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Diario extends Model
{
    protected $table ='diario_emociones';
    public $primaryKey = 'idDiarioEmociones';
    public $timestamps = false;
}
