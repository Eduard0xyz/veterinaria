<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mascota extends Model
{
    protected $fillable = ['user_id', 'nombre', 'especie', 'raza', 'fecha_nacimiento'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function turnos()
    {
        return $this->hasMany(Turno::class);
    }
        public function atenciones()
    {
        return $this->hasMany(Atencion::class);
    }
}
