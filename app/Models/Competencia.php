<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Competencia extends Model
{
    use HasFactory;

    /**
     * Nombre de la tabla asociada al modelo.
     * Se define explícitamente para asegurar la vinculación correcta con la base de datos.
     */
    protected $table = 'competencias';

    /**
     * Atributos habilitados para asignación masiva.
     * Permite la creación simplificada de competencias desde formularios.
     */
    protected $fillable = [
        'nombre',
        'descripcion'
    ];

    /**
     * Relación de uno a muchos (1:N) con Objetivos de Aprendizaje.
     * Una competencia sirve como categoría principal para múltiples objetivos específicos.
     */
    public function objetivos()
    {
        // Se especifica 'competencia_id' como la llave foránea en la tabla de objetivos.
        return $this->hasMany(ObjetivoAprendizaje::class, 'competencia_id');
    }
}
