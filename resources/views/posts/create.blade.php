@extends('layout')

@section('title', 'Crear Post')

@section('content')
    <h1>Crear Nuevo Post</h1>

    <form action="{{ route('posts.store') }}" method="POST">
        @csrf
        <label for="titulo">Título:</label>
        <input type="text" id="titulo" name="titulo" required>
        <label for="contenido">Contenido:</label>
        <textarea id="contenido" name="contenido" required></textarea>
        <button type="submit">Crear Post</button>
    </form>
    <a href="{{ route('posts.index') }}" class="button">Volver al listado</a>
@endsection