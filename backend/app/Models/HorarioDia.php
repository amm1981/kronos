<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HorarioDia extends Model
{
    protected $fillable = [
        'horario_id', 'dia_semana', 'hora_entrada', 'hora_salida',
        'tiene_refrigerio', 'inicio_refrigerio', 'fin_refrigerio', 'horas_efectivas'
    ];
    
    public function horario()
    {
        return $this->belongsTo(Horario::class);
    }
}
