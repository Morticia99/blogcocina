<?php

namespace App\Http\Controllers;

use App\Models\Like;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LikeController extends Controller
{
    public function create(Request $request)
    {
        $validatedData = $request->validate([
            "recipe_id" => "required|integer|exists:recipes,id"
        ]);
        $validatedData["user_id"] = Auth::user()->id;

        $existLike = Like::where([
            'user_id' => $validatedData["user_id"],
            'recipe_id' => $validatedData["recipe_id"]
        ])->exists();

        if($existLike){
            return response()->json(["status"=>"error","message" => "Ya has dado like a esta receta!"], 200);
        }

        $like = Like::create($validatedData);
        return response()->json(["status"=>"ok","message" => "Like creado exitosamente!", "like" => $like], 201);
    }

    public function delete($recipe_id)
    {
        $like = Like::where([
            'recipe_id' => $recipe_id,
            'user_id' => Auth::user()->id
        ])->first();

        if(!$like){
            return response()->json([
                "status"=>"error",
                "message" => "No has dado like a esta receta!"
            ], 200);
        }

        $like->delete();
        return response()->json([
            "status"=>"ok",
            "message" => "Like eliminado exitosamente!"
        ], 200);
    }
}