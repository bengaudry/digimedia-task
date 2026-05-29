@extends('layouts.app')

@section('content')

    <h1>Projects</h1>

    <a href="{{ route('project.create') }}">Create project</a>

    <ul>
        @forelse($projects as $project)
            <li>
                <a href="{{ route('project.show', $project) }}">
                    {{ $project->name }}
                </a>

                <br />
                <a href="{{ route('project.edit', $project->id) }}">Edit</a>

                <form method="POST" action="{{ route('project.destroy', $project->id) }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Delete</button>
                </form>
            </li>
        @empty
            <li>No projects found.</li>
        @endforelse
    </ul>

@endsection
