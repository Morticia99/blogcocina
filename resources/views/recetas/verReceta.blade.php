@extends('layouts.app')

@section('content')
<div class="container fondoreceta">

    <!---Boton de eliminar receta--->
    @if(Auth::check() && Auth::user()->id == $recipe->user_id)
    <form action="{{ route('deleteRecipe', ['recipeId' => $recipe->id]) }}" method="POST">
        @method('DELETE')
        <button type="submit" class="btn btn-danger">Eliminar Receta</button>
    </form>
    @endif
    <a class="btn btn-dark my-3" href="{{route('home')}}">Volver a recetas</a>
    @if (Auth::check())
    @if($recipe->likes->contains('user_id',Auth::user()->id))
    <button class="btn btn-primary" id="btn-like" data-id="{{ $recipe->id }}" data-action="dislike">¡Te gusta!</button>
    @else
    <button class="btn btn-outline-primary" id="btn-like" data-id="{{ $recipe->id }}" data-action="like">Me gusta</button>
    @endif
    @endif
    @if (Auth::check() && Auth::user()->id == $recipe->user_id)
    <a class="btn btn-warning" href="{{ route('editRecipeView',[ 'recipeId' => $recipe->id ]) }}">Editar Receta</a>
    @endif
    <h1>{{ $recipe->title }}</h1>
    <h4>Creado por: <span class="badge text-bg-light">{{$recipe->user->username}}</span></h4>
    <div class="row col-12 mt-4">
        @if($recipe->image)
        <div class="d-flex col-5 justify-content-center">
            <img src="{{ asset('images/' . $recipe->image) }}" class="imagereceta rounded-3" alt="...">
        </div>
        @endif
        <p class="col-7 recetabody">{{ $recipe->body }}</p>
    </div>
    <div class="mt-4">
        <h3>Comentarios</h3>
        @if($recipe->comments->isEmpty())
        <p>No hay comentarios aún.</p>
        @else
        <ul class="list-group rounded-3">
            @foreach($recipe->comments as $comment)
            <li class="list-group-item bg-dark text-white rounded-3 mb-2 p-3">

                <b>{{ $comment->user->username }}: </b>{{ $comment->text }}
                @if(Auth::check() && Auth::user()->id == $comment->user_id)
                <form action="{{ route('deleteComment', ['commentId' => $comment->id]) }}" method="POST">
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger">Eliminar Comentario</button>
                </form>
                @endif
            </li>
            @endforeach
        </ul>
        @endif
        @if (Auth::check())
        <form action="{{ route('createComment') }}" method="POST" class="mt-3">
            <input type="hidden" name="recipe_id" value="{{ $recipe->id }}">
            <div class="mb-3">
                <label for="comment" class="form-label">Agregar Comentario</label>
                <textarea class="form-control" id="text" name="text" rows="3" required></textarea>
            </div>
            <button type="submit" class="btn btn-dark">Enviar Comentario</button>

        </form>
        @endif
    </div>


</div>
@endsection
@section('scripts')
<script src="{{ asset('js/likes.js') }}"></script>
@endsection