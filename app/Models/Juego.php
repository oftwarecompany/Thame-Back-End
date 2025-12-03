<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Juego extends Model
{
    protected $table ='juegos';
    public $primaryKey = 'idJuegos';


    public function JuegoMultimedia(): BelongsToMany
    {
        return $this->belongsToMany(Multimedia::class, 'juegos_multimedia', 'Juegos_idJuegos', 'Multimedia_idMultimedia');
    }
        
    
}
