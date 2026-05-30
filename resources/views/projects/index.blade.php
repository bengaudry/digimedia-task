@extends('layouts.app')

@section('content')

    <x-h1>Projects</x-h1>

    <x-cta href="{{ route('project.create') }}">Create project</x-cta>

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
