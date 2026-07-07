<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Marca extends Model
{
    protected $fillable = [
        'trabajador_id', 'fecha', 'hora_entrada', 'hora_entrada_calculada', 'hora_salida', 'hora_salida_calculada',
        'minutos_tardanza', 'minutos_extras', 'estado_asistencia', 'observacion'
    ];
    
    public function trabajador() { return $this->belongsTo(Trabajador::class); }
}
