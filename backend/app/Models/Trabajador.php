<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Trabajador extends Model
{
    use SoftDeletes;
    
    protected $fillable = [
        'codigo', 'nombres', 'apellidos', 'dni', 'fecha_ingreso', 'fecha_cese',
        'sede_id', 'area_id', 'tipo_trabajador_id', 'horario_id', 'estado', 'dia_descanso'
    ];
    
    public function sede() { return $this->belongsTo(Sede::class); }
    public function area() { return $this->belongsTo(Area::class); }
    public function tipoTrabajador() { return $this->belongsTo(TipoTrabajador::class); }
    public function horario() { return $this->belongsTo(Horario::class); }
    public function marcas() { return $this->hasMany(Marca::class); }
}
