<?php

namespace App\Http\Controllers;
use App\Models\User as ModelUser;

use Illuminate\Http\Request;

class User extends Controller
{
    public function index(){
        try{
            $usuario = ModelUser::all();
            return response()->json([
                "status" => "success",
                "message" => "Usuario encontrado com suceso",
                "data" => $usuario
            ]);

        }catch(\Exception $e){
            return response()->json([
                "status" => "error",
                "message" => $e->getMessage()
            ], 400);
        }
    }
    public function show($id)
    {
        try {
            $user = ModelUser::where('id', $id)->get();

            if ($user->isEmpty()) {
                return response()->json(['message' => 'Usuário não encontrado'], 404);
            }

            return response()->json([
                'data' => $user
            ], 200);
        }
        catch (\Exception $e) {
            return response()->json([
                "message" => $e->getMessage()
            ], 500); 
        }
    }

    public function update(Request $request, $id){
        try{
            $user = ModelUser::find($id);

            if (!$user) {
                return response()->json(['message' => 'Usuário não encontrado'], 404);
            }

            $request->validate([
                'nome'     => 'sometimes|string|max:100',
                'email'    => 'sometimes|email|unique:usuario,email,' . $id,
                'endereco' => 'sometimes|string|max:255',
                'altura'   => 'sometimes|numeric',
                'peso'     => 'sometimes|numeric',
            ]);
            
            $user->atualizarPerfil($request->all());
            return response()->json([
                'message' => 'Perfil atualizado com sucesso!',
                'usuario' => $user
            ], 200);
        }

        catch(\Exception $e ){
            return response()->json([
                "status" => "error", 
                "message"=> $e->getMessage()
            ]);
        }
    }
}
