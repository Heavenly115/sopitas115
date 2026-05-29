<?php

namespace App\Http\Controllers;

use App\Models\Proyecto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProyectoController extends Controller
{
    // GET: http://localhost:8000/api/proyectos
    public function index()
    {
        // Traer proyectos con los equipos asociados
        $proyectos = DB::table('proyectos')
            // Hacer un left join para incluir proyectos sin equipos también
            ->leftJoin('equipos', 'proyectos.id_proyecto', '=', 'equipos.Proyectos_id_proyecto')
            // Seleccionar los campos que queremos
            ->select(
                'proyectos.id_proyecto',
                'proyectos.nombre_proyecto',
                'equipos.id_equipo',
                'equipos.nombre_equipo'
            )
            ->get();

        return response()->json($proyectos, 200);
    }

    // POST: http://localhost:8000/api/proyectos
    public function store(Request $request)
    {
        // Guardamos usando el nombre exacto de tu columna
        $proyecto = Proyecto::create([
            'nombre_proyecto' => $request->nombre_proyecto
        ]);

        return response()->json($proyecto, 201);
    }
}