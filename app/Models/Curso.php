<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Curso extends Model
{
    /**
     * Atributos habilitados para asignación masiva.
     * Define los campos que se pueden registrar mediante los métodos create() o update().
     */
    protected $fillable = [
        'nombre_curso',
        'codigo_curso',
        'programa_id'
    ];

    /**
     * Relación inversa (N:1) con Programa.
     * Cada curso pertenece a un único programa académico.
     */
    public function programa()
    {
        return $this->belongsTo(Programa::class);
    }

    /**
     * Relación Muchos a Muchos (N:M) con Objetivos de Aprendizaje.
     * Conecta con la tabla intermedia 'objetivos_curso', rescatando el nivel de
     * contribución y las marcas de tiempo de la asociación.
     */
    public function objetivos()
    {
        return $this->belongsToMany(ObjetivoAprendizaje::class, 'objetivos_curso', 'curso_id', 'objetivo_id')
            ->withPivot('nivel_contribucion')
            ->withTimestamps();
    }
}
