<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TipoTrabajador extends Model
{
    protected $fillable = ['nombre', 'estado'];
    
    public function horarios()
    {
        return $this->belongsToMany(Horario::class, 'horario_tipo_trabajador');
    }
}
