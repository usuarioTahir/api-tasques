<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Categoria;
use Illuminate\Http\Request;

class CategoriaController extends Controller
{
    public function index()
    {
        $categories = Categoria::withCount('tasques')->get();

        return response()->json([
            'success' => true,
            'data'    => $categories,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|min:2|max:100|unique:categories,nom',
        ]);

        $categoria = Categoria::create($request->all());

        return response()->json([
            'success' => true,
            'data'    => $categoria,
        ], 201);
    }

    public function show(Categoria $categoria)
    {
        return response()->json([
            'success' => true,
            'data'    => $categoria->load('tasques'),
        ]);
    }

    public function update(Request $request, Categoria $categoria)
    {
        $request->validate([
            'nom' => 'required|min:2|max:100|unique:categories,nom,' . $categoria->id,
        ]);

        $categoria->update($request->all());

        return response()->json([
            'success' => true,
            'data'    => $categoria,
        ]);
    }

    public function destroy(Categoria $categoria)
    {
        $categoria->delete();

        return response()->json([
            'success' => true,
            'message' => 'Categoria eliminada correctament.',
        ]);
    }
}