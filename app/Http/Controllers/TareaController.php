<?php

namespace App\Http\Controllers;

use App\Models\Tarea;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TareaController extends Controller
{
    // GET: http://localhost:8000/api/tareas
    public function index()
    {
        $tareas = DB::table('tareas_tickets')
            // Unir con la tabla tipos_tareas para traer el tipo de tarea
            ->leftJoin('tipos_tareas', 'tareas_tickets.tipo_tarea_id_tipo_tarea', '=', 'tipos_tareas.id_tipo_tarea')
            // Seleccionar los campos que queremos
            ->select(
                'tareas_tickets.id_tarea',
                'tareas_tickets.nombre_tarea',
                'tareas_tickets.tipo_tarea_id_tipo_tarea',
                'tipos_tareas.id_tipo_tarea',
                'tipos_tareas.nombre_tipo_tarea',
                'tareas_tickets.prioridad',
                'tareas_tickets.estado',
                'tareas_tickets.estimacion'
            )
            ->get();

        return response()->json($tareas, 200);
    }

    // POST: http://localhost:8000/api/tareas
    public function store(Request $request)
    {
        $tarea = Tarea::create([
            'nombre_tarea'             => $request->nombre_tarea,
            'tipo_tarea_id_tipo_tarea' => $request->tipo_tarea_id_tipo_tarea,
            'prioridad'                => $request->prioridad,
            'estado'                   => $request->estado ?? 'Pendiente',
            'estimacion'               => $request->estimacion
        ]);

        return response()->json($tarea, 201);
    }
}