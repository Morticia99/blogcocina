<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    public function createComment(Request $request)
    {
        $validatedData = $request->validate([
            "recipe_id" => "required|integer|exists:recipes,id",
            "text" => "required|string",
        ]);
        $validatedData["user_id"] = Auth::user()->id;
        $comments = Comment::create($validatedData);
        return redirect()->back()->with("success", "Comentario creado exitosamente");
    }
    public function deleteComment($commentId)
    {
        $comment = Comment::find($commentId);
        if (!$comment) {
            abort(404);
        }
        $comment->delete();
        return redirect()->back()->with("success", "Comentario eliminado exitosamente");
    }
}
