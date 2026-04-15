<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Programa extends Model
{
    /**
     * Define una relación de uno a muchos con el modelo Curso.
     * Un programa puede tener múltiples cursos asociados.
     */
    public function cursos()
    {
        return $this->hasMany(Curso::class);
    }
}
