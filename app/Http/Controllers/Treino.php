<?php

namespace App\Http\Controllers;

use App\Models\Treino as ModelsTreino;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class Treino extends Controller
{
    public function index(){
        try{
            $treino = ModelsTreino::all();
            return Response()->json([
                "status" => "success",
                "message" => "Treino",
                "data" => $treino
            ]);

        }catch(\Exception $e){
            return response()->json([
                "status" => "error",
                "message" => $e->getMessage()
            ]);
        }
    }
}
