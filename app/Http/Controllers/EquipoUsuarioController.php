<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EquipoUsuarioController extends Controller
{
    // GET: http://localhost:8000/api/equipo-usuario (Ver qué usuarios están en qué equipos con toda su información)
    public function index()
    {
        $relaciones = DB::table('equipos_has_usuarios')
            // 1. Unir con la tabla usuarios usando tu columna exacta
            ->join('usuarios', 'equipos_has_usuarios.Usuarios_id_usuario', '=', 'usuarios.id_usuario')
            
            // 2. Unir con la tabla equipos usando tu columna exacta
            ->join('equipos', 'equipos_has_usuarios.Equipos_id_equipo', '=', 'equipos.id_equipo')
            
            // 3. Unir con la tabla roles usando tu columna exacta
            ->join('roles', 'equipos_has_usuarios.Roles_id_rol', '=', 'roles.id_rol')
            
            // 4. Seleccionamos los campos para armar el JSON idéntico al que te pide el profe
            ->select(
                'usuarios.id_usuario',
                'usuarios.nombre',
                'usuarios.apellido',
                'usuarios.correo',
                'usuarios.password',
                'equipos.id_equipo',
                'equipos.nombre_equipo',
                'equipos.Proyectos_id_proyecto',
                'roles.id_rol',
                'roles.nombre_rol'
            )
            ->get();

        return response()->json($relaciones, 200);
    }

    // POST: http://localhost:8000/api/equipo-usuario (Asociar un Usuario a un Equipo con un Rol)
    public function store(Request $request)
    {
        // Insertamos los tres campos exactos de tu phpMyAdmin
        DB::table('equipos_has_usuarios')->insert([
            'Equipos_id_equipo'   => $request->Equipos_id_equipo,
            'Usuarios_id_usuario' => $request->Usuarios_id_usuario,
            'Roles_id_rol'        => $request->Roles_id_rol ?? 1 // Si no mandan rol, por defecto pone 1
        ]);

        return response()->json([
            'message' => 'Usuario asignado al equipo con éxito'
        ], 201);
    }
}