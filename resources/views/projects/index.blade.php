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
            </li>
        @empty
            <li>No projects found.</li>
        @endforelse
    </ul>

@endsection
