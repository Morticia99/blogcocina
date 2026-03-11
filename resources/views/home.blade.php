@extends('layouts.app')

@section('content')
<div class="container">
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <a href="{{ route('crearReceta')}}" class="btn btn-dark my-3 p-3 ">Crear Receta</a>
    
    <div class="row col-12">
        @foreach($recipes as $recipe)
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
    </div>

</div>
@endsection