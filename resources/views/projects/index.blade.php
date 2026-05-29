@extends('layouts.app')

@section('content')

    <h1>Projects</h1>

    <ul>
        @forelse($projects as $project)
            <li>
                <a href="{{ route('project.show', $project) }}">
                    <span>{{ $project->name }}</span>
                    <p>{{ $project->description }}</p>
                </a>
            </li>
        @empty
            <li>No projects found.</li>
        @endforelse
    </ul>

@endsection
