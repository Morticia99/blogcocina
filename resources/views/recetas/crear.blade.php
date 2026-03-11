@extends('layouts.app')

@section('content')
<div class="container">
<h1 class="bg-dark p-4 text-white rounded-5 text-center">Crea tu receta</h1>
<form class="formularioreceta" method="POST" enctype="multipart/form-data" action="{{ route('createRecipe') }}">
    <div class="my-2">
        <label for="title" class="form-label">Título de la Receta</label>
        <input type="text" name="title" class="form-control" id="title" value="{{ old('title') }}" required>

        <span class="text-danger">{{ $errors->first('title') }}</span>
    </div>
    <div class="my-2">
        <label for="body" class="form-label">Tu Receta</label>
        <textarea class="form-control" name="body" id="body" rows="5" required>{{ old('body') }}</textarea>
        <span class="text-danger">{{ $errors->first('body') }}</span>
    </div>
    <div class="my-2">
        <label for="image" class="form-label">Imagen de la Receta</label>
        <input type="file" name="image" class="form-control" id="image" accept="image/*" required>
        <span class="text-danger">{{ $errors->first('image') }}</span>
    </div>
    <button type="submit" class="btn btn-dark my-3 p-3">Subir Receta</button>

</form>
</div>
@endsection