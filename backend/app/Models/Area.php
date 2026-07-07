<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\SoftDeletes;

class Area extends Model
{
    use SoftDeletes;
    
    protected $fillable = ['nombre', 'sede_id', 'estado'];

    public function sede() {
        return $this->belongsTo(Sede::class);
    }
}
