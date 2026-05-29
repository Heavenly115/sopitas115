<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SprintTareaUsuarioController extends Controller
{
    /**
     * GET: http://localhost:8000/api/sprint-tarea-usuario
     * 
     * Obtiene todas las asignaciones de usuarios a tareas en sprints
     */
    public function index()
    {
        try {
            $asignaciones = DB::table('sprints_has_tareas_tickets_has_usuarios')
                // Unir con sprints_has_tareas_tickets
                ->join('sprints_has_tareas_tickets', function ($join) {
                    $join->on('sprints_has_tareas_tickets_has_usuarios.sprints_has_tareas_tickets_Sprints_id_sprint', '=', 'sprints_has_tareas_tickets.Sprints_id_sprint')
                        ->on('sprints_has_tareas_tickets_has_usuarios.sprints_has_tareas_tickets_Tareas_Tickets_id_tarea', '=', 'sprints_has_tareas_tickets.Tareas_Tickets_id_tarea');
                })
                // Unir con sprints
                ->join('sprints', 'sprints_has_tareas_tickets.Sprints_id_sprint', '=', 'sprints.id_sprint')
                // Unir con tareas_tickets
                ->join('tareas_tickets', 'sprints_has_tareas_tickets.Tareas_Tickets_id_tarea', '=', 'tareas_tickets.id_tarea')
                // Unir con usuarios (la columna de usuarios de la tabla pivote)
                ->join('usuarios', 'sprints_has_tareas_tickets_has_usuarios.usuarios_id_usuario', '=', 'usuarios.id_usuario')
                // Seleccionar los campos que queremos
                ->select(
                    'sprints_has_tareas_tickets_has_usuarios.sprints_has_tareas_tickets_Sprints_id_sprint',
                    'sprints_has_tareas_tickets_has_usuarios.sprints_has_tareas_tickets_Tareas_Tickets_id_tarea',
                    'sprints_has_tareas_tickets_has_usuarios.usuarios_id_usuario',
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
                    'usuarios.correo'
                )
                ->get();

            return response()->json($asignaciones, 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al obtener asignaciones',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * POST: http://localhost:8000/api/sprint-tarea-usuario
     * 
     * Crea una nueva asignación de usuario a tarea en sprint
     */
    public function store(Request $request)
    {
        try {
            // Validar entrada
            $validated = $request->validate([
                'sprints_has_tareas_tickets_Sprints_id_sprint' => 'required|integer|exists:sprints,id_sprint',
                'sprints_has_tareas_tickets_Tareas_Tickets_id_tarea' => 'required|integer|exists:tareas_tickets,id_tarea',
                'usuarios_id_usuario' => 'required|integer|exists:usuarios,id_usuario'
            ]);

            // Verificar que la combinación sprint-tarea existe
            $exists = DB::table('sprints_has_tareas_tickets')
                ->where('Sprints_id_sprint', $validated['sprints_has_tareas_tickets_Sprints_id_sprint'])
                ->where('Tareas_Tickets_id_tarea', $validated['sprints_has_tareas_tickets_Tareas_Tickets_id_tarea'])
                ->exists();

            if (!$exists) {
                return response()->json([
                    'message' => 'La combinación de sprint y tarea no existe'
                ], 422);
            }

            // Verificar que la asignación no exista ya
            $alreadyExists = DB::table('sprints_has_tareas_tickets_has_usuarios')
                ->where('sprints_has_tareas_tickets_Sprints_id_sprint', $validated['sprints_has_tareas_tickets_Sprints_id_sprint'])
                ->where('sprints_has_tareas_tickets_Tareas_Tickets_id_tarea', $validated['sprints_has_tareas_tickets_Tareas_Tickets_id_tarea'])
                ->where('usuarios_id_usuario', $validated['usuarios_id_usuario'])
                ->exists();

            if ($alreadyExists) {
                return response()->json([
                    'message' => 'Este usuario ya está asignado a esta tarea en este sprint'
                ], 422);
            }

            DB::table('sprints_has_tareas_tickets_has_usuarios')->insert([
                'sprints_has_tareas_tickets_Sprints_id_sprint' => $validated['sprints_has_tareas_tickets_Sprints_id_sprint'],
                'sprints_has_tareas_tickets_Tareas_Tickets_id_tarea' => $validated['sprints_has_tareas_tickets_Tareas_Tickets_id_tarea'],
                'usuarios_id_usuario' => $validated['usuarios_id_usuario']
            ]);

            return response()->json([
                'message' => 'Asignación triple creada con éxito'
            ], 201);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'message' => 'Errores de validación',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al crear asignación',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}