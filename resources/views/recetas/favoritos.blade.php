@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="bg-dark p-4 text-white rounded-5 text-center">Recetas Favoritas</h1>
    @if(Auth::user()->recipesLiked->isEmpty())
    <div class="alert alert-dark rounded-4"><p>No hay recetas favoritas aún.</p></div>
    @else
    <div class="row col-12">
        @foreach(Auth::user()->recipesLiked as $recipe)
        <div class="card col-4 m-2 card-home" style="width: 18rem;">
            @if($recipe->image)
            <img src="{{ asset('images/' . $recipe->image) }}" class="card-img-top" alt="...">
            @else
            <img src="{{ asset('images/default.png') }}" class="card-img-top" alt="...">
            @endif
            <div class="card-body">
                <h5 class="card-title">{{ $recipe->title }}</h5>
                <p class="card-text">{{ Str::limit($recipe->body,30) }}</p>
                <a href="{{ route('verReceta', ['id' => $recipe->id]) }}" class="btn btn-dark">Ver receta</a>
            </div>
        </div>
        @endforeach
        @endif
    </div>
</div>
    @endsection("content")