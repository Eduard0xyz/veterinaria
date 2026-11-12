<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Turno extends Model
{
    protected $fillable = ['mascota_id', 'fecha', 'motivo', 'estado'];

    public function mascota()
    {
        return $this->belongsTo(Mascota::class);
    }
}
