<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reloj extends Model
{
    use HasFactory;

    protected $table = 'relojes';

    protected $fillable = [
        'nombre',
        'ip',
        'puerto',
        'estado',
        'sede_id',
    ];

    public function sede()
    {
        return $this->belongsTo(Sede::class);
    }
}
