@extends('layouts.app')

@section('title', 'Llistat de tasques')

@section('content')
    <h1>Llistat de tasques</h1>

    @forelse ($tasks as $task)
        <article class="task-card">
            <h2>
                <a href="{{ route('tasks.show', ['id' => $task->id]) }}">
                    {{ $task->title }}
                </a>
            </h2>
            <p>{{ $task->description }}</p>
            <p>Estat: {{ $task->completed ? 'Completada' : 'Pendent' }}</p>
        </article>
    @empty
        <p>No hi ha tasques disponibles.</p>
    @endforelse
@endsection
