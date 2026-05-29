<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SprintProyectoController extends Controller
{
    // GET: http://localhost:8000/api/sprint-proyecto (Ver qué sprints están en qué proyectos)
    public function index()
    {
        $relaciones = DB::table('sprints_has_proyectos')
            // Unir con la tabla sprints
            ->join('sprints', 'sprints_has_proyectos.sprints_id_sprint', '=', 'sprints.id_sprint')
            // Unir con la tabla proyectos
            ->join('proyectos', 'sprints_has_proyectos.proyectos_id_proyecto', '=', 'proyectos.id_proyecto')
            // Seleccionar los campos que queremos
            ->select(
                'sprints_has_proyectos.sprints_id_sprint',
                'sprints_has_proyectos.proyectos_id_proyecto',
                'sprints.id_sprint',
                'sprints.nombre_sprint',
                'sprints.fecha_sprint',
                'sprints.semana_sprint',
                'proyectos.id_proyecto',
                'proyectos.nombre_proyecto'
            )
            ->get();

        return response()->json($relaciones, 200);
    }

    // POST: http://localhost:8000/api/sprint-proyecto (Asociar un Sprint a un Proyecto)
    public function store(Request $request)
    {
        // Insertamos directamente los IDs que mandes desde Postman
        DB::table('sprints_has_proyectos')->insert([
            'sprints_id_sprint'      => $request->sprints_id_sprint,
            'proyectos_id_proyecto' => $request->proyectos_id_proyecto
        ]);

        return response()->json([
            'message' => 'Sprint asociado al Proyecto con éxito'
        ], 201);
    }
}