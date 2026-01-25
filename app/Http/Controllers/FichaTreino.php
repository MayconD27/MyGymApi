<?php

namespace App\Http\Controllers;

use App\Models\FichaTreino as ModelsFichaTreino;
use Illuminate\Http\Request;

class FichaTreino extends Controller
{
    public function index(){
        try {
            $fichaTreino = ModelsFichaTreino::all();
            return response()->json([
                "status" => "success",
                "message" => "Fichas de treino",
                "data" => $fichaTreino
            ]);
        } catch (\Exception $e) {
            return response()->json([
                "status" => "error",
                "message" => $e->getMessage()
            ]);
        }
    }

public function show(Request $request)
{
    try {
       $id = $request->input('categoria_id');
        $fichas = ModelsFichaTreino::where('categoria_id', $id)->get();
        if ($fichas->isEmpty()) {
            throw new \Exception("Nenhum treino encontrado para esta categoria.");
        }

        return response()->json([
            'data' => $fichas
        ], 200);
    }
    catch (\Exception $e) {
        return response()->json([
            "message" => $e->getMessage()
        ], 404);
    }
}
}
