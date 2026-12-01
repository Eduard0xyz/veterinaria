<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Recordatorio extends Model
{
    protected $fillable = ['mascota_id', 'tipo', 'fecha', 'nota'];

    public function mascota()
    {
        return $this->belongsTo(Mascota::class);
    }
}
