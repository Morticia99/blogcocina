<?php

namespace App\Http\Controllers;

use App\Models\Ingredient;
use Illuminate\Http\Request;

class IngredientController extends Controller
{
    public function createIngredient(Request $request){
        $validatedData = $request->validate([
            "name"=> "required|string|max:30",
        ]) ;
        $ingredient = Ingredient::create($validatedData);
        return response()->json($ingredient,200);
    }
    public function deleteIngredient($ingredient_id){
        $ingredient = Ingredient::find($ingredient_id);
        if(!$ingredient){
            return response()->json(["message"=> "El ingrediente no exixste"],404);
        }
        $ingredient->delete();
        return response()->json(["message"=> "El ingrediente se ha eliminado correctamente"],200);
}
    public function editIngredient(Request $request,$ingredient_id){
        $validatedData = $request->validate([
            "name"=> "required|string|max:30",
        ]);
        $ingredient = Ingredient::find($ingredient_id);
        if(!$ingredient){
            return response()->json(["message"=> "El ingrediente no existe"],404);
        }
        $ingredient->update($validatedData);
        return response ()->json($ingredient,200);
}
    public function allIngredients(){
        $ingredients = Ingredient::all();
        return response()->json($ingredients,200);
    }
    public function searchIngredient($inputText){
        $ingredients = Ingredient::where("name","LIKE","%".$inputText."%")-> get();
        return response()->json($ingredients,200);
    }

    




}