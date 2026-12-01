<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Turno extends Model
{
    protected $fillable = ['mascota_id', 'fecha', 'tipo', 'motivo', 'estado'];

    public function mascota()
    {
        return $this->belongsTo(Mascota::class);
    }

    public function atencion()
    {
        return $this->hasOne(Atencion::class);
    }
}
