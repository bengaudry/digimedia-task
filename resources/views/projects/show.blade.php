@extends('layouts.app')

@section('content')

    <h1>{{ $project->name }}</h1>
    <p>{{ $project->title }}</p>

    <a href="{{ route('project.edit', $project->id) }}">Edit project</a>
    <a href="{{ route('issue.create', $project->id) }}">Create issue</a>

    <form method="POST" action="{{ route('project.destroy', $project->id) }}">
        @csrf
        @method('DELETE')
        <button type="submit">Delete project</button>
    </form>

    <ul>
        @forelse($issues as $issue)
            <li>
                <span>{{ $issue->title }}</span>
                <p>{{ $issue->description }}</p>
            </li>
        @empty
            <li>No issues in this project.</li>
        @endforelse
    </ul>

@endsection
