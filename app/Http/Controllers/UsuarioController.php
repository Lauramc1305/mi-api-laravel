<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Usuario;

class UsuarioController extends Controller
{
       public function guardar(Request $request)
{
    // Validar que lleguen todos los campos
    $request->validate([
        'nombre' => 'required|string|max:255',
        'apellido' => 'required|string|max:255',
        'email' => 'required|email|unique:usuarios,email',
        'contraseña' => 'required|string|min:6',
        'confirmacion_contraseña' => 'required|string|same:contraseña',
    ]);

    $usuario = new Usuario;
    $usuario->nombre = $request->nombre;
    $usuario->apellido = $request->apellido;
    $usuario->email = $request->email;
    $usuario->contraseña = bcrypt($request->contraseña); // encripta la clave
    $usuario->confirmacion_contraseña = bcrypt($request->confirmacion_contraseña); 
    $usuario->save();

    return [
        'status' => 200,
        'msj' => 'Usuario almacenado exitosamente'
    ];
}

        public function eliminar($id)
{
    $usuario = Usuario::find($id);

    if (!$usuario) {
        return response()->json([
            'status' => 404,
            'mensaje' => 'Usuario no encontrado',
        ], 404);
    }

    $usuario->delete();

    return response()->json([
        'status' => 200,
        'mensaje' => 'Usuario eliminado exitosamente',
    ]);
}
}