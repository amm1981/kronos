<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Horario extends Model
{
    protected $fillable = ['nombre'];
    
    public function dias()
    {
        return $this->hasMany(HorarioDia::class);
    }
    
    public function tiposTrabajador()
    {
        return $this->belongsToMany(TipoTrabajador::class, 'horario_tipo_trabajador');
    }
}
