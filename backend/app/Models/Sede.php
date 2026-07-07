<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Sede extends Model
{
    use SoftDeletes;
    
    protected $fillable = ['nombre', 'descripcion', 'estado'];
    
    public function areas()
    {
        return $this->hasMany(Area::class);
    }

    public function trabajadores()
    {
        return $this->hasMany(Trabajador::class);
    }
}
