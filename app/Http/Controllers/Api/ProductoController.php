<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Producto;
use Illuminate\Http\Request;

class ProductoController extends Controller
{
    /**
     * Display a listing of the resource. (Solo lectura)
     */
    public function index(Request $request)
    {
        // Se valida que tenga al menos la habilidad de 'ver'
        if (!$request->user()->tokenCan('ver')) {
            abort(403, 'No tienes permisos para ver este recurso.');
        }

        return response()->json(Producto::all(), 200);
    }

    /**
     * Store a newly created resource in storage. (Escritura)
     */
    public function store(Request $request)
    {
        // Validar el permiso de 'crear' requerido por la práctica
        if (!$request->user()->tokenCan('crear')) {
            abort(403, 'Acción denegada: Requiere permiso de escritura (crear).');
        }

        $data = $request->validate([
            'nombre'  => 'required|string|max:150',
            'precio'  => 'required|numeric|min:0',
            'stock'   => 'integer|min:0',
        ]);

        $producto = Producto::create($data);
        return response()->json($producto, 201);
    }

    /**
     * Display the specified resource. (Solo lectura)
     */
    public function show(Request $request, Producto $producto)
    {
        // Valida que también pueda usar 'ver' para un producto individual
        if (!$request->user()->tokenCan('ver')) {
            abort(403, 'No tienes permisos para ver este recurso.');
        }

        return response()->json($producto, 200);
    }

    /**
     * Update the specified resource in storage. (Escritura)
     */
    public function update(Request $request, Producto $producto)
    {
        // Validar el permiso de 'editar' requerido por la práctica
        if (!$request->user()->tokenCan('editar')) {
            abort(403, 'Acción denegada: Requiere permiso de escritura (editar).');
        }

        // Validación de datos para el update seguro
        $data = $request->validate([
            'nombre'  => 'sometimes|required|string|max:150',
            'precio'  => 'sometimes|required|numeric|min:0',
            'stock'   => 'sometimes|integer|min:0',
        ]);

        $producto->update($data);
        return response()->json($producto, 200);
    }

    /**
     * Remove the specified resource from storage. (Escritura)
     */
    public function destroy(Request $request, Producto $producto)
    {
        // Validar el permiso de 'eliminar' requerido por la práctica
        if (!$request->user()->tokenCan('eliminar')) {
            abort(403, 'Acción denegada: Requiere permiso de escritura (eliminar).');
        }

        $producto->delete();
        return response()->json(['mensaje' => 'Eliminado'], 200);
    }
}