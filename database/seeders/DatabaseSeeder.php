<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. EL PROGRAMA
        $progId = DB::table('programas')->insertGetId([
            'nombre' => 'Ingeniería de Sistemas',
            'codigo' => 'IS-001',
            'created_at' => now(),
        ]);

        // 2. COMPETENCIAS
        $comp1 = DB::table('competencias')->insertGetId([
            'nombre' => 'Competencia 1',
            'descripcion' => 'Desarrollar soluciones algorítmicas básicas mediante lenguajes de programación estructurados.',
            'created_at' => now(),
        ]);

        $comp2 = DB::table('competencias')->insertGetId([
            'nombre' => 'Competencia 2',
            'descripcion' => 'Diseñar soluciones de software utilizando principios de orientación a objetos.',
            'created_at' => now(),
        ]);

        // 3. OBJETIVOS DE APRENDIZAJE
        $objIds = [];
        $objetivos = [
            ['c' => $comp1, 'n' => 'Objetivo 1', 'd' => 'Construir algoritmos que resuelvan problemas simples.'],
            ['c' => $comp1, 'n' => 'Objetivo 2', 'd' => 'Implementar programas utilizando estructuras de control.'],
            ['c' => $comp1, 'n' => 'Objetivo 3', 'd' => 'Depurar código identificando errores sintácticos y lógicos.'],
            ['c' => $comp2, 'n' => 'Objetivo 4', 'd' => 'Modelar problemas mediante clases y objetos.'],
            ['c' => $comp2, 'n' => 'Objetivo 5', 'd' => 'Aplicar principios de encapsulamiento, herencia y polimorfismo.'],
            ['c' => $comp2, 'n' => 'Objetivo 6', 'd' => 'Implementar aplicaciones modulares reutilizables.'],
        ];

        foreach ($objetivos as $obj) {
            $objIds[] = DB::table('objetivos_aprendizaje')->insertGetId([
                'competencia_id' => $obj['c'],
                'nombre' => $obj['n'],
                'descripcion' => $obj['d'],
                'created_at' => now(),
            ]);
        }

        // 4. CURSOS
        $cursos = [
            'Fundamentos de Programación' => 'FP-01',
            'Programación Orientada a Objetos' => 'POO-01',
            'Estructuras de Datos' => 'ED-01',
            'Bases de Datos' => 'BD-01',
            'Ingeniería de Software' => 'ISW-01',
            'Desarrollo Web' => 'DW-01',
            'Arquitectura de Software' => 'ASW-01',
            'Pruebas de Software' => 'PS-01',
            'Desarrollo de Aplicaciones Móviles' => 'DAM-01',
            'Proyecto Integrador de Software' => 'PIS-01',
        ];

        $cursoIds = [];
        foreach ($cursos as $nombre => $codigo) {
            $cursoIds[$nombre] = DB::table('cursos')->insertGetId([
                'programa_id' => $progId,
                'nombre_curso' => $nombre,
                'codigo_curso' => $codigo,
                'created_at' => now(),
            ]);
        }

        // 5. RELACIONES
        $relaciones = [
            ['curso' => 'Fundamentos de Programación', 'obj' => 0, 'nivel' => 'I'],
            ['curso' => 'Fundamentos de Programación', 'obj' => 2, 'nivel' => 'F'],

            ['curso' => 'Programación Orientada a Objetos', 'obj' => 1, 'nivel' => 'I'],
            ['curso' => 'Programación Orientada a Objetos', 'obj' => 2, 'nivel' => 'F'],
            ['curso' => 'Programación Orientada a Objetos', 'obj' => 3, 'nivel' => 'V'],

            ['curso' => 'Bases de Datos', 'obj' => 0, 'nivel' => 'V'],
            ['curso' => 'Bases de Datos', 'obj' => 2, 'nivel' => 'F'],
            ['curso' => 'Bases de Datos', 'obj' => 5, 'nivel' => 'I'],

            ['curso' => 'Ingeniería de Software', 'obj' => 1, 'nivel' => 'F'],
            ['curso' => 'Ingeniería de Software', 'obj' => 2, 'nivel' => 'I'],

            ['curso' => 'Desarrollo Web', 'obj' => 3, 'nivel' => 'I'],
            ['curso' => 'Desarrollo Web', 'obj' => 5, 'nivel' => 'F'],

            ['curso' => 'Arquitectura de Software', 'obj' => 0, 'nivel' => 'F'],
            ['curso' => 'Arquitectura de Software', 'obj' => 3, 'nivel' => 'V'],

            ['curso' => 'Pruebas de Software', 'obj' => 1, 'nivel' => 'V'],
            ['curso' => 'Pruebas de Software', 'obj' => 2, 'nivel' => 'F'],

            ['curso' => 'Desarrollo de Aplicaciones Móviles', 'obj' => 0, 'nivel' => 'I'],
            ['curso' => 'Desarrollo de Aplicaciones Móviles', 'obj' => 2, 'nivel' => 'F'],

            ['curso' => 'Proyecto Integrador de Software', 'obj' => 1, 'nivel' => 'I'],
            ['curso' => 'Proyecto Integrador de Software', 'obj' => 2, 'nivel' => 'V'],
            ['curso' => 'Proyecto Integrador de Software', 'obj' => 5, 'nivel' => 'F'],
        ];

        foreach ($relaciones as $rel) {
            DB::table('objetivos_curso')->insert([
                'curso_id' => $cursoIds[$rel['curso']],
                'objetivo_id' => $objIds[$rel['obj']],
                'nivel_contribucion' => $rel['nivel'],
                'created_at' => now(),
            ]);
        }
    }
}
