@extends('layouts.app')

@section('content')

    <h1>{{ $project->name }}</h1>
    <p>{{ $project->title }}</p>

    <a href="{{ route('issue.create', $project->id) }}">Create issue</a>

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
