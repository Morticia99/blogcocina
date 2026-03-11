<?php

use App\Http\Controllers\CommentController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\IngredientController;
use App\Http\Controllers\LikeController;
use App\Models\User;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RecipeController;
use App\Models\Comment;
use App\Models\Recipe;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

//Rutas Recetas API
Route::get("/allRecipes",[RecipeController::class,"allRecipes"]);
Route::get("/recipesByUser/{userId}",[RecipeController::class,"getRecipesByUser"]);
Route::post("/createRecipe",[RecipeController::class,"create"])->name("createRecipe");
Route::put("/editRecipe/{recipeId}",[RecipeController::class,"edit"])->name("editRecipe");
Route::delete("/deleteRecipe/{recipeId}",[RecipeController::class,"delete"])->name("deleteRecipe");


//Rutas de Recetas Web
Route::get('/receta/{id}',[RecipeController::class,"verReceta"])->name("verReceta");
Route::get("/crear/receta",[RecipeController::class,"crear"])->name("crearReceta")->middleware("auth");
//Editar Recetas Web
Route::get("/editar/receta/{recipeId}",[RecipeController::class,"editar"])->name("editRecipeView")->middleware("auth");
//Ruta Buscador
Route::get("/busqueda",[RecipeController::class,"busqueda"])->name("busqueda");

// Rutas Comentarios
Route::post("/createComment",[CommentController::class,"createComment"]) ->name("createComment")->middleware("auth");
Route::delete("/deleteComment/{commentId}",[CommentController::class,"deleteComment"])->name("deleteComment")->middleware("auth")   ;
Route::put("/editComment/{commentId}",[CommentController::class,"editComment"]);
//Ruta Likes
Route::post("/createLike",[LikeController::class,"create"])->middleware("auth");   
Route::delete('/deleteLike/{recipe_id}',[LikeController::class,"delete"])->middleware("auth");
Route::get("/favoritos",[RecipeController::class,"favoritos"])->name("favoritos")->middleware("auth");


// Vistas (Frontend)
Route::get('/', [HomeController::class, 'index'])->name('home');




Route::get('/prueba', function () {
    $user = User::find(1);

    $claseUser = new User();
    $claseUser->find(1);
});

/*Route::middleware('api')->group(function () {
    Route::post('/createRecipe', [RecipeController::class, 'create']);
});
*/


/*
Route::get('/test', function () {
    $comment = Comment::find(1);
});


Route::get('/dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});*/

require __DIR__.'/auth.php';

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
