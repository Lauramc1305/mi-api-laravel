<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Categoria;

class CategoriaController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255'
        ]);

        $categoria = Categoria::create([
            'nombre' => $request->nombre
        ]);

        return response()->json([
            'status' => 200,
            'mensaje' => 'Categoría guardada exitosamente',
            'categoria' => $categoria
        ]);
    }

    public function destroy($id)
{
    $categoria = Categoria::find($id);

    if (!$categoria) {
        return response()->json([
            'status' => 404,
            'mensaje' => 'Categoría no encontrada'
        ], 404);
    }

    $categoria->delete();

    return response()->json([
        'status' => 200,
        'mensaje' => 'Categoría eliminada exitosamente'
    ]);
}
}
