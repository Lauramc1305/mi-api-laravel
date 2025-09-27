<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Producto;

class ProductoController extends Controller
{
    public function guardar(Request $request)
    {
        $producto = Producto::create([
            'nombre' => $request->nombre,
            'descripcion' => $request->descripcion,
            'precio' => $request->precio,
            'id_categoria' => $request->id_categoria,
        ]);

        return response()->json([
            'status' => 200,
            'mensaje' => 'Producto guardado correctamente',
            'producto' => $producto
        ]);
    }

    public function eliminar($id)
{
    $producto = Producto::find($id);

    if (!$producto) {
        return response()->json([
            'status' => 404,
            'mensaje' => 'Producto no encontrado'
        ]);
    }

    $producto->delete();

    return response()->json([
        'status' => 200,
        'mensaje' => 'Producto eliminado correctamente'
    ]);
}

    public function index()
{
    $productos = Producto::all();
    return response()->json($productos);
}

    public function update(Request $request, $id)
{
    $producto = Producto::find($id);

    if (!$producto) {
        return response()->json([
            'status' => 404,
            'mensaje' => 'Producto no encontrado'
        ], 404);
    }

    $request->validate([
        'nombre' => 'sometimes|string|max:255',
        'descripcion' => 'sometimes|string',
        'precio' => 'sometimes|integer',
        'id_categoria' => 'sometimes|exists:categorias,id'
    ]);

    $producto->update($request->all());

    return response()->json([
        'status' => 200,
        'mensaje' => 'Producto actualizado correctamente',
        'producto' => $producto
    ]);
}
}
