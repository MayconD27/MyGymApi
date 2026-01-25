<?php

namespace App\Http\Controllers;
use App\Models\User as ModelUser;

use Illuminate\Http\Request;

class User extends Controller
{
    public function index(){
        try{
            $usuario = ModelUser::all();
            return Response()->json([
                "status" => "success",
                "message" => "Usuario encontrado com suceso",
                "data" => $usuario
            ]);

        }catch(\Exception $e){
            return response()->json([
                "status" => "error",
                "message" => $e->getMessage()
            ]);
        }
    }
}
