@extends('layout')

@section('title', 'Editar Post')

@section('content')
    <h1>Editar Post</h1>

    <form action="{{ route('posts.update', $post) }}" method="POST">
        @csrf
        @method('PUT')
        <label for="titulo">Título:</label>
        <input type="text" id="titulo" name="titulo" value="{{ $post->titulo }}" required>
        <label for="contenido">Contenido:</label>
        <textarea id="contenido" name="contenido" required>{{ $post->contenido }}</textarea>
        <button type="submit">Actualizar Post</button>
    </form>
    <a href="{{ route('posts.index') }}" class="button">Volver al listado</a>
@endsection