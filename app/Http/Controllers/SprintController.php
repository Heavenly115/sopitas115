<?php

namespace App\Http\Controllers;

use App\Models\Sprint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SprintController extends Controller
{
    // GET: http://localhost:8000/api/sprints
    public function index()
    {
        $sprints = DB::table('sprints')
            // Unir con sprints_has_proyectos para traer los proyectos asociados
            ->leftJoin('sprints_has_proyectos', 'sprints.id_sprint', '=', 'sprints_has_proyectos.sprints_id_sprint')
            // Unir con la tabla proyectos
            ->leftJoin('proyectos', 'sprints_has_proyectos.proyectos_id_proyecto', '=', 'proyectos.id_proyecto')
            // Seleccionar los campos que queremos
            ->select(
                'sprints.id_sprint',
                'sprints.nombre_sprint',
                'sprints.fecha_sprint',
                'sprints.semana_sprint',
                'proyectos.id_proyecto',
                'proyectos.nombre_proyecto'
            )
            ->get();

        return response()->json($sprints, 200);
    }

    // POST: http://localhost:8000/api/sprints
    public function store(Request $request)
    {
        $sprint = Sprint::create([
            'nombre_sprint' => $request->nombre_sprint,
            'fecha_sprint'  => $request->fecha_sprint,
            'semana_sprint' => $request->semana_sprint
        ]);

        return response()->json($sprint, 201);
    }
}