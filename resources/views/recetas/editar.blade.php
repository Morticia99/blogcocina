@extends('layouts.app')
@section('content')
<div class="container">
<h1 class="bg-dark p-4 text-white rounded-5 text-center">Edita tu receta</h1>
<form class="formularioreceta" method="POST" enctype="multipart/form-data" action="{{ route('editRecipe', ['recipeId' => $recipe->id]) }}">
    @method('PUT')
    <div class="my-2">
        <label for="title" class="form-label">Título de la Receta</label>
        <input type="text" name="title" class="form-control" id="title" value="{{ old('title', $recipe->title) }}" required>
        <span class="text-danger">{{ $errors->first('title') }}</span>
    </div>
    <div class="my-2">
        <label for="body" class="form-label">Descripción de la Receta</label>
        <textarea name="body" class="form-control" id="body" required>{{ old('body', $recipe->body) }}</textarea>
        <span class="text-danger">{{ $errors->first('body') }}</span>
    </div>
    <button type="submit" class="btn btn-primary">Guardar Cambios</button>
</form>
@endsection
