<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SprintTareaController extends Controller
{
    // GET: http://localhost:8000/api/sprint-tarea
    public function index()
    {
        $asignaciones = DB::table('sprints_has_tareas_tickets')
            // Unir con la tabla sprints
            ->join('sprints', 'sprints_has_tareas_tickets.Sprints_id_sprint', '=', 'sprints.id_sprint')
            // Unir con la tabla tareas_tickets
            ->join('tareas_tickets', 'sprints_has_tareas_tickets.Tareas_Tickets_id_tarea', '=', 'tareas_tickets.id_tarea')
            // Unir con usuarios para el responsable
            ->join('usuarios', 'sprints_has_tareas_tickets.Usuarios_id_usuario', '=', 'usuarios.id_usuario')
            // Left join con tipo_bloqueo (opcional)
            ->leftJoin('tipo_bloqueo', 'sprints_has_tareas_tickets.tipo_bloqueo_id_tipo_bloqueo', '=', 'tipo_bloqueo.id_tipo_bloqueo')
            // Seleccionar los campos que queremos
            ->select(
                'sprints_has_tareas_tickets.Sprints_id_sprint',
                'sprints_has_tareas_tickets.Tareas_Tickets_id_tarea',
                'sprints_has_tareas_tickets.Usuarios_id_usuario',
                'sprints_has_tareas_tickets.tipo_bloqueo_id_tipo_bloqueo',
                'sprints_has_tareas_tickets.fecha_bloqueo',
                'sprints_has_tareas_tickets.Tareas_Tickets_id_tarea_dependiente',
                'sprints.id_sprint',
                'sprints.nombre_sprint',
                'sprints.fecha_sprint',
                'tareas_tickets.id_tarea',
                'tareas_tickets.nombre_tarea',
                'tareas_tickets.prioridad',
                'tareas_tickets.estado',
                'usuarios.id_usuario',
                'usuarios.nombre',
                'usuarios.apellido',
                'usuarios.correo',
                'tipo_bloqueo.id_tipo_bloqueo',
                'tipo_bloqueo.nombre_bloqueo as nombre_tipo_bloqueo'
            )
            ->get();

        return response()->json($asignaciones, 200);
    }

    // POST: http://localhost:8000/api/sprint-tarea
    public function store(Request $request)
    {
        DB::table('sprints_has_tareas_tickets')->insert([
            'Sprints_id_sprint'                     => $request->Sprints_id_sprint,
            'Tareas_Tickets_id_tarea'               => $request->Tareas_Tickets_id_tarea,
            'Tareas_Tickets_id_tarea_dependiente'   => $request->Tareas_Tickets_id_tarea_dependiente ?? null,
            'tipo_bloqueo_id_tipo_bloqueo'          => $request->tipo_bloqueo_id_tipo_bloqueo ?? null, // Corregido sin la 'c'
            'fecha_bloqueo'                         => $request->fecha_bloqueo ?? null,
            'Usuarios_id_usuario'                   => $request->Usuarios_id_usuario
        ]);

        return response()->json([
            'message' => 'creado correctamente'
        ], 201);
    }
}