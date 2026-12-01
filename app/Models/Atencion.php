<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Atencion extends Model
{
    protected $table = 'atenciones';

    protected $fillable = ['turno_id', 'mascota_id', 'diagnostico', 'tratamiento', 'receta'];

    public function turno()
    {
        return $this->belongsTo(Turno::class);
    }

    public function mascota()
    {
        return $this->belongsTo(Mascota::class);
    }
}
