<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use Illuminate\Http\Request;

class CategoriaController extends Controller
{
    // 1. GET /api/categorias - Listar todas con código 200 OK
    public function index()
    {
        return response()->json(Categoria::all(), 200);
    }

    // 2. POST /api/categorias - Crear nueva con código 201 Created
    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre' => 'required|string|max:100',
            'slug'   => 'required|string|unique:categorias,slug|max:100',
        ]);

        $categoria = Categoria::create($data);
        return response()->json($categoria, 201);
    }

    // 3. GET /api/categorias/{id} - Mostrar un recurso con código 200 OK[cite: 2]
    public function show(Categoria $categoria)
    {
        return response()->json($categoria, 200);
    }

    // 4. PUT/PATCH /api/categorias/{id} - Actualizar con código 200 OK[cite: 2]
    public function update(Request $request, Categoria $categoria)
    {
        $data = $request->validate([
            'nombre' => 'sometimes|required|string|max:100',
            'slug'   => 'sometimes|required|string|max:100|unique:categorias,slug,' . $categoria->id,
        ]);

        $categoria->update($data);
        return response()->json($categoria, 200);
    }

    // 5. DELETE /api/categorias/{id} - Eliminar con código 200 OK[cite: 2]
    public function destroy(Categoria $categoria)
    {
        $categoria->delete();
        return response()->json(['mensaje' => 'Categoría eliminada con éxito'], 200);
    }
}