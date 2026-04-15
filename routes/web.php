<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProgramaController;
use App\Http\Controllers\CompetenciaController;
use App\Http\Controllers\ObjetivoController;
use App\Http\Controllers\CursoGestionController;

// Vista principal (Matriz y Análisis)
Route::get('/', [ProgramaController::class, 'index'])->name('matrix.index');

// Rutas de Gestión (CRUD)
Route::resource('cursos', CursoGestionController::class);
Route::resource('competencias', CompetenciaController::class);
Route::resource('objetivos', ObjetivoController::class);
