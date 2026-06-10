<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Tasca;
use Illuminate\Http\Request;

class TascaController extends Controller
{
    public function index()
    {
        $tasques = Tasca::where('user_id', auth()->id())
                        ->with('categoria')
                        ->get();

        return response()->json([
            'success' => true,
            'data'    => $tasques,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom'          => 'required|min:2|max:100',
            'comentari'    => 'nullable|string',
            'categoria_id' => 'nullable|exists:categories,id',
        ]);

        $tasca = Tasca::create([
            'user_id'      => auth()->id(),
            'nom'          => $request->nom,
            'comentari'    => $request->comentari,
            'categoria_id' => $request->categoria_id,
        ]);

        return response()->json([
            'success' => true,
            'data'    => $tasca->load('categoria'),
        ], 201);
    }

    public function show(Tasca $tasca)
    {
        if ((int)$tasca->user_id !== (int)auth()->id()) {
            return response()->json([
                'success' => false,
                'message' => 'No autoritzat.',
            ], 403);
        }

        return response()->json([
            'success' => true,
            'data'    => $tasca->load('categoria'),
        ]);
    }

    public function update(Request $request, Tasca $tasca)
    {
        if ((int)$tasca->user_id !== (int)auth()->id()) {
            return response()->json([
                'success' => false,
                'message' => 'No autoritzat.',
            ], 403);
        }

        $request->validate([
            'nom'          => 'required|min:2|max:100',
            'comentari'    => 'nullable|string',
            'categoria_id' => 'nullable|exists:categories,id',
        ]);

        $tasca->update($request->all());

        return response()->json([
            'success' => true,
            'data'    => $tasca->load('categoria'),
        ]);
    }

    public function destroy(Tasca $tasca)
    {
        if ((int)$tasca->user_id !== (int)auth()->id()) {
            return response()->json([
                'success' => false,
                'message' => 'No autoritzat.',
            ], 403);
        }

        $tasca->delete();

        return response()->json([
            'success' => true,
            'message' => 'Tasca eliminada correctament.',
        ]);
    }
}