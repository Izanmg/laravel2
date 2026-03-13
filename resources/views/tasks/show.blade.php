@extends('layouts.app')

@section('title', 'Detall de la tasca')

@section('content')
    <h1>{{ $task->title }}</h1>

    <article class="task-card">
        <p><strong>ID:</strong> {{ $task->id }}</p>
        <p><strong>Descripcio:</strong> {{ $task->description }}</p>

        @if ($task->long_description)
            <p><strong>Descripcio llarga:</strong> {{ $task->long_description }}</p>
        @else
            <p><strong>Descripcio llarga:</strong> No disponible</p>
        @endif

        <p><strong>Estat:</strong> {{ $task->completed ? 'Completada' : 'Pendent' }}</p>
        <p><strong>Creat:</strong> {{ $task->created_at }}</p>
        <p><strong>Actualitzat:</strong> {{ $task->updated_at }}</p>
    </article>
@endsection
