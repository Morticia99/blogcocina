<?php

namespace App\Http\Controllers;

use App\Models\Ingredient;
use App\Models\Recipe;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class RecipeController extends Controller
{

    public function verReceta($id)
    {
        $recipe = Recipe::find($id);

        if (!$recipe) {
            abort(404);
        }

        return view("recetas.verReceta", compact("recipe"));
    }

    public function crear(){
        return view("recetas.crear");
    }

    public function editar($recipeId){
        $recipe = Recipe::find($recipeId);
        if (!$recipe) {
            abort(404);
        }
        return view("recetas.editar", compact("recipe"));
    }

    public function create(Request $request){

        $validatedData = $request->validate([
            "title" => "required|string|min:5|max:255",
            "body" => "required|string|min:30",
            "image" => "required|image|mimes:jpg,png,jpeg|max:5000"
        ]);

        $validatedData["user_id"] = Auth::user()->id;
        $validatedData["status"] = true;

        $filename = time()."_".$validatedData["image"]->getClientOriginalName();

        Storage::disk("images")->put($filename, file_get_contents($validatedData["image"]));

        $validatedData["image"] = $filename;

        $recipe = Recipe::create($validatedData);

        return redirect('/home')->with('success', 'Receta creada exitosamente!');
    }

    public function edit(Request $request, $recipeId){

        $validatedData = $request->validate([
            "title" => "required|string|min:5|max:255",
            "body" => "required|string|min:30",
        ]); 

        $recipe = Recipe::find($recipeId);

        if(!$recipe){
            abort(404);
        }

        $recipe->update($validatedData);


        return redirect()-> route("verReceta",$recipeId)->with('success', 'Receta editada exitosamente!');
    }

    public function delete($recipeId){

        $recipe = Recipe::find($recipeId);

        if(!$recipe){
            abort(404);
        }

        Storage::disk("images")->delete($recipe->image);
        $recipe->delete();

        return redirect('/home')->with('success', 'Receta eliminada exitosamente!');
    }

    public function getRecipesByUser($userId){
        $recipes = Recipe::where("user_id",$userId)->get();

        return response()->json($recipes,200);
    }

    public function searchRecipes($inputText){
        $recipes = Recipe::where('title','LIKE','%'.$inputText.'%')->get();

        return response()->json($recipes,200);
    }

    public function busqueda(Request $request){
        $inputText = $request["textobusqueda"];
        $recipes = Recipe::where('title','LIKE','%'.$inputText.'%')->orWhere('body','LIKE','%'.$inputText.'%')->get();
        return view("recetas.buscador", compact("recipes"));

    }

    

    public function favoritos(Request $request){
        
       

        return view("recetas.favoritos");  

       
    }


    


}
