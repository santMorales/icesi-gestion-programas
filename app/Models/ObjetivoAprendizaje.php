<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class ObjetivoAprendizaje extends Model
{
    protected $table = 'objetivos_aprendizaje';

    /**
     * ATRIBUTOS QUE SE PUEDEN LLENAR MASIVAMENTE
     * Esto permite que el controlador guarde los datos del modal.
     */
    protected $fillable = [
        'nombre',
        'descripcion',
        'competencia_id' // Muy importante para la relación 1 a N
    ];

    /**
     * Relación con Competencia (Inversa)
     * Un objetivo pertenece a una sola competencia.
     */
    public function competencia(): BelongsTo
    {
        return $this->belongsTo(Competencia::class, 'competencia_id');
    }

    /**
     * Relación con Cursos (Muchos a Muchos)
     * Incluye el campo extra 'nivel_contribucion' (I, F, V).
     */
    public function cursos(): BelongsToMany
    {
        return $this->belongsToMany(Curso::class, 'objetivos_curso', 'objetivo_id', 'curso_id')
                    ->withPivot('nivel_contribucion')
                    ->withTimestamps();
    }
}
